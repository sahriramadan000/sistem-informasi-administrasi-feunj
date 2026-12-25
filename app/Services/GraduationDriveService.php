<?php

namespace App\Services;

use App\Exceptions\GoogleDriveException;
use App\Models\GraduationPeriod;
use App\Models\Student;
use App\Models\StudentSubmission;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Layanan Google Drive khusus Modul Pemberkasan Wisuda & Pengambilan Ijazah.
 * Memanfaatkan koneksi OAuth GoogleDriveService SIADMIN dengan folder khusus terstruktur:
 * Root Wisuda / {Semester} / {Program Studi} / {NIM} - {Nama Mahasiswa}/
 */
class GraduationDriveService
{
    private const DRIVE_API_BASE = 'https://www.googleapis.com/drive/v3';
    private const DRIVE_UPLOAD_BASE = 'https://www.googleapis.com/upload/drive/v3';
    private const ROOT_SETTING_KEY = 'gdrive_graduation_root_folder_id';
    private const DEFAULT_ROOT_NAME = 'Pemberkasan Wisuda & Ijazah FEB UNJ';

    public function __construct(private readonly GoogleDriveService $driveService)
    {
    }

    public function isConnected(): bool
    {
        return $this->driveService->isConnected();
    }

    /**
     * Cek kesehatan koneksi Google Drive secara live (token OAuth + API ping).
     * Mengembalikan pesan bahasa Indonesia yang ramah dan mudah dipahami admin.
     *
     * @return array{ok: bool, reason: ?string, email: ?string, message: string}
     */
    public function checkConnection(): array
    {
        if (!$this->driveService->isConfigured()) {
            return [
                'ok' => false,
                'reason' => 'not_configured',
                'email' => null,
                'message' => 'Integrasi Google Drive SIADMIN belum dikonfigurasi. Berkas mahasiswa tetap aman tersimpan di server lokal. Hubungi Administrator untuk melengkapi pengaturan Google Drive.',
            ];
        }

        if (!$this->driveService->isConnected()) {
            return [
                'ok' => false,
                'reason' => 'not_connected',
                'email' => null,
                'message' => 'Koneksi Google Drive SIADMIN belum terhubung. Berkas mahasiswa tetap aman tersimpan di server lokal. Silakan hubungkan akun Google Drive melalui menu Pengaturan Sistem → Google Drive terlebih dahulu.',
            ];
        }

        try {
            $info = $this->driveService->getDriveInfo();
            $email = $info['user']['emailAddress']
                ?? $this->driveService->getConnectedEmail()
                ?? 'Google Drive SIADMIN';

            return [
                'ok' => true,
                'reason' => null,
                'email' => $email,
                'message' => "Koneksi Google Drive aman ({$email}).",
            ];
        } catch (GoogleDriveException $e) {
            Log::warning('GraduationDriveService.checkConnection GoogleDriveException', [
                'code' => $e->getErrorCode(),
                'detail' => $e->getTechnicalMessage(),
            ]);

            $isAuthIssue = in_array($e->getErrorCode(), [
                GoogleDriveException::TOKEN_EXPIRED,
                GoogleDriveException::NOT_CONNECTED,
            ], true);

            return [
                'ok' => false,
                'reason' => $isAuthIssue ? 'token_expired' : 'unreachable',
                'email' => $this->driveService->getConnectedEmail(),
                'message' => $isAuthIssue
                    ? 'Koneksi Google Drive SIADMIN sedang terputus atau sesi otorisasi telah berakhir. Berkas mahasiswa tetap tersimpan aman di server lokal. Silakan hubungkan ulang Google Drive melalui Pengaturan Sistem lalu coba lagi.'
                    : 'Layanan Google Drive sedang mengalami gangguan atau tidak dapat dijangkau saat ini. Berkas mahasiswa tetap tersimpan aman di server lokal. Silakan coba beberapa saat lagi.',
            ];
        } catch (\Throwable $e) {
            Log::warning('GraduationDriveService.checkConnection Throwable', [
                'error' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'reason' => 'unreachable',
                'email' => $this->driveService->getConnectedEmail(),
                'message' => 'Koneksi ke Google Drive sedang tidak stabil atau terputus sementara. Berkas mahasiswa tetap aman tersimpan di server lokal. Silakan coba kembali beberapa saat lagi.',
            ];
        }
    }

    /**
     * Unggah file baru ke Google Drive, perbarui record DB, lalu hapus permanen file lama.
     */
    public function syncSubmissionFromLocal(StudentSubmission $submission): array
    {
        if (!$this->isConnected()) {
            throw new \RuntimeException('Google Drive SIADMIN belum terhubung.');
        }

        if (!$submission->local_temp_path || !Storage::disk('local')->exists($submission->local_temp_path)) {
            throw new \RuntimeException('File lokal sementara tidak ditemukan untuk disinkronkan.');
        }

        $absolutePath = Storage::disk('local')->path($submission->local_temp_path);

        return $this->uploadAndReplace($submission, $absolutePath, true);
    }

    /**
     * Unggah file dari path absolut (dipakai oleh Queue Sync maupun Studio TTD Admin),
     * perbarui record, dan hapus permanen file lama di Google Drive.
     */
    public function uploadAndReplace(StudentSubmission $submission, string $absolutePath, bool $deleteLocalTempAfter = false): array
    {
        $submission->loadMissing(['student.graduationPeriod', 'student.studyProgram', 'document']);
        $student = $submission->student;
        $document = $submission->document;

        $token = $this->driveService->getAccessToken();
        $studentFolderId = $this->ensureStudentFolder($token, $student);

        $ext = strtolower(pathinfo($submission->original_filename ?: $absolutePath, PATHINFO_EXTENSION) ?: 'pdf');
        $orderPrefix = str_pad((string) ($document->sort_order ?? 0), 2, '0', STR_PAD_LEFT);
        $fileName = "{$orderPrefix}_" . Str::slug($document->code, '_') . "_{$student->nim}.{$ext}";
        $mimeType = $submission->mime_type ?: (@mime_content_type($absolutePath) ?: 'application/octet-stream');

        $oldFileId = $submission->gdrive_file_id;
        $uploaded = $this->uploadMultipartFile($token, $absolutePath, $studentFolderId, $fileName, $mimeType);

        if ($this->driveService->isAutoShareEnabled()) {
            $this->setAnyoneReaderPermission($token, $uploaded['id']);
        }

        $webViewLink = $uploaded['webViewLink']
            ?? "https://drive.google.com/file/d/{$uploaded['id']}/view?usp=sharing";

        $oldLocalPath = $submission->local_temp_path;
        $updatePayload = [
            'gdrive_file_id' => $uploaded['id'],
            'gdrive_web_view_link' => $webViewLink,
            'sync_status' => StudentSubmission::SYNC_SYNCED,
            'sync_attempts' => 0,
            'sync_error' => null,
            'local_temp_path' => $deleteLocalTempAfter ? null : $submission->local_temp_path,
        ];

        if ($deleteLocalTempAfter) {
            $affected = StudentSubmission::whereKey($submission->id)
                ->where('local_temp_path', $oldLocalPath)
                ->update($updatePayload);

            if ($affected === 0) {
                $this->driveService->permanentlyDeleteFile($uploaded['id'], $token);
                Log::info('Skipped stale GDrive sync update because student re-uploaded a newer file', [
                    'submission_id' => $submission->id,
                    'stale_local_path' => $oldLocalPath,
                    'stale_gdrive_file_id' => $uploaded['id'],
                ]);

                return [
                    'file_id' => null,
                    'web_view_link' => null,
                    'file_name' => $fileName,
                    'skipped_stale' => true,
                ];
            }

            $submission->refresh();
        } else {
            $submission->update($updatePayload);
        }

        // Hapus permanen file lama di Google Drive agar tidak menyampah di Trash
        if ($oldFileId && $oldFileId !== $uploaded['id']) {
            $deleted = $this->driveService->permanentlyDeleteFile($oldFileId, $token);
            if (!$deleted) {
                Log::warning('Gagal menghapus file GDrive lama saat re-upload/TTD', [
                    'submission_id' => $submission->id,
                    'old_file_id' => $oldFileId,
                ]);
            }
        }

        if ($deleteLocalTempAfter && $oldLocalPath && Storage::disk('local')->exists($oldLocalPath)) {
            Storage::disk('local')->delete($oldLocalPath);
        }

        return [
            'file_id' => $uploaded['id'],
            'web_view_link' => $webViewLink,
            'file_name' => $uploaded['name'] ?? $fileName,
        ];
    }

    /**
     * Pastikan hierarki folder: Root Wisuda -> Semester -> Prodi -> {NIM} - {Nama}
     * Menggunakan Cache::lock untuk mencegah folder kembar saat mahasiswa upload bersamaan.
     */
    private function ensureStudentFolder(string $token, Student $student): string
    {
        if (!empty($student->gdrive_folder_id)) {
            return $student->gdrive_folder_id;
        }

        $rootId = $this->ensureRootFolder($token);
        $periodId = $this->ensurePeriodFolder($token, $rootId, $student->graduationPeriod);

        $prodiName = $this->sanitizeFolderName($student->studyProgram?->full_label ?: ($student->degree_level ?: 'Umum'));
        $prodiLockKey = "gdrive_grad_prodi_{$periodId}_" . md5($prodiName);
        $prodiFolderId = Cache::lock($prodiLockKey, 15)->block(10, function () use ($token, $prodiName, $periodId) {
            return $this->findOrCreateFolder($token, $prodiName, $periodId);
        });

        $studentFolderName = $this->sanitizeFolderName("{$student->nim} - {$student->name}");
        $studentLockKey = "gdrive_grad_student_{$student->id}";

        return Cache::lock($studentLockKey, 15)->block(10, function () use ($token, $student, $studentFolderName, $prodiFolderId) {
            $student->refresh();
            if (!empty($student->gdrive_folder_id)) {
                return $student->gdrive_folder_id;
            }

            $folderId = $this->findOrCreateFolder($token, $studentFolderName, $prodiFolderId);
            $student->update(['gdrive_folder_id' => $folderId]);

            return $folderId;
        });
    }

    private function ensureRootFolder(string $token): string
    {
        $savedId = SystemSetting::getValue(self::ROOT_SETTING_KEY);
        if (!empty($savedId)) {
            return $savedId;
        }

        return Cache::lock('gdrive_grad_root', 15)->block(10, function () use ($token) {
            $saved = SystemSetting::getValue(self::ROOT_SETTING_KEY);
            if (!empty($saved)) {
                return $saved;
            }

            $folderId = $this->findOrCreateFolder($token, self::DEFAULT_ROOT_NAME, null);
            SystemSetting::setValue(self::ROOT_SETTING_KEY, $folderId);

            return $folderId;
        });
    }

    private function ensurePeriodFolder(string $token, string $rootId, ?GraduationPeriod $period): string
    {
        if (!$period) {
            return $this->findOrCreateFolder($token, 'Tanpa Periode', $rootId);
        }

        if (!empty($period->gdrive_folder_id)) {
            return $period->gdrive_folder_id;
        }

        return Cache::lock("gdrive_grad_period_{$period->id}", 15)->block(10, function () use ($token, $rootId, $period) {
            $period->refresh();
            if (!empty($period->gdrive_folder_id)) {
                return $period->gdrive_folder_id;
            }

            $folderName = $this->sanitizeFolderName($period->name);
            $folderId = $this->findOrCreateFolder($token, $folderName, $rootId);
            $period->update(['gdrive_folder_id' => $folderId]);

            return $folderId;
        });
    }

    private function findOrCreateFolder(string $token, string $name, ?string $parentId): string
    {
        $escapedName = str_replace("'", "\\'", $name);
        $q = "mimeType='application/vnd.google-apps.folder' and name='{$escapedName}' and trashed=false";
        $q .= $parentId ? " and '{$parentId}' in parents" : " and 'root' in parents";

        $search = Http::withToken($token)->timeout(15)->get(self::DRIVE_API_BASE . '/files', [
            'q' => $q,
            'fields' => 'files(id,name)',
            'pageSize' => 1,
        ]);

        if ($search->successful() && !empty($search->json('files.0.id'))) {
            return (string) $search->json('files.0.id');
        }

        $body = [
            'name' => $name,
            'mimeType' => 'application/vnd.google-apps.folder',
        ];
        if ($parentId) {
            $body['parents'] = [$parentId];
        }

        $create = Http::withToken($token)->timeout(15)->post(self::DRIVE_API_BASE . '/files?fields=id', $body);
        if (!$create->successful() || empty($create->json('id'))) {
            throw new \RuntimeException("Gagal membuat folder Google Drive '{$name}': " . $create->body());
        }

        return (string) $create->json('id');
    }

    private function uploadMultipartFile(
        string $token,
        string $absolutePath,
        string $folderId,
        string $fileName,
        string $mimeType
    ): array {
        $boundary = '-------' . Str::random(24);
        $metadata = json_encode([
            'name' => $fileName,
            'parents' => [$folderId],
        ]);

        $content = file_get_contents($absolutePath);
        $body = "--{$boundary}\r\n"
            . "Content-Type: application/json; charset=UTF-8\r\n\r\n"
            . "{$metadata}\r\n"
            . "--{$boundary}\r\n"
            . "Content-Type: {$mimeType}\r\n\r\n"
            . $content . "\r\n"
            . "--{$boundary}--";

        $response = Http::withToken($token)
            ->timeout(60)
            ->withBody($body, "multipart/related; boundary={$boundary}")
            ->post(self::DRIVE_UPLOAD_BASE . '/files?uploadType=multipart&fields=id,name,webViewLink');

        if (!$response->successful() || empty($response->json('id'))) {
            throw new \RuntimeException('Upload file ke Google Drive gagal: ' . $response->body());
        }

        return $response->json();
    }

    private function setAnyoneReaderPermission(string $token, string $fileId): void
    {
        try {
            Http::withToken($token)->timeout(10)->post(
                self::DRIVE_API_BASE . "/files/{$fileId}/permissions",
                ['role' => 'reader', 'type' => 'anyone']
            );
        } catch (\Throwable $e) {
            Log::warning('Gagal set permission reader file GDrive wisuda', ['file_id' => $fileId]);
        }
    }

    private function sanitizeFolderName(string $name): string
    {
        $clean = preg_replace('/[\/\\\\:*?"<>|]+/', '-', trim($name));

        return mb_substr($clean ?: 'Folder', 0, 100);
    }
}
