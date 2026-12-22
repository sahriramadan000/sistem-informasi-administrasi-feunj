<?php

namespace Tests\Feature;

use App\Exports\GraduationAccreditationExport;
use App\Jobs\SyncStudentSubmissionToDrive;
use App\Models\Student;
use App\Models\StudentSubmission;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Tests\TestCase;

class GraduationPhase3Test extends TestCase
{
    public function test_accreditation_export_maps_journal_metadata_correctly(): void
    {
        $student = new Student([
            'nim' => '1705621001',
            'name' => 'Budi Santoso',
            'degree_level' => 'S1',
            'phone' => '081234567890',
            'wisuda_status' => Student::WISUDA_COMPLETED,
            'ijazah_status' => Student::IJAZAH_VERIFIED_DONE,
            'ijazah_receipt_code' => 'TTI-2026-000001',
        ]);

        $submission = new StudentSubmission([
            'metadata' => [
                'nama_jurnal' => 'Jurnal Ilmiah Wahana Akuntansi',
                'link_jurnal' => 'https://journal.unj.ac.id/wahana/article/view/123',
            ],
        ]);
        $student->setRelation('submissions', collect([$submission]));
        $student->setRelation('studyProgram', null);
        $student->setRelation('graduationPeriod', null);

        $export = new GraduationAccreditationExport(collect([$student]));
        $mapped = $export->map($student);

        $this->assertCount(13, $export->headings());
        $this->assertSame('1705621001', $mapped[0]);
        $this->assertSame('TTI-2026-000001', $mapped[9]);
        $this->assertSame('Jurnal Ilmiah Wahana Akuntansi', $mapped[11]);
        $this->assertSame('https://journal.unj.ac.id/wahana/article/view/123', $mapped[12]);
    }

    public function test_student_cannot_access_ijazah_receipt_before_finalization(): void
    {
        $student = new Student([
            'nim' => '1705621099',
            'name' => 'Siti Test',
            'phone' => '081234567890',
            'gender' => 'P',
            'entry_type' => 'reguler',
            'must_change_password' => false,
            'is_active' => true,
            'ijazah_status' => Student::IJAZAH_SUBMITTED,
            'ijazah_receipt_code' => null,
        ]);
        $student->id = 599;

        $this->actingAs($student, 'student')
            ->get(route('student.ijazah.receipt'))
            ->assertRedirect(route('student.ijazah'))
            ->assertSessionHas('error');
    }

    public function test_user_without_graduation_access_cannot_access_verifications_or_export(): void
    {
        $user = new User([
            'name' => 'Operator Biasa',
            'role' => 'operator',
            'is_active' => true,
            'can_access_graduation' => false,
        ]);
        $user->id = 301;

        $this->actingAs($user)
            ->get(route('graduation.verifications.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('graduation.verifications.export'))
            ->assertForbidden();
    }

    public function test_sync_drive_job_implements_should_queue_with_retries(): void
    {
        $job = new SyncStudentSubmissionToDrive(42);

        $this->assertInstanceOf(ShouldQueue::class, $job);
        $this->assertSame(42, $job->submissionId);
        $this->assertSame(3, $job->tries);
        $this->assertSame([10, 30, 60], $job->backoff);
    }
}
