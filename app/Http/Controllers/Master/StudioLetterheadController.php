<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\StudioLetterhead;
use App\Services\AuditLogService;
use App\Services\ErrorTrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Controller Master Template Kop Surat (Studio Surat & Tanda Terima Pengambilan Ijazah).
 * Menjamin maksimal 1 kop surat yang aktif sebagai kop Tanda Terima Ijazah.
 */
class StudioLetterheadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin,operator');
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if (!$user || (!$user->canAccessLetterStudio() && !$user->canAccessCertificateStudio() && !$user->canAccessGraduation())) {
                abort(403, 'Anda tidak memiliki izin akses ke Master Template Kop Surat.');
            }

            return $next($request);
        });
    }

    /**
     * Tampilkan daftar master template kop surat.
     */
    public function index(Request $request)
    {
        try {
            $query = StudioLetterhead::query();

            if ($request->filled('search')) {
                $search = trim((string) $request->search);
                $query->where('name', 'like', "%{$search}%");
            }

            if ($request->filled('status')) {
                if ($request->status === 'active') {
                    $query->where('is_active', true);
                } elseif ($request->status === 'inactive') {
                    $query->where('is_active', false);
                } elseif ($request->status === 'receipt') {
                    $query->where('use_for_ijazah_receipt', true);
                }
            }

            $letterheads = $query
                ->orderByDesc('use_for_ijazah_receipt')
                ->orderByDesc('is_active')
                ->orderBy('name')
                ->get();

            $totalLetterheads = StudioLetterhead::count();
            $activeLetterheads = StudioLetterhead::active()->count();
            $receiptLetterhead = StudioLetterhead::getActiveReceiptLetterhead();

            return view('master.studio_letterhead.index', compact(
                'letterheads',
                'totalLetterheads',
                'activeLetterheads',
                'receiptLetterhead'
            ));
        } catch (\Throwable $e) {
            $errorId = ErrorTrackingService::logError($e, 'StudioLetterheadController.index');

            return back()->withErrors(['error' => "Gagal memuat daftar template kop surat (Kode Error: {$errorId})."]);
        }
    }

    /**
     * Simpan template kop surat baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'letterhead_file' => 'required|image|mimes:png,webp,jpg,jpeg|max:15360',
            'is_active' => 'nullable|boolean',
            'use_for_ijazah_receipt' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama template kop surat wajib diisi.',
            'letterhead_file.required' => 'Berkas gambar template kop surat wajib diunggah.',
            'letterhead_file.mimes' => 'Format gambar kop harus PNG, WEBP, JPG, atau JPEG.',
            'letterhead_file.max' => 'Ukuran file kop maksimal 15 MB.',
        ]);

        try {
            $relativePath = $this->storeLetterheadFile($request->file('letterhead_file'), $validated['name']);
            $useForReceipt = $request->boolean('use_for_ijazah_receipt');
            $isActive = $useForReceipt ? true : ($request->has('is_active') ? $request->boolean('is_active') : true);

            $letterhead = DB::transaction(function () use ($validated, $relativePath, $isActive, $useForReceipt) {
                $item = StudioLetterhead::create([
                    'name' => trim($validated['name']),
                    'file_path' => $relativePath,
                    'is_active' => $isActive,
                    'use_for_ijazah_receipt' => false,
                ]);

                if ($useForReceipt) {
                    $item->activateForReceipt();
                }

                return $item->fresh();
            });

            AuditLogService::log('create', 'StudioLetterhead', $letterhead->id, [
                'name' => $letterhead->name,
                'file_path' => $letterhead->file_path,
                'use_for_ijazah_receipt' => $letterhead->use_for_ijazah_receipt,
            ]);

            return redirect()
                ->route('master.studio-letterheads.index')
                ->with('success', "Template kop \"{$letterhead->name}\" berhasil ditambahkan.");
        } catch (\Throwable $e) {
            $errorId = ErrorTrackingService::logError($e, 'StudioLetterheadController.store');

            return back()->withInput()->withErrors(['error' => "Gagal menyimpan template kop (Kode Error: {$errorId})."]);
        }
    }

    /**
     * Perbarui data template kop surat.
     */
    public function update(Request $request, StudioLetterhead $studioLetterhead)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'letterhead_file' => 'nullable|image|mimes:png,webp,jpg,jpeg|max:15360',
            'is_active' => 'nullable|boolean',
            'use_for_ijazah_receipt' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama template kop surat wajib diisi.',
            'letterhead_file.mimes' => 'Format gambar kop harus PNG, WEBP, JPG, atau JPEG.',
            'letterhead_file.max' => 'Ukuran file kop maksimal 15 MB.',
        ]);

        try {
            $useForReceipt = $request->boolean('use_for_ijazah_receipt');
            $isActive = $useForReceipt ? true : $request->boolean('is_active');
            $oldPath = null;
            $newPath = null;

            if ($request->hasFile('letterhead_file')) {
                $oldPath = $studioLetterhead->file_path ? public_path($studioLetterhead->file_path) : null;
                $newPath = $this->storeLetterheadFile($request->file('letterhead_file'), $validated['name']);
            }

            DB::transaction(function () use ($studioLetterhead, $validated, $newPath, $isActive, $useForReceipt) {
                $data = [
                    'name' => trim($validated['name']),
                    'is_active' => $isActive,
                    'use_for_ijazah_receipt' => false,
                ];

                if ($newPath) {
                    $data['file_path'] = $newPath;
                }

                $studioLetterhead->update($data);

                if ($useForReceipt) {
                    $studioLetterhead->activateForReceipt();
                }
            });

            if ($oldPath && $newPath && File::exists($oldPath)) {
                File::delete($oldPath);
            }

            $studioLetterhead->refresh();

            AuditLogService::log('update', 'StudioLetterhead', $studioLetterhead->id, [
                'name' => $studioLetterhead->name,
                'is_active' => $studioLetterhead->is_active,
                'use_for_ijazah_receipt' => $studioLetterhead->use_for_ijazah_receipt,
            ]);

            return redirect()
                ->route('master.studio-letterheads.index')
                ->with('success', "Template kop \"{$studioLetterhead->name}\" berhasil diperbarui.");
        } catch (\Throwable $e) {
            $errorId = ErrorTrackingService::logError($e, 'StudioLetterheadController.update', ['id' => $studioLetterhead->id]);

            return back()->withErrors(['error' => "Gagal memperbarui template kop (Kode Error: {$errorId})."]);
        }
    }

    /**
     * Toggle cepat 1-klik untuk menjadikan kop ini sebagai Kop Tanda Terima Ijazah (maksimal 1 aktif).
     */
    public function toggleReceiptDefault(StudioLetterhead $studioLetterhead)
    {
        try {
            if ($studioLetterhead->use_for_ijazah_receipt) {
                $studioLetterhead->update(['use_for_ijazah_receipt' => false]);
                $message = "Kop \"{$studioLetterhead->name}\" dinonaktifkan dari Tanda Terima Ijazah (otomatis kembali ke kop bawaan UNJ).";
            } else {
                $studioLetterhead->activateForReceipt();
                $message = "Kop \"{$studioLetterhead->name}\" aktif sebagai satu-satunya Kop Tanda Terima Pengambilan Ijazah.";
            }

            $studioLetterhead->refresh();

            AuditLogService::log('update', 'StudioLetterhead', $studioLetterhead->id, [
                'action' => 'toggle_receipt_default',
                'name' => $studioLetterhead->name,
                'use_for_ijazah_receipt' => $studioLetterhead->use_for_ijazah_receipt,
            ]);

            return redirect()
                ->route('master.studio-letterheads.index')
                ->with('success', $message);
        } catch (\Throwable $e) {
            $errorId = ErrorTrackingService::logError($e, 'StudioLetterheadController.toggleReceiptDefault', ['id' => $studioLetterhead->id]);

            return back()->withErrors(['error' => "Gagal mengubah kop tanda terima (Kode Error: {$errorId})."]);
        }
    }

    /**
     * Hapus template kop surat beserta file fisiknya.
     */
    public function destroy(StudioLetterhead $studioLetterhead)
    {
        try {
            $id = $studioLetterhead->id;
            $name = $studioLetterhead->name;
            $filePath = $studioLetterhead->file_path ? public_path($studioLetterhead->file_path) : null;

            $studioLetterhead->delete();

            if ($filePath && File::exists($filePath)) {
                File::delete($filePath);
            }

            AuditLogService::log('delete', 'StudioLetterhead', $id, [
                'name' => $name,
            ]);

            return redirect()
                ->route('master.studio-letterheads.index')
                ->with('success', "Template kop \"{$name}\" berhasil dihapus.");
        } catch (\Throwable $e) {
            $errorId = ErrorTrackingService::logError($e, 'StudioLetterheadController.destroy', ['id' => $studioLetterhead->id]);

            return back()->withErrors(['error' => "Gagal menghapus template kop (Kode Error: {$errorId})."]);
        }
    }

    protected function storeLetterheadFile($file, string $name): string
    {
        $dir = public_path('uploads/studio/letterheads');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $guessedExt = strtolower((string) ($file->guessExtension() ?: $file->extension() ?: 'png'));
        $ext = in_array($guessedExt, ['png', 'webp', 'jpg', 'jpeg'], true) ? $guessedExt : 'png';
        $slug = Str::slug($name) ?: 'kop';
        $filename = "kop_{$slug}_" . time() . '_' . Str::random(6) . ".{$ext}";
        $file->move($dir, $filename);

        return "uploads/studio/letterheads/{$filename}";
    }
}
