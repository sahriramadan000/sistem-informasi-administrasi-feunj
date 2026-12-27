<?php

namespace App\Http\Controllers\Graduation;

use App\Http\Controllers\Controller;
use App\Jobs\SyncStudentSubmissionToDrive;
use App\Models\CertificateStamp;
use App\Models\Signatory;
use App\Models\StudentSubmission;
use App\Services\AuditLogService;
use App\Services\ErrorTrackingService;
use App\Services\GoogleDriveService;
use App\Services\GraduationDriveService;
use App\Services\SecureSignatureService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Studio TTD Digital khusus dokumen unggahan mahasiswa (Pemberkasan Wisuda & Ijazah).
 * Memanfaatkan SecureSignatureService (Zero-Exposure) lalu menimpa & menghapus file lama di Google Drive.
 */
class GraduationSigningStudioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->canAccessGraduation()) {
                abort(403, 'Anda tidak memiliki akses ke Modul Pemberkasan Wisuda & Pengambilan Ijazah.');
            }

            return $next($request);
        });
    }

    /**
     * Tampilkan kanvas Studio TTD untuk 1 dokumen unggahan mahasiswa.
     */
    public function show(StudentSubmission $submission)
    {
        $submission->load(['student.studyProgram', 'student.graduationPeriod', 'document.defaultSignatory.allowedSignatureUsers']);

        if (!$submission->local_temp_path && !$submission->gdrive_file_id) {
            return back()->with('error', 'Berkas dokumen mahasiswa belum tersedia untuk ditandatangani.');
        }

        $defaultSignatory = $submission->document?->defaultSignatory;
        $defaultSignatoryId = $defaultSignatory?->id;

        $signatories = Signatory::active()
            ->with('allowedSignatureUsers')
            ->orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END', [$defaultSignatoryId ?? 0])
            ->orderBy('name')
            ->get();

        $stamps = CertificateStamp::active()->orderBy('name')->get();

        return view('graduation.studio.sign', compact(
            'submission',
            'signatories',
            'stamps',
            'defaultSignatory',
            'defaultSignatoryId'
        ));
    }

    /**
     * Upload cepat aset TTD (nama + file saja) atau Stempel langsung dari Studio TTD Dokumen.
     */
    public function uploadQuickAsset(Request $request)
    {
        $validated = $request->validate([
            'asset_type' => 'required|in:signature,stamp',
            'name' => 'required|string|max:150',
            'signatory_id' => 'nullable|exists:signatories,id',
            'default_opacity' => 'nullable|integer|min:10|max:100',
            'asset_file' => 'required|image|mimes:png,webp,jpg,jpeg|max:15360',
        ], [
            'name.required' => 'Nama pemilik TTD atau nama stempel wajib diisi.',
            'asset_file.required' => 'Pilih gambar berkas terlebih dahulu.',
            'asset_file.mimes' => 'Format file harus PNG, WEBP, JPG, atau JPEG.',
            'asset_file.max' => 'Ukuran gambar maksimal 15 MB.',
        ]);

        $type = $validated['asset_type'];
        $cleanName = trim($validated['name']);
        $signatory = null;

        if ($type === 'signature' && !empty($validated['signatory_id'])) {
            $signatory = Signatory::with('allowedSignatureUsers')->findOrFail($validated['signatory_id']);
            if (!$signatory->canUserUseSignature(auth()->user())) {
                abort(403, 'Anda tidak memiliki izin mengubah spesimen TTD pejabat ini.');
            }
        }

        try {
            $file = $request->file('asset_file');
            $guessedExt = strtolower((string) ($file->guessExtension() ?: $file->extension() ?: 'png'));
            $ext = in_array($guessedExt, ['png', 'webp', 'jpg', 'jpeg'], true) ? $guessedExt : 'png';

            if ($type === 'signature') {
                $slug = Str::slug($signatory?->code ?: $cleanName) ?: 'ttd';
                $dir = storage_path('app/private/signatures');
                if (!File::isDirectory($dir)) {
                    File::makeDirectory($dir, 0755, true);
                }

                $filename = "ttd_{$slug}_" . Str::uuid()->toString() . ".{$ext}";
                $file->move($dir, $filename);
                $relativePath = "private/signatures/{$filename}";

                if ($signatory) {
                    $oldPath = $signatory->getAbsoluteSignaturePath();
                    $signatory->update(['signature_path' => $relativePath]);
                    if ($oldPath && File::exists($oldPath)) {
                        File::delete($oldPath);
                    }

                    AuditLogService::log('update', 'Signatory', $signatory->id, [
                        'action' => 'graduation_studio_signature_uploaded',
                        'signature_path' => $relativePath,
                    ]);
                } else {
                    $code = 'TTD-' . strtoupper(Str::limit(Str::slug($cleanName) ?: 'SIG', 12, '')) . '-' . strtoupper(Str::random(4));
                    $signatory = Signatory::create([
                        'code' => $code,
                        'name' => $cleanName,
                        'position' => 'TTD Dokumen',
                        'nip' => null,
                        'signature_path' => $relativePath,
                        'restrict_signature_access' => false,
                        'is_active' => true,
                    ]);

                    AuditLogService::log('create', 'Signatory', $signatory->id, [
                        'action' => 'graduation_studio_signature_created',
                        'name' => $signatory->name,
                        'signature_path' => $relativePath,
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => "TTD \"{$signatory->name}\" berhasil disimpan aman di server & siap ditempel.",
                    'asset' => [
                        'type' => 'signature',
                        'signatory_id' => $signatory->id,
                        'name' => $signatory->name,
                        'position' => $signatory->position,
                        'url' => route('graduation.studio.signature-preview', $signatory) . '?v=' . time(),
                        'default_opacity' => 100,
                    ],
                ]);
            }

            // Upload Stamp (konsisten dengan Studio Sertifikat)
            $dir = public_path('uploads/certificates/stamps');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }

            $slug = Str::slug($cleanName) ?: 'stempel';
            $filename = "stamp_{$slug}_" . time() . '_' . Str::random(6) . ".{$ext}";
            $file->move($dir, $filename);
            $relativePath = "uploads/certificates/stamps/{$filename}";

            $stamp = CertificateStamp::create([
                'name' => $cleanName,
                'code' => strtoupper(Str::limit($slug, 15, '')),
                'file_path' => $relativePath,
                'default_opacity' => (int) ($validated['default_opacity'] ?? 88),
                'is_active' => true,
            ]);

            AuditLogService::log('create', 'CertificateStamp', $stamp->id, [
                'action' => 'graduation_studio_stamp_uploaded',
                'name' => $stamp->name,
                'file_path' => $relativePath,
            ]);

            return response()->json([
                'success' => true,
                'message' => "Stempel \"{$stamp->name}\" berhasil ditambahkan ke galeri.",
                'asset' => [
                    'id' => $stamp->id,
                    'type' => 'stamp',
                    'name' => $stamp->name,
                    'url' => $stamp->file_url,
                    'default_opacity' => $stamp->default_opacity,
                ],
            ]);
        } catch (\Throwable $e) {
            $errorId = ErrorTrackingService::logError($e, 'GraduationSigningStudioController.uploadQuickAsset');

            return response()->json([
                'success' => false,
                'message' => "Gagal mengunggah aset (Kode Error: {$errorId}).",
            ], 500);
        }
    }

    /**
     * Stream file asli mahasiswa (dari temp lokal atau langsung dari Google Drive API)
     * agar bisa dirender di kanvas browser tanpa kendala CORS.
     */
    public function sourceFile(StudentSubmission $submission, GoogleDriveService $driveService)
    {
        if ($submission->local_temp_path && Storage::disk('local')->exists($submission->local_temp_path)) {
            return Storage::disk('local')->response(
                $submission->local_temp_path,
                $submission->original_filename ?: 'document.pdf'
            );
        }

        if ($submission->gdrive_file_id && $driveService->isConnected()) {
            $token = $driveService->getAccessToken();
            $response = Http::withToken($token)
                ->timeout(45)
                ->get("https://www.googleapis.com/drive/v3/files/{$submission->gdrive_file_id}", [
                    'alt' => 'media',
                ]);

            if ($response->successful()) {
                $mime = $submission->mime_type ?: ($response->header('Content-Type') ?: 'application/pdf');

                return response($response->body(), 200, [
                    'Content-Type' => $mime,
                    'Cache-Control' => 'no-store, private',
                ]);
            }
        }

        abort(404, 'Sumber berkas mahasiswa tidak ditemukan.');
    }

    /**
     * Pratinjau TTD ber-watermark (Zero-Exposure) untuk pemosisian di kanvas.
     */
    public function previewSignature(Signatory $signatory, SecureSignatureService $signatureService)
    {
        if (!$signatory->canUserUseSignature(auth()->user())) {
            abort(403, 'Anda tidak terdaftar untuk mengakses tanda tangan pejabat ini.');
        }

        $path = $signatory->getAbsoluteSignaturePath();
        if (!$path || !File::exists($path)) {
            abort(404, 'Berkas tanda tangan tidak ditemukan.');
        }

        return response($signatureService->renderWatermarkedPreview($path), 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
        ]);
    }

    /**
     * Tempel TTD asli pada halaman dokumen di sisi server (Zero-Exposure).
     */
    public function stampPage(Request $request, StudentSubmission $submission, SecureSignatureService $signatureService)
    {
        $validated = $request->validate([
            'page_image' => 'required|file|image|mimes:png,jpg,jpeg|max:20480',
            'signatures' => 'required|string',
        ]);

        $items = json_decode($validated['signatures'], true);
        if (!is_array($items) || empty($items)) {
            return response()->json(['message' => 'Koordinat TTD tidak valid.'], 422);
        }

        $user = auth()->user();
        $sigIds = collect($items)->pluck('signatory_id')->filter()->unique()->values();
        $signatories = Signatory::with('allowedSignatureUsers')->whereIn('id', $sigIds)->get()->keyBy('id');

        $instructions = [];
        foreach ($items as $item) {
            $sig = $signatories->get((int) ($item['signatory_id'] ?? 0));
            if (!$sig || !$sig->canUserUseSignature($user)) {
                return response()->json(['message' => 'Akses TTD pejabat ditolak atau tidak ditemukan.'], 403);
            }

            $absPath = $sig->getAbsoluteSignaturePath();
            if (!$absPath || !File::exists($absPath)) {
                return response()->json(['message' => "File TTD {$sig->name} tidak ditemukan di server."], 404);
            }

            $instructions[] = [
                'absolute_path' => $absPath,
                'xPct' => (float) ($item['xPct'] ?? 0.72),
                'yPct' => (float) ($item['yPct'] ?? 0.78),
                'widthPct' => (float) ($item['widthPct'] ?? 0.2),
                'rotation' => (float) ($item['rotation'] ?? 0),
                'opacity' => (int) ($item['opacity'] ?? 100),
                'removeBg' => (bool) ($item['removeBg'] ?? false),
                'bgThreshold' => (int) ($item['bgThreshold'] ?? 225),
            ];
        }

        $pageBinary = File::get($request->file('page_image')->getRealPath());
        $stampedBinary = $signatureService->stampSignaturesOnPage($pageBinary, $instructions, 'jpg');

        return response($stampedBinary, 200, [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'no-store, private',
        ]);
    }

    /**
     * Simpan file final bertanda tangan, timpa & hapus file lama di Google Drive,
     * serta perbarui status is_signed (dan opsional langsung approve softcopy).
     */
    public function saveSigned(
        Request $request,
        StudentSubmission $submission,
        GraduationDriveService $driveService
    ) {
        $validated = $request->validate([
            'signed_file' => 'required|file|mimes:pdf,png,jpg,jpeg|max:15360',
            'signatory_id' => 'nullable|exists:signatories,id',
            'auto_approve' => 'nullable|boolean',
        ]);

        $signatory = null;
        if (!empty($validated['signatory_id'])) {
            $signatory = Signatory::with('allowedSignatureUsers')->findOrFail($validated['signatory_id']);
            if (!$signatory->canUserUseSignature(auth()->user())) {
                return response()->json(['message' => 'Anda tidak memiliki izin menggunakan TTD pejabat ini.'], 403);
            }
        }

        $submission->loadMissing(['student', 'document']);

        $file = $request->file('signed_file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
        $baseName = pathinfo($submission->original_filename ?: ($submission->document->code . '.pdf'), PATHINFO_FILENAME);
        $newOriginalName = $baseName . '_TTD.' . $ext;
        $safeFilename = Str::slug($submission->document->code) . '_' . $submission->student->nim . '_signed_' . Str::uuid()->toString() . '.' . $ext;

        $oldLocalTemp = $submission->local_temp_path;
        $tempPath = $file->storeAs("graduation_temp/{$submission->student_id}", $safeFilename, 'local');

        if ($oldLocalTemp && $oldLocalTemp !== $tempPath && Storage::disk('local')->exists($oldLocalTemp)) {
            Storage::disk('local')->delete($oldLocalTemp);
        }

        $updateData = [
            'local_temp_path' => $tempPath,
            'original_filename' => $newOriginalName,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType() ?: 'application/pdf',
            'sync_status' => StudentSubmission::SYNC_PENDING,
            'sync_attempts' => 0,
            'sync_error' => null,
            'is_signed' => true,
            'signed_by' => auth()->id(),
            'signatory_id' => $signatory?->id ?? $submission->signatory_id,
            'signed_at' => now(),
        ];

        if ($request->boolean('auto_approve', true)) {
            $updateData['softcopy_status'] = StudentSubmission::SOFTCOPY_APPROVED;
            $updateData['softcopy_note'] = null;
            $updateData['softcopy_verified_by'] = auth()->id();
            $updateData['softcopy_verified_at'] = now();
        }

        $submission->update($updateData);

        // Langsung timpa & hapus file lama di GDrive jika terhubung; fallback ke Queue jika sedang sibuk
        $syncedNow = false;
        if ($driveService->isConnected()) {
            try {
                $driveService->syncSubmissionFromLocal($submission);
                $syncedNow = true;
            } catch (\Throwable $e) {
                SyncStudentSubmissionToDrive::dispatch($submission->id);
            }
        } else {
            SyncStudentSubmissionToDrive::dispatch($submission->id);
        }

        AuditLogService::log('sign_graduation_document', 'StudentSubmission', $submission->id, [
            'student_nim' => $submission->student->nim,
            'document' => $submission->document->code,
            'signatory_id' => $signatory?->id,
            'synced_now' => $syncedNow,
        ]);

        $stage = $submission->document->stage === 'ijazah' ? 'ijazah' : 'wisuda';

        return response()->json([
            'success' => true,
            'message' => $syncedNow
                ? 'Dokumen berhasil ditandatangani, menimpa berkas lama di Google Drive, dan file lama telah dihapus.'
                : 'Dokumen berhasil ditandatangani dan masuk antrean sinkronisasi Google Drive.',
            'redirect_url' => route('graduation.verifications.show', [
                'student' => $submission->student_id,
                'stage' => $stage,
            ]),
        ]);
    }
}
