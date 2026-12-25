@extends('student_portal.layout')

@section('title', 'Pengambilan Ijazah & Transkrip')

@section('content')
@php
    $counts = ['all' => $activeDocs->count(), 'revision' => 0, 'not_uploaded' => 0, 'pending' => 0, 'approved' => 0];

    foreach ($activeDocs as $d) {
        $s = $submissions->get($d->id);
        $softSt = $s?->softcopy_status ?? 'not_uploaded';

        if ($s && $s->isFullyApproved($d)) {
            $counts['approved']++;
        } elseif ($s && $s->needsRevision($d)) {
            $counts['revision']++;
        } elseif ($s && $d->requiresUpload() && $softSt !== 'not_uploaded') {
            $counts['pending']++;
        } else {
            $counts['not_uploaded']++;
        }
    }
@endphp

<div class="sp-enter space-y-4">
    {{-- Unified Hero Header Card with Integrated Filter & Search Footer --}}
    <div class="sp-surface overflow-hidden">
        {{-- Top Section: Colored Wave Hero + Receipt CTA (if unlocked) --}}
        <div class="relative overflow-hidden px-4 py-4 sm:px-6 sm:py-5 text-white"
            style="background: {{ $isLocked ? 'linear-gradient(135deg, #10B981 0%, #059669 55%, #047857 100%)' : 'linear-gradient(135deg, #FF6226 0%, #EA4A0A 52%, #C93300 100%)' }};">
            {{-- Decorative Ambient Glow & Asymmetric Silk Waves --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <div class="absolute -top-16 -right-12 w-72 h-72 rounded-full"
                    style="background: radial-gradient(circle, rgba(255,214,170,0.3) 0%, rgba(255,214,170,0) 70%);"></div>
                <div class="absolute -bottom-20 -left-12 w-60 h-60 rounded-full"
                    style="background: radial-gradient(circle, rgba(255,255,255,0.14) 0%, rgba(255,255,255,0) 72%);"></div>

                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 800 200" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="spIjazahWave1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.16" />
                            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.03" />
                        </linearGradient>
                        <linearGradient id="spIjazahWave2" x1="100%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.12" />
                            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.02" />
                        </linearGradient>
                    </defs>

                    <path d="M290 200 C370 135 470 160 565 100 C645 50 715 20 800 36 L800 200 Z" fill="url(#spIjazahWave2)" />
                    <path d="M410 200 C480 162 548 128 622 135 C696 142 742 98 800 76 L800 200 Z" fill="url(#spIjazahWave1)" />
                    <path d="M240 200 C345 108 455 148 560 80 C640 28 720 12 800 24" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2" />
                    <path d="M325 200 C420 132 510 160 605 106 C675 66 740 46 800 56" fill="none" stroke="rgba(255,255,255,0.16)" stroke-width="1" />
                    <path d="M435 200 C510 160 578 118 655 126 C715 132 762 100 800 88" fill="none" stroke="rgba(255,255,255,0.14)" stroke-width="1" stroke-dasharray="4 5" />
                </svg>
            </div>

            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1 min-w-0">
                    <p class="hidden sm:block text-[11px] font-medium text-white/75">
                        Portal Mahasiswa <span class="mx-1.5 text-white/45">/</span> <span class="text-white font-semibold">Pengambilan Ijazah</span>
                    </p>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl font-extrabold text-white tracking-tight">Pengambilan Ijazah &amp; Transkrip</h1>
                        @if($isLocked)
                            <span class="px-2.5 py-0.5 rounded-full bg-white/20 border border-white/25 text-white text-[11px] font-semibold backdrop-blur-sm">
                                Disahkan {{ $student->ijazah_finalized_at?->format('d M Y') }}
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-white/85">
                        Dokumen wisuda yang sudah disetujui otomatis terpenuhi. Cukup lengkapi berkas tambahan di bawah.
                    </p>
                </div>

                @if($student->canDownloadIjazahReceipt())
                    <a href="{{ route('student.ijazah.receipt') }}" target="_blank"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 sm:self-center flex-shrink-0 px-4 py-2.5 sm:py-2 rounded-xl bg-white hover:bg-emerald-50 text-[#047857] text-xs font-bold whitespace-nowrap transition-colors shadow-xs">
                        <span>Cetak Tanda Terima PDF</span>
                    </a>
                @endif
            </div>
        </div>

        @if($activeDocs->isNotEmpty())
            {{-- Integrated Footer: Filter Pills + Search Input --}}
            <div class="px-4 sm:px-6 py-2.5 bg-slate-50/90 border-t border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                <div class="flex items-center gap-1 overflow-x-auto pb-0.5 sm:pb-0" id="ijazahFilterBar">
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
                        @php $isInitialActive = $f['key'] === 'all'; @endphp
                        <button type="button" data-filter="{{ $f['key'] }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap cursor-pointer border transition-all {{ $isInitialActive ? 'bg-white text-[#D93F00] border-[#FF6A2B]/40 shadow-2xs' : 'bg-transparent text-slate-500 border-transparent hover:bg-white/70 hover:text-slate-800' }}">
                            <span>{{ $f['label'] }}</span>
                            <span class="px-1.5 py-0.5 leading-none rounded-md text-[10px] font-bold tabular-nums {{ $isInitialActive ? 'bg-[#FFF3EC] text-[#D93F00]' : ($f['key'] === 'revision' && $counts['revision'] > 0 ? 'bg-[#FFF0F3] text-[#BE123C]' : 'bg-slate-200/70 text-slate-500') }}" data-filter-badge="{{ $f['key'] }}">
                                {{ $counts[$f['key']] }}
                            </span>
                        </button>
                    @endforeach
                </div>

                <div class="relative sm:w-56 flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input type="text" id="ijazahSearchInput" placeholder="Cari berkas..."
                        class="sp-search-input w-full pl-8 pr-3 py-2 sm:py-1.5 text-xs bg-white border border-slate-200/90 rounded-xl text-slate-800 placeholder-slate-400 shadow-2xs focus:outline-none focus:border-[#FF6A2B] focus:ring-2 focus:ring-[#FF4D00]/10 transition-all">
                </div>
            </div>
        @endif
    </div>

    {{-- Auto-Reuse Card --}}
    @if($reusedDocs->isNotEmpty())
        <details class="sp-surface px-4 py-3.5 sm:px-5 text-xs" open>
            <summary class="cursor-pointer font-bold text-slate-800 flex items-center justify-between gap-2 list-none">
                <span class="flex items-center gap-2.5">
                    <span class="w-6 h-6 rounded-lg bg-[#ECFDF5] text-[#047857] inline-flex items-center justify-center flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </span>
                    <span>{{ $reusedDocs->count() }} Dokumen Terpenuhi Otomatis dari Wisuda</span>
                </span>
                <span class="hidden sm:inline-flex px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-semibold whitespace-nowrap hover:bg-slate-200/70 transition-colors">Tampilkan / Tutup</span>
                <span class="sm:hidden w-7 h-7 rounded-lg bg-slate-100 text-slate-500 inline-flex items-center justify-center flex-shrink-0" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </span>
            </summary>
            <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-2">
                @foreach($reusedDocs as $rDoc)
                    @php $rSub = $submissions->get($rDoc->id); @endphp
                    <div class="rounded-xl bg-slate-50/80 border border-slate-200/70 px-3.5 py-2.5 flex items-center justify-between gap-2">
                        <span class="font-semibold text-slate-800 truncate">{{ $rDoc->name }}</span>
                        @if($rSub && ($rSub->local_temp_path || $rSub->gdrive_web_view_link))
                            @php
                                $rFilename = $rSub->original_filename ?: basename($rSub->local_temp_path ?? '');
                                $rPreviewConfig = [
                                    'title' => $rDoc->name,
                                    'filename' => $rFilename,
                                    'ext' => strtolower(pathinfo($rFilename, PATHINFO_EXTENSION)),
                                    'mime' => $rSub->mime_type,
                                    'sizeLabel' => $rSub->file_size
                                        ? ($rSub->file_size >= 1048576
                                            ? number_format($rSub->file_size / 1048576, 1) . ' MB'
                                            : max(1, (int) round($rSub->file_size / 1024)) . ' KB')
                                        : null,
                                    'uploadedAt' => $rSub->uploaded_at?->format('d M Y, H:i'),
                                    'statusLabel' => 'Disetujui',
                                    'statusClass' => 'bg-[#ECFDF5] text-[#047857]',
                                    'revisionNote' => null,
                                    'previewUrl' => route('student.submissions.preview', $rSub),
                                    'isGdrive' => $rSub->sync_status === 'synced' && !empty($rSub->gdrive_web_view_link),
                                    'gdriveFileId' => $rSub->gdrive_file_id,
                                ];
                            @endphp
                            <button type="button" data-open-preview-modal data-preview-config="{{ json_encode($rPreviewConfig) }}"
                                class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#047857] hover:underline whitespace-nowrap cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>Lihat</span>
                            </button>
                        @else
                            <span class="px-2 py-0.5 rounded-lg bg-[#ECFDF5] text-[#047857] text-[10.5px] font-semibold">Valid</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </details>
    @endif

    {{-- Section Label Row --}}
    <div class="flex items-center justify-between px-1 text-xs">
        <span class="font-bold text-slate-700">Dokumen Tambahan Pengambilan Ijazah</span>
        <span class="font-semibold text-slate-500 tabular-nums"><span id="ijazahVisibleCount">{{ $activeDocs->count() }}</span> berkas</span>
    </div>

    {{-- Floating 1-Column Numbered Document Cards --}}
    <div class="space-y-3" id="ijazahDocList">
        @forelse($activeDocs as $doc)
            @include('student_portal._document_card', [
                'doc' => $doc,
                'sub' => $submissions->get($doc->id),
                'isLocked' => $isLocked,
                'index' => $loop->iteration,
            ])
        @empty
            <div class="sp-surface p-10 text-center text-xs font-semibold text-[#047857]">
                Seluruh dokumen persyaratan Pengambilan Ijazah Anda telah terpenuhi!
            </div>
        @endforelse
    </div>

    <div id="ijazahFilterEmpty" class="hidden sp-surface p-10 text-center text-xs text-slate-500">
        Tidak ada berkas yang cocok dengan filter atau kata kunci pencarian.
    </div>
</div>

@include('student_portal._upload_modal')
@include('student_portal._preview_modal')

@if($activeDocs->isNotEmpty())
<script>
    (() => {
        const filterBtns = document.querySelectorAll('#ijazahFilterBar [data-filter]');
        const searchInput = document.getElementById('ijazahSearchInput');
        const cards = document.querySelectorAll('#ijazahDocList [data-doc-card]');
        const emptyEl = document.getElementById('ijazahFilterEmpty');
        const countEl = document.getElementById('ijazahVisibleCount');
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
                    b.className = isAct
                        ? 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap cursor-pointer border transition-all bg-white text-[#D93F00] border-[#FF6A2B]/40 shadow-2xs'
                        : 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap cursor-pointer border transition-all bg-transparent text-slate-500 border-transparent hover:bg-white/70 hover:text-slate-800';
                    const badge = b.querySelector('[data-filter-badge]');
                    if (badge) {
                        const key = badge.getAttribute('data-filter-badge');
                        if (isAct) {
                            badge.className = 'px-1.5 py-0.5 leading-none rounded-md text-[10px] font-bold tabular-nums bg-[#FFF3EC] text-[#D93F00]';
                        } else if (key === 'revision' && revisionCount > 0) {
                            badge.className = 'px-1.5 py-0.5 leading-none rounded-md text-[10px] font-bold tabular-nums bg-[#FFF0F3] text-[#BE123C]';
                        } else {
                            badge.className = 'px-1.5 py-0.5 leading-none rounded-md text-[10px] font-bold tabular-nums bg-slate-200/70 text-slate-500';
                        }
                    }
                });
                applyFilters();
            });
        });

        searchInput?.addEventListener('input', applyFilters);
    })();
</script>
@endif
@endsection
