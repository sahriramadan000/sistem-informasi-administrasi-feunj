<?php

namespace App\Http\Controllers\Graduation;

use App\Http\Controllers\Controller;
use App\Models\RequirementDocument;
use App\Models\Signatory;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * CRUD Master Jenis Dokumen Dinamis (Wisuda & Pengambilan Ijazah).
 * Mengatur tahap berlaku, tipe pengumpulan (upload/hardcopy/keduanya),
 * metadata dinamis, template dokumen, dan kebutuhan TTD admin.
 */
class RequirementDocumentController extends Controller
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

    public function index(Request $request)
    {
        $stage = $request->get('stage') === 'ijazah' ? 'ijazah' : 'wisuda';

        $query = RequirementDocument::with('defaultSignatory')
            ->forStage($stage);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $documents = $query->orderedForStage($stage)->get();
        $signatories = Signatory::where('is_active', true)->orderBy('name')->get();

        $counts = [
            'wisuda' => RequirementDocument::forStage(RequirementDocument::STAGE_WISUDA)->count(),
            'ijazah' => RequirementDocument::forStage(RequirementDocument::STAGE_IJAZAH)->count(),
        ];

        return view('graduation.documents.index', compact('documents', 'signatories', 'stage', 'counts'));
    }

    /**
     * Simpan urutan dokumen hasil drag-and-drop per tahap (Wisuda / Ijazah).
     * Urutan ini langsung diterapkan di Portal Mahasiswa & Halaman Verifikasi Admin.
     */
    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'stage' => ['required', Rule::in(['wisuda', 'ijazah'])],
            'order' => 'required|array|min:1',
            'order.*' => 'integer|exists:requirement_documents,id',
        ]);

        $stage = $validated['stage'];
        $column = $stage === 'ijazah' ? 'ijazah_sort_order' : 'wisuda_sort_order';
        $ids = array_values(array_unique($validated['order']));

        DB::transaction(function () use ($ids, $column, $stage) {
            foreach ($ids as $index => $docId) {
                $position = $index + 1;
                $update = [$column => $position];

                // Ikut sinkronkan sort_order global untuk dokumen khusus tahap ini
                RequirementDocument::where('id', $docId)
                    ->forStage($stage)
                    ->update($update);
            }
        });

        AuditLogService::log('reorder', 'RequirementDocument', null, [
            'stage' => $stage,
            'order' => $ids,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Urutan dokumen ' . ($stage === 'ijazah' ? 'Pengambilan Ijazah' : 'Pemberkasan Wisuda') . ' berhasil disimpan.',
        ]);
    }

    public function create()
    {
        $signatories = Signatory::where('is_active', true)->orderBy('name')->get();
        $nextOrder = (int) RequirementDocument::max('sort_order') + 1;

        return view('graduation.documents.form', [
            'document' => null,
            'signatories' => $signatories,
            'nextOrder' => $nextOrder,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateDocument($request);

        try {
            $data = $this->buildPayload($request, $validated);
            $data['created_by'] = auth()->id();
            $data['wisuda_sort_order'] = in_array($data['stage'], ['wisuda', 'both'], true)
                ? ((int) RequirementDocument::max('wisuda_sort_order') + 1)
                : 0;
            $data['ijazah_sort_order'] = in_array($data['stage'], ['ijazah', 'both'], true)
                ? ((int) RequirementDocument::max('ijazah_sort_order') + 1)
                : 0;

            if ($request->hasFile('template_file')) {
                $file = $request->file('template_file');
                $filename = Str::slug($validated['code']) . '_' . time() . '.' . $file->getClientOriginalExtension();
                $data['template_path'] = $file->storeAs('graduation_templates/docs', $filename, 'local');
                $data['template_original_name'] = $file->getClientOriginalName();
            }

            $document = RequirementDocument::create($data);

            AuditLogService::log('create', 'RequirementDocument', $document->id, [
                'code' => $document->code,
                'name' => $document->name,
                'stage' => $document->stage,
                'submission_type' => $document->submission_type,
            ]);

            return redirect()
                ->route('graduation.documents.index')
                ->with('success', "Jenis dokumen \"{$document->name}\" berhasil ditambahkan.");
        } catch (\Throwable $e) {
            return $this->handleError($e, 'RequirementDocumentController.store', 'Gagal menambahkan jenis dokumen.');
        }
    }

    public function edit(RequirementDocument $document)
    {
        $signatories = Signatory::where('is_active', true)->orderBy('name')->get();

        return view('graduation.documents.form', [
            'document' => $document,
            'signatories' => $signatories,
            'nextOrder' => $document->sort_order,
        ]);
    }

    public function update(Request $request, RequirementDocument $document)
    {
        $validated = $this->validateDocument($request, $document->id);

        try {
            $data = $this->buildPayload($request, $validated);

            // Hapus template lama jika diminta atau diganti file baru
            if ($request->boolean('remove_template') && $document->template_path) {
                Storage::disk('local')->delete($document->template_path);
                $data['template_path'] = null;
                $data['template_original_name'] = null;
            }

            if ($request->hasFile('template_file')) {
                if ($document->template_path) {
                    Storage::disk('local')->delete($document->template_path);
                }
                $file = $request->file('template_file');
                $filename = Str::slug($validated['code']) . '_' . time() . '.' . $file->getClientOriginalExtension();
                $data['template_path'] = $file->storeAs('graduation_templates/docs', $filename, 'local');
                $data['template_original_name'] = $file->getClientOriginalName();
            }

            $document->update($data);

            AuditLogService::log('update', 'RequirementDocument', $document->id, [
                'code' => $document->code,
                'name' => $document->name,
            ]);

            return redirect()
                ->route('graduation.documents.index')
                ->with('success', "Jenis dokumen \"{$document->name}\" berhasil diperbarui.");
        } catch (\Throwable $e) {
            return $this->handleError($e, 'RequirementDocumentController.update', 'Gagal memperbarui jenis dokumen.');
        }
    }

    public function toggleActive(RequirementDocument $document)
    {
        $document->update(['is_active' => !$document->is_active]);

        return back()->with('success', "Status dokumen \"{$document->name}\" berhasil diubah.");
    }

    public function downloadTemplate(RequirementDocument $document)
    {
        if (!$document->template_path || !Storage::disk('local')->exists($document->template_path)) {
            abort(404, 'File template tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $document->template_path,
            $document->template_original_name ?: basename($document->template_path)
        );
    }

    public function destroy(RequirementDocument $document)
    {
        if ($document->submissions()->exists()) {
            return back()->with('error', 'Dokumen tidak dapat dihapus karena sudah memiliki data unggahan mahasiswa. Nonaktifkan saja.');
        }

        try {
            if ($document->template_path) {
                Storage::disk('local')->delete($document->template_path);
            }

            $name = $document->name;
            $id = $document->id;
            $document->delete();

            AuditLogService::log('delete', 'RequirementDocument', $id, ['name' => $name]);

            return redirect()
                ->route('graduation.documents.index')
                ->with('success', "Jenis dokumen \"{$name}\" berhasil dihapus.");
        } catch (\Throwable $e) {
            return $this->handleError($e, 'RequirementDocumentController.destroy', 'Gagal menghapus jenis dokumen.');
        }
    }

    private function validateDocument(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('requirement_documents', 'code')->ignore($ignoreId)],
            'name' => 'required|string|max:200',
            'description' => 'nullable|string|max:1000',
            'stage' => ['required', Rule::in([
                RequirementDocument::STAGE_WISUDA,
                RequirementDocument::STAGE_IJAZAH,
                RequirementDocument::STAGE_BOTH,
            ])],
            'submission_type' => ['required', Rule::in([
                RequirementDocument::TYPE_UPLOAD_ONLY,
                RequirementDocument::TYPE_HARDCOPY_ONLY,
                RequirementDocument::TYPE_UPLOAD_AND_HARDCOPY,
            ])],
            'condition_type' => ['required', Rule::in([
                RequirementDocument::CONDITION_ALWAYS,
                RequirementDocument::CONDITION_RPL_ONLY,
                RequirementDocument::CONDITION_OPTIONAL,
            ])],
            'requires_admin_signature' => 'nullable|boolean',
            'default_signatory_id' => 'nullable|exists:signatories,id',
            'allowed_mimes' => 'nullable|string|max:100',
            'max_size_mb' => 'nullable|integer|min:1|max:10',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'nullable|boolean',
            'template_file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:5120',
            'meta_label' => 'nullable|array',
            'meta_label.*' => 'nullable|string|max:100',
            'meta_type' => 'nullable|array',
            'meta_type.*' => 'nullable|in:text,url,date,textarea',
            'meta_placeholder' => 'nullable|array',
            'meta_placeholder.*' => 'nullable|string|max:150',
            'meta_required' => 'nullable|array',
        ]);
    }

    private function buildPayload(Request $request, array $validated): array
    {
        $metadataFields = [];
        $labels = $request->input('meta_label', []);
        $types = $request->input('meta_type', []);
        $placeholders = $request->input('meta_placeholder', []);
        $requiredFlags = $request->input('meta_required', []);

        foreach ($labels as $idx => $label) {
            $cleanLabel = trim((string) $label);
            if ($cleanLabel === '') {
                continue;
            }

            $key = Str::snake(Str::ascii($cleanLabel));
            $metadataFields[] = [
                'key' => $key ?: 'field_' . ($idx + 1),
                'label' => $cleanLabel,
                'type' => in_array($types[$idx] ?? 'text', ['text', 'url', 'date', 'textarea'], true)
                    ? $types[$idx]
                    : 'text',
                'required' => !empty($requiredFlags[$idx]),
                'placeholder' => trim((string) ($placeholders[$idx] ?? '')),
            ];
        }

        $requiresSignature = $request->has('requires_admin_signature')
            && $validated['submission_type'] !== RequirementDocument::TYPE_HARDCOPY_ONLY;

        return [
            'code' => strtoupper(Str::slug($validated['code'], '_')),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'stage' => $validated['stage'],
            'submission_type' => $validated['submission_type'],
            'condition_type' => $validated['condition_type'],
            'metadata_fields' => !empty($metadataFields) ? $metadataFields : null,
            'requires_admin_signature' => $requiresSignature,
            'default_signatory_id' => $requiresSignature ? ($validated['default_signatory_id'] ?? null) : null,
            'allowed_mimes' => trim((string) ($validated['allowed_mimes'] ?: 'pdf,jpg,jpeg,png')),
            'max_size_mb' => (int) ($validated['max_size_mb'] ?: 2),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ];
    }
}
