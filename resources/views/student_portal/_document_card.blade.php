@php
    /** @var \App\Models\RequirementDocument $doc */
    /** @var \App\Models\StudentSubmission|null $sub */
    $rowNumber = isset($index) ? str_pad((string) $index, 2, '0', STR_PAD_LEFT) : null;
    $isFullyApproved = $sub && $sub->isFullyApproved($doc);
    $needsRevision = $sub && $sub->needsRevision($doc);
    $softStatus = $sub?->softcopy_status ?? 'not_uploaded';
    $hardStatus = $sub?->hardcopy_status ?? 'not_submitted';
    $canUpload = !$isLocked && $doc->requiresUpload() && $softStatus !== 'approved';
    $metaFields = is_array($doc->metadata_fields) ? $doc->metadata_fields : [];
    $savedMeta = is_array($sub?->metadata) ? $sub->metadata : [];

    $docCardStatus = $isFullyApproved
        ? 'approved'
        : ($needsRevision
            ? 'revision'
            : ($sub && $doc->requiresUpload() && $softStatus !== 'not_uploaded' ? 'pending' : 'not_uploaded'));

    $descriptionText = trim($doc->description ?? '');
    if (!$descriptionText && $doc->submission_type === 'hardcopy_only') {
        $descriptionText = 'Serahkan dokumen fisik langsung ke Loket Akademik FEB UNJ.';
    }

    $searchBlob = strtolower(trim($doc->name . ' ' . $descriptionText));

    $revisionNoteParts = [];
    if ($sub && $sub->softcopy_status === 'revision_needed' && $sub->softcopy_note) {
        $revisionNoteParts[] = $sub->softcopy_note;
    }
    if ($sub && $sub->hardcopy_status === 'revision_needed' && $sub->hardcopy_note) {
        $revisionNoteParts[] = $sub->hardcopy_note;
    }
    $combinedRevisionNote = implode(' • ', $revisionNoteParts);

    $hasExtraDetails = (bool) $combinedRevisionNote
        || (!$canUpload && !empty($savedMeta) && !empty($metaFields));

    // Single primary status badge (pastel pills matching reference)
    if ($isFullyApproved) {
        $primaryBadge = ['bg-[#ECFDF5] text-[#047857]', 'bg-emerald-500', 'Disetujui'];
    } elseif ($doc->submission_type === 'hardcopy_only') {
        $primaryBadge = match($hardStatus) {
            'revision_needed' => ['bg-[#FFF0F3] text-[#BE123C]', 'bg-rose-500', 'Perlu Revisi'],
            default => ['bg-[#FFF3EC] text-[#C2410C]', 'bg-orange-400', 'Fisik di Loket'],
        };
    } else {
        $primaryBadge = match($softStatus) {
            'revision_needed' => ['bg-[#FFF0F3] text-[#BE123C]', 'bg-rose-500', 'Perlu Revisi'],
            'resubmitted' => ['bg-[#EBF5FF] text-[#0369A1]', 'bg-sky-500', 'Review Ulang'],
            'pending_review' => ['bg-[#F3EFFE] text-[#6D28D9]', 'bg-violet-500', 'Menunggu Review'],
            'approved' => ['bg-[#ECFDF5] text-[#047857]', 'bg-emerald-500', 'Disetujui'],
            default => ['bg-[#F1F5F9] text-[#475569]', 'bg-slate-400', 'Belum Diunggah'],
        };
    }

    $hasActions = $doc->template_path
        || ($sub && $doc->requiresUpload() && ($sub->local_temp_path || $sub->gdrive_web_view_link))
        || $canUpload;

    $uploadConfig = [
        'name' => $doc->name,
        'description' => $doc->description,
        'uploadUrl' => route('student.documents.upload', $doc),
        'templateUrl' => $doc->template_path ? route('student.documents.template', $doc) : null,
        'allowedMimes' => $doc->allowed_mimes ?: 'pdf,jpg,jpeg,png',
        'maxSizeMb' => (int) ($doc->max_size_mb ?: 10),
        'hasSubmission' => (bool) $sub,
        'currentFilename' => $sub ? \Illuminate\Support\Str::limit($sub->original_filename, 36) : null,
        'isRevision' => $softStatus === 'revision_needed',
        'revisionNote' => ($sub && $sub->softcopy_status === 'revision_needed' && $sub->softcopy_note) ? $sub->softcopy_note : null,
        'metaFields' => $metaFields,
        'savedMeta' => $savedMeta,
    ];

    $previewConfig = null;
    if ($sub && ($sub->local_temp_path || $sub->gdrive_web_view_link)) {
        $previewFilename = $sub->original_filename ?: basename($sub->local_temp_path ?? '');
        $previewExt = strtolower(pathinfo($previewFilename, PATHINFO_EXTENSION));
        $previewSizeLabel = $sub->file_size
            ? ($sub->file_size >= 1048576
                ? number_format($sub->file_size / 1048576, 1) . ' MB'
                : max(1, (int) round($sub->file_size / 1024)) . ' KB')
            : null;
        $previewConfig = [
            'title' => $doc->name,
            'filename' => $previewFilename,
            'ext' => $previewExt,
            'mime' => $sub->mime_type,
            'sizeLabel' => $previewSizeLabel,
            'uploadedAt' => $sub->uploaded_at?->format('d M Y, H:i'),
            'statusLabel' => $primaryBadge[2],
            'statusClass' => $primaryBadge[0],
            'revisionNote' => $combinedRevisionNote ?: null,
            'previewUrl' => route('student.submissions.preview', $sub),
            'isGdrive' => $sub->sync_status === 'synced' && !empty($sub->gdrive_web_view_link),
            'gdriveFileId' => $sub->gdrive_file_id,
        ];
    }
@endphp

<div data-doc-card data-status="{{ $docCardStatus }}" data-search="{{ $searchBlob }}"
    class="sp-surface sp-surface-hover p-4 sm:px-5 sm:py-4 space-y-3 {{ $needsRevision ? '!border-rose-300 ring-1 ring-rose-100' : ($isFullyApproved ? '!border-emerald-200/80' : '') }}">

    {{-- Mobile Top Micro-Header (Sequence + Status Circle + Primary Status Badge) --}}
    <div class="sm:hidden flex items-center justify-between gap-2 pb-0.5">
        <div class="flex items-center gap-2 min-w-0">
            @if($rowNumber)
                <span class="text-[11px] font-mono font-bold tabular-nums select-none {{ $isFullyApproved ? 'text-emerald-600' : ($needsRevision ? 'text-rose-500' : 'text-slate-400') }}">#{{ $rowNumber }}</span>
            @endif
            @if($isFullyApproved)
                <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0" title="Disetujui">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </span>
            @elseif($needsRevision)
                <span class="w-4 h-4 rounded-full border-2 border-rose-500 flex items-center justify-center flex-shrink-0" title="Perlu Revisi">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                </span>
            @elseif($docCardStatus === 'pending')
                <span class="w-4 h-4 rounded-full border-2 border-sky-500 border-t-transparent flex-shrink-0" title="Menunggu Verifikasi"></span>
            @else
                <span class="w-4 h-4 rounded-full border-[1.75px] border-slate-300 flex-shrink-0" title="Belum Diunggah"></span>
            @endif
        </div>

        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg text-[11px] font-semibold flex-shrink-0 {{ $primaryBadge[0] }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $primaryBadge[1] }}"></span>
            {{ $primaryBadge[2] }}
        </span>
    </div>

    {{-- Consistent 3-Line Hierarchy (Title -> Description -> Badges) + Clean Action Zone --}}
    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 sm:gap-5">
        {{-- Left Content --}}
        <div class="flex items-start gap-3 min-w-0 flex-1">
            {{-- Desktop Sequence Number + Status Circle Gutter --}}
            <div class="hidden sm:flex items-center gap-2 flex-shrink-0 mt-0.5">
                @if($rowNumber)
                    <span class="text-[11px] font-mono font-bold tabular-nums w-5 text-right select-none {{ $isFullyApproved ? 'text-emerald-600' : ($needsRevision ? 'text-rose-500' : 'text-slate-400') }}">{{ $rowNumber }}</span>
                @endif

                @if($isFullyApproved)
                    <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0" title="Disetujui">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </span>
                @elseif($needsRevision)
                    <span class="w-4 h-4 rounded-full border-2 border-rose-500 flex items-center justify-center flex-shrink-0" title="Perlu Revisi">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    </span>
                @elseif($docCardStatus === 'pending')
                    <span class="w-4 h-4 rounded-full border-2 border-sky-500 border-t-transparent flex-shrink-0" title="Menunggu Verifikasi"></span>
                @else
                    <span class="w-4 h-4 rounded-full border-[1.75px] border-slate-300 flex-shrink-0" title="Belum Diunggah"></span>
                @endif
            </div>

            {{-- Strict 3-Line Stack --}}
            <div class="min-w-0 flex-1 space-y-1.5">
                {{-- Line 1: Title --}}
                <h3 class="text-[14px] font-bold text-slate-900 leading-snug">{{ $doc->name }}</h3>

                {{-- Line 2: Description --}}
                @if($descriptionText)
                    <p class="text-xs text-slate-500 leading-relaxed">{{ $descriptionText }}</p>
                @endif

                {{-- Line 3: Pastel Badges & Minimal Requirement Meta --}}
                <div class="flex flex-wrap items-center gap-1.5 pt-0.5">
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg text-[11px] font-semibold {{ $primaryBadge[0] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $primaryBadge[1] }}"></span>
                        {{ $primaryBadge[2] }}
                    </span>

                    @if($doc->condition_type === 'optional')
                        <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-[#F1F5F9] text-[#475569]">Opsional</span>
                    @elseif($doc->condition_type === 'rpl_only')
                        <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-[#F3EFFE] text-[#6D28D9]">Khusus RPL</span>
                    @endif

                    @if($doc->submission_type === 'upload_and_hardcopy')
                        @php
                            $hardBadge = match($hardStatus) {
                                'approved' => ['bg-[#ECFDF5] text-[#047857]', 'Fisik Diterima'],
                                'revision_needed' => ['bg-[#FFF0F3] text-[#BE123C]', 'Fisik Revisi'],
                                default => ['bg-[#F1F5F9] text-[#475569]', 'Fisik Belum'],
                            };
                        @endphp
                        <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-semibold {{ $hardBadge[0] }}">{{ $hardBadge[1] }}</span>
                    @endif

                    @if($doc->requires_admin_signature && $sub?->is_signed)
                        <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-[#FFF3EC] text-[#C2410C]">TTD Admin</span>
                    @endif

                    @if($canUpload)
                        <span class="text-[11px] font-medium text-slate-400 pl-0.5">
                            {{ strtoupper($doc->allowed_mimes ?: 'PDF, JPG, PNG') }} &middot; Maks {{ $doc->max_size_mb }} MB
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right: Clean Action Buttons Only --}}
        @if($hasActions)
            <div class="flex items-center gap-2 pt-2.5 border-t border-slate-100 sm:border-t-0 sm:pt-0.5 sm:justify-end flex-shrink-0">
                @if($doc->template_path)
                    <a href="{{ route('student.documents.template', $doc) }}"
                        class="sp-btn-soft flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-3 py-2 sm:py-1.5 rounded-xl text-[11.5px] font-semibold whitespace-nowrap">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        <span>Template</span>
                    </a>
                @endif

                @if($sub && $doc->requiresUpload() && ($sub->local_temp_path || $sub->gdrive_web_view_link) && $previewConfig)
                    <button type="button" data-open-preview-modal data-preview-config="{{ json_encode($previewConfig) }}"
                        class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-3 py-2 sm:py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11.5px] font-semibold transition-colors whitespace-nowrap cursor-pointer"
                        title="{{ $sub->original_filename }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Lihat</span>
                    </button>
                @endif

                @if($canUpload)
                    <button type="button" data-open-upload-modal data-upload-config="{{ json_encode($uploadConfig) }}"
                        class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-3.5 py-2 sm:py-1.5 rounded-xl text-[11.5px] font-semibold transition-all whitespace-nowrap cursor-pointer {{ $softStatus === 'revision_needed' ? 'bg-rose-600 hover:bg-rose-700 text-white shadow-xs' : ($sub ? 'bg-slate-100 hover:bg-slate-200 text-slate-800' : 'sp-btn-primary') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                        </svg>
                        <span>{{ $softStatus === 'revision_needed' ? 'Perbaiki' : ($sub ? 'Ganti' : 'Unggah') }}</span>
                    </button>
                @endif
            </div>
        @endif
    </div>

    {{-- Optional Details Below Dashed Divider (Only When Relevant) --}}
    @if($hasExtraDetails)
        <div class="sp-divider-dashed pt-2.5 {{ $rowNumber ? 'sm:pl-11' : 'sm:pl-6' }} space-y-2">
            @if($combinedRevisionNote)
                <div class="rounded-xl bg-[#FFF0F3] border border-rose-200/75 px-3 py-2 text-[11.5px] text-[#BE123C] leading-relaxed">
                    <span class="font-bold">Catatan Revisi:</span> {{ $combinedRevisionNote }}
                </div>
            @endif

            @if(!$canUpload && !empty($savedMeta) && !empty($metaFields))
                <div class="flex flex-wrap gap-x-5 gap-y-1.5 rounded-xl bg-slate-50 border border-slate-200/70 px-3 py-2 text-[11.5px]">
                    @foreach($metaFields as $field)
                        @php $val = $savedMeta[$field['key']] ?? null; @endphp
                        @if($val)
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span class="text-slate-400">{{ $field['label'] }}:</span>
                                @if(($field['type'] ?? '') === 'url' && preg_match('#^https?://#i', (string) $val))
                                    <a href="{{ $val }}" target="_blank" rel="noopener" class="font-semibold text-[#EA580C] hover:underline truncate max-w-[220px]">{{ $val }}</a>
                                @else
                                    <span class="font-semibold text-slate-800">{{ $val }}</span>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
