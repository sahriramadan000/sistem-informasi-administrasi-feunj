@php
    /** @var \App\Models\RequirementDocument $doc */
    /** @var \App\Models\StudentSubmission|null $sub */
    $isFullyApproved = $sub && $sub->isFullyApproved($doc);
    $needsRevision = $sub && $sub->needsRevision($doc);
    $softStatus = $sub?->softcopy_status ?? 'not_uploaded';
    $hardStatus = $sub?->hardcopy_status ?? 'not_submitted';
    $canUpload = !$isLocked && $doc->requiresUpload() && $softStatus !== 'approved';
    $metaFields = is_array($doc->metadata_fields) ? $doc->metadata_fields : [];
    $savedMeta = is_array($sub?->metadata) ? $sub->metadata : [];
@endphp

<div class="bg-white rounded-2xl border {{ $needsRevision ? 'border-rose-300 ring-1 ring-rose-100' : ($isFullyApproved ? 'border-emerald-200' : 'border-slate-200/80') }} p-5 shadow-xs space-y-4">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-2">
                <h3 class="text-sm font-extrabold text-slate-900">{{ $doc->name }}</h3>
                @if($doc->condition_type === 'optional')
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">Opsional</span>
                @elseif($doc->condition_type === 'rpl_only')
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700">Khusus RPL/Pindahan</span>
                @endif
                @if($doc->submission_type === 'hardcopy_only')
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800">Hardcopy Saja</span>
                @elseif($doc->submission_type === 'upload_and_hardcopy')
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-50 text-orange-700">Upload + Hardcopy</span>
                @endif
            </div>
            @if($doc->description)
                <p class="text-xs text-slate-500 leading-relaxed">{{ $doc->description }}</p>
            @endif
        </div>

        {{-- Status Pills --}}
        <div class="flex flex-wrap items-center gap-1.5 flex-shrink-0">
            @if($doc->requiresUpload())
                @php
                    $softBadge = match($softStatus) {
                        'approved' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'Softcopy: Sesuai'],
                        'revision_needed' => ['bg-rose-50 text-rose-700 border-rose-200', 'Softcopy: Perlu Revisi'],
                        'resubmitted' => ['bg-blue-50 text-blue-700 border-blue-200', 'Softcopy: Review Ulang'],
                        'pending_review' => ['bg-amber-50 text-amber-800 border-amber-200', 'Softcopy: Menunggu Review'],
                        default => ['bg-slate-100 text-slate-600 border-slate-200', 'Belum Diunggah'],
                    };
                @endphp
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $softBadge[0] }}">{{ $softBadge[1] }}</span>
            @endif

            @if($doc->requiresHardcopy())
                @php
                    $hardBadge = match($hardStatus) {
                        'approved' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'Hardcopy: Diterima'],
                        'revision_needed' => ['bg-rose-50 text-rose-700 border-rose-200', 'Hardcopy: Perlu Perbaikan'],
                        default => ['bg-slate-100 text-slate-600 border-slate-200', 'Hardcopy: Belum Diserahkan'],
                    };
                @endphp
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $hardBadge[0] }}">{{ $hardBadge[1] }}</span>
            @endif

            @if($doc->requires_admin_signature && $sub?->is_signed)
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">Sudah TTD Admin</span>
            @endif
        </div>
    </div>

    {{-- Revision Notes from Admin --}}
    @if($sub && ($sub->softcopy_status === 'revision_needed' && $sub->softcopy_note))
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs text-rose-900">
            <span class="font-bold">Catatan Revisi Softcopy:</span> {{ $sub->softcopy_note }}
        </div>
    @endif
    @if($sub && ($sub->hardcopy_status === 'revision_needed' && $sub->hardcopy_note))
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs text-rose-900">
            <span class="font-bold">Catatan Revisi Hardcopy:</span> {{ $sub->hardcopy_note }}
        </div>
    @endif

    {{-- Existing Uploaded File Info + Template Link --}}
    <div class="flex flex-wrap items-center gap-2 text-xs">
        @if($doc->template_path)
            <a href="{{ route('student.documents.template', $doc) }}"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-teal-50 text-teal-800 hover:bg-teal-100 font-semibold border border-teal-200/70">
                Unduh Template
            </a>
        @endif

        @if($sub && $doc->requiresUpload() && ($sub->local_temp_path || $sub->gdrive_web_view_link))
            <a href="{{ route('student.submissions.preview', $sub) }}" target="_blank" rel="noopener"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 font-semibold">
                Lihat Berkas: {{ \Illuminate\Support\Str::limit($sub->original_filename, 36) }}
            </a>
            <span class="text-[11px] text-slate-400">
                Diunggah {{ $sub->uploaded_at?->diffForHumans() }}
            </span>
        @endif
    </div>

    {{-- Saved Metadata Summary (Read-only when locked or approved) --}}
    @if(!$canUpload && !empty($savedMeta) && !empty($metaFields))
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200/70 text-xs">
            @foreach($metaFields as $field)
                @php $val = $savedMeta[$field['key']] ?? null; @endphp
                @if($val)
                    <div>
                        <span class="text-[11px] text-slate-400 block">{{ $field['label'] }}</span>
                        @if(($field['type'] ?? '') === 'url')
                            <a href="{{ $val }}" target="_blank" rel="noopener" class="font-semibold text-orange-600 hover:underline break-all">{{ $val }}</a>
                        @else
                            <span class="font-semibold text-slate-800">{{ $val }}</span>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    @endif

    {{-- Hardcopy-Only Instruction --}}
    @if($doc->submission_type === 'hardcopy_only')
        <div class="rounded-xl bg-amber-50/70 border border-amber-200/70 px-3.5 py-2.5 text-xs text-amber-900">
            Berkas ini tidak perlu diunggah. Serahkan <strong>dokumen fisik (hardcopy)</strong> langsung ke Loket Layanan Akademik FEB UNJ untuk diverifikasi oleh Admin.
        </div>
    @endif

    {{-- Upload / Re-upload Form --}}
    @if($canUpload)
        <form method="POST" action="{{ route('student.documents.upload', $doc) }}" enctype="multipart/form-data"
            class="pt-3 border-t border-slate-100 space-y-3 text-xs">
            @csrf

            @if(!empty($metaFields))
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($metaFields as $field)
                        @php
                            $fKey = $field['key'];
                            $fVal = old("meta.{$fKey}", $savedMeta[$fKey] ?? '');
                        @endphp
                        <div class="{{ ($field['type'] ?? '') === 'textarea' ? 'sm:col-span-2' : '' }}">
                            <label class="block font-bold text-slate-700 mb-1">
                                {{ $field['label'] }} @if(!empty($field['required']))<span class="text-rose-500">*</span>@endif
                            </label>
                            @if(($field['type'] ?? 'text') === 'textarea')
                                <textarea name="meta[{{ $fKey }}]" rows="2" {{ !empty($field['required']) ? 'required' : '' }}
                                    placeholder="{{ $field['placeholder'] ?? '' }}"
                                    class="w-full text-xs rounded-xl border-slate-200 focus:border-orange-500">{{ $fVal }}</textarea>
                            @else
                                <input type="{{ in_array($field['type'] ?? 'text', ['url', 'date']) ? $field['type'] : 'text' }}"
                                    name="meta[{{ $fKey }}]" value="{{ $fVal }}"
                                    {{ !empty($field['required']) ? 'required' : '' }}
                                    placeholder="{{ $field['placeholder'] ?? '' }}"
                                    class="w-full text-xs rounded-xl border-slate-200 focus:border-orange-500">
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="flex flex-col sm:flex-row sm:items-center gap-2.5">
                <input type="file" name="file" required
                    accept=".{{ str_replace(',', ',.', $doc->allowed_mimes ?: 'pdf,jpg,jpeg,png') }}"
                    class="flex-1 text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                <button type="submit"
                    class="px-4 py-2 text-xs font-bold text-white rounded-xl shadow-xs transition-colors {{ $softStatus === 'revision_needed' ? 'bg-rose-600 hover:bg-rose-700' : 'bg-orange-600 hover:bg-orange-700' }}">
                    {{ $sub ? 'Upload Ulang Berkas' : 'Unggah Berkas' }}
                </button>
            </div>
            <p class="text-[11px] text-slate-400">
                Format: {{ strtoupper($doc->allowed_mimes ?: 'PDF, JPG, PNG') }} &bull; Maksimal {{ $doc->max_size_mb }} MB.
                @if($sub) Berkas lama akan otomatis ditimpa &amp; dihapus. @endif
            </p>
        </form>
    @endif
</div>
