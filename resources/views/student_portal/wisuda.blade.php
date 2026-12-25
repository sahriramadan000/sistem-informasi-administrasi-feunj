@extends('student_portal.layout')

@section('title', 'Pemberkasan Wisuda')

@section('content')
@php
    $counts = ['all' => $documents->count(), 'revision' => 0, 'not_uploaded' => 0, 'pending' => 0, 'approved' => 0];

    foreach ($documents as $d) {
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
        {{-- Top Section: Colored Wave Hero --}}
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
                        <linearGradient id="spWisudaWave1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.16" />
                            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.03" />
                        </linearGradient>
                        <linearGradient id="spWisudaWave2" x1="100%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.12" />
                            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.02" />
                        </linearGradient>
                    </defs>

                    <path d="M290 200 C370 135 470 160 565 100 C645 50 715 20 800 36 L800 200 Z" fill="url(#spWisudaWave2)" />
                    <path d="M410 200 C480 162 548 128 622 135 C696 142 742 98 800 76 L800 200 Z" fill="url(#spWisudaWave1)" />
                    <path d="M240 200 C345 108 455 148 560 80 C640 28 720 12 800 24" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2" />
                    <path d="M325 200 C420 132 510 160 605 106 C675 66 740 46 800 56" fill="none" stroke="rgba(255,255,255,0.16)" stroke-width="1" />
                    <path d="M435 200 C510 160 578 118 655 126 C715 132 762 100 800 88" fill="none" stroke="rgba(255,255,255,0.14)" stroke-width="1" stroke-dasharray="4 5" />
                </svg>
            </div>

            <div class="relative z-10 space-y-1 min-w-0">
                <p class="hidden sm:block text-[11px] font-medium text-white/75">
                    Portal Mahasiswa <span class="mx-1.5 text-white/45">/</span> <span class="text-white font-semibold">Pemberkasan Wisuda</span>
                </p>
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl font-extrabold text-white tracking-tight">Pemberkasan Wisuda</h1>
                    @if($isLocked)
                        <span class="px-2.5 py-0.5 rounded-full bg-white/20 border border-white/25 text-white text-[11px] font-semibold backdrop-blur-sm">
                            Disahkan {{ $student->wisuda_finalized_at?->format('d M Y') }}
                        </span>
                    @endif
                </div>
                <p class="text-xs text-white/85">
                    Ikuti urutan persyaratan dari atas ke bawah. Berkas bersama otomatis berlaku untuk Pengambilan Ijazah.
                </p>
            </div>
        </div>

        {{-- Integrated Footer: Filter Pills + Search Input --}}
        <div class="px-4 sm:px-6 py-2.5 bg-slate-50/90 border-t border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
            <div class="flex items-center gap-1 overflow-x-auto pb-0.5 sm:pb-0" id="wisudaFilterBar">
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
                <input type="text" id="wisudaSearchInput" placeholder="Cari berkas..."
                    class="sp-search-input w-full pl-8 pr-3 py-2 sm:py-1.5 text-xs bg-white border border-slate-200/90 rounded-xl text-slate-800 placeholder-slate-400 shadow-2xs focus:outline-none focus:border-[#FF6A2B] focus:ring-2 focus:ring-[#FF4D00]/10 transition-all">
            </div>
        </div>
    </div>

    {{-- Section Label Row --}}
    <div class="flex items-center justify-between px-1 text-xs">
        <span class="font-bold text-slate-700">Daftar Persyaratan Wisuda</span>
        <span class="font-semibold text-slate-500 tabular-nums"><span id="wisudaVisibleCount">{{ $documents->count() }}</span> berkas</span>
    </div>

    {{-- Floating 1-Column Numbered Document Cards --}}
    <div class="space-y-3" id="wisudaDocList">
        @forelse($documents as $doc)
            @include('student_portal._document_card', [
                'doc' => $doc,
                'sub' => $submissions->get($doc->id),
                'isLocked' => $isLocked,
                'index' => $loop->iteration,
            ])
        @empty
            <div class="sp-surface p-10 text-center text-xs text-slate-500">
                Belum ada daftar persyaratan dokumen wisuda yang aktif.
            </div>
        @endforelse
    </div>

    <div id="wisudaFilterEmpty" class="hidden sp-surface p-10 text-center text-xs text-slate-500">
        Tidak ada berkas yang cocok dengan filter atau kata kunci pencarian.
    </div>
</div>

@include('student_portal._upload_modal')
@include('student_portal._preview_modal')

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
@endsection
