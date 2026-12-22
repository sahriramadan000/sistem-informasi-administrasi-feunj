<?php

namespace App\Http\Controllers\Graduation;

use App\Http\Controllers\Controller;
use App\Jobs\SyncStudentSubmissionToDrive;
use App\Models\CertificateStamp;
use App\Models\Signatory;
use App\Models\StudentSubmission;
use App\Services\AuditLogService;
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
        $submission->load(['student.studyProgram', 'student.graduationPeriod', 'document.defaultSignatory']);

        if (!$submission->local_temp_path && !$submission->gdrive_file_id) {
            return back()->with('error', 'Berkas dokumen mahasiswa belum tersedia untuk ditandatangani.');
        }

        $user = auth()->user();
        $signatories = Signatory::with('allowedSignatureUsers')
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->filter(fn (Signatory $s) => $s->canUserUseSignature($user) && $s->getAbsoluteSignaturePath() && File::exists($s->getAbsoluteSignaturePath()))
            ->values();

        $stamps = CertificateStamp::where('is_active', true)->orderBy('name')->get();
        $defaultSignatoryId = $submission->document?->default_signatory_id;

        return view('graduation.studio.sign', compact(
            'submission',
            'signatories',
            'stamps',
            'defaultSignatoryId'
        ));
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
                'bgThreshold' => 225,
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
            'signatory_id' => 'required|exists:signatories,id',
            'auto_approve' => 'nullable|boolean',
        ]);

        $signatory = Signatory::with('allowedSignatureUsers')->findOrFail($validated['signatory_id']);
        if (!$signatory->canUserUseSignature(auth()->user())) {
            return response()->json(['message' => 'Anda tidak memiliki izin menggunakan TTD pejabat ini.'], 403);
        }

        $submission->loadMissing(['student', 'document']);

        $file = $request->file('signed_file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
        $baseName = pathinfo($submission->original_filename ?: ($submission->document->code . '.pdf'), PATHINFO_FILENAME);
        $newOriginalName = $baseName . '_TTD.' . $ext;
        $safeFilename = Str::slug($submission->document->code) . '_' . $submission->student->nim . '_signed_' . time() . '.' . $ext;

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
            'signatory_id' => $signatory->id,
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
            'signatory_id' => $signatory->id,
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
