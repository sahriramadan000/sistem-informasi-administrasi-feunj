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

    // Single primary status badge (no duplicate "Valid" / "Softcopy" repetition)
    if ($isFullyApproved) {
        $primaryBadge = ['bg-emerald-50 text-emerald-700', 'Disetujui'];
    } elseif ($doc->submission_type === 'hardcopy_only') {
        $primaryBadge = match($hardStatus) {
            'revision_needed' => ['bg-rose-50 text-rose-700', 'Perlu Revisi'],
            default => ['bg-amber-50 text-amber-800', 'Fisik di Loket'],
        };
    } else {
        $primaryBadge = match($softStatus) {
            'revision_needed' => ['bg-rose-50 text-rose-700', 'Perlu Revisi'],
            'resubmitted' => ['bg-sky-50 text-sky-700', 'Review Ulang'],
            'pending_review' => ['bg-amber-50 text-amber-800', 'Menunggu Review'],
            'approved' => ['bg-emerald-50 text-emerald-700', 'Disetujui'],
            default => ['bg-zinc-100 text-zinc-600', 'Belum Diunggah'],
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
@endphp

<div data-doc-card data-status="{{ $docCardStatus }}" data-search="{{ $searchBlob }}"
    class="sp-item sp-item-interactive px-3.5 py-3 sm:px-4 sm:py-3.5 space-y-2.5 {{ $needsRevision ? 'border-rose-300 ring-1 ring-rose-100' : ($isFullyApproved ? 'border-emerald-200/85' : '') }}">

    {{-- Consistent 3-Line Hierarchy (Title -> Description -> Badges) + Clean Action Zone --}}
    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 sm:gap-4">
        {{-- Left Content --}}
        <div class="flex items-start gap-2.5 min-w-0 flex-1">
            {{-- Sequence Number + Status Circle --}}
            <div class="flex items-center gap-2 flex-shrink-0 mt-0.5">
                @if($rowNumber)
                    <span class="text-[11px] font-mono font-semibold text-zinc-400 tabular-nums w-5 text-right select-none">{{ $rowNumber }}</span>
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
                    <span class="w-4 h-4 rounded-full border-[1.75px] border-zinc-300 flex-shrink-0" title="Belum Diunggah"></span>
                @endif
            </div>

            {{-- Strict 3-Line Stack --}}
            <div class="min-w-0 flex-1 space-y-1.5">
                {{-- Line 1: Title --}}
                <h3 class="text-[13.5px] font-semibold text-zinc-900 leading-snug">{{ $doc->name }}</h3>

                {{-- Line 2: Description --}}
                @if($descriptionText)
                    <p class="text-xs text-zinc-500 leading-relaxed">{{ $descriptionText }}</p>
                @endif

                {{-- Line 3: Badges & Minimal Requirement Meta --}}
                <div class="flex flex-wrap items-center gap-1.5 pt-0.5">
                    {{-- Primary Status Badge --}}
                    <span class="px-2 py-0.5 rounded-md text-[10.5px] font-medium {{ $primaryBadge[0] }}">{{ $primaryBadge[1] }}</span>

                    {{-- Non-default Condition Badges Only --}}
                    @if($doc->condition_type === 'optional')
                        <span class="px-2 py-0.5 rounded-md text-[10.5px] font-medium bg-zinc-100 text-zinc-500">Opsional</span>
                    @elseif($doc->condition_type === 'rpl_only')
                        <span class="px-2 py-0.5 rounded-md text-[10.5px] font-medium bg-violet-50 text-violet-700">Khusus RPL</span>
                    @endif

                    {{-- Physical Copy Status (Only for upload_and_hardcopy) --}}
                    @if($doc->submission_type === 'upload_and_hardcopy')
                        @php
                            $hardBadge = match($hardStatus) {
                                'approved' => ['bg-emerald-50 text-emerald-700', 'Fisik Diterima'],
                                'revision_needed' => ['bg-rose-50 text-rose-700', 'Fisik Revisi'],
                                default => ['bg-zinc-100 text-zinc-600', 'Fisik Belum'],
                            };
                        @endphp
                        <span class="px-2 py-0.5 rounded-md text-[10.5px] font-medium {{ $hardBadge[0] }}">{{ $hardBadge[1] }}</span>
                    @endif

                    @if($doc->requires_admin_signature && $sub?->is_signed)
                        <span class="px-2 py-0.5 rounded-md text-[10.5px] font-medium bg-orange-50 text-[#FF4D00]">TTD Admin</span>
                    @endif

                    {{-- Format & Limit Meta (Only When Upload Is Still Open) --}}
                    @if($canUpload)
                        <span class="text-[10.5px] text-zinc-400 pl-0.5">
                            {{ strtoupper($doc->allowed_mimes ?: 'PDF, JPG, PNG') }} &middot; Maks {{ $doc->max_size_mb }} MB
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right: Clean Action Buttons Only --}}
        @if($hasActions)
            <div class="flex items-center justify-end gap-1.5 {{ $rowNumber ? 'pl-11' : 'pl-6' }} sm:pl-0 sm:pt-0.5 flex-shrink-0">
                @if($doc->template_path)
                    <a href="{{ route('student.documents.template', $doc) }}"
                        class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-orange-50 text-[#FF4D00] hover:bg-orange-100 text-[11px] font-semibold transition-colors whitespace-nowrap">
                        Template
                    </a>
                @endif

                @if($sub && $doc->requiresUpload() && ($sub->local_temp_path || $sub->gdrive_web_view_link))
                    <a href="{{ route('student.submissions.preview', $sub) }}" target="_blank" rel="noopener"
                        class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-zinc-100 text-zinc-700 hover:bg-zinc-200 text-[11px] font-semibold transition-colors whitespace-nowrap"
                        title="{{ $sub->original_filename }}">
                        Lihat
                    </a>
                @endif

                @if($canUpload)
                    <button type="button" data-open-upload-modal data-upload-config="{{ json_encode($uploadConfig) }}"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-[11.5px] font-semibold transition-all whitespace-nowrap cursor-pointer {{ $softStatus === 'revision_needed' ? 'bg-rose-600 hover:bg-rose-700 text-white' : ($sub ? 'bg-zinc-100 hover:bg-zinc-200 text-zinc-800' : 'sp-btn-primary') }}">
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
        <div class="sp-divider-dashed pt-2 {{ $rowNumber ? 'sm:pl-11' : 'sm:pl-6' }} space-y-1.5">
            @if($combinedRevisionNote)
                <div class="rounded-lg bg-rose-50/90 border border-rose-200/80 px-2.5 py-1.5 text-[11px] text-rose-900 leading-relaxed">
                    <span class="font-semibold text-rose-700">Catatan Revisi:</span> {{ $combinedRevisionNote }}
                </div>
            @endif

            @if(!$canUpload && !empty($savedMeta) && !empty($metaFields))
                <div class="flex flex-wrap gap-x-4 gap-y-1 rounded-lg bg-zinc-50 border border-zinc-200/70 px-2.5 py-1.5 text-[11px]">
                    @foreach($metaFields as $field)
                        @php $val = $savedMeta[$field['key']] ?? null; @endphp
                        @if($val)
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span class="text-zinc-400">{{ $field['label'] }}:</span>
                                @if(($field['type'] ?? '') === 'url')
                                    <a href="{{ $val }}" target="_blank" rel="noopener" class="font-medium text-[#FF4D00] hover:underline truncate max-w-[200px]">{{ $val }}</a>
                                @else
                                    <span class="font-medium text-zinc-800">{{ $val }}</span>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
