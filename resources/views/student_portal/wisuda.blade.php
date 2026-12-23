@extends('student_portal.layout')

@section('title', 'Pemberkasan Wisuda')

@section('content')
@php
    $counts = ['all' => $documents->count(), 'revision' => 0, 'not_uploaded' => 0, 'pending' => 0, 'approved' => 0];
    $nextRevisionDoc = null;
    $nextRevisionNum = null;
    $nextUploadDoc = null;
    $nextUploadNum = null;

    foreach ($documents as $idx => $d) {
        $num = $idx + 1;
        $s = $submissions->get($d->id);
        $softSt = $s?->softcopy_status ?? 'not_uploaded';

        if ($s && $s->isFullyApproved($d)) {
            $counts['approved']++;
        } elseif ($s && $s->needsRevision($d)) {
            $counts['revision']++;
            if (!$nextRevisionDoc && $d->requiresUpload() && $softSt === 'revision_needed') {
                $nextRevisionDoc = $d;
                $nextRevisionNum = $num;
            }
        } elseif ($s && $d->requiresUpload() && $softSt !== 'not_uploaded') {
            $counts['pending']++;
        } else {
            $counts['not_uploaded']++;
            if (!$nextUploadDoc && $d->requiresUpload() && $softSt !== 'approved') {
                $nextUploadDoc = $d;
                $nextUploadNum = $num;
            }
        }
    }

    $nextActionDoc = $nextRevisionDoc ?? $nextUploadDoc;
    $nextActionNum = $nextRevisionDoc ? $nextRevisionNum : $nextUploadNum;
    $nextActionIsRevision = (bool) $nextRevisionDoc;
    $nextActionConfig = null;

    if (!$isLocked && $nextActionDoc) {
        $nextSub = $submissions->get($nextActionDoc->id);
        $nextActionConfig = [
            'name' => $nextActionDoc->name,
            'description' => $nextActionDoc->description,
            'uploadUrl' => route('student.documents.upload', $nextActionDoc),
            'templateUrl' => $nextActionDoc->template_path ? route('student.documents.template', $nextActionDoc) : null,
            'allowedMimes' => $nextActionDoc->allowed_mimes ?: 'pdf,jpg,jpeg,png',
            'maxSizeMb' => (int) ($nextActionDoc->max_size_mb ?: 10),
            'hasSubmission' => (bool) $nextSub,
            'currentFilename' => $nextSub ? \Illuminate\Support\Str::limit($nextSub->original_filename, 36) : null,
            'isRevision' => $nextActionIsRevision,
            'revisionNote' => ($nextSub && $nextSub->softcopy_status === 'revision_needed' && $nextSub->softcopy_note) ? $nextSub->softcopy_note : null,
            'metaFields' => is_array($nextActionDoc->metadata_fields) ? $nextActionDoc->metadata_fields : [],
            'savedMeta' => is_array($nextSub?->metadata) ? $nextSub->metadata : [],
        ];
    }

    $miniCirc = 50.27;
    $ringOffset = round($miniCirc * (1 - $progress['percent'] / 100), 2);
@endphp

<div class="sp-enter space-y-4">
    {{-- Compact Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-zinc-200/75">
        <div class="space-y-0.5 min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-lg sm:text-xl font-bold text-zinc-900 tracking-tight">Pemberkasan Wisuda</h1>
                <span class="px-2 py-0.5 rounded-md bg-orange-50 text-[#FF4D00] text-[10.5px] font-semibold">Tahap 1</span>
                @if($isLocked)
                    <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10.5px] font-semibold">
                        Disahkan {{ $student->wisuda_finalized_at?->format('d M Y') }}
                    </span>
                @endif
            </div>
            <p class="text-xs text-zinc-500">
                Ikuti urutan persyaratan dari atas ke bawah. Berkas bersama otomatis berlaku untuk Pengambilan Ijazah.
            </p>
        </div>

        <div class="w-full sm:w-52 rounded-lg bg-white border border-zinc-200/90 px-3 py-2 shadow-[0_1px_2px_rgba(15,23,42,0.025)] flex-shrink-0 space-y-1.5">
            <div class="flex items-center justify-between text-[11px]">
                <span class="font-medium text-zinc-500">Progres Disetujui</span>
                <span class="font-semibold text-zinc-900 tabular-nums">{{ $progress['approved'] }}/{{ $progress['total'] }} <span class="text-zinc-400">({{ $progress['percent'] }}%)</span></span>
            </div>
            <div class="w-full h-1.5 rounded-full bg-zinc-100 overflow-hidden">
                <div class="h-full rounded-full transition-all duration-500 {{ $isLocked ? 'bg-emerald-500' : 'bg-[#FF4D00]' }}" style="width: {{ $progress['percent'] }}%"></div>
            </div>
        </div>
    </div>

    {{-- Next Action Strip (Sequential Upload Guide) --}}
    @if(!$isLocked && $nextActionDoc && $nextActionConfig)
        <div class="rounded-xl px-4 py-3 border flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 {{ $nextActionIsRevision ? 'bg-rose-50/75 border-rose-200' : 'bg-orange-50/65 border-orange-200/80' }}">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="px-2 py-0.5 rounded-md font-mono text-[11px] font-bold flex-shrink-0 {{ $nextActionIsRevision ? 'bg-rose-600 text-white' : 'bg-[#FF4D00] text-white' }}">
                    {{ str_pad((string) $nextActionNum, 2, '0', STR_PAD_LEFT) }}
                </span>
                <div class="min-w-0 text-xs">
                    <span class="font-semibold {{ $nextActionIsRevision ? 'text-rose-700' : 'text-[#C2410C]' }}">
                        {{ $nextActionIsRevision ? 'Prioritas Revisi:' : 'Langkah Berikutnya:' }}
                    </span>
                    <span class="font-bold text-zinc-900 ml-1">{{ $nextActionDoc->name }}</span>
                </div>
            </div>

            <button type="button" data-open-upload-modal data-upload-config="{{ json_encode($nextActionConfig) }}"
                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap cursor-pointer transition-colors self-start sm:self-center flex-shrink-0 {{ $nextActionIsRevision ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'sp-btn-primary' }}">
                <span>{{ $nextActionIsRevision ? 'Perbaiki Sekarang' : 'Unggah Sekarang' }}</span>
                <span aria-hidden="true">&rarr;</span>
            </button>
        </div>
    @endif

    {{-- Interactive Filter & Search Toolbar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5" id="wisudaFilterBar">
            @php
                $filters = [
                    ['key' => 'all', 'label' => 'Semua'],
                    ['key' => 'revision', 'label' => 'Revisi'],
                    ['key' => 'not_uploaded', 'label' => 'Belum'],
                    ['key' => 'pending', 'label' => 'Diproses'],
                    ['key' => 'approved', 'label' => 'Disetujui'],
                ];
            @endphp
            @foreach($filters as $f)
                <button type="button" data-filter="{{ $f['key'] }}"
                    class="sp-toolbar-btn {{ $f['key'] === 'all' ? 'is-active' : '' }}">
                    <span>{{ $f['label'] }}</span>
                    <span class="px-1.5 py-0.5 leading-none rounded text-[10px] font-semibold tabular-nums {{ $f['key'] === 'all' ? 'bg-white/20 text-white' : ($f['key'] === 'revision' && $counts['revision'] > 0 ? 'bg-rose-100 text-rose-700' : 'bg-zinc-100 text-zinc-500') }}" data-filter-badge="{{ $f['key'] }}">
                        {{ $counts[$f['key']] }}
                    </span>
                </button>
            @endforeach
        </div>

        <div class="relative sm:w-56 flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-zinc-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
            <input type="text" id="wisudaSearchInput" placeholder="Cari berkas..."
                class="sp-search-input w-full pl-8 pr-3 py-1.5 text-xs bg-white border border-zinc-200/95 rounded-lg text-zinc-800 placeholder-zinc-400 focus:outline-none focus:border-[#FF4D00] focus:ring-2 focus:ring-[#FF4D00]/10 transition-all">
        </div>
    </div>

    {{-- Compact Numbered 1-Column Document List Tray --}}
    <div class="sp-tray space-y-2.5">
        <div class="flex items-center justify-between gap-2 px-1">
            <div class="flex items-center gap-2 text-xs font-semibold text-zinc-800">
                <span class="w-2 h-2 rounded-full bg-[#FF4D00]"></span>
                <span>Daftar Persyaratan Wisuda</span>
            </div>
            <span class="text-[11px] font-semibold text-zinc-600 tabular-nums"><span id="wisudaVisibleCount">{{ $documents->count() }}</span> berkas</span>
        </div>

        <div class="space-y-2" id="wisudaDocList">
            @forelse($documents as $doc)
                @include('student_portal._document_card', [
                    'doc' => $doc,
                    'sub' => $submissions->get($doc->id),
                    'isLocked' => $isLocked,
                    'index' => $loop->iteration,
                ])
            @empty
                <div class="sp-item p-8 text-center text-xs text-zinc-500">
                    Belum ada daftar persyaratan dokumen wisuda yang aktif.
                </div>
            @endforelse
        </div>

        <div id="wisudaFilterEmpty" class="hidden sp-item p-8 text-center text-xs text-zinc-500">
            Tidak ada berkas yang cocok dengan filter atau kata kunci pencarian.
        </div>
    </div>
</div>

@include('student_portal._upload_modal')

<script>
    (() => {
        const filterBtns = document.querySelectorAll('#wisudaFilterBar [data-filter]');
        const searchInput = document.getElementById('wisudaSearchInput');
        const cards = document.querySelectorAll('#wisudaDocList [data-doc-card]');
        const emptyEl = document.getElementById('wisudaFilterEmpty');
        const countEl = document.getElementById('wisudaVisibleCount');
        const revisionCount = {{ $counts['revision'] }};
        let activeFilter = 'all';

        function applyFilters() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            let visible = 0;

            cards.forEach(card => {
                const status = card.dataset.status || '';
                const text = card.dataset.search || '';
                const matchFilter = activeFilter === 'all' || status === activeFilter;
                const matchSearch = !q || text.includes(q);
                const show = matchFilter && matchSearch;
                card.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            if (countEl) countEl.textContent = visible;
            if (emptyEl && cards.length > 0) {
                emptyEl.classList.toggle('hidden', visible > 0);
            }
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                activeFilter = btn.dataset.filter;
                filterBtns.forEach(b => {
                    const isAct = b === btn;
                    b.classList.toggle('is-active', isAct);
                    const badge = b.querySelector('[data-filter-badge]');
                    if (badge) {
                        const key = badge.getAttribute('data-filter-badge');
                        if (isAct) {
                            badge.className = 'px-1.5 py-0.5 leading-none rounded text-[10px] font-semibold tabular-nums bg-white/20 text-white';
                        } else if (key === 'revision' && revisionCount > 0) {
                            badge.className = 'px-1.5 py-0.5 leading-none rounded text-[10px] font-semibold tabular-nums bg-rose-100 text-rose-700';
                        } else {
                            badge.className = 'px-1.5 py-0.5 leading-none rounded text-[10px] font-semibold tabular-nums bg-zinc-100 text-zinc-500';
                        }
                    }
                });
                applyFilters();
            });
        });

        searchInput?.addEventListener('input', applyFilters);
    })();
</script>
@endsection
