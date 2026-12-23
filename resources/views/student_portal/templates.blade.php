@extends('student_portal.layout')

@section('title', 'Pusat Unduhan Template Dokumen')

@section('content')
@php
    $hasAnyTemplate = $wisudaTemplates->isNotEmpty() || $ijazahTemplates->isNotEmpty();
    $totalTemplates = $wisudaTemplates->count() + $ijazahTemplates->count();
@endphp

<div class="sp-enter space-y-4">
    {{-- Compact Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-zinc-200/75">
        <div class="space-y-0.5 min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-lg sm:text-xl font-bold text-zinc-900 tracking-tight">Template Dokumen</h1>
                <span class="px-2 py-0.5 rounded-md bg-orange-50 text-[#FF4D00] text-[10.5px] font-semibold">Formulir Resmi</span>
            </div>
            <p class="text-xs text-zinc-500">
                Unduh formulir resmi FEB UNJ, isi sesuai petunjuk, lalu unggah kembali pada halaman pemberkasan.
            </p>
        </div>

        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-zinc-200/90 text-xs font-medium text-zinc-600 self-start sm:self-center flex-shrink-0">
            <span class="font-bold text-zinc-900 tabular-nums">{{ $totalTemplates }}</span> file tersedia
        </span>
    </div>

    @if(!$hasAnyTemplate)
        <div class="sp-tray">
            <div class="sp-item p-10 text-center space-y-1">
                <p class="text-sm font-semibold text-zinc-800">Belum ada template dokumen yang tersedia</p>
                <p class="text-xs text-zinc-500">Template otomatis tampil di sini saat Bagian Akademik melampirkan formulir pada persyaratan dokumen.</p>
            </div>
        </div>
    @else
        {{-- Interactive Filter & Search Toolbar --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
            <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5" id="tplFilterBar">
                <button type="button" data-tpl-filter="all" class="sp-toolbar-btn is-active">
                    <span>Semua</span>
                    <span class="px-1.5 py-0.5 leading-none rounded text-[10px] font-semibold tabular-nums bg-white/20 text-white" data-tpl-badge>{{ $totalTemplates }}</span>
                </button>
                @if($wisudaTemplates->isNotEmpty())
                    <button type="button" data-tpl-filter="wisuda" class="sp-toolbar-btn">
                        <span>Wisuda</span>
                        <span class="px-1.5 py-0.5 leading-none rounded text-[10px] font-semibold tabular-nums bg-zinc-100 text-zinc-500" data-tpl-badge>{{ $wisudaTemplates->count() }}</span>
                    </button>
                @endif
                @if($ijazahTemplates->isNotEmpty())
                    <button type="button" data-tpl-filter="ijazah" class="sp-toolbar-btn">
                        <span>Ijazah</span>
                        <span class="px-1.5 py-0.5 leading-none rounded text-[10px] font-semibold tabular-nums bg-zinc-100 text-zinc-500" data-tpl-badge>{{ $ijazahTemplates->count() }}</span>
                    </button>
                @endif
            </div>

            <div class="relative sm:w-56 flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-zinc-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text" id="tplSearchInput" placeholder="Cari template..."
                    class="sp-search-input w-full pl-8 pr-3 py-1.5 text-xs bg-white border border-zinc-200/95 rounded-lg text-zinc-800 placeholder-zinc-400 focus:outline-none focus:border-[#FF4D00] focus:ring-2 focus:ring-[#FF4D00]/10 transition-all">
            </div>
        </div>

        {{-- Wisuda Templates Tray --}}
        @if($wisudaTemplates->isNotEmpty())
            <div class="sp-tray space-y-2.5" data-tpl-section="wisuda">
                <div class="flex items-center justify-between px-1">
                    <div class="flex items-center gap-2 text-xs font-semibold text-zinc-800">
                        <span class="w-2 h-2 rounded-full bg-[#FF4D00]"></span>
                        <span>Template Pemberkasan Wisuda</span>
                    </div>
                    <span class="text-[11px] font-medium text-zinc-500 tabular-nums">{{ $wisudaTemplates->count() }} file</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($wisudaTemplates as $doc)
                        @php
                            $fileName = $doc->template_original_name ?: basename($doc->template_path);
                            $ext = strtoupper(pathinfo($fileName, PATHINFO_EXTENSION) ?: 'FILE');
                            $isPdf = $ext === 'PDF';
                            $search = strtolower(trim($doc->name . ' ' . $fileName));
                        @endphp
                        <div class="sp-item sp-item-interactive p-3.5 flex flex-col justify-between gap-3" data-tpl-card data-tpl-search="{{ $search }}">
                            <div class="flex items-start justify-between gap-2.5">
                                <div class="flex items-start gap-2.5 min-w-0">
                                    <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 {{ $isPdf ? 'bg-rose-50 text-rose-600' : 'bg-sky-50 text-sky-600' }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0 space-y-1">
                                        <h3 class="text-[13px] font-semibold text-zinc-900 leading-snug">{{ $doc->name }}</h3>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-semibold {{ $isPdf ? 'bg-rose-50 text-rose-700' : 'bg-sky-50 text-sky-700' }}">{{ $ext }}</span>
                                            @if($doc->stage === \App\Models\RequirementDocument::STAGE_BOTH)
                                                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-medium bg-emerald-50 text-emerald-700">Auto-Reuse</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="sp-divider-dashed pt-2.5 flex items-center justify-between gap-2">
                                <span class="text-[11px] text-zinc-500 truncate min-w-0" title="{{ $fileName }}">{{ $fileName }}</span>
                                <a href="{{ route('student.documents.template', $doc) }}"
                                    class="sp-btn-primary inline-flex items-center gap-1 px-3 py-1.5 text-[11px] font-semibold rounded-lg whitespace-nowrap flex-shrink-0 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                    Unduh
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Ijazah Templates Tray --}}
        @if($ijazahTemplates->isNotEmpty())
            <div class="sp-tray space-y-2.5" data-tpl-section="ijazah">
                <div class="flex items-center justify-between px-1">
                    <div class="flex items-center gap-2 text-xs font-semibold text-zinc-800">
                        <span class="w-2 h-2 rounded-full bg-zinc-700"></span>
                        <span>Template Pengambilan Ijazah</span>
                    </div>
                    <span class="text-[11px] font-medium text-zinc-500 tabular-nums">{{ $ijazahTemplates->count() }} file</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($ijazahTemplates as $doc)
                        @php
                            $fileName = $doc->template_original_name ?: basename($doc->template_path);
                            $ext = strtoupper(pathinfo($fileName, PATHINFO_EXTENSION) ?: 'FILE');
                            $isPdf = $ext === 'PDF';
                            $search = strtolower(trim($doc->name . ' ' . $fileName));
                        @endphp
                        <div class="sp-item sp-item-interactive p-3.5 flex flex-col justify-between gap-3" data-tpl-card data-tpl-search="{{ $search }}">
                            <div class="flex items-start justify-between gap-2.5">
                                <div class="flex items-start gap-2.5 min-w-0">
                                    <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 {{ $isPdf ? 'bg-rose-50 text-rose-600' : 'bg-sky-50 text-sky-600' }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0 space-y-1">
                                        <h3 class="text-[13px] font-semibold text-zinc-900 leading-snug">{{ $doc->name }}</h3>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-semibold {{ $isPdf ? 'bg-rose-50 text-rose-700' : 'bg-sky-50 text-sky-700' }}">{{ $ext }}</span>
                                            @if($doc->stage === \App\Models\RequirementDocument::STAGE_BOTH)
                                                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-medium bg-emerald-50 text-emerald-700">Auto-Reuse</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="sp-divider-dashed pt-2.5 flex items-center justify-between gap-2">
                                <span class="text-[11px] text-zinc-500 truncate min-w-0" title="{{ $fileName }}">{{ $fileName }}</span>
                                <a href="{{ route('student.documents.template', $doc) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-[11px] font-semibold text-white bg-zinc-900 hover:bg-zinc-800 rounded-lg whitespace-nowrap flex-shrink-0 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                    Unduh
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div id="tplFilterEmpty" class="hidden sp-tray">
            <div class="sp-item p-8 text-center text-xs text-zinc-500">
                Tidak ada template yang cocok dengan kata kunci pencarian.
            </div>
        </div>
    @endif
</div>

@if($hasAnyTemplate)
<script>
    (() => {
        const filterBtns = document.querySelectorAll('#tplFilterBar [data-tpl-filter]');
        const searchInput = document.getElementById('tplSearchInput');
        const sections = document.querySelectorAll('[data-tpl-section]');
        const emptyEl = document.getElementById('tplFilterEmpty');
        let activeStage = 'all';

        function applyTplFilters() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            let totalVisible = 0;

            sections.forEach(section => {
                const stageMatch = activeStage === 'all' || section.dataset.tplSection === activeStage;
                let sectionVisible = 0;

                section.querySelectorAll('[data-tpl-card]').forEach(card => {
                    const show = stageMatch && (!q || (card.dataset.tplSearch || '').includes(q));
                    card.classList.toggle('hidden', !show);
                    if (show) sectionVisible++;
                });

                section.classList.toggle('hidden', sectionVisible === 0);
                totalVisible += sectionVisible;
            });

            emptyEl?.classList.toggle('hidden', totalVisible > 0);
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                activeStage = btn.dataset.tplFilter;
                filterBtns.forEach(b => {
                    const isAct = b === btn;
                    b.classList.toggle('is-active', isAct);
                    const badge = b.querySelector('[data-tpl-badge]');
                    if (badge) {
                        badge.className = isAct
                            ? 'px-1.5 py-0.5 leading-none rounded text-[10px] font-semibold tabular-nums bg-white/20 text-white'
                            : 'px-1.5 py-0.5 leading-none rounded text-[10px] font-semibold tabular-nums bg-zinc-100 text-zinc-500';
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
