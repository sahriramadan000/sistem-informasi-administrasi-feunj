<?php

namespace App\Jobs;

use App\Models\StudentSubmission;
use App\Services\GraduationDriveService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Job antrean untuk mengunggah berkas mahasiswa dari temp lokal ke Google Drive
 * dan menghapus permanen file lama di Google Drive (maksimal 3x percobaan).
 */
class SyncStudentSubmissionToDrive implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = StudentSubmission::MAX_SYNC_ATTEMPTS;
    public array $backoff = [10, 30, 60];

    public function __construct(public readonly int $submissionId)
    {
    }

    public static function queueLockKey(int $submissionId): string
    {
        return "graduation_drive_sync_queued:{$submissionId}";
    }

    public function handle(GraduationDriveService $driveService): void
    {
        $submission = StudentSubmission::find($this->submissionId);
        if (!$submission || !$submission->local_temp_path) {
            Cache::forget(self::queueLockKey($this->submissionId));
            return;
        }

        if ((int) $submission->sync_attempts >= StudentSubmission::MAX_SYNC_ATTEMPTS) {
            $submission->update(['sync_status' => StudentSubmission::SYNC_FAILED]);
            Cache::forget(self::queueLockKey($this->submissionId));
            return;
        }

        if (!$driveService->isConnected()) {
            // Biarkan file tetap aman di temp lokal tanpa menghabiskan kuota retry
            $submission->update([
                'sync_status' => StudentSubmission::SYNC_PENDING,
                'sync_error' => 'Menunggu koneksi Google Drive SIADMIN.',
            ]);
            Cache::forget(self::queueLockKey($this->submissionId));

            return;
        }

        try {
            $driveService->syncSubmissionFromLocal($submission);
            Cache::forget(self::queueLockKey($this->submissionId));
        } catch (\Throwable $e) {
            $attempts = (int) $submission->sync_attempts + 1;
            $exhausted = $attempts >= StudentSubmission::MAX_SYNC_ATTEMPTS;

            Log::error('SyncStudentSubmissionToDrive failed', [
                'submission_id' => $this->submissionId,
                'attempt' => $attempts,
                'max_attempts' => StudentSubmission::MAX_SYNC_ATTEMPTS,
                'error' => $e->getMessage(),
            ]);

            $submission->update([
                'sync_attempts' => $attempts,
                'sync_status' => $exhausted
                    ? StudentSubmission::SYNC_FAILED
                    : StudentSubmission::SYNC_PENDING,
                'sync_error' => mb_substr($e->getMessage(), 0, 500),
            ]);

            if ($exhausted) {
                Cache::forget(self::queueLockKey($this->submissionId));
            }

            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        Cache::forget(self::queueLockKey($this->submissionId));

        $submission = StudentSubmission::find($this->submissionId);
        if ($submission && $submission->sync_status !== StudentSubmission::SYNC_SYNCED) {
            $submission->update([
                'sync_attempts' => max((int) $submission->sync_attempts, StudentSubmission::MAX_SYNC_ATTEMPTS),
                'sync_status' => StudentSubmission::SYNC_FAILED,
                'sync_error' => mb_substr($exception->getMessage(), 0, 500),
            ]);
        }
    }
}
