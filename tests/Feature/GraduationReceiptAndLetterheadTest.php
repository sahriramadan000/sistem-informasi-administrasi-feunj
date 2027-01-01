<?php

namespace Tests\Feature;

use App\Models\GraduationPeriod;
use App\Models\Student;
use App\Models\StudioLetterhead;
use App\Models\StudyProgram;
use App\Models\User;
use App\Services\GraduationReceiptCodeService;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class GraduationReceiptAndLetterheadTest extends TestCase
{
    private array $createdUserIds = [];
    private array $createdPeriodIds = [];
    private array $createdStudentIds = [];
    private array $createdLetterheadIds = [];
    private array $createdPrefixes = [];
    private array $createdFiles = [];
    private array $originalReceiptLetterheadIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdStudentIds)) {
            Student::whereIn('id', $this->createdStudentIds)->delete();
        }

        if (!empty($this->createdPrefixes)) {
            DB::table('graduation_receipt_sequences')->whereIn('prefix', $this->createdPrefixes)->delete();
        }

        if (!empty($this->createdPeriodIds)) {
            GraduationPeriod::whereIn('id', $this->createdPeriodIds)->delete();
        }

        if (!empty($this->createdLetterheadIds)) {
            $items = StudioLetterhead::whereIn('id', $this->createdLetterheadIds)->get();
            foreach ($items as $item) {
                $abs = public_path($item->file_path);
                if ($item->file_path && File::exists($abs)) {
                    File::delete($abs);
                }
            }
            StudioLetterhead::whereIn('id', $this->createdLetterheadIds)->delete();
        }

        if (!empty($this->originalReceiptLetterheadIds)) {
            StudioLetterhead::whereIn('id', $this->originalReceiptLetterheadIds)
                ->update(['use_for_ijazah_receipt' => true]);
        }

        foreach ($this->createdFiles as $abs) {
            if (File::exists($abs)) {
                File::delete($abs);
            }
        }

        if (!empty($this->createdUserIds)) {
            User::whereIn('id', $this->createdUserIds)->delete();
        }

        parent::tearDown();
    }

    private function makePng(string $name, int $w, int $h): UploadedFile
    {
        $img = imagecreatetruecolor($w, $h);
        $white = imagecolorallocate($img, 255, 255, 255);
        $accent = imagecolorallocate($img, 234, 88, 12);
        imagefill($img, 0, 0, $white);
        imagefilledrectangle($img, 0, 0, $w, min(20, $h), $accent);

        ob_start();
        imagepng($img);
        $binary = ob_get_clean();
        imagedestroy($img);

        return UploadedFile::fake()->createWithContent($name, $binary);
    }

    private function makeAdminUser(): User
    {
        $user = User::create([
            'name' => 'Admin Kop Test',
            'email' => 'admin_kop_' . Str::random(6) . '@febunj.test',
            'username' => 'adminkop_' . Str::random(6),
            'password' => Hash::make('Secret123!'),
            'role' => 'admin',
            'is_active' => true,
            'can_access_graduation' => true,
            'can_access_certificates' => true,
            'can_access_letter_studio' => true,
        ]);
        $this->createdUserIds[] = $user->id;

        return $user;
    }

    private function isMysqlAvailable(): bool
    {
        try {
            DB::connection()->getPdo();
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function test_receipt_code_service_parses_period_number_and_3_letter_indonesian_month(): void
    {
        $service = new GraduationReceiptCodeService();

        $period = new GraduationPeriod([
            'code' => 'SM125-NOV',
            'name' => 'Semester 125 Bulan November',
        ]);
        $issuedAt = Carbon::create(2026, 12, 15);

        $this->assertSame('125', $service->extractPeriodNumber($period));
        $this->assertSame('NOV', $service->extractMonthCode($period, null, $issuedAt));

        $student = new Student([
            'graduation_date' => '2026-11-20',
        ]);
        $student->setRelation('graduationPeriod', $period);

        $this->assertSame('TTI-2026-125-NOV-', $service->buildPrefix($student, $issuedAt));

        // English month & August/October/December abbreviations
        $augPeriod = new GraduationPeriod(['code' => 'SM124', 'name' => 'Semester 124 Agustus 2026']);
        $this->assertSame('AGU', $service->extractMonthCode($augPeriod, null, $issuedAt));

        $octPeriod = new GraduationPeriod(['code' => 'SM126', 'name' => 'Period 126 October']);
        $this->assertSame('126', $service->extractPeriodNumber($octPeriod));
        $this->assertSame('OKT', $service->extractMonthCode($octPeriod, null, $issuedAt));

        $decPeriod = new GraduationPeriod(['code' => 'SM127', 'name' => 'Semester 127 December']);
        $this->assertSame('DES', $service->extractMonthCode($decPeriod, null, $issuedAt));

        // Fallback to graduation_date when period name has no month
        $noMonthPeriod = new GraduationPeriod(['code' => 'SM128', 'name' => 'Semester 128']);
        $gradDate = Carbon::create(2026, 5, 10);
        $this->assertSame('MEI', $service->extractMonthCode($noMonthPeriod, $gradDate, $issuedAt));

        // Fallback to issuedAt month when neither period nor graduation_date has month
        $this->assertSame('DES', $service->extractMonthCode(null, null, $issuedAt));
        $this->assertSame('000', $service->extractPeriodNumber(null));
    }

    public function test_unauthorized_operator_cannot_access_master_studio_letterheads(): void
    {
        $user = new User([
            'name' => 'Operator Tanpa Izin',
            'role' => 'operator',
            'is_active' => true,
            'can_access_certificates' => false,
            'can_access_letter_studio' => false,
            'can_access_graduation' => false,
        ]);
        $user->id = 909;

        $this->actingAs($user)
            ->get(route('master.studio-letterheads.index'))
            ->assertForbidden();
    }

    public function test_single_active_receipt_letterhead_and_crud_lifecycle(): void
    {
        if (!$this->isMysqlAvailable()) {
            $this->markTestSkipped('MySQL lokal tidak aktif.');
        }

        $this->originalReceiptLetterheadIds = StudioLetterhead::where('use_for_ijazah_receipt', true)->pluck('id')->all();
        StudioLetterhead::where('use_for_ijazah_receipt', true)->update(['use_for_ijazah_receipt' => false]);

        $admin = $this->makeAdminUser();

        // Create Kop A as active receipt letterhead (wide header ratio)
        $this->actingAs($admin)
            ->post(route('master.studio-letterheads.store'), [
                'name' => 'Kop Header Uji A',
                'letterhead_file' => $this->makePng('kop_a.png', 1200, 220),
                'is_active' => '1',
                'use_for_ijazah_receipt' => '1',
            ])
            ->assertRedirect(route('master.studio-letterheads.index'));

        $kopA = StudioLetterhead::where('name', 'Kop Header Uji A')->latest('id')->firstOrFail();
        $this->createdLetterheadIds[] = $kopA->id;
        $this->assertTrue($kopA->use_for_ijazah_receipt);
        $this->assertSame('header', $kopA->getReceiptLayoutMode());

        // Create Kop B as active receipt letterhead (full A4 ratio) -> Kop A must auto-deactivate!
        $this->actingAs($admin)
            ->post(route('master.studio-letterheads.store'), [
                'name' => 'Kop Full A4 Uji B',
                'letterhead_file' => $this->makePng('kop_b.png', 800, 1131),
                'is_active' => '1',
                'use_for_ijazah_receipt' => '1',
            ])
            ->assertRedirect(route('master.studio-letterheads.index'));

        $kopB = StudioLetterhead::where('name', 'Kop Full A4 Uji B')->latest('id')->firstOrFail();
        $this->createdLetterheadIds[] = $kopB->id;

        $kopA->refresh();
        $this->assertFalse($kopA->use_for_ijazah_receipt);
        $this->assertTrue($kopB->use_for_ijazah_receipt);
        $this->assertSame('full_page', $kopB->getReceiptLayoutMode());
        $this->assertSame(1, StudioLetterhead::where('use_for_ijazah_receipt', true)->count());

        // Toggle back to Kop A -> Kop B must turn off
        $this->actingAs($admin)
            ->post(route('master.studio-letterheads.toggle-receipt-default', $kopA))
            ->assertRedirect(route('master.studio-letterheads.index'));

        $kopA->refresh();
        $kopB->refresh();
        $this->assertTrue($kopA->use_for_ijazah_receipt);
        $this->assertFalse($kopB->use_for_ijazah_receipt);

        // Toggle off Kop A -> 0 active (fallback HTML kop)
        $this->actingAs($admin)
            ->post(route('master.studio-letterheads.toggle-receipt-default', $kopA))
            ->assertRedirect(route('master.studio-letterheads.index'));

        $this->assertNull(StudioLetterhead::getActiveReceiptLetterhead());
    }

    public function test_receipt_code_sequence_increments_and_preserves_issue_year(): void
    {
        if (!$this->isMysqlAvailable()) {
            $this->markTestSkipped('MySQL lokal tidak aktif.');
        }

        $prodi = StudyProgram::firstOrFail();
        $period = GraduationPeriod::create([
            'code' => 'UT125' . strtoupper(Str::random(4)),
            'name' => 'Semester 125 Bulan November',
            'academic_year' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
        ]);
        $this->createdPeriodIds[] = $period->id;

        $s1 = Student::create([
            'nim' => '99771' . random_int(10000, 99999),
            'name' => 'Mahasiswa Kode 1',
            'graduation_period_id' => $period->id,
            'study_program_id' => $prodi->id,
            'degree_level' => $prodi->degree_label,
            'password' => Hash::make('Pass123!'),
            'must_change_password' => false,
            'is_active' => true,
        ]);
        $s2 = Student::create([
            'nim' => '99772' . random_int(10000, 99999),
            'name' => 'Mahasiswa Kode 2',
            'graduation_period_id' => $period->id,
            'study_program_id' => $prodi->id,
            'degree_level' => $prodi->degree_label,
            'password' => Hash::make('Pass123!'),
            'must_change_password' => false,
            'is_active' => true,
        ]);
        $this->createdStudentIds = [$s1->id, $s2->id];

        $service = new GraduationReceiptCodeService();
        $issued2026 = Carbon::create(2026, 12, 20);
        $this->createdPrefixes[] = 'TTI-2026-125-NOV-';

        $code1 = $service->generateForStudent($s1, $issued2026);
        $s1->update(['ijazah_receipt_code' => $code1]);
        $code2 = $service->generateForStudent($s2, $issued2026);
        $s2->update(['ijazah_receipt_code' => $code2]);

        $this->assertMatchesRegularExpression('/^TTI-2026-125-NOV-\d{4}$/', $code1);
        $this->assertMatchesRegularExpression('/^TTI-2026-125-NOV-\d{4}$/', $code2);
        $this->assertNotSame($code1, $code2);

        $num1 = (int) substr($code1, -4);
        $num2 = (int) substr($code2, -4);
        $this->assertSame($num1 + 1, $num2);

        // Accessing / regenerating in 2027 must keep the original 2026 code
        $laterYear = Carbon::create(2027, 2, 10);
        $this->assertSame($code1, $service->generateForStudent($s1, $laterYear));
    }
}
