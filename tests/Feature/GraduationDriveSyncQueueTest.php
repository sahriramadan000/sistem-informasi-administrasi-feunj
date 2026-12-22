<?php

namespace Tests\Feature;

use App\Jobs\SyncStudentSubmissionToDrive;
use App\Models\GraduationPeriod;
use App\Models\RequirementDocument;
use App\Models\Student;
use App\Models\StudentSubmission;
use App\Models\StudyProgram;
use App\Models\User;
use App\Services\GraduationDriveService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Mockery;
use Tests\TestCase;

class GraduationDriveSyncQueueTest extends TestCase
{
    private array $createdSubmissionIds = [];
    private ?int $createdStudentId = null;

    protected function tearDown(): void
    {
        if (!empty($this->createdSubmissionIds)) {
            foreach ($this->createdSubmissionIds as $id) {
                Cache::forget(SyncStudentSubmissionToDrive::queueLockKey($id));
            }
            StudentSubmission::whereIn('id', $this->createdSubmissionIds)->delete();
        }
        if ($this->createdStudentId) {
            Student::where('id', $this->createdStudentId)->delete();
        }

        parent::tearDown();
    }

    private function createTestSubmission(string $syncStatus = StudentSubmission::SYNC_PENDING, int $attempts = 0, ?string $localPath = 'graduation_temp/test/sample.pdf'): StudentSubmission
    {
        $period = GraduationPeriod::firstOrFail();
        $prodi = StudyProgram::firstOrFail();

        if (!$this->createdStudentId) {
            $student = Student::create([
                'nim' => '99999' . random_int(10000, 99999),
                'name' => 'Mahasiswa Test Sync',
                'graduation_period_id' => $period->id,
                'study_program_id' => $prodi->id,
                'degree_level' => 'S1',
                'password' => bcrypt('Secret123!'),
                'is_active' => true,
            ]);
            $this->createdStudentId = $student->id;
        }

        $doc = RequirementDocument::first();
        $this->assertNotNull($doc, 'RequirementDocument seeder must exist in DB');

        // Ensure unique (student_id, requirement_document_id) per test submission
        $usedDocIds = StudentSubmission::where('student_id', $this->createdStudentId)
            ->pluck('requirement_document_id')
            ->all();
        $doc = RequirementDocument::whereNotIn('id', $usedDocIds)->firstOrFail();

        $submission = StudentSubmission::create([
            'student_id' => $this->createdStudentId,
            'requirement_document_id' => $doc->id,
            'local_temp_path' => $localPath,
            'original_filename' => 'berkas-test.pdf',
            'file_size' => 1024,
            'mime_type' => 'application/pdf',
            'sync_status' => $syncStatus,
            'sync_attempts' => $attempts,
            'softcopy_status' => StudentSubmission::SOFTCOPY_PENDING,
            'uploaded_at' => now(),
        ]);

        $this->createdSubmissionIds[] = $submission->id;
        Cache::forget(SyncStudentSubmissionToDrive::queueLockKey($submission->id));

        return $submission;
    }

    public function test_background_command_skips_queue_when_gdrive_is_disconnected(): void
    {
        Queue::fake();
        $pending = $this->createTestSubmission(StudentSubmission::SYNC_PENDING, 0);

        $mockDrive = Mockery::mock(GraduationDriveService::class);
        $mockDrive->shouldReceive('checkConnection')->once()->andReturn([
            'ok' => false,
            'reason' => 'not_connected',
            'email' => null,
            'message' => 'Koneksi Google Drive SIADMIN belum terhubung.',
        ]);
        $this->app->instance(GraduationDriveService::class, $mockDrive);

        $exitCode = Artisan::call('graduation:sync-drive');

        $this->assertSame(0, $exitCode);
        Queue::assertNothingPushed();

        $pending->refresh();
        $this->assertSame(0, $pending->sync_attempts);
        $this->assertSame(StudentSubmission::SYNC_PENDING, $pending->sync_status);
    }

    public function test_background_command_enqueues_only_pending_with_attempts_under_3(): void
    {
        Queue::fake();
        $eligible = $this->createTestSubmission(StudentSubmission::SYNC_PENDING, 1);
        $maxedOut = $this->createTestSubmission(StudentSubmission::SYNC_PENDING, 3);
        $failed = $this->createTestSubmission(StudentSubmission::SYNC_FAILED, 3);

        $mockDrive = Mockery::mock(GraduationDriveService::class);
        $mockDrive->shouldReceive('checkConnection')->once()->andReturn([
            'ok' => true,
            'reason' => null,
            'email' => 'siadmin@feb.unj.ac.id',
            'message' => 'Koneksi Google Drive aman (siadmin@feb.unj.ac.id).',
        ]);
        $this->app->instance(GraduationDriveService::class, $mockDrive);

        $exitCode = Artisan::call('graduation:sync-drive');

        $this->assertSame(0, $exitCode);
        Queue::assertPushed(SyncStudentSubmissionToDrive::class, fn ($job) => $job->submissionId === $eligible->id);
        Queue::assertNotPushed(SyncStudentSubmissionToDrive::class, fn ($job) => $job->submissionId === $maxedOut->id);
        Queue::assertNotPushed(SyncStudentSubmissionToDrive::class, fn ($job) => $job->submissionId === $failed->id);
    }

    public function test_manual_sync_pending_blocks_when_gdrive_unhealthy(): void
    {
        Queue::fake();
        $this->createTestSubmission(StudentSubmission::SYNC_PENDING, 0);

        $mockDrive = Mockery::mock(GraduationDriveService::class);
        $mockDrive->shouldReceive('checkConnection')->once()->andReturn([
            'ok' => false,
            'reason' => 'token_expired',
            'email' => 'siadmin@feb.unj.ac.id',
            'message' => 'Koneksi Google Drive SIADMIN sedang terputus atau sesi otorisasi telah berakhir.',
        ]);
        $this->app->instance(GraduationDriveService::class, $mockDrive);

        $admin = User::where('role', 'admin')->first() ?? new User([
            'name' => 'Admin Test',
            'role' => 'admin',
            'is_active' => true,
            'can_access_graduation' => true,
        ]);

        $response = $this->actingAs($admin)
            ->post(route('graduation.verifications.sync-pending'), ['stage' => 'wisuda']);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Koneksi Google Drive SIADMIN sedang terputus atau sesi otorisasi telah berakhir.');
        Queue::assertNothingPushed();
    }

    public function test_manual_sync_pending_resets_attempts_and_enqueues_when_gdrive_healthy(): void
    {
        Queue::fake();
        $pending = $this->createTestSubmission(StudentSubmission::SYNC_PENDING, 1);
        $failed = $this->createTestSubmission(StudentSubmission::SYNC_FAILED, 3);

        $mockDrive = Mockery::mock(GraduationDriveService::class);
        $mockDrive->shouldReceive('checkConnection')->once()->andReturn([
            'ok' => true,
            'reason' => null,
            'email' => 'siadmin@feb.unj.ac.id',
            'message' => 'Koneksi Google Drive aman (siadmin@feb.unj.ac.id).',
        ]);
        $this->app->instance(GraduationDriveService::class, $mockDrive);

        $admin = User::where('role', 'admin')->first() ?? new User([
            'name' => 'Admin Test',
            'role' => 'admin',
            'is_active' => true,
            'can_access_graduation' => true,
        ]);

        $response = $this->actingAs($admin)
            ->post(route('graduation.verifications.sync-pending'), ['stage' => 'ijazah']);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        Queue::assertPushed(SyncStudentSubmissionToDrive::class, fn ($job) => $job->submissionId === $pending->id);
        Queue::assertPushed(SyncStudentSubmissionToDrive::class, fn ($job) => $job->submissionId === $failed->id);

        $this->assertSame(0, $failed->fresh()->sync_attempts);
        $this->assertSame(StudentSubmission::SYNC_PENDING, $failed->fresh()->sync_status);
    }

    public function test_sync_job_marks_failed_after_3_attempts(): void
    {
        $sub = $this->createTestSubmission(StudentSubmission::SYNC_PENDING, 2);

        $mockDrive = Mockery::mock(GraduationDriveService::class);
        $mockDrive->shouldReceive('isConnected')->once()->andReturn(true);
        $mockDrive->shouldReceive('syncSubmissionFromLocal')
            ->once()
            ->andThrow(new \RuntimeException('Temporary Drive 503'));

        $job = new SyncStudentSubmissionToDrive($sub->id);

        try {
            $job->handle($mockDrive);
            $this->fail('Expected exception to be rethrown');
        } catch (\RuntimeException $e) {
            $this->assertSame('Temporary Drive 503', $e->getMessage());
        }

        $sub->refresh();
        $this->assertSame(3, $sub->sync_attempts);
        $this->assertSame(StudentSubmission::SYNC_FAILED, $sub->sync_status);
    }
}
