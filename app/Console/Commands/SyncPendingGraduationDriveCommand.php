<?php

namespace App\Console\Commands;

use App\Jobs\SyncStudentSubmissionToDrive;
use App\Models\StudentSubmission;
use App\Services\GraduationDriveService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Scanner latar belakang per 1 menit untuk memeriksa berkas lokal mahasiswa
 * yang belum tersinkron ke Google Drive (pending & sync_attempts < 3) lalu
 * memasukkannya ke antrean queue jika koneksi Google Drive aman.
 */
class SyncPendingGraduationDriveCommand extends Command
{
    protected $signature = 'graduation:sync-drive {--limit=50 : Maksimal berkas yang dimasukkan ke queue per siklus}';

    protected $description = 'Periksa berkas lokal pemberkasan wisuda/ijazah yang belum tersinkron dan masukkan ke queue Google Drive (maks 3x retry)';

    public function handle(GraduationDriveService $driveService): int
    {
        $limit = max(1, (int) $this->option('limit'));

        $pendingSubmissions = StudentSubmission::query()
            ->whereNotNull('local_temp_path')
            ->where('local_temp_path', '!=', '')
            ->where('sync_status', StudentSubmission::SYNC_PENDING)
            ->where('sync_attempts', '<', StudentSubmission::MAX_SYNC_ATTEMPTS)
            ->orderBy('updated_at')
            ->limit($limit)
            ->get();

        if ($pendingSubmissions->isEmpty()) {
            $this->info('Tidak ada berkas lokal yang menunggu sinkronisasi Google Drive.');
            return self::SUCCESS;
        }

        $health = $driveService->checkConnection();
        if (!$health['ok']) {
            Log::warning('graduation:sync-drive dilewati karena koneksi Google Drive tidak aman', [
                'reason' => $health['reason'],
                'pending_count' => $pendingSubmissions->count(),
            ]);

            StudentSubmission::whereIn('id', $pendingSubmissions->pluck('id'))
                ->update(['sync_error' => $health['message']]);

            $this->warn("Sinkronisasi dilewati: {$health['message']}");
            return self::SUCCESS;
        }

        $queued = 0;
        foreach ($pendingSubmissions as $submission) {
            $lockKey = SyncStudentSubmissionToDrive::queueLockKey($submission->id);
            if (!Cache::add($lockKey, true, now()->addMinutes(5))) {
                continue;
            }

            SyncStudentSubmissionToDrive::dispatch($submission->id);
            $queued++;
        }

        $this->info("Berhasil memasukkan {$queued} berkas ke antrean sinkronisasi Google Drive.");

        return self::SUCCESS;
    }
}
