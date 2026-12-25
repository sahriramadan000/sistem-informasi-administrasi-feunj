@extends('student_portal.layout')

@section('title', 'Pusat Unduhan Template Dokumen')

@section('content')
@php
    $hasAnyTemplate = $templates->isNotEmpty();
    $totalTemplates = $templates->count();

    $extCounts = $templates->groupBy(function ($doc) {
        $fileName = $doc->template_original_name ?: basename($doc->template_path);
        return strtoupper(pathinfo($fileName, PATHINFO_EXTENSION) ?: 'FILE');
    })->map->count()->sortKeys();
@endphp

<div class="sp-enter space-y-4">
    {{-- Unified Hero Header Card with Integrated Format Filter & Search Footer --}}
    <div class="sp-surface overflow-hidden">
        <div class="relative overflow-hidden px-4 py-4 sm:px-6 sm:py-5 text-white"
            style="background: linear-gradient(135deg, #FF6226 0%, #EA4A0A 52%, #C93300 100%);">
            {{-- Decorative Ambient Glow & Asymmetric Silk Waves --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <div class="absolute -top-16 -right-12 w-72 h-72 rounded-full"
                    style="background: radial-gradient(circle, rgba(255,214,170,0.3) 0%, rgba(255,214,170,0) 70%);"></div>
                <div class="absolute -bottom-20 -left-12 w-60 h-60 rounded-full"
                    style="background: radial-gradient(circle, rgba(255,255,255,0.14) 0%, rgba(255,255,255,0) 72%);"></div>

                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 800 200" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="spTemplateWave1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.16" />
                            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.03" />
                        </linearGradient>
                        <linearGradient id="spTemplateWave2" x1="100%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.12" />
                            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.02" />
                        </linearGradient>
                    </defs>

                    <path d="M290 200 C370 135 470 160 565 100 C645 50 715 20 800 36 L800 200 Z" fill="url(#spTemplateWave2)" />
                    <path d="M410 200 C480 162 548 128 622 135 C696 142 742 98 800 76 L800 200 Z" fill="url(#spTemplateWave1)" />
                    <path d="M240 200 C345 108 455 148 560 80 C640 28 720 12 800 24" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2" />
                    <path d="M325 200 C420 132 510 160 605 106 C675 66 740 46 800 56" fill="none" stroke="rgba(255,255,255,0.16)" stroke-width="1" />
                    <path d="M435 200 C510 160 578 118 655 126 C715 132 762 100 800 88" fill="none" stroke="rgba(255,255,255,0.14)" stroke-width="1" stroke-dasharray="4 5" />
                </svg>
            </div>

            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1 min-w-0 flex-1">
                    <p class="hidden sm:block text-[11px] font-medium text-white/75">
                        Portal Mahasiswa <span class="mx-1.5 text-white/45">/</span> <span class="text-white font-semibold">Template Dokumen</span>
                    </p>
                    <div class="flex items-center justify-between gap-2">
                        <h1 class="text-xl font-extrabold text-white tracking-tight">Template Dokumen</h1>
                        <span class="sm:hidden inline-flex items-center px-2.5 py-0.5 rounded-full bg-white/15 border border-white/25 text-[11px] font-semibold text-white backdrop-blur-sm tabular-nums flex-shrink-0">
                            {{ $totalTemplates }} file
                        </span>
                    </div>
                    <p class="text-xs text-white/85">
                        Pratinjau dan unduh formulir resmi FEB UNJ untuk keperluan wisuda maupun pengambilan ijazah.
                    </p>
                </div>

                <span class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/15 border border-white/25 text-xs font-medium text-white/90 backdrop-blur-sm self-center flex-shrink-0">
                    <span class="font-bold text-white tabular-nums">{{ $totalTemplates }}</span> file tersedia
                </span>
            </div>
        </div>

        @if($hasAnyTemplate)
            {{-- Integrated Footer: Format Filters + Search Input --}}
            <div class="px-4 sm:px-6 py-2.5 bg-slate-50/90 border-t border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                <div class="flex items-center gap-1 overflow-x-auto pb-0.5 sm:pb-0" id="tplFilterBar">
                    <button type="button" data-tpl-filter="all"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap cursor-pointer border transition-all bg-white text-[#D93F00] border-[#FF6A2B]/40 shadow-2xs">
                        <span>Semua</span>
                        <span class="px-1.5 py-0.5 leading-none rounded-md text-[10px] font-bold tabular-nums bg-[#FFF3EC] text-[#D93F00]" data-tpl-badge>{{ $totalTemplates }}</span>
                    </button>

                    @if($extCounts->count() > 1)
                        @foreach($extCounts as $extKey => $extTotal)
                            <button type="button" data-tpl-filter="{{ strtolower($extKey) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap cursor-pointer border transition-all bg-transparent text-slate-500 border-transparent hover:bg-white/70 hover:text-slate-800">
                                <span>{{ $extKey }}</span>
                                <span class="px-1.5 py-0.5 leading-none rounded-md text-[10px] font-bold tabular-nums bg-slate-200/70 text-slate-500" data-tpl-badge>{{ $extTotal }}</span>
                            </button>
                        @endforeach
                    @endif
                </div>

                <div class="relative sm:w-56 flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input type="text" id="tplSearchInput" placeholder="Cari template..."
                        class="sp-search-input w-full pl-8 pr-3 py-2 sm:py-1.5 text-xs bg-white border border-slate-200/90 rounded-xl text-slate-800 placeholder-slate-400 shadow-2xs focus:outline-none focus:border-[#FF6A2B] focus:ring-2 focus:ring-[#FF4D00]/10 transition-all">
                </div>
            </div>
        @endif
    </div>

    @if(!$hasAnyTemplate)
        <div class="sp-surface p-10 text-center space-y-1">
            <p class="text-sm font-bold text-slate-800">Belum ada template dokumen yang tersedia</p>
            <p class="text-xs text-slate-500">Template otomatis tampil di sini saat Bagian Akademik melampirkan formulir pada persyaratan dokumen.</p>
        </div>
    @else
        {{-- Section Label Row --}}
        <div class="flex items-center justify-between px-1 text-xs">
            <span class="font-bold text-slate-700">Daftar Formulir &amp; Template Resmi</span>
            <span class="font-semibold text-slate-500 tabular-nums"><span id="tplVisibleCount">{{ $totalTemplates }}</span> file</span>
        </div>

        {{-- Unified Deduplicated Template Grid (Preview-First Modal Flow) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5" id="tplGrid">
            @foreach($templates as $doc)
                @php
                    $rowNum = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                    $fileName = $doc->template_original_name ?: basename($doc->template_path);
                    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION) ?: 'file');
                    $extUpper = strtoupper($ext);
                    $isPdf = $ext === 'pdf';
                    $descText = trim($doc->description ?? '');
                    $search = strtolower(trim($doc->name . ' ' . $fileName . ' ' . $descText . ' ' . $extUpper));
                    $tplPreviewConfig = [
                        'title' => $doc->name,
                        'filename' => $fileName,
                        'ext' => $ext,
                        'mime' => $isPdf ? 'application/pdf' : '',
                        'sizeLabel' => null,
                        'uploadedAt' => null,
                        'statusLabel' => $extUpper,
                        'statusClass' => 'bg-slate-100 text-slate-700',
                        'revisionNote' => null,
                        'previewUrl' => route('student.documents.template.preview', $doc),
                        'downloadUrl' => route('student.documents.template', $doc),
                        'isGdrive' => false,
                        'gdriveFileId' => null,
                    ];
                @endphp
                <div class="group sp-surface sp-surface-hover overflow-hidden flex flex-col justify-between"
                    data-tpl-card data-tpl-ext="{{ $ext }}" data-tpl-search="{{ $search }}">
                    {{-- Upper Card Body --}}
                    <div class="p-4 sm:p-5 flex items-start gap-3.5 min-w-0">
                        <span class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-slate-100 text-slate-900 ring-1 ring-slate-200/80 group-hover:bg-slate-200/80 group-hover:ring-slate-300/80 flex items-center justify-center flex-shrink-0 transition-colors" aria-hidden="true">
                            @if($isPdf)
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                    <polyline points="14 2 14 8 20 8" />
                                    <path d="M9 15v-2h1.5a1 1 0 0 1 0 2H9zm4 0v-2m0 0h1.2a1 1 0 0 1 0 2H13m4-2h-1.2v2m0-1h1" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                            @endif
                        </span>

                        <div class="min-w-0 space-y-1 flex-1">
                            <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400 tabular-nums">
                                {{ $rowNum }} &middot; {{ $extUpper }}
                            </p>
                            <h3 class="text-[14px] font-bold text-slate-900 leading-snug">{{ $doc->name }}</h3>
                            @if($descText)
                                <p class="text-xs text-slate-500 line-clamp-1">{{ $descText }}</p>
                            @endif
                        </div>
                    </div>

                    {{-- Full-Bleed Footer with Filename & Preview Trigger --}}
                    <div class="px-4 sm:px-5 py-2.5 bg-slate-50/90 border-t border-slate-200/70 flex items-center justify-between gap-2.5">
                        <span class="text-[11px] font-medium text-slate-500 truncate min-w-0" title="{{ $fileName }}">{{ $fileName }}</span>
                        <button type="button" data-open-preview-modal data-preview-config="{{ json_encode($tplPreviewConfig) }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 sm:py-1.5 rounded-xl bg-slate-900 hover:bg-[#EA580C] text-white text-xs font-semibold whitespace-nowrap flex-shrink-0 transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Pratinjau</span>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <div id="tplFilterEmpty" class="hidden sp-surface p-10 text-center text-xs text-slate-500">
            Tidak ada template yang cocok dengan filter atau kata kunci pencarian.
        </div>
    @endif
</div>

@include('student_portal._preview_modal')

@if($hasAnyTemplate)
<script>
    (() => {
        const filterBtns = document.querySelectorAll('#tplFilterBar [data-tpl-filter]');
        const searchInput = document.getElementById('tplSearchInput');
        const cards = document.querySelectorAll('#tplGrid [data-tpl-card]');
        const emptyEl = document.getElementById('tplFilterEmpty');
        const countEl = document.getElementById('tplVisibleCount');
        let activeExt = 'all';

        function applyTplFilters() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            let visible = 0;

            cards.forEach(card => {
                const matchExt = activeExt === 'all' || (card.dataset.tplExt || '') === activeExt;
                const matchSearch = !q || (card.dataset.tplSearch || '').includes(q);
                const show = matchExt && matchSearch;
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
                activeExt = btn.dataset.tplFilter;
                filterBtns.forEach(b => {
                    const isAct = b === btn;
                    b.className = isAct
                        ? 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap cursor-pointer border transition-all bg-white text-[#D93F00] border-[#FF6A2B]/40 shadow-2xs'
                        : 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap cursor-pointer border transition-all bg-transparent text-slate-500 border-transparent hover:bg-white/70 hover:text-slate-800';
                    const badge = b.querySelector('[data-tpl-badge]');
                    if (badge) {
                        badge.className = isAct
                            ? 'px-1.5 py-0.5 leading-none rounded-md text-[10px] font-bold tabular-nums bg-[#FFF3EC] text-[#D93F00]'
                            : 'px-1.5 py-0.5 leading-none rounded-md text-[10px] font-bold tabular-nums bg-slate-200/70 text-slate-500';
                    }
                });
                applyTplFilters();
            });
        });

        searchInput?.addEventListener('input', applyTplFilters);
    })();
</script>
@endif
@endsection
