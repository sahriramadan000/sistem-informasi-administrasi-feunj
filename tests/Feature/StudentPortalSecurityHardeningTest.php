<?php

namespace Tests\Feature;

use App\Models\GraduationPeriod;
use App\Models\RequirementDocument;
use App\Models\Student;
use App\Models\StudentSubmission;
use App\Models\StudyProgram;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class StudentPortalSecurityHardeningTest extends TestCase
{
    private array $createdStudentIds = [];
    private array $createdDocumentIds = [];
    private array $createdFiles = [];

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

        foreach ($this->createdFiles as $path) {
            Storage::disk('local')->delete($path);
        }

        parent::tearDown();
    }

    private function makeStudent(array $overrides = []): Student
    {
        $period = GraduationPeriod::firstOrFail();
        $prodi = StudyProgram::firstOrFail();

        $student = Student::create(array_merge([
            'nim' => '99999' . random_int(10000, 99999),
            'name' => 'Mahasiswa Security Test',
            'phone' => '081234567890',
            'gender' => 'L',
            'entry_type' => 'rpl',
            'graduation_period_id' => $period->id,
            'study_program_id' => $prodi->id,
            'degree_level' => $prodi->degree_label,
            'graduation_date' => '2026-08-20',
            'password' => Hash::make('SecretPass123!'),
            'must_change_password' => false,
            'is_active' => true,
            'wisuda_enabled' => true,
            'ijazah_enabled' => false,
        ], $overrides));

        $this->createdStudentIds[] = $student->id;

        return $student;
    }

    private function makeDocument(array $overrides = []): RequirementDocument
    {
        $doc = RequirementDocument::create(array_merge([
            'code' => 'SEC_' . strtoupper(Str::random(6)),
            'name' => 'Dokumen Uji Keamanan',
            'stage' => RequirementDocument::STAGE_WISUDA,
            'submission_type' => 'upload_only',
            'condition_type' => 'mandatory',
            'allowed_mimes' => 'pdf',
            'max_size_mb' => 2,
            'is_active' => true,
            'sort_order' => 999,
        ], $overrides));

        $this->createdDocumentIds[] = $doc->id;

        return $doc;
    }

    public function test_inactive_account_does_not_leak_status_on_wrong_password(): void
    {
        $student = $this->makeStudent(['is_active' => false]);
        RateLimiter::clear(strtolower($student->nim) . '|127.0.0.1');
        RateLimiter::clear('student-login-ip:127.0.0.1');

        $wrong = $this->post(route('student.login.submit'), [
            'nim' => $student->nim,
            'password' => 'wrong-password',
        ]);

        $wrong->assertSessionHasErrors([
            'nim' => 'NIM atau password tidak sesuai.',
        ]);
        $this->assertGuest('student');

        $right = $this->post(route('student.login.submit'), [
            'nim' => $student->nim,
            'password' => 'SecretPass123!',
        ]);

        $right->assertSessionHasErrors([
            'nim' => 'Akun Anda sudah tidak aktif (proses pengambilan ijazah telah selesai atau akun dinonaktifkan).',
        ]);
        $this->assertGuest('student');
    }

    public function test_global_ip_rate_limit_blocks_password_spraying_across_nims(): void
    {
        RateLimiter::clear('student-login-ip:127.0.0.1');

        for ($i = 0; $i < 25; $i++) {
            $nim = '77770' . str_pad((string) $i, 5, '0', STR_PAD_LEFT);
            RateLimiter::clear($nim . '|127.0.0.1');
            $this->post(route('student.login.submit'), [
                'nim' => $nim,
                'password' => 'guess-pass',
            ]);
        }

        $blocked = $this->post(route('student.login.submit'), [
            'nim' => '7777099999',
            'password' => 'guess-pass',
        ]);

        $blocked->assertStatus(429);
    }

    public function test_update_profile_ignores_entry_type_change_when_student_has_submission(): void
    {
        $student = $this->makeStudent(['entry_type' => 'rpl']);
        $doc = $this->makeDocument();

        StudentSubmission::create([
            'student_id' => $student->id,
            'requirement_document_id' => $doc->id,
            'original_filename' => 'file.pdf',
            'softcopy_status' => StudentSubmission::SOFTCOPY_PENDING,
            'sync_status' => StudentSubmission::SYNC_NONE,
        ]);

        $response = $this->actingAs($student, 'student')
            ->put(route('student.profile.update'), [
                'phone' => '081299998888',
                'gender' => 'L',
                'entry_type' => 'reguler',
                'email' => 'uji@example.com',
            ]);

        $response->assertSessionHas('success');
        $student->refresh();

        $this->assertSame('rpl', $student->entry_type);
        $this->assertSame('081299998888', $student->phone);
    }

    public function test_template_preview_and_download_enforce_stage_authorization(): void
    {
        $student = $this->makeStudent([
            'wisuda_enabled' => true,
            'ijazah_enabled' => false,
        ]);

        $tplPath = 'templates/test_' . Str::uuid()->toString() . '.pdf';
        Storage::disk('local')->put($tplPath, '%PDF-1.4 test content');
        $this->createdFiles[] = $tplPath;

        $ijazahDoc = $this->makeDocument([
            'stage' => RequirementDocument::STAGE_IJAZAH,
            'template_path' => $tplPath,
            'template_original_name' => 'ijazah-secret.pdf',
        ]);

        $this->actingAs($student, 'student')
            ->get(route('student.documents.template.preview', $ijazahDoc))
            ->assertStatus(403);

        $this->actingAs($student, 'student')
            ->get(route('student.documents.template', $ijazahDoc))
            ->assertStatus(403);
    }

    public function test_upload_rejects_javascript_scheme_in_url_metadata(): void
    {
        $student = $this->makeStudent();
        $doc = $this->makeDocument([
            'metadata_fields' => [
                [
                    'key' => 'repo_url',
                    'label' => 'Link Repository',
                    'type' => 'url',
                    'required' => true,
                ],
            ],
        ]);

        $file = UploadedFile::fake()->create('doc.pdf', 50, 'application/pdf');

        $response = $this->actingAs($student, 'student')
            ->post(route('student.documents.upload', $doc), [
                'file' => $file,
                'meta' => [
                    'repo_url' => 'javascript:alert(1)',
                ],
            ]);

        $response->assertSessionHasErrors('meta.repo_url');
    }

    public function test_reupload_uses_unique_uuid_filename_and_preserves_latest_file(): void
    {
        $student = $this->makeStudent();
        $doc = $this->makeDocument();

        $file1 = UploadedFile::fake()->create('first.pdf', 40, 'application/pdf');
        $file2 = UploadedFile::fake()->create('second.pdf', 60, 'application/pdf');

        $this->actingAs($student, 'student')
            ->post(route('student.documents.upload', $doc), ['file' => $file1])
            ->assertSessionHas('success');

        $sub = StudentSubmission::where('student_id', $student->id)
            ->where('requirement_document_id', $doc->id)
            ->firstOrFail();
        $firstPath = $sub->local_temp_path;
        $this->assertTrue(Storage::disk('local')->exists($firstPath));

        $this->actingAs($student, 'student')
            ->post(route('student.documents.upload', $doc), ['file' => $file2])
            ->assertSessionHas('success');

        $sub->refresh();
        $secondPath = $sub->local_temp_path;

        $this->assertNotSame($firstPath, $secondPath);
        $this->assertFalse(Storage::disk('local')->exists($firstPath));
        $this->assertTrue(Storage::disk('local')->exists($secondPath));
        $this->assertSame('second.pdf', $sub->original_filename);
    }
}
