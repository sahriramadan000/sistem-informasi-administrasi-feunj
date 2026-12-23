<?php

namespace Tests\Feature;

use App\Models\GraduationPeriod;
use App\Models\RequirementDocument;
use App\Models\Student;
use App\Models\StudentSubmission;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GraduationDocumentUnverifyTest extends TestCase
{
    use DatabaseTransactions;

    private function adminUser(): User
    {
        return User::where('role', 'admin')->where('is_active', true)->firstOrFail();
    }

    private function makeStudent(array $overrides = []): Student
    {
        $period = GraduationPeriod::firstOrFail();
        $program = StudyProgram::firstOrFail();
        $nim = '1799' . str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        return Student::create(array_merge([
            'nim' => $nim,
            'name' => 'Mahasiswa Unverify Test',
            'study_program_id' => $program->id,
            'degree_level' => $program->degree_label ?? 'S1',
            'entry_type' => 'reguler',
            'graduation_period_id' => $period->id,
            'graduation_date' => '2026-08-20',
            'password' => Hash::make($nim),
            'must_change_password' => false,
            'is_active' => true,
            'wisuda_enabled' => true,
            'ijazah_enabled' => true,
            'wisuda_status' => Student::WISUDA_SUBMITTED,
            'ijazah_status' => Student::IJAZAH_SUBMITTED,
        ], $overrides));
    }

    private function makeDoc(string $stage, string $submissionType): RequirementDocument
    {
        return RequirementDocument::create([
            'code' => 'TEST_UNVERIFY_' . strtoupper($stage) . '_' . random_int(1000, 9999),
            'name' => 'Dokumen Test Unverify ' . $stage,
            'stage' => $stage,
            'submission_type' => $submissionType,
            'is_mandatory' => true,
            'is_active' => true,
            'sort_order' => 99,
            'wisuda_sort_order' => 99,
            'ijazah_sort_order' => 99,
        ]);
    }

    public function test_admin_can_unverify_approved_softcopy_before_finalization_and_reject_again(): void
    {
        $admin = $this->adminUser();
        $student = $this->makeStudent();
        $doc = $this->makeDoc(RequirementDocument::STAGE_WISUDA, RequirementDocument::TYPE_UPLOAD_ONLY);

        $submission = StudentSubmission::create([
            'student_id' => $student->id,
            'requirement_document_id' => $doc->id,
            'local_temp_path' => 'graduation_temp/test_file.pdf',
            'original_filename' => 'test_file.pdf',
            'mime_type' => 'application/pdf',
            'sync_status' => StudentSubmission::SYNC_PENDING,
            'softcopy_status' => StudentSubmission::SOFTCOPY_APPROVED,
            'softcopy_verified_by' => $admin->id,
            'softcopy_verified_at' => now(),
        ]);

        // Un-verify softcopy while stage is unlocked
        $this->actingAs($admin)
            ->post(route('graduation.submissions.unverify-softcopy', $submission))
            ->assertRedirect()
            ->assertSessionHas('success');

        $submission->refresh();
        $this->assertSame(StudentSubmission::SOFTCOPY_PENDING, $submission->softcopy_status);
        $this->assertNull($submission->softcopy_verified_by);
        $this->assertNull($submission->softcopy_verified_at);

        // Now admin can reject (mark revision_needed) on the reopened document
        $this->actingAs($admin)
            ->post(route('graduation.submissions.verify-softcopy', $submission), [
                'decision' => 'revision_needed',
                'note' => 'Scan buram, mohon unggah ulang yang jelas.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $submission->refresh();
        $student->refresh();
        $this->assertSame(StudentSubmission::SOFTCOPY_REVISION, $submission->softcopy_status);
        $this->assertSame('Scan buram, mohon unggah ulang yang jelas.', $submission->softcopy_note);
        $this->assertSame(Student::WISUDA_REVISION, $student->wisuda_status);
    }

    public function test_admin_can_unverify_approved_hardcopy_before_finalization_and_reverify(): void
    {
        $admin = $this->adminUser();
        $student = $this->makeStudent();
        $doc = $this->makeDoc(RequirementDocument::STAGE_WISUDA, RequirementDocument::TYPE_HARDCOPY_ONLY);

        $submission = StudentSubmission::create([
            'student_id' => $student->id,
            'requirement_document_id' => $doc->id,
            'hardcopy_status' => StudentSubmission::HARDCOPY_APPROVED,
            'hardcopy_verified_by' => $admin->id,
            'hardcopy_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->post(route('graduation.submissions.unverify-hardcopy', ['student' => $student, 'document' => $doc]))
            ->assertRedirect()
            ->assertSessionHas('success');

        $submission->refresh();
        $this->assertSame(StudentSubmission::HARDCOPY_NOT_SUBMITTED, $submission->hardcopy_status);
        $this->assertNull($submission->hardcopy_verified_by);
        $this->assertNull($submission->hardcopy_verified_at);

        // Re-evaluate hardcopy as revision_needed
        $this->actingAs($admin)
            ->post(route('graduation.submissions.verify-hardcopy', ['student' => $student, 'document' => $doc]), [
                'decision' => 'revision_needed',
                'note' => 'Kurang stempel basah.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $submission->refresh();
        $this->assertSame(StudentSubmission::HARDCOPY_REVISION, $submission->hardcopy_status);
        $this->assertSame('Kurang stempel basah.', $submission->hardcopy_note);
    }

    public function test_cannot_unverify_softcopy_or_hardcopy_after_stage_is_finalized(): void
    {
        $admin = $this->adminUser();
        $student = $this->makeStudent([
            'wisuda_status' => Student::WISUDA_COMPLETED,
            'wisuda_finalized_at' => now(),
            'wisuda_finalized_by' => $admin->id,
        ]);
        $doc = $this->makeDoc(RequirementDocument::STAGE_WISUDA, RequirementDocument::TYPE_UPLOAD_AND_HARDCOPY);

        $submission = StudentSubmission::create([
            'student_id' => $student->id,
            'requirement_document_id' => $doc->id,
            'local_temp_path' => 'graduation_temp/final_file.pdf',
            'original_filename' => 'final_file.pdf',
            'softcopy_status' => StudentSubmission::SOFTCOPY_APPROVED,
            'softcopy_verified_by' => $admin->id,
            'softcopy_verified_at' => now(),
            'hardcopy_status' => StudentSubmission::HARDCOPY_APPROVED,
            'hardcopy_verified_by' => $admin->id,
            'hardcopy_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->post(route('graduation.submissions.unverify-softcopy', $submission))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->post(route('graduation.submissions.unverify-hardcopy', ['student' => $student, 'document' => $doc]))
            ->assertRedirect()
            ->assertSessionHas('error');

        $submission->refresh();
        $this->assertSame(StudentSubmission::SOFTCOPY_APPROVED, $submission->softcopy_status);
        $this->assertSame(StudentSubmission::HARDCOPY_APPROVED, $submission->hardcopy_status);
    }

    public function test_both_stage_document_cannot_be_unverified_once_wisuda_is_finalized(): void
    {
        $admin = $this->adminUser();
        $student = $this->makeStudent([
            'wisuda_status' => Student::WISUDA_COMPLETED,
            'wisuda_finalized_at' => now(),
            'wisuda_finalized_by' => $admin->id,
            'ijazah_status' => Student::IJAZAH_SUBMITTED,
        ]);
        $doc = $this->makeDoc(RequirementDocument::STAGE_BOTH, RequirementDocument::TYPE_UPLOAD_ONLY);

        $submission = StudentSubmission::create([
            'student_id' => $student->id,
            'requirement_document_id' => $doc->id,
            'local_temp_path' => 'graduation_temp/shared_file.pdf',
            'original_filename' => 'shared_file.pdf',
            'softcopy_status' => StudentSubmission::SOFTCOPY_APPROVED,
            'softcopy_verified_by' => $admin->id,
            'softcopy_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->post(route('graduation.submissions.unverify-softcopy', $submission))
            ->assertRedirect()
            ->assertSessionHas('error');

        $submission->refresh();
        $this->assertSame(StudentSubmission::SOFTCOPY_APPROVED, $submission->softcopy_status);
    }

    public function test_verification_detail_shows_unverify_controls_when_unlocked_and_hides_when_locked(): void
    {
        $admin = $this->adminUser();
        $student = $this->makeStudent();
        $doc = $this->makeDoc(RequirementDocument::STAGE_WISUDA, RequirementDocument::TYPE_UPLOAD_AND_HARDCOPY);

        StudentSubmission::create([
            'student_id' => $student->id,
            'requirement_document_id' => $doc->id,
            'local_temp_path' => 'graduation_temp/ui_file.pdf',
            'original_filename' => 'ui_file.pdf',
            'softcopy_status' => StudentSubmission::SOFTCOPY_APPROVED,
            'softcopy_verified_by' => $admin->id,
            'softcopy_verified_at' => now(),
            'hardcopy_status' => StudentSubmission::HARDCOPY_APPROVED,
            'hardcopy_verified_by' => $admin->id,
            'hardcopy_verified_at' => now(),
        ]);

        // Unlocked: unverify controls visible
        $this->actingAs($admin)
            ->get(route('graduation.verifications.show', ['student' => $student, 'stage' => 'wisuda']))
            ->assertOk()
            ->assertSee('Buka Ulang')
            ->assertSee('Buka Verifikasi (Nilai Ulang)')
            ->assertSee('"can_unverify":true', false);

        // Lock wisuda stage: unverify controls hidden
        $student->update([
            'wisuda_status' => Student::WISUDA_COMPLETED,
            'wisuda_finalized_at' => now(),
            'wisuda_finalized_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('graduation.verifications.show', ['student' => $student, 'stage' => 'wisuda']))
            ->assertOk()
            ->assertDontSee("onclick='openHardcopyUnverifyModal(", false)
            ->assertSee('Disetujui Final')
            ->assertSee('"can_unverify":false', false);
    }
}
