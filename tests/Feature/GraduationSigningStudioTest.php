<?php

namespace Tests\Feature;

use App\Models\CertificateStamp;
use App\Models\GraduationPeriod;
use App\Models\RequirementDocument;
use App\Models\Signatory;
use App\Models\Student;
use App\Models\StudentSubmission;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class GraduationSigningStudioTest extends TestCase
{
    private array $createdUserIds = [];
    private array $createdStudentIds = [];
    private array $createdDocumentIds = [];
    private array $createdSignatoryIds = [];
    private array $createdStampIds = [];
    private array $createdPublicFiles = [];
    private array $createdPrivateFiles = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdStudentIds)) {
            $subs = StudentSubmission::whereIn('student_id', $this->createdStudentIds)->get();
            foreach ($subs as $sub) {
                if ($sub->local_temp_path) {
                    Storage::disk('local')->delete($sub->local_temp_path);
                }
            }
            StudentSubmission::whereIn('student_id', $this->createdStudentIds)->delete();
            Student::whereIn('id', $this->createdStudentIds)->delete();
        }

        if (!empty($this->createdDocumentIds)) {
            RequirementDocument::whereIn('id', $this->createdDocumentIds)->delete();
        }

        if (!empty($this->createdSignatoryIds)) {
            $sigs = Signatory::whereIn('id', $this->createdSignatoryIds)->get();
            foreach ($sigs as $sig) {
                $abs = $sig->getAbsoluteSignaturePath();
                if ($abs && File::exists($abs)) {
                    File::delete($abs);
                }
            }
            Signatory::whereIn('id', $this->createdSignatoryIds)->delete();
        }

        if (!empty($this->createdStampIds)) {
            $stamps = CertificateStamp::whereIn('id', $this->createdStampIds)->get();
            foreach ($stamps as $stamp) {
                $abs = public_path($stamp->file_path);
                if ($stamp->file_path && File::exists($abs)) {
                    File::delete($abs);
                }
            }
            CertificateStamp::whereIn('id', $this->createdStampIds)->delete();
        }

        foreach ($this->createdPublicFiles as $abs) {
            if (File::exists($abs)) {
                File::delete($abs);
            }
        }

        foreach ($this->createdPrivateFiles as $abs) {
            if (File::exists($abs)) {
                File::delete($abs);
            }
        }

        if (!empty($this->createdUserIds)) {
            User::whereIn('id', $this->createdUserIds)->delete();
        }

        parent::tearDown();
    }

    private function makeGraduationOperator(): User
    {
        $user = User::create([
            'name' => 'Operator Wisuda Studio',
            'email' => 'op_grad_studio_' . Str::random(6) . '@febunj.test',
            'username' => 'opgrad_' . Str::random(6),
            'password' => Hash::make('Password123!'),
            'role' => 'operator',
            'is_active' => true,
            'can_access_graduation' => true,
            'can_access_certificates' => false,
            'can_access_letter_studio' => false,
        ]);
        $this->createdUserIds[] = $user->id;

        return $user;
    }

    private function makeFixture(): array
    {
        $period = GraduationPeriod::firstOrFail();
        $prodi = StudyProgram::firstOrFail();

        $student = Student::create([
            'nim' => '99887' . random_int(10000, 99999),
            'name' => 'Mahasiswa Uji Studio',
            'phone' => '081234567890',
            'gender' => 'L',
            'entry_type' => 'reguler',
            'graduation_period_id' => $period->id,
            'study_program_id' => $prodi->id,
            'degree_level' => $prodi->degree_label,
            'graduation_date' => '2026-08-20',
            'password' => Hash::make('SecretPass123!'),
            'must_change_password' => false,
            'is_active' => true,
            'wisuda_enabled' => true,
            'ijazah_enabled' => true,
        ]);
        $this->createdStudentIds[] = $student->id;

        $doc = RequirementDocument::create([
            'code' => 'STD_' . strtoupper(Str::random(6)),
            'name' => 'Surat Uji Studio TTD',
            'stage' => RequirementDocument::STAGE_WISUDA,
            'submission_type' => 'upload_only',
            'condition_type' => 'mandatory',
            'allowed_mimes' => 'pdf',
            'max_size_mb' => 2,
            'requires_admin_signature' => true,
            'is_active' => true,
            'sort_order' => 998,
        ]);
        $this->createdDocumentIds[] = $doc->id;

        $tempPath = "graduation_temp/{$student->id}/source_" . Str::uuid()->toString() . '.pdf';
        Storage::disk('local')->put($tempPath, '%PDF-1.4 test');

        $submission = StudentSubmission::create([
            'student_id' => $student->id,
            'requirement_document_id' => $doc->id,
            'local_temp_path' => $tempPath,
            'original_filename' => 'berkas_uji.pdf',
            'file_size' => 13,
            'mime_type' => 'application/pdf',
            'softcopy_status' => StudentSubmission::SOFTCOPY_PENDING,
            'sync_status' => StudentSubmission::SYNC_PENDING,
        ]);

        return [$student, $doc, $submission];
    }

    private function makePngUploadedFile(string $name, int $w = 120, int $h = 60): UploadedFile
    {
        $img = imagecreatetruecolor($w, $h);
        $white = imagecolorallocate($img, 255, 255, 255);
        $ink = imagecolorallocate($img, 15, 23, 42);
        imagefill($img, 0, 0, $white);
        imageline($img, 10, $h - 10, $w - 10, 10, $ink);

        ob_start();
        imagepng($img);
        $binary = ob_get_clean();
        imagedestroy($img);

        return UploadedFile::fake()->createWithContent($name, $binary);
    }

    public function test_graduation_operator_can_open_studio_with_stamps_and_quick_upload_ui(): void
    {
        $operator = $this->makeGraduationOperator();
        [, , $submission] = $this->makeFixture();

        $stampRel = 'uploads/certificates/stamps/test_stamp_' . Str::random(6) . '.png';
        $stampAbs = public_path($stampRel);
        if (!File::isDirectory(dirname($stampAbs))) {
            File::makeDirectory(dirname($stampAbs), 0755, true);
        }
        File::put($stampAbs, $this->makePngUploadedFile('stamp.png')->get());
        $this->createdPublicFiles[] = $stampAbs;

        $stamp = CertificateStamp::create([
            'name' => 'Stempel Uji Studio',
            'code' => 'TMP_' . strtoupper(Str::random(5)),
            'file_path' => $stampRel,
            'default_opacity' => 85,
            'is_active' => true,
        ]);
        $this->createdStampIds[] = $stamp->id;

        $response = $this->actingAs($operator)
            ->get(route('graduation.studio.show', $submission));

        $response->assertOk()
            ->assertSee('Studio TTD Dokumen')
            ->assertSee('Tambah TTD Baru')
            ->assertSee('Upload Stempel Baru')
            ->assertSee($stamp->name)
            ->assertSee($stamp->file_url, false);
    }

    public function test_quick_asset_creates_signatory_with_name_and_private_file_only(): void
    {
        $operator = $this->makeGraduationOperator();
        $sigName = 'TTD Uji ' . Str::random(5);

        $response = $this->actingAs($operator)
            ->postJson(route('graduation.studio.quick-asset'), [
                'asset_type' => 'signature',
                'name' => $sigName,
                'asset_file' => $this->makePngUploadedFile('ttd_baru.png'),
            ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'asset' => [
                    'type' => 'signature',
                    'name' => $sigName,
                    'position' => 'TTD Dokumen',
                ],
            ]);

        $sigId = $response->json('asset.signatory_id');
        $this->createdSignatoryIds[] = $sigId;

        $sig = Signatory::findOrFail($sigId);
        $this->assertTrue(str_starts_with($sig->signature_path, 'private/signatures/'));
        $this->assertTrue(File::exists($sig->getAbsoluteSignaturePath()));
        $this->assertTrue($sig->canUserUseSignature($operator));

        // Preview endpoint works for graduation-only operator
        $previewResp = $this->actingAs($operator)
            ->get(route('graduation.studio.signature-preview', $sig));
        $previewResp->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_quick_asset_creates_stamp_and_returns_file_url(): void
    {
        $operator = $this->makeGraduationOperator();
        $stampName = 'Stempel Baru ' . Str::random(5);

        $response = $this->actingAs($operator)
            ->postJson(route('graduation.studio.quick-asset'), [
                'asset_type' => 'stamp',
                'name' => $stampName,
                'default_opacity' => 76,
                'asset_file' => $this->makePngUploadedFile('stempel_baru.png', 100, 100),
            ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'asset' => [
                    'type' => 'stamp',
                    'name' => $stampName,
                    'default_opacity' => 76,
                ],
            ]);

        $stampId = $response->json('asset.id');
        $this->createdStampIds[] = $stampId;

        $stamp = CertificateStamp::findOrFail($stampId);
        $this->assertSame($stamp->file_url, $response->json('asset.url'));
        $this->assertTrue(File::exists(public_path($stamp->file_path)));
    }

    public function test_stamp_page_accepts_bg_threshold_and_save_signed_works_with_or_without_signatory(): void
    {
        $operator = $this->makeGraduationOperator();
        [, , $submission] = $this->makeFixture();

        // Create a signature for stamping
        $uploadResp = $this->actingAs($operator)
            ->postJson(route('graduation.studio.quick-asset'), [
                'asset_type' => 'signature',
                'name' => 'TTD Stamp Uji',
                'asset_file' => $this->makePngUploadedFile('ttd_stamp.png'),
            ]);
        $uploadResp->assertOk();
        $sigId = $uploadResp->json('asset.signatory_id');
        $this->createdSignatoryIds[] = $sigId;

        $stampResp = $this->actingAs($operator)
            ->post(route('graduation.studio.stamp', $submission), [
                'page_image' => $this->makePngUploadedFile('page.png', 600, 800),
                'signatures' => json_encode([
                    [
                        'signatory_id' => $sigId,
                        'xPct' => 0.72,
                        'yPct' => 0.78,
                        'widthPct' => 0.22,
                        'rotation' => -5,
                        'opacity' => 95,
                        'removeBg' => true,
                        'bgThreshold' => 210,
                    ],
                ]),
            ]);

        $stampResp->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');

        // Save signed PDF (without Drive connected, queues sync cleanly)
        $saveResp = $this->actingAs($operator)
            ->postJson(route('graduation.studio.save', $submission), [
                'signed_file' => UploadedFile::fake()->createWithContent('signed.pdf', '%PDF-1.4 signed'),
                'signatory_id' => null,
                'auto_approve' => 1,
            ]);

        $saveResp->assertOk()
            ->assertJson(['success' => true]);

        $submission->refresh();
        $this->assertTrue($submission->is_signed);
        $this->assertSame(StudentSubmission::SOFTCOPY_APPROVED, $submission->softcopy_status);
        $this->assertNotNull($submission->local_temp_path);
    }

    public function test_user_without_graduation_access_cannot_upload_studio_quick_asset(): void
    {
        $user = new User([
            'name' => 'Operator Non Wisuda',
            'role' => 'operator',
            'is_active' => true,
            'can_access_graduation' => false,
        ]);
        $user->id = 402;

        $this->actingAs($user)
            ->postJson(route('graduation.studio.quick-asset'), [
                'asset_type' => 'signature',
                'name' => 'Blocked',
                'asset_file' => $this->makePngUploadedFile('blocked.png'),
            ])
            ->assertForbidden();
    }
}
