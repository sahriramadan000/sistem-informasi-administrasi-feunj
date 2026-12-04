@extends('layouts.app')

@section('title', $page->exists ? 'Builder - ' . $page->title : 'Buat Halaman Link Hub')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    @keyframes lhPreviewShimmer {
        0% { transform: translateX(-120%) skewX(-18deg); }
        100% { transform: translateX(220%) skewX(-18deg); }
    }
    .lh-anim-shimmer { position: relative; overflow: hidden; }
    .lh-anim-shimmer::after {
        content: '';
        position: absolute;
        inset: 0;
        width: 45%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.32), transparent);
        animation: lhPreviewShimmer 3.2s infinite ease-in-out;
        pointer-events: none;
    }
    @keyframes lhPreviewPulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(255, 77, 0, 0.35); }
        50% { box-shadow: 0 0 0 5px rgba(255, 77, 0, 0); }
    }
    .lh-anim-pulse { animation: lhPreviewPulse 2.4s infinite; }
</style>

@php
    $isEdit = $page->exists;
    $orderedItems = $isEdit ? $page->items : collect();
    $app = $page->appearance_config;

    $iconOptions = [
        'link' => 'Tautan Umum',
        'file-text' => 'Formulir / Dokumen',
        'clipboard-list' => 'Pendaftaran / Kuesioner',
        'graduation-cap' => 'Akademik / Wisuda',
        'calendar' => 'Jadwal / Agenda',
        'briefcase' => 'PKL / Magang / Karier',
        'award' => 'Sertifikat / Beasiswa',
        'book-open' => 'Buku Panduan / SK',
        'folder-open' => 'Folder / Kumpulan Link',
        'megaphone' => 'Pengumuman',
        'message-circle' => 'WhatsApp / Kontak',
        'mail' => 'Email Resmi',
        'globe' => 'Website Resmi',
        'map-pin' => 'Lokasi / Ruangan',
        'instagram' => 'Instagram',
        'youtube' => 'YouTube',
        'tiktok' => 'TikTok',
        'linkedin' => 'LinkedIn',
        'facebook' => 'Facebook',
        'x-twitter' => 'X (Twitter)',
    ];

    $hasInitialItemErrors = collect($errors->keys())->contains(fn ($k) => str_starts_with((string) $k, 'initial_items'));
    $hasBlockModalErrors = $errors->hasAny(['label', 'url', 'parent_id', 'starts_at', 'ends_at']);
    $hasSettingsErrors = $errors->hasAny(['title', 'slug', 'bio', 'theme', 'accent_color', 'avatar', 'cover', 'pin_code']);

    if ($isEdit) {
        $defaultTab = (request('tab') === 'settings' || session('active_tab') === 'settings' || $hasSettingsErrors)
            ? 'settings'
            : 'links';
    } else {
        $defaultTab = $hasInitialItemErrors ? 'links' : 'settings';
    }

    $oldDraftItems = $isEdit ? [] : array_values((array) old('initial_items', []));
    $isCustomAvatarInit = !empty($page->avatar_path);

    $topOrderedItems = $orderedItems->whereNull('parent_id')->values();
    $childrenByParentId = $orderedItems->whereNotNull('parent_id')->groupBy('parent_id');
@endphp

<div class="space-y-5">
    {{-- Top Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-4 rounded-2xl border border-gray-200/80 shadow-2xs">
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('link-hub.index') }}" class="w-9 h-9 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 flex items-center justify-center flex-shrink-0 transition-colors" title="Kembali ke Daftar">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div class="min-w-0">
                <h2 class="text-base font-extrabold text-gray-900 truncate">
                    {{ $isEdit ? 'Live Builder: ' . $page->title : 'Buat Halaman Link Hub Baru' }}
                </h2>
                <p class="text-xs text-gray-500 truncate">
                    {{ $isEdit ? url('/l/' . $page->slug) : 'Kustomisasi tampilan modern, tema, folder parent-child, dan langsung isi daftar tautannya.' }}
                </p>
            </div>
        </div>

        @if ($isEdit)
            <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
                <button type="button" onclick="copyBuilderUrl('{{ $page->public_url }}', this)"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold cursor-pointer">
                    <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                    <span>Salin Link</span>
                </button>
                <a href="{{ route('tools.qr-barcode', ['url' => $page->public_url]) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-orange-50 hover:bg-orange-100 text-[#FF4D00] border border-orange-200 text-xs font-bold">
                    <i data-lucide="qr-code" class="w-3.5 h-3.5"></i>
                    <span>Buat QR Poster</span>
                </a>
                <a href="{{ route('link-hub.analytics', $page) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 text-xs font-bold">
                    <i data-lucide="bar-chart-3" class="w-3.5 h-3.5"></i>
                    <span>Analitik</span>
                </a>
                <a href="{{ $page->public_url }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-gray-900 hover:bg-black text-white text-xs font-bold">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    <span>Buka Halaman</span>
                </a>
            </div>
        @endif
    </div>

    {{-- Flash & Validation Alerts --}}
    @if (session('success'))
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-800 text-xs font-semibold flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 flex-shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    @if ($errors->any())
        <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            @foreach ($errors->all() as $err)
                <p class="font-semibold">&bull; {{ $err }}</p>
            @endforeach
        </div>
    @endif

    {{-- Split Screen: Left Builder Controls | Right Live Mobile Preview --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- LEFT COLUMN (7/12) --}}
        <div class="lg:col-span-7 space-y-4">
            {{-- Segmented Tab Bar --}}
            <div class="bg-white p-1.5 rounded-2xl border border-gray-200/80 shadow-2xs grid grid-cols-2 gap-1.5">
                @if ($isEdit)
                    <button type="button" id="tabBtnLinks" onclick="switchBuilderTab('links')"
                        class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all cursor-pointer {{ $defaultTab === 'links' ? 'bg-gray-900 text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' }}">
                        <i data-lucide="list-plus" class="w-4 h-4"></i>
                        <span>Daftar Tautan &amp; Konten</span>
                        <span id="tabLinksCount" class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $defaultTab === 'links' ? 'bg-[#FF4D00] text-white' : 'bg-gray-200 text-gray-700' }}">{{ $orderedItems->count() }}</span>
                    </button>
                    <button type="button" id="tabBtnSettings" onclick="switchBuilderTab('settings')"
                        class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all cursor-pointer {{ $defaultTab === 'settings' ? 'bg-gray-900 text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' }}">
                        <i data-lucide="palette" class="w-4 h-4"></i>
                        <span>Profil, Tema &amp; Tampilan</span>
                    </button>
                @else
                    <button type="button" id="tabBtnSettings" onclick="switchBuilderTab('settings')"
                        class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all cursor-pointer {{ $defaultTab === 'settings' ? 'bg-gray-900 text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' }}">
                        <i data-lucide="palette" class="w-4 h-4"></i>
                        <span>1. Profil, Tema &amp; Tampilan</span>
                    </button>
                    <button type="button" id="tabBtnLinks" onclick="switchBuilderTab('links')"
                        class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all cursor-pointer {{ $defaultTab === 'links' ? 'bg-gray-900 text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' }}">
                        <i data-lucide="list-plus" class="w-4 h-4"></i>
                        <span>2. Isi Tautan &amp; Konten</span>
                        <span id="tabLinksCount" class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $defaultTab === 'links' ? 'bg-[#FF4D00] text-white' : 'bg-gray-200 text-gray-700' }}">{{ count($oldDraftItems) }}</span>
                    </button>
                @endif
            </div>

            @if ($isEdit)
                {{-- ==================== EDIT MODE: TAB 1 (LINKS LIST + MODAL TRIGGER) ==================== --}}
                <div id="panelLinks" class="{{ $defaultTab === 'links' ? '' : 'hidden' }} bg-white rounded-2xl border border-gray-200/80 p-5 sm:p-6 space-y-4 shadow-2xs">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-gray-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                <i data-lucide="layers" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-extrabold text-gray-900">Daftar Tautan &amp; Blok Konten ({{ $orderedItems->count() }})</h3>
                                <p class="text-[11px] text-gray-500">Klik Tambah Blok Baru, seret baris untuk urutkan, atau kelola tautan Parent-Child.</p>
                            </div>
                        </div>

                        <button type="button" onclick="openCreateBlockModal()"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] text-white text-xs font-extrabold shadow-xs cursor-pointer transition-all">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span>Tambah Blok Baru</span>
                        </button>
                    </div>

                    {{-- Ordered Blocks Hierarchy List --}}
                    <div id="builderItemsList" class="space-y-2.5">
                        @forelse ($topOrderedItems as $item)
                            @php
                                $iStyle = $item->style_config;
                                $iVariant = $iStyle['variant'] ?? 'default';
                                $iColor = $iStyle['custom_color'] ?? null;
                                $children = $childrenByParentId->get($item->id, collect());
                                $isFolder = $item->type === 'link' && (!empty($iStyle['is_folder']) || $children->isNotEmpty());
                            @endphp
                            <div data-parent-group="{{ $item->id }}" draggable="true"
                                ondragstart="handleEditDragStart(event, this)"
                                ondragover="handleEditDragOver(event, this)"
                                ondrop="handleEditDrop(event)"
                                ondragend="handleEditDragEnd(this)"
                                class="space-y-1.5">
                                {{-- Top-Level Item Card --}}
                                <div data-item-id="{{ $item->id }}"
                                    class="flex items-center justify-between gap-2.5 p-3 rounded-2xl border transition-all {{ $item->is_active ? 'bg-white border-gray-200 hover:border-gray-300' : 'bg-gray-50 border-gray-200 opacity-65' }}">
                                    <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                        <div class="flex items-center gap-1 flex-shrink-0">
                                            <span class="cursor-grab active:cursor-grabbing text-gray-300 hover:text-gray-500 p-0.5" title="Seret untuk urutkan">
                                                <i data-lucide="grip-vertical" class="w-4 h-4"></i>
                                            </span>
                                            <div class="flex flex-col gap-0.5">
                                                <button type="button" onclick="moveGroupRow(this, -1)" class="w-5 h-4 rounded bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center text-[9px] font-bold cursor-pointer" title="Geser Naik">&uarr;</button>
                                                <button type="button" onclick="moveGroupRow(this, 1)" class="w-5 h-4 rounded bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center text-[9px] font-bold cursor-pointer" title="Geser Turun">&darr;</button>
                                            </div>
                                        </div>
                                        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 {{ $iColor ? 'text-white' : ($isFolder ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-700') }}"
                                            @if ($iColor) style="background-color: {{ $iColor }};" @endif>
                                            @include('link_hub._icon', ['icon' => $item->icon ?: ($item->type === 'header' ? 'minus' : ($item->type === 'notice' ? 'megaphone' : ($isFolder ? 'folder-open' : 'link'))), 'class' => 'w-4 h-4'])
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="px-1.5 py-0.5 rounded text-[9.5px] font-extrabold uppercase bg-slate-100 text-slate-600">{{ $item->type }}</span>
                                                @if ($isFolder)
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9.5px] font-extrabold bg-amber-100 text-amber-800">
                                                        Folder ({{ $children->count() }})
                                                    </span>
                                                @endif
                                                <span class="text-xs font-bold text-gray-900 truncate">{{ $item->label }}</span>
                                                <span data-inactive-badge class="{{ $item->is_active ? 'hidden' : '' }} px-1.5 py-0.5 rounded text-[9px] font-bold bg-gray-200 text-gray-600">Nonaktif</span>
                                                @if ($item->badge_text)
                                                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-orange-100 text-[#FF4D00]">{{ $item->badge_text }}</span>
                                                @endif
                                                @if ($item->type === 'header' && !empty($iStyle['header_template']))
                                                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-sky-50 text-sky-700">{{ $iStyle['header_template'] }}</span>
                                                @elseif ($item->type === 'notice' && !empty($iStyle['notice_template']))
                                                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-amber-50 text-amber-700">{{ $iStyle['notice_template'] }}</span>
                                                @elseif ($iVariant !== 'default')
                                                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-violet-100 text-violet-700 uppercase">{{ $iVariant }}</span>
                                                @endif
                                            </div>
                                            @if ($item->url)
                                                <p class="text-[11px] font-mono text-gray-400 truncate">{{ $item->url }}</p>
                                            @elseif ($item->subtitle)
                                                <p class="text-[11px] text-gray-500 truncate">{{ $item->subtitle }}</p>
                                            @elseif ($isFolder)
                                                <p class="text-[11px] text-amber-700/80">Grup sub-tautan ({{ $iStyle['folder_template'] ?? 'accordion_card' }})</p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-1.5 flex-shrink-0">
                                        @if ($isFolder)
                                            <button type="button" onclick="openCreateBlockModal({{ $item->id }})"
                                                class="inline-flex items-center gap-1 px-2 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-[10.5px] font-bold cursor-pointer" title="Tambah Sub-Link ke dalam folder ini">
                                                <i data-lucide="plus" class="w-3 h-3"></i>
                                                <span class="hidden sm:inline">Sub-Link</span>
                                            </button>
                                        @elseif (in_array($item->type, ['link', 'social'], true))
                                            <span class="hidden sm:inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700">
                                                {{ number_format($item->click_count) }} klik
                                            </span>
                                        @endif
                                        <button type="button"
                                            onclick='toggleEditItemActive({{ $item->id }}, @json(route("link-hub.items.toggle", [$page, $item])), this)'
                                            aria-pressed="{{ $item->is_active ? 'true' : 'false' }}"
                                            title="{{ $item->is_active ? 'Nonaktifkan blok sementara' : 'Aktifkan kembali blok' }}"
                                            class="w-9 h-5 rounded-full transition-colors relative cursor-pointer flex items-center px-0.5 {{ $item->is_active ? 'bg-emerald-500' : 'bg-gray-300' }}">
                                            <span class="toggle-knob w-4 h-4 rounded-full bg-white shadow-xs transition-transform {{ $item->is_active ? 'translate-x-4' : 'translate-x-0' }}"></span>
                                        </button>
                                        <button type="button"
                                            onclick='editItemRow(@json($item), @json(route("link-hub.items.update", [$page, $item])))'
                                            class="px-2.5 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-[11px] font-bold cursor-pointer">
                                            Edit
                                        </button>
                                        <button type="button"
                                            onclick='openDeleteBlockModal(@json(route("link-hub.items.destroy", [$page, $item])), @json($item->label), {{ $children->count() }})'
                                            class="p-1.5 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50 cursor-pointer" title="Hapus">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </div>
                                </div>

                                {{-- Child Links List under this Parent --}}
                                @if ($children->isNotEmpty())
                                    <div data-children-container="{{ $item->id }}" class="pl-6 sm:pl-9 space-y-1.5 border-l-2 border-amber-200 ml-5">
                                        @foreach ($children as $child)
                                            @php
                                                $cStyle = $child->style_config;
                                                $cColor = $cStyle['custom_color'] ?? null;
                                            @endphp
                                            <div data-item-id="{{ $child->id }}"
                                                class="flex items-center justify-between gap-2 p-2.5 rounded-xl border transition-all {{ $child->is_active ? 'bg-slate-50/80 border-gray-200 hover:bg-white' : 'bg-gray-50 border-gray-200 opacity-65' }}">
                                                <div class="flex items-center gap-2 min-w-0 flex-1">
                                                    <div class="flex flex-col gap-0.5 flex-shrink-0">
                                                        <button type="button" onclick="moveChildRow(this, -1)" class="w-4 h-3.5 rounded bg-gray-200/80 hover:bg-gray-300 text-gray-600 flex items-center justify-center text-[8px] font-bold cursor-pointer" title="Naik">&uarr;</button>
                                                        <button type="button" onclick="moveChildRow(this, 1)" class="w-4 h-3.5 rounded bg-gray-200/80 hover:bg-gray-300 text-gray-600 flex items-center justify-center text-[8px] font-bold cursor-pointer" title="Turun">&darr;</button>
                                                    </div>
                                                    <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 {{ $cColor ? 'text-white' : 'bg-white border border-gray-200 text-slate-700' }}"
                                                        @if ($cColor) style="background-color: {{ $cColor }};" @endif>
                                                        @include('link_hub._icon', ['icon' => $child->icon ?: 'link', 'class' => 'w-3.5 h-3.5'])
                                                    </div>
                                                    <div class="min-w-0 flex-1">
                                                        <div class="flex items-center gap-1.5 flex-wrap">
                                                            <span class="px-1.5 py-0.5 rounded text-[8.5px] font-extrabold uppercase bg-amber-50 text-amber-700 border border-amber-200/70">Sub</span>
                                                            <span class="text-xs font-bold text-gray-900 truncate">{{ $child->label }}</span>
                                                            <span data-inactive-badge class="{{ $child->is_active ? 'hidden' : '' }} px-1.5 py-0.5 rounded text-[8.5px] font-bold bg-gray-200 text-gray-600">Nonaktif</span>
                                                            @if ($child->badge_text)
                                                                <span class="px-1.5 py-0.5 rounded-full text-[8.5px] font-bold bg-orange-100 text-[#FF4D00]">{{ $child->badge_text }}</span>
                                                            @endif
                                                        </div>
                                                        @if ($child->url)
                                                            <p class="text-[10.5px] font-mono text-gray-400 truncate">{{ $child->url }}</p>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                                    <span class="hidden sm:inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700">
                                                        {{ number_format($child->click_count) }} klik
                                                    </span>
                                                    <button type="button"
                                                        onclick='toggleEditItemActive({{ $child->id }}, @json(route("link-hub.items.toggle", [$page, $child])), this)'
                                                        aria-pressed="{{ $child->is_active ? 'true' : 'false' }}"
                                                        title="{{ $child->is_active ? 'Nonaktifkan blok sementara' : 'Aktifkan kembali blok' }}"
                                                        class="w-8 h-4.5 rounded-full transition-colors relative cursor-pointer flex items-center px-0.5 {{ $child->is_active ? 'bg-emerald-500' : 'bg-gray-300' }}">
                                                        <span class="toggle-knob w-3.5 h-3.5 rounded-full bg-white shadow-xs transition-transform {{ $child->is_active ? 'translate-x-3.5' : 'translate-x-0' }}"></span>
                                                    </button>
                                                    <button type="button"
                                                        onclick='editItemRow(@json($child), @json(route("link-hub.items.update", [$page, $child])))'
                                                        class="px-2 py-1 rounded-lg bg-white border border-gray-200 hover:bg-gray-100 text-gray-700 text-[10.5px] font-bold cursor-pointer">
                                                        Edit
                                                    </button>
                                                    <button type="button"
                                                        onclick='openDeleteBlockModal(@json(route("link-hub.items.destroy", [$page, $child])), @json($child->label), 0)'
                                                        class="p-1 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50 cursor-pointer" title="Hapus">
                                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="p-10 text-center rounded-2xl border border-dashed border-gray-200 space-y-3">
                                <div class="w-11 h-11 rounded-2xl bg-orange-50 text-[#FF4D00] flex items-center justify-center mx-auto">
                                    <i data-lucide="plus-circle" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-700">Belum ada tautan atau blok konten</p>
                                    <p class="text-[11px] text-gray-400 mt-0.5">Klik tombol <b>Tambah Blok Baru</b> di kanan atas untuk membuat tombol link, folder parent-child, header kategori, atau sosmed.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- ==================== EDIT MODE: TAB 2 (APPEARANCE STUDIO) ==================== --}}
                <div id="panelSettings" class="{{ $defaultTab === 'settings' ? '' : 'hidden' }}">
                    <form method="POST"
                        action="{{ route('link-hub.update', $page) }}"
                        enctype="multipart/form-data"
                        class="bg-white rounded-2xl border border-gray-200/80 p-5 sm:p-6 space-y-6 shadow-2xs">
                        @csrf
                        @method('PUT')

                        @include('link_hub._appearance_fields', ['page' => $page, 'themes' => $themes, 'isEdit' => true, 'app' => $app])

                        <div class="flex justify-end pt-2 border-t border-gray-100">
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] text-white text-xs font-bold shadow-xs cursor-pointer">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                <span>Simpan Pengaturan &amp; Tampilan</span>
                            </button>
                        </div>
                    </form>
                </div>
            @else
                {{-- ==================== CREATE MODE (SINGLE FORM WRAPPING BOTH TABS) ==================== --}}
                <form id="createPageForm" method="POST" action="{{ route('link-hub.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div id="draftItemsHiddenInputs"></div>

                    {{-- CREATE TAB 1: APPEARANCE STUDIO --}}
                    <div id="panelSettings" class="{{ $defaultTab === 'settings' ? '' : 'hidden' }} bg-white rounded-2xl border border-gray-200/80 p-5 sm:p-6 space-y-6 shadow-2xs">
                        @include('link_hub._appearance_fields', ['page' => $page, 'themes' => $themes, 'isEdit' => false, 'app' => $app])

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-gray-100">
                            <button type="button" onclick="switchBuilderTab('links')"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold cursor-pointer transition-colors">
                                <span>Lanjut Isi Tautan</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] text-white text-xs font-bold shadow-xs cursor-pointer">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                <span>Simpan Halaman</span>
                            </button>
                        </div>
                    </div>

                    {{-- CREATE TAB 2: DRAFT INITIAL LINKS + MODAL TRIGGER --}}
                    <div id="panelLinks" class="{{ $defaultTab === 'links' ? '' : 'hidden' }} bg-white rounded-2xl border border-gray-200/80 p-5 sm:p-6 space-y-4 shadow-2xs">
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-gray-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                    <i data-lucide="layers" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <h3 class="text-sm font-extrabold text-gray-900">2. Daftar Tautan &amp; Konten Awal</h3>
                                    <p class="text-[11px] text-gray-500">Klik Tambah Blok Baru untuk menyusun tombol, folder parent-child, header, atau sosmed.</p>
                                </div>
                            </div>

                            <button type="button" onclick="openCreateBlockModal()"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] text-white text-xs font-extrabold shadow-xs cursor-pointer transition-all">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                <span>Tambah Blok Baru</span>
                            </button>
                        </div>

                        <div id="draftItemsList" class="space-y-2.5"></div>

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-gray-100">
                            <button type="button" onclick="switchBuilderTab('settings')"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold cursor-pointer transition-colors">
                                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                                <span>Kembali ke Profil &amp; Tampilan</span>
                            </button>
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] text-white text-xs font-bold shadow-xs cursor-pointer">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                <span>Simpan Halaman &amp; Tautan</span>
                            </button>
                        </div>
                    </div>
                </form>
            @endif
        </div>

        {{-- RIGHT COLUMN (5/12): STICKY LIVE MOBILE PREVIEW --}}
        <div class="lg:col-span-5 lg:sticky lg:top-20 flex flex-col items-center">
            <div class="text-xs font-extrabold uppercase tracking-wider text-gray-400 mb-2.5 flex items-center gap-1.5">
                <i data-lucide="smartphone" class="w-3.5 h-3.5 text-[#FF4D00]"></i>
                <span>Live Mobile Preview</span>
            </div>

            {{-- Realistic Phone Mockup --}}
            <div class="w-full max-w-[340px] rounded-[42px] p-3 bg-slate-900 shadow-2xl ring-4 ring-slate-800/40">
                <div class="w-24 h-4 bg-slate-950 rounded-full mx-auto mb-2"></div>

                <div id="livePhoneScreen" class="rounded-[30px] h-[585px] overflow-y-auto px-4 py-5 flex flex-col justify-between relative transition-all">
                    {{-- Background Pattern Layer --}}
                    <div id="livePhonePatternLayer" class="absolute inset-0 pointer-events-none rounded-[30px]"></div>

                    <div class="space-y-4 relative z-10">
                        {{-- Standalone Share Row when NO cover --}}
                        <div id="livePhoneStandaloneShareRow" class="{{ $page->cover_url ? 'hidden' : '' }} flex justify-end -mb-2">
                            <span id="livePhoneStandaloneShareBtn" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[9.5px] font-bold border">
                                <i data-lucide="share-2" class="w-2.5 h-2.5"></i>
                                <span>Bagikan</span>
                            </span>
                        </div>

                        {{-- Optional Cover Banner Preview (+ Integrated Share Pill) --}}
                        <div id="livePhoneCoverWrap" class="{{ $page->cover_url ? '' : 'hidden' }} -mx-1 h-28 rounded-2xl overflow-hidden relative shadow-md border border-white/20">
                            <img id="livePhoneCoverImg" src="{{ $page->cover_url ?? '' }}" alt="Cover Preview" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/15 pointer-events-none"></div>
                            <span id="livePhoneCoverShareBtn" class="absolute top-2 right-2 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-950/60 border border-white/25 text-white text-[9px] font-bold backdrop-blur-sm">
                                <i data-lucide="share-2" class="w-2.5 h-2.5"></i>
                                <span>Bagikan</span>
                            </span>
                        </div>

                        {{-- Profile Preview --}}
                        <div class="text-center space-y-2">
                            <div id="livePhoneAvatarWrap" class="relative inline-block {{ $page->cover_url ? '-mt-11 z-10' : '' }}">
                                <div id="livePhoneAvatarBox" class="w-16 h-16 rounded-full mx-auto bg-white shadow-lg ring-3 ring-white/90 overflow-hidden {{ $isCustomAvatarInit ? '' : 'p-1.5 flex items-center justify-center' }}">
                                    <img id="livePhoneAvatar" src="{{ $page->avatar_url }}" alt="Avatar"
                                        class="w-full h-full {{ $isCustomAvatarInit ? 'object-cover' : 'object-contain' }}">
                                </div>
                                <span id="livePhoneBadge" class="absolute -bottom-0.5 -right-0.5 w-5 h-5 rounded-full flex items-center justify-center text-white shadow ring-2 ring-white"
                                    style="background-color: {{ $page->accent_color ?: '#FF4D00' }};">
                                    <i data-lucide="badge-check" class="w-3 h-3"></i>
                                </span>
                            </div>
                            <h4 id="livePhoneTitle" class="text-sm font-extrabold tracking-tight">{{ $page->title ?: 'Judul Halaman Link Hub' }}</h4>
                            <p id="livePhoneBio" class="text-[11px] leading-relaxed opacity-80">{{ $page->bio ?: 'Deskripsi singkat halaman akan muncul di sini.' }}</p>
                        </div>

                        {{-- Preview Items --}}
                        <div id="livePhoneItems" class="space-y-2.5"></div>
                    </div>

                    <p id="livePhoneFooter" class="relative z-10 pt-6 pb-1 text-center text-[9.5px] font-semibold opacity-60">
                        {{ $app['footer_text'] ?? 'Fakultas Ekonomi dan Bisnis • Universitas Negeri Jakarta' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ==================== MODAL TAMBAH / EDIT BLOK + LIVE PREVIEW (OUTSIDE ALL FORMS) ==================== --}}
<div id="blockModal" onclick="if (event.target === this) closeBlockModal()" class="hidden fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-950/65 backdrop-blur-xs">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-5xl max-h-[92vh] flex flex-col overflow-hidden border border-gray-200">
        <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between bg-gray-50/80 flex-shrink-0">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-xl bg-orange-50 text-[#FF4D00] flex items-center justify-center flex-shrink-0">
                    <i data-lucide="layers" class="w-4 h-4"></i>
                </div>
                <div class="min-w-0">
                    <h3 id="blockModalHeading" class="text-sm font-extrabold text-gray-900 truncate">Tambah Blok Baru</h3>
                    <p class="text-[11px] text-gray-500 truncate">Kustomisasi konten di kiri, pantau hasil desainnya secara langsung di sebelah kanan.</p>
                </div>
            </div>
            <button type="button" onclick="closeBlockModal()" class="w-8 h-8 rounded-xl bg-white hover:bg-gray-100 border border-gray-200 text-gray-500 flex items-center justify-center cursor-pointer flex-shrink-0" title="Tutup (Esc)">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="flex flex-col-reverse lg:grid lg:grid-cols-12 flex-1 min-h-0 overflow-hidden">
            {{-- LEFT PANE: FORM CONTROLS --}}
            <div class="lg:col-span-7 p-5 overflow-y-auto flex-1 min-h-0">
                @if ($isEdit)
                    <form id="itemBuilderForm" method="POST" action="{{ route('link-hub.items.store', $page) }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="_method" id="itemFormMethod" value="POST">

                        @if ($hasBlockModalErrors)
                            <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-0.5">
                                @foreach (['label', 'url', 'parent_id', 'starts_at', 'ends_at'] as $errField)
                                    @if ($errors->has($errField))
                                        <p class="font-semibold">&bull; {{ $errors->first($errField) }}</p>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        @include('link_hub._block_editor_fields', ['prefix' => 'item', 'isEditMode' => true, 'iconOptions' => $iconOptions])

                        <div class="flex items-center justify-between gap-2 pt-3 border-t border-gray-100 sticky bottom-0 bg-white pb-1">
                            <span class="hidden sm:inline-flex items-center gap-1.5 text-[10.5px] text-gray-500">
                                <span class="px-1.5 py-0.5 rounded bg-rose-50 text-rose-600 border border-rose-200/70 text-[9px] font-extrabold uppercase">Wajib</span>
                                <span>harus diisi sebelum simpan</span>
                            </span>
                            <div class="flex items-center gap-2 ml-auto">
                                <button type="button" onclick="closeBlockModal()"
                                    class="px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit" id="itemSubmitBtn"
                                    class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] text-white text-xs font-extrabold shadow-xs cursor-pointer">
                                    Simpan Blok
                                </button>
                            </div>
                        </div>
                    </form>
                @else
                    <div id="draftItemEditor" class="space-y-4">
                        <div id="draftItemError" class="hidden p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-semibold"></div>

                        @include('link_hub._block_editor_fields', ['prefix' => 'draft', 'isEditMode' => false, 'iconOptions' => $iconOptions])

                        <div class="flex items-center justify-between gap-2 pt-3 border-t border-gray-100 sticky bottom-0 bg-white pb-1">
                            <span class="hidden sm:inline-flex items-center gap-1.5 text-[10.5px] text-gray-500">
                                <span class="px-1.5 py-0.5 rounded bg-rose-50 text-rose-600 border border-rose-200/70 text-[9px] font-extrabold uppercase">Wajib</span>
                                <span>harus diisi sebelum tambah</span>
                            </span>
                            <div class="flex items-center gap-2 ml-auto">
                                <button type="button" onclick="closeBlockModal()"
                                    class="px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold cursor-pointer">
                                    Batal
                                </button>
                                <button type="button" id="draftSubmitBtn" onclick="saveDraftItem()"
                                    class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] text-white text-xs font-extrabold shadow-xs cursor-pointer">
                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                    <span>Tambah ke Daftar</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- RIGHT PANE: STICKY LIVE BLOCK PREVIEW --}}
            <div class="lg:col-span-5 border-b lg:border-b-0 lg:border-l border-gray-200/80 bg-slate-50/90 p-4 sm:p-5 flex flex-col gap-3 flex-shrink-0 lg:overflow-y-auto">
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-gray-700">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Live Preview Blok</span>
                    </span>
                    <span id="modalPreviewTypeBadge" class="px-2 py-0.5 rounded-full bg-orange-100 text-[#FF4D00] text-[9.5px] font-extrabold uppercase tracking-wide">
                        Tombol Link
                    </span>
                </div>

                {{-- Themed Stage Canvas --}}
                <div id="modalPreviewCanvas" class="rounded-2xl p-4 sm:p-5 min-h-[170px] lg:min-h-[300px] flex flex-col justify-center relative overflow-hidden shadow-inner border border-black/10 transition-all">
                    <div id="modalPreviewPatternLayer" class="absolute inset-0 pointer-events-none"></div>
                    <div id="modalPreviewCardHost" class="relative z-10 w-full"></div>
                </div>

                <div id="modalPreviewHint" class="p-2.5 rounded-xl bg-white border border-gray-200/80 text-[11px] text-gray-500 leading-relaxed flex items-start gap-2">
                    <i data-lucide="info" class="w-3.5 h-3.5 text-[#FF4D00] flex-shrink-0 mt-0.5"></i>
                    <span id="modalPreviewHintText">Tampilan di atas mengikuti tema, font, latar, dan gaya tombol halaman saat ini.</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ==================== MODAL KONFIRMASI HAPUS BLOK ==================== --}}
<div id="deleteBlockModal" onclick="if (event.target === this) closeDeleteBlockModal()" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-200">
        <div class="p-6 text-center space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
                <i data-lucide="trash-2" class="w-6 h-6"></i>
            </div>
            <h3 class="text-base font-extrabold text-gray-900">Hapus Blok Konten?</h3>
            <p class="text-xs text-gray-600 leading-relaxed">
                Anda yakin ingin menghapus blok <span id="deleteBlockTitle" class="font-extrabold text-gray-900"></span>?
            </p>
            <p id="deleteBlockChildWarning" class="hidden p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-[11px] font-semibold text-amber-900">
                Perhatian: Folder ini memiliki <span id="deleteBlockChildCount"></span> sub-tautan yang juga akan ikut terhapus.
            </p>
        </div>

        <div class="px-6 pb-6 flex items-center justify-end gap-2">
            <button type="button" onclick="closeDeleteBlockModal()"
                class="flex-1 px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold cursor-pointer">
                Batal
            </button>
            @if ($isEdit)
                <form id="deleteBlockForm" method="POST" action="" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold cursor-pointer">
                        Ya, Hapus Blok
                    </button>
                </form>
            @else
                <button type="button" onclick="confirmDeleteDraftBlock()"
                    class="flex-1 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold cursor-pointer">
                    Ya, Hapus Blok
                </button>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const IS_EDIT_MODE = @json($isEdit);
    const ITEM_STORE_URL = @json($isEdit ? route('link-hub.items.store', $page) : '');
    const REORDER_URL = @json($isEdit ? route('link-hub.items.reorder', $page) : '');
    const ORIGINAL_COVER_URL = @json($page->cover_url ?? '');
    const THEME_MAP = @json($themes);
    const HAS_BLOCK_MODAL_ERRORS = @json($hasBlockModalErrors);
    let isCustomAvatar = @json($isCustomAvatarInit);
    let editItems = @json($isEdit ? $orderedItems->values() : []);
    let draftItems = @json($oldDraftItems).map((it, idx) => ({
        ...it,
        temp_id: it.temp_id || ('tmp_' + (idx + 1) + '_' + Math.random().toString(36).slice(2, 6)),
        parent_temp_id: it.parent_temp_id || '',
        is_folder: Boolean(it.is_folder && it.is_folder !== '0'),
        default_open: Boolean(it.default_open && it.default_open !== '0'),
        folder_template: it.folder_template || 'accordion_card',
        header_template: it.header_template || 'divider_center',
    }));
    let editingDraftIndex = null;
    let currentModalEditKey = null;
    let pendingDeleteDraftIndex = null;
    let activePreviewFolderKey = null;
    let draggedGroupEl = null;
    let draggedDraftTempId = null;

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function renderLinkHubIcon(iconName, cls = 'w-4 h-4') {
        const name = String(iconName || 'link');
        if (name === 'instagram') {
            return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${escapeHtml(cls)}" aria-hidden="true"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>`;
        }
        if (name === 'youtube') {
            return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${escapeHtml(cls)}" aria-hidden="true"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"></path><path d="m10 15 5-3-5-3v6Z"></path></svg>`;
        }
        if (name === 'tiktok') {
            return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${escapeHtml(cls)}" aria-hidden="true"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path></svg>`;
        }
        if (name === 'linkedin') {
            return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${escapeHtml(cls)}" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect width="4" height="12" x="2" y="9"></rect><circle cx="4" cy="4" r="2"></circle></svg>`;
        }
        if (name === 'facebook') {
            return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${escapeHtml(cls)}" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>`;
        }
        if (name === 'x-twitter') {
            return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${escapeHtml(cls)}" aria-hidden="true"><path d="M4 4l16 16"></path><path d="M20 4L4 20"></path></svg>`;
        }
        return `<i data-lucide="${escapeHtml(name)}" class="${escapeHtml(cls)}"></i>`;
    }

    function hexToRgba(hex, alpha) {
        const clean = String(hex || '#FF4D00').replace('#', '');
        if (clean.length !== 6) return `rgba(255,77,0,${alpha})`;
        const r = parseInt(clean.slice(0, 2), 16);
        const g = parseInt(clean.slice(2, 4), 16);
        const b = parseInt(clean.slice(4, 6), 16);
        return `rgba(${r},${g},${b},${alpha})`;
    }

    function hexLuminance(hex) {
        const clean = String(hex || '#FFFFFF').replace('#', '');
        if (clean.length !== 6) return 255;
        const r = parseInt(clean.slice(0, 2), 16);
        const g = parseInt(clean.slice(2, 4), 16);
        const b = parseInt(clean.slice(4, 6), 16);
        return (0.299 * r) + (0.587 * g) + (0.114 * b);
    }

    function switchBuilderTab(tabName) {
        const panelLinks = document.getElementById('panelLinks');
        const panelSettings = document.getElementById('panelSettings');
        const btnLinks = document.getElementById('tabBtnLinks');
        const btnSettings = document.getElementById('tabBtnSettings');
        const badge = document.getElementById('tabLinksCount');

        const isLinks = tabName === 'links';
        panelLinks?.classList.toggle('hidden', !isLinks);
        panelSettings?.classList.toggle('hidden', isLinks);

        if (btnLinks) {
            btnLinks.className = 'flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all cursor-pointer ' +
                (isLinks ? 'bg-gray-900 text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100');
        }
        if (btnSettings) {
            btnSettings.className = 'flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all cursor-pointer ' +
                (!isLinks ? 'bg-gray-900 text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100');
        }
        if (badge) {
            badge.className = 'px-2 py-0.5 rounded-full text-[10px] font-extrabold ' +
                (isLinks ? 'bg-[#FF4D00] text-white' : 'bg-gray-200 text-gray-700');
        }
    }

    function switchSettingsSubTab(subName) {
        const map = {
            profile: 'subPanelProfile',
            theme: 'subPanelTheme',
            style: 'subPanelStyle',
            security: 'subPanelSecurity',
        };
        Object.entries(map).forEach(([key, panelId]) => {
            document.getElementById(panelId)?.classList.toggle('hidden', key !== subName);
        });

        document.querySelectorAll('button[data-settings-subtab]').forEach(btn => {
            const active = btn.dataset.settingsSubtab === subName;
            btn.className = 'flex items-center justify-center gap-1.5 px-2.5 py-2 rounded-xl text-[11px] font-extrabold transition-all cursor-pointer ' +
                (active ? 'bg-white text-gray-900 shadow-xs ring-1 ring-black/5' : 'text-gray-500 hover:text-gray-800 hover:bg-white/60');
            const ico = btn.querySelector('svg, i');
            if (ico) {
                ico.classList.toggle('text-[#FF4D00]', active);
            }
        });
    }

    function copyBuilderUrl(url, btn) {
        navigator.clipboard?.writeText(url);
        const span = btn.querySelector('span');
        if (span) {
            const orig = span.textContent;
            span.textContent = 'Tersalin!';
            setTimeout(() => { span.textContent = orig; }, 1400);
        }
    }

    function syncSlugIfCreate() {
        if (IS_EDIT_MODE) return;
        const slugInput = document.getElementById('builderSlugInput');
        if (!slugInput || slugInput.dataset.manual === '1') return;
        const title = document.getElementById('builderTitleInput').value || '';
        slugInput.value = title.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    }

    function previewBuilderAvatar(file) {
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            isCustomAvatar = true;
            document.getElementById('builderAvatarPreview').src = e.target.result;
            document.getElementById('livePhoneAvatar').src = e.target.result;
            updateLivePreview();
        };
        reader.readAsDataURL(file);
    }

    function setPhoneCoverPreview(src) {
        const phoneWrap = document.getElementById('livePhoneCoverWrap');
        const phoneImg = document.getElementById('livePhoneCoverImg');
        const avatarWrap = document.getElementById('livePhoneAvatarWrap');
        const hasCover = Boolean(src);

        if (phoneImg) phoneImg.src = src || '';
        phoneWrap?.classList.toggle('hidden', !hasCover);
        if (avatarWrap) {
            avatarWrap.classList.toggle('-mt-11', hasCover);
            avatarWrap.classList.toggle('z-10', hasCover);
        }
        updateLivePreview();
    }

    function previewBuilderCover(file) {
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            const img = document.getElementById('builderCoverPreview');
            const placeholder = document.getElementById('builderCoverPlaceholder');
            if (img) {
                img.src = e.target.result;
                img.classList.remove('hidden');
            }
            placeholder?.classList.add('hidden');
            setPhoneCoverPreview(e.target.result);
        };
        reader.readAsDataURL(file);
    }

    function toggleRemoveCoverPreview(removed) {
        const img = document.getElementById('builderCoverPreview');
        const placeholder = document.getElementById('builderCoverPlaceholder');
        if (removed) {
            img?.classList.add('hidden');
            placeholder?.classList.remove('hidden');
            setPhoneCoverPreview('');
        } else if (ORIGINAL_COVER_URL) {
            if (img) {
                img.src = ORIGINAL_COVER_URL;
                img.classList.remove('hidden');
            }
            placeholder?.classList.add('hidden');
            setPhoneCoverPreview(ORIGINAL_COVER_URL);
        }
    }

    function toggleEditPinField() {
        const action = document.getElementById('editPinAction')?.value;
        const input = document.getElementById('editPinInput');
        if (!input) return;
        input.disabled = action !== 'set';
        if (action !== 'set') input.value = '';
    }

    function toggleCustomBgPickers() {
        const bgMode = document.querySelector('input[name="appearance[bg_mode]"]:checked')?.value || 'theme';
        document.getElementById('customBgColorsWrap')?.classList.toggle('hidden', bgMode === 'theme');
        document.getElementById('bgColor2Wrap')?.classList.toggle('hidden', bgMode !== 'custom_gradient');
    }

    function onThemeRadioChange(themeKey, defaultAccent) {
        const accentInput = document.getElementById('builderAccentInput');
        if (accentInput) accentInput.value = defaultAccent;
        updateLivePreview();
    }

    function getPreviewAppearanceState() {
        const theme = document.querySelector('input[name="theme"]:checked')?.value || 'unj_official';
        const bgMode = document.querySelector('input[name="appearance[bg_mode]"]:checked')?.value || 'theme';
        const bgColor1 = document.getElementById('bgColor1Input')?.value || '#FFF7ED';
        const bgColor2 = document.getElementById('bgColor2Input')?.value || '#FFEDD5';
        const bgPattern = document.querySelector('input[name="appearance[bg_pattern]"]:checked')?.value || 'mesh';
        const buttonStyle = document.querySelector('input[name="appearance[button_style]"]:checked')?.value || 'soft_card';
        const avatarShape = document.querySelector('input[name="appearance[avatar_shape]"]:checked')?.value || 'circle';
        const layoutMode = document.querySelector('input[name="appearance[layout_mode]"]:checked')?.value || 'list';
        const socialStyle = document.querySelector('input[name="appearance[social_style]"]:checked')?.value || 'icon_squircle';
        const fontFamily = document.getElementById('builderFontSelect')?.value || 'plus_jakarta';
        const accent = document.getElementById('builderAccentInput')?.value || '#FF4D00';
        const footerText = (document.getElementById('builderFooterInput')?.value || '').trim() || 'Fakultas Ekonomi dan Bisnis • Universitas Negeri Jakarta';
        const verified = document.getElementById('builderVerifiedToggle')?.checked;
        const showShare = document.getElementById('builderShareToggle')?.checked ?? true;

        let isDark = Boolean(THEME_MAP[theme]?.is_dark);
        if (bgMode === 'custom_gradient') {
            isDark = ((hexLuminance(bgColor1) + hexLuminance(bgColor2)) / 2) < 145;
        } else if (bgMode === 'custom_solid') {
            isDark = hexLuminance(bgColor1) < 145;
        }

        return { theme, bgMode, bgColor1, bgColor2, bgPattern, buttonStyle, avatarShape, layoutMode, socialStyle, fontFamily, accent, footerText, verified, showShare, isDark };
    }

    function updateLivePreview(skipItemsRender = false) {
        const st = getPreviewAppearanceState();
        const title = (document.getElementById('builderTitleInput')?.value || '').trim() || 'Judul Halaman Link Hub';
        const bio = (document.getElementById('builderBioInput')?.value || '').trim() || 'Deskripsi singkat halaman akan muncul di sini.';

        document.getElementById('livePhoneTitle').textContent = title;
        document.getElementById('livePhoneBio').textContent = bio;
        document.getElementById('builderAccentHex').textContent = st.accent.toUpperCase();
        document.getElementById('livePhoneFooter').textContent = st.footerText;

        const badge = document.getElementById('livePhoneBadge');
        if (badge) {
            badge.style.backgroundColor = st.accent;
            badge.classList.toggle('hidden', !st.verified);
        }

        const fontCss = st.fontFamily === 'inter'
            ? "'Inter', sans-serif"
            : (st.fontFamily === 'poppins' ? "'Poppins', sans-serif" : (st.fontFamily === 'playfair' ? "'Playfair Display', serif" : "'Plus Jakarta Sans', sans-serif"));
        const bodyCss = st.fontFamily === 'playfair' ? "'Inter', sans-serif" : fontCss;

        const hasCover = !document.getElementById('livePhoneCoverWrap')?.classList.contains('hidden');
        document.getElementById('livePhoneStandaloneShareRow')?.classList.toggle('hidden', hasCover || !st.showShare);
        document.getElementById('livePhoneCoverShareBtn')?.classList.toggle('hidden', !st.showShare);

        const standaloneShareBtn = document.getElementById('livePhoneStandaloneShareBtn');
        if (standaloneShareBtn) {
            standaloneShareBtn.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[9.5px] font-bold border ' +
                (st.isDark ? 'bg-white/12 border-white/20 text-white' : 'bg-white/90 border-slate-200 text-slate-700');
        }

        const avatarBox = document.getElementById('livePhoneAvatarBox');
        const avatarImg = document.getElementById('livePhoneAvatar');
        if (avatarBox && avatarImg) {
            const shapeCls = st.avatarShape === 'squircle' ? 'rounded-2xl' : (st.avatarShape === 'rounded' ? 'rounded-xl' : 'rounded-full');
            avatarBox.className = `w-16 h-16 ${shapeCls} mx-auto bg-white shadow-lg ring-3 ring-white/90 overflow-hidden ${isCustomAvatar ? '' : 'p-1.5 flex items-center justify-center'}`;
            avatarImg.className = `w-full h-full ${isCustomAvatar ? 'object-cover' : 'object-contain'}`;
        }

        const screen = document.getElementById('livePhoneScreen');
        if (screen) {
            screen.style.fontFamily = bodyCss;
            document.getElementById('livePhoneTitle').style.fontFamily = fontCss;
            screen.style.background = '';
            screen.style.backgroundColor = '';

            let bgCls = 'rounded-[30px] h-[585px] overflow-y-auto px-4 py-5 flex flex-col justify-between relative transition-all ';
            if (st.bgMode === 'custom_gradient') {
                screen.style.background = `linear-gradient(135deg, ${st.bgColor1} 0%, ${st.bgColor2} 100%)`;
                bgCls += st.isDark ? 'text-white' : 'text-slate-900';
            } else if (st.bgMode === 'custom_solid') {
                screen.style.backgroundColor = st.bgColor1;
                bgCls += st.isDark ? 'text-white' : 'text-slate-900';
            } else {
                const themeBgMap = {
                    unj_official: 'bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-950 text-white',
                    dark_minimal: 'bg-gradient-to-br from-slate-950 via-zinc-900 to-slate-900 text-white',
                    ocean_breeze: 'bg-gradient-to-br from-cyan-950 via-sky-900 to-blue-950 text-white',
                    royal_violet: 'bg-gradient-to-br from-indigo-950 via-violet-900 to-purple-950 text-white',
                    academic_clean: 'bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 text-slate-900',
                    bento_cream: 'bg-gradient-to-br from-stone-100 via-amber-50/70 to-stone-50 text-stone-900',
                    sunset_glow: 'bg-gradient-to-br from-rose-50 via-pink-50 to-orange-50 text-slate-900',
                    feb_modern: 'bg-gradient-to-br from-orange-50 via-amber-50 to-white text-slate-900',
                };
                bgCls += themeBgMap[st.theme] || themeBgMap.feb_modern;
            }
            screen.className = bgCls;
        }

        const patLayer = document.getElementById('livePhonePatternLayer');
        if (patLayer) {
            patLayer.style.backgroundImage = '';
            patLayer.style.backgroundSize = '';
            if (st.bgPattern === 'dots') {
                const c = st.isDark ? 'rgba(255,255,255,0.13)' : 'rgba(15,23,42,0.09)';
                patLayer.style.backgroundImage = `radial-gradient(${c} 1.2px, transparent 1.2px)`;
                patLayer.style.backgroundSize = '18px 18px';
            } else if (st.bgPattern === 'grid') {
                const c = st.isDark ? 'rgba(255,255,255,0.08)' : 'rgba(15,23,42,0.06)';
                patLayer.style.backgroundImage = `linear-gradient(to right, ${c} 1px, transparent 1px), linear-gradient(to bottom, ${c} 1px, transparent 1px)`;
                patLayer.style.backgroundSize = '22px 22px';
            } else if (st.bgPattern === 'mesh') {
                patLayer.style.backgroundImage = `radial-gradient(circle at 90% 8%, ${hexToRgba(st.accent, 0.22)}, transparent 45%), radial-gradient(circle at 10% 92%, ${hexToRgba(st.accent, 0.16)}, transparent 45%)`;
            }
        }

        if (!skipItemsRender) {
            renderPhonePreview(IS_EDIT_MODE ? editItems : draftItems, st);
        }
    }

    function togglePreviewFolder(uid) {
        const body = document.getElementById(`previewFolderBody_${uid}`);
        const chev = document.getElementById(`previewFolderChev_${uid}`);
        if (!body) return;
        const willOpen = body.classList.contains('hidden');
        body.classList.toggle('hidden', !willOpen);
        if (chev) chev.style.transform = willOpen ? 'rotate(180deg)' : 'rotate(0deg)';
    }

    function openPreviewDrilldown(folderKey) {
        activePreviewFolderKey = String(folderKey);
        renderPhonePreview(IS_EDIT_MODE ? editItems : draftItems);
    }

    function closePreviewDrilldown() {
        activePreviewFolderKey = null;
        renderPhonePreview(IS_EDIT_MODE ? editItems : draftItems);
    }

    const NOTICE_TONE_COLORS = {
        theme: null,
        info: '#2563EB',
        warning: '#D97706',
        success: '#059669',
        danger: '#E11D48',
    };

    function resolveNoticeColor(st, customColor, noticeTone) {
        if (customColor) return customColor;
        const t = noticeTone || 'theme';
        return NOTICE_TONE_COLORS[t] || st.accent;
    }

    function renderNoticeBlockHtml(st, opts) {
        const label = opts.label || 'Informasi Penting FEB UNJ';
        const subtitle = opts.subtitle || '';
        const icon = opts.icon || 'megaphone';
        const badge = opts.badge || '';
        const color = opts.color || st.accent;
        const tpl = opts.template || 'accent_left';
        const anim = opts.anim || 'none';
        const compact = Boolean(opts.compact);

        const animCls = anim === 'shimmer' ? 'lh-anim-shimmer' : (anim === 'pulse' ? 'lh-anim-pulse' : '');
        const padCls = compact ? 'p-3 rounded-xl' : 'p-3.5 rounded-2xl';
        const titleCls = compact ? 'text-[11px] font-extrabold' : 'text-xs font-extrabold';
        const subCls = compact ? 'text-[9.5px] leading-relaxed' : 'text-[11px] leading-relaxed';

        const iconBoxSoft = st.isDark
            ? `background-color:${hexToRgba(color, 0.28)}; border:1px solid ${hexToRgba(color, 0.50)}; color:#ffffff;`
            : `background-color:${hexToRgba(color, 0.14)}; color:${escapeHtml(color)};`;
        const badgeSoft = st.isDark
            ? `background-color:${hexToRgba(color, 0.28)}; border:1px solid ${hexToRgba(color, 0.55)}; color:rgba(255,255,255,0.95);`
            : `background-color:${hexToRgba(color, 0.14)}; color:${escapeHtml(color)};`;
        const badgeSolid = 'background-color:rgba(255,255,255,0.24); color:#ffffff;';

        const makeBadge = (styleStr) => badge
            ? `<span class="px-1.5 py-0.5 rounded-full text-[8.5px] font-extrabold uppercase tracking-wide shrink-0" style="${styleStr}">${escapeHtml(badge)}</span>`
            : '';

        if (tpl === 'gradient_banner') {
            return `
                <div class="${padCls} relative overflow-hidden text-white shadow-md ${animCls}"
                    style="background:linear-gradient(135deg, ${escapeHtml(color)} 0%, ${hexToRgba(color, 0.78)} 100%); box-shadow:0 10px 24px -10px ${hexToRgba(color, 0.55)};">
                    <div class="flex items-start gap-2.5 relative z-10">
                        <span class="${compact ? 'w-7 h-7 rounded-lg' : 'w-8 h-8 rounded-xl'} bg-white/20 border border-white/30 flex items-center justify-center flex-shrink-0 text-white">
                            ${renderLinkHubIcon(icon, compact ? 'w-3.5 h-3.5' : 'w-4 h-4')}
                        </span>
                        <div class="min-w-0 flex-1 space-y-0.5">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <p class="${titleCls} text-white">${escapeHtml(label)}</p>
                                ${makeBadge(badgeSolid)}
                            </div>
                            ${subtitle ? `<p class="${subCls} text-white/90">${escapeHtml(subtitle)}</p>` : ''}
                        </div>
                    </div>
                </div>
            `;
        }

        if (tpl === 'soft_callout') {
            return `
                <div class="${padCls} border relative overflow-hidden ${animCls}"
                    style="background-color:${hexToRgba(color, st.isDark ? 0.20 : 0.09)}; border-color:${hexToRgba(color, st.isDark ? 0.45 : 0.28)}; backdrop-filter:blur(8px);">
                    <div class="flex items-start gap-2.5">
                        <span class="${compact ? 'w-7 h-7 rounded-lg' : 'w-8 h-8 rounded-xl'} flex items-center justify-center flex-shrink-0 text-white shadow-xs"
                            style="background-color:${escapeHtml(color)};">
                            ${renderLinkHubIcon(icon, compact ? 'w-3.5 h-3.5' : 'w-4 h-4')}
                        </span>
                        <div class="min-w-0 flex-1 space-y-0.5">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <p class="${titleCls}">${escapeHtml(label)}</p>
                                ${makeBadge(badgeSoft)}
                            </div>
                            ${subtitle ? `<p class="${subCls} opacity-85">${escapeHtml(subtitle)}</p>` : ''}
                        </div>
                    </div>
                </div>
            `;
        }

        if (tpl === 'urgent_ribbon') {
            return `
                <div class="${compact ? 'rounded-xl' : 'rounded-2xl'} border overflow-hidden relative ${animCls}"
                    style="background-color:${st.isDark ? 'rgba(255,255,255,0.10)' : 'rgba(255,255,255,0.98)'}; border-color:${hexToRgba(color, st.isDark ? 0.45 : 0.32)}; box-shadow:0 8px 20px -10px ${hexToRgba(color, 0.35)};">
                    <div class="h-1.5 w-full" style="background:linear-gradient(90deg, ${escapeHtml(color)} 0%, ${hexToRgba(color, 0.65)} 100%);"></div>
                    <div class="${compact ? 'p-2.5' : 'p-3.5'} space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span class="w-2 h-2 rounded-full animate-pulse flex-shrink-0" style="background-color:${escapeHtml(color)};"></span>
                                <span class="w-5 h-5 rounded-md flex items-center justify-center flex-shrink-0" style="${iconBoxSoft}">
                                    ${renderLinkHubIcon(icon, 'w-3 h-3')}
                                </span>
                                <p class="${titleCls} truncate">${escapeHtml(label)}</p>
                            </div>
                            ${makeBadge(badgeSoft)}
                        </div>
                        ${subtitle ? `<p class="${subCls} opacity-80 pl-3.5">${escapeHtml(subtitle)}</p>` : ''}
                    </div>
                </div>
            `;
        }

        if (tpl === 'glass_pill') {
            return `
                <div class="${compact ? 'px-3 py-2.5 rounded-2xl' : 'px-4 py-3 rounded-2xl'} border flex items-center gap-2.5 ${animCls}"
                    style="background-color:${st.isDark ? 'rgba(255,255,255,0.12)' : 'rgba(255,255,255,0.86)'}; border-color:${st.isDark ? 'rgba(255,255,255,0.22)' : 'rgba(226,232,240,0.95)'}; backdrop-filter:blur(12px);">
                    <span class="${compact ? 'w-7 h-7' : 'w-8 h-8'} rounded-full flex items-center justify-center flex-shrink-0 text-white shadow-xs"
                        style="background-color:${escapeHtml(color)};">
                        ${renderLinkHubIcon(icon, 'w-3.5 h-3.5')}
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <p class="${titleCls}">${escapeHtml(label)}</p>
                            ${makeBadge(badgeSoft)}
                        </div>
                        ${subtitle ? `<p class="${subCls} opacity-80 truncate">${escapeHtml(subtitle)}</p>` : ''}
                    </div>
                </div>
            `;
        }

        if (tpl === 'minimal_quote') {
            return `
                <div class="${compact ? 'py-2.5 px-3 rounded-r-xl' : 'py-3 px-3.5 rounded-r-2xl'} border-l-[3px] space-y-1 ${animCls}"
                    style="border-color:${escapeHtml(color)}; background-color:${st.isDark ? 'rgba(255,255,255,0.06)' : hexToRgba(color, 0.045)};">
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <span class="flex items-center justify-center flex-shrink-0" style="color:${st.isDark ? '#ffffff' : escapeHtml(color)};">
                            ${renderLinkHubIcon(icon, 'w-3.5 h-3.5')}
                        </span>
                        <p class="${titleCls}">${escapeHtml(label)}</p>
                        ${makeBadge(badgeSoft)}
                    </div>
                    ${subtitle ? `<p class="${subCls} opacity-80 italic">${escapeHtml(subtitle)}</p>` : ''}
                </div>
            `;
        }

        // Default: 'accent_left'
        return `
            <div class="${padCls} border relative overflow-hidden ${animCls}"
                style="background-color:${st.isDark ? 'rgba(255,255,255,0.10)' : 'rgba(255,255,255,0.96)'}; border-color:${st.isDark ? 'rgba(255,255,255,0.18)' : '#e2e8f0'};">
                <div class="absolute left-0 top-0 bottom-0 w-1.5" style="background-color:${escapeHtml(color)};"></div>
                <div class="pl-2.5 space-y-1">
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <span class="${compact ? 'w-5 h-5 rounded-md' : 'w-6 h-6 rounded-lg'} flex items-center justify-center flex-shrink-0" style="${iconBoxSoft}">
                            ${renderLinkHubIcon(icon, compact ? 'w-3 h-3' : 'w-3.5 h-3.5')}
                        </span>
                        <p class="${titleCls} flex-1 min-w-0">${escapeHtml(label)}</p>
                        ${makeBadge(badgeSoft)}
                    </div>
                    ${subtitle ? `<p class="${subCls} opacity-80 ${compact ? 'pl-6.5' : 'pl-8'}">${escapeHtml(subtitle)}</p>` : ''}
                </div>
            </div>
        `;
    }

    function renderPreviewCardStyles(st, itemColor, variant) {
        const isFeatured = variant === 'featured';
        let cardStyle = '';
        let iconStyle = `background-color:${escapeHtml(itemColor)}; color:#ffffff;`;
        let badgeStyle = st.isDark
            ? `background-color:${hexToRgba(itemColor, 0.28)}; border:1px solid ${hexToRgba(itemColor, 0.55)}; color:rgba(255,255,255,0.95);`
            : `background-color:${hexToRgba(itemColor, 0.15)}; color:${escapeHtml(itemColor)};`;

        if (isFeatured) {
            cardStyle = `background:linear-gradient(135deg, ${escapeHtml(itemColor)}, ${hexToRgba(itemColor, 0.85)}); border-color:rgba(255,255,255,0.25); color:#ffffff;`;
            iconStyle = 'background-color:rgba(255,255,255,0.22); color:#ffffff;';
            badgeStyle = 'background-color:rgba(255,255,255,0.24); color:#ffffff;';
        } else if (variant === 'soft') {
            cardStyle = `background-color:${hexToRgba(itemColor, st.isDark ? 0.22 : 0.10)}; border-color:${hexToRgba(itemColor, st.isDark ? 0.45 : 0.30)}; color:${st.isDark ? '#ffffff' : '#0f172a'};`;
        } else if (variant === 'outline') {
            cardStyle = `background-color:${st.isDark ? 'transparent' : 'rgba(255,255,255,0.45)'}; border:2px solid ${escapeHtml(itemColor)}; color:${st.isDark ? '#ffffff' : '#0f172a'};`;
        } else {
            if (st.buttonStyle === 'glass') {
                cardStyle = `background-color:${st.isDark ? 'rgba(255,255,255,0.12)' : 'rgba(255,255,255,0.68)'}; border-color:${st.isDark ? 'rgba(255,255,255,0.26)' : 'rgba(255,255,255,0.85)'}; color:${st.isDark ? '#ffffff' : '#0f172a'}; backdrop-filter:blur(10px);`;
            } else if (st.buttonStyle === 'outline') {
                cardStyle = `background-color:transparent; border:2px solid ${st.isDark ? 'rgba(255,255,255,0.35)' : '#cbd5e1'}; color:${st.isDark ? '#ffffff' : '#0f172a'};`;
            } else if (st.buttonStyle === 'brutal') {
                const bCol = st.isDark ? '#ffffff' : '#0f172a';
                cardStyle = `background-color:${st.isDark ? '#0f172a' : '#ffffff'}; border:2px solid ${bCol}; box-shadow:3px 3px 0 0 ${bCol}; color:${st.isDark ? '#ffffff' : '#0f172a'};`;
            } else {
                cardStyle = `background-color:${st.isDark ? 'rgba(255,255,255,0.11)' : '#ffffff'}; border-color:${st.isDark ? 'rgba(255,255,255,0.18)' : '#e2e8f0'}; color:${st.isDark ? '#ffffff' : '#0f172a'};`;
            }
        }
        return { cardStyle, iconStyle, badgeStyle };
    }

    function renderPhonePreview(items, precomputedSt = null) {
        const st = precomputedSt || getPreviewAppearanceState();
        const phoneItemsEl = document.getElementById('livePhoneItems');
        if (!phoneItemsEl) return;

        const activeItems = (items || []).filter(it => it.is_active !== false);
        const isGrid2 = st.layoutMode === 'grid_2';
        phoneItemsEl.className = isGrid2 ? 'grid grid-cols-2 gap-2' : 'space-y-2';

        if (!activeItems.length) {
            phoneItemsEl.innerHTML = `
                <div class="${isGrid2 ? 'col-span-2' : ''} p-3 rounded-xl border text-center text-[11px] font-bold opacity-75"
                    style="background-color:${st.isDark ? 'rgba(255,255,255,0.10)' : '#ffffff'}; border-color:${st.isDark ? 'rgba(255,255,255,0.18)' : '#e2e8f0'};">
                    Contoh Tombol Tautan Layanan
                </div>
            `;
            if (typeof lucide !== 'undefined') lucide.createIcons();
            return;
        }

        const socials = activeItems.filter(it => it.type === 'social');
        const allBody = activeItems.filter(it => it.type !== 'social');

        const keyOf = (it) => IS_EDIT_MODE ? String(it.id) : String(it.temp_id);
        const parentKeyOf = (it) => IS_EDIT_MODE ? (it.parent_id ? String(it.parent_id) : '') : String(it.parent_temp_id || '');

        const topBody = allBody.filter(it => parentKeyOf(it) === '');
        const childMap = new Map();
        allBody.forEach(it => {
            const pk = parentKeyOf(it);
            if (!pk) return;
            if (!childMap.has(pk)) childMap.set(pk, []);
            childMap.get(pk).push(it);
        });

        let html = '';
        const radiusCls = st.buttonStyle === 'pill' ? 'rounded-full' : (st.buttonStyle === 'brutal' ? 'rounded-lg' : 'rounded-xl');

        // 1. Check if Drill-Down Sub-Menu View is Active inside Phone Mockup
        if (activePreviewFolderKey) {
            const activeParent = topBody.find(it => keyOf(it) === activePreviewFolderKey);
            if (activeParent) {
                const pStyle = activeParent.style_options || activeParent;
                const pColor = pStyle.custom_color || st.accent;
                const pChildren = childMap.get(activePreviewFolderKey) || [];
                phoneItemsEl.className = 'space-y-2';

                let subHtml = `
                    <div class="rounded-2xl p-3 border space-y-2.5"
                        style="background-color:${st.isDark ? 'rgba(255,255,255,0.08)' : 'rgba(255,255,255,0.78)'}; border-color:${st.isDark ? 'rgba(255,255,255,0.16)' : 'rgba(226,232,240,0.95)'}; backdrop-filter:blur(12px);">
                        <div class="flex items-center justify-between gap-2">
                            <button type="button" onclick="closePreviewDrilldown()"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border text-[10px] font-extrabold cursor-pointer transition-opacity hover:opacity-90"
                                style="background-color:${st.isDark ? 'rgba(255,255,255,0.16)' : '#ffffff'}; border-color:${st.isDark ? 'rgba(255,255,255,0.26)' : '#e2e8f0'}; color:${st.isDark ? '#ffffff' : '#0f172a'};">
                                <i data-lucide="arrow-left" class="w-3 h-3"></i>
                                <span>Kembali</span>
                            </button>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full border text-[9px] font-extrabold uppercase tracking-wide"
                                style="background-color:${st.isDark ? 'rgba(255,255,255,0.14)' : '#f1f5f9'}; border-color:${st.isDark ? 'rgba(255,255,255,0.22)' : '#e2e8f0'}; color:${st.isDark ? 'rgba(255,255,255,0.95)' : '#334155'};">
                                <i data-lucide="folder-open" class="w-2.5 h-2.5"></i>
                                <span>Sub-Menu &bull; ${pChildren.length} tautan</span>
                            </span>
                        </div>
                        <div class="relative overflow-hidden rounded-xl p-3 text-white shadow-sm"
                            style="background:linear-gradient(135deg, ${escapeHtml(pColor)} 0%, ${hexToRgba(pColor, 0.78)} 100%); box-shadow:0 8px 20px -8px ${hexToRgba(pColor, 0.55)};">
                            <div class="flex items-center gap-2.5 relative z-10">
                                <span class="w-9 h-9 rounded-xl bg-white/20 border border-white/30 flex items-center justify-center text-white flex-shrink-0">
                                    ${renderLinkHubIcon(activeParent.icon || 'folder-open', 'w-4 h-4')}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[8px] font-bold uppercase tracking-widest text-white/80">Kategori Menu</p>
                                    <p class="text-xs font-extrabold truncate text-white">${escapeHtml(activeParent.label)}</p>
                                    ${activeParent.subtitle ? `<p class="text-[9.5px] text-white/85 truncate">${escapeHtml(activeParent.subtitle)}</p>` : ''}
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 px-0.5">
                            <span class="text-[8.5px] font-extrabold uppercase tracking-widest ${st.isDark ? 'text-white/65' : 'text-slate-500'}">Pilih Tautan</span>
                            <span class="h-px flex-1" style="background:${st.isDark ? 'rgba(255,255,255,0.15)' : '#e2e8f0'};"></span>
                        </div>
                        <div class="space-y-2">
                `;

                if (!pChildren.length) {
                    subHtml += `<div class="p-4 rounded-xl border text-center text-[10px] opacity-70" style="border-color:${st.isDark ? 'rgba(255,255,255,0.18)' : '#e2e8f0'};">Belum ada sub-tautan di dalam menu ini.</div>`;
                } else {
                    pChildren.forEach(ch => {
                        const chSt = ch.style_options || ch;
                        const chCol = chSt.custom_color || pColor;
                        const chStyles = renderPreviewCardStyles(st, chCol, chSt.variant || 'default');
                        subHtml += `
                            <div class="flex items-center gap-2.5 p-2.5 ${radiusCls} border" style="${chStyles.cardStyle}">
                                <span class="w-7 h-7 ${st.buttonStyle === 'pill' ? 'rounded-full' : 'rounded-lg'} flex items-center justify-center flex-shrink-0" style="${chStyles.iconStyle}">
                                    ${renderLinkHubIcon(ch.icon || 'link', 'w-3.5 h-3.5')}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5">
                                        <p class="text-[11px] font-bold truncate">${escapeHtml(ch.label)}</p>
                                        ${ch.badge_text ? `<span class="px-1.5 py-0.5 rounded-full text-[8px] font-extrabold uppercase shrink-0" style="${chStyles.badgeStyle}">${escapeHtml(ch.badge_text)}</span>` : ''}
                                    </div>
                                    ${ch.subtitle ? `<p class="text-[9.5px] opacity-75 truncate">${escapeHtml(ch.subtitle)}</p>` : ''}
                                </div>
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 opacity-50 flex-shrink-0"></i>
                            </div>
                        `;
                    });
                }

                subHtml += `</div></div>`;
                phoneItemsEl.innerHTML = subHtml;
                if (typeof lucide !== 'undefined') lucide.createIcons();
                return;
            } else {
                activePreviewFolderKey = null;
            }
        }

        // 2. Render 5 Social Bar Templates
        if (socials.length) {
            const ss = st.socialStyle || 'icon_squircle';
            let wrapCls = `${isGrid2 ? 'col-span-2' : ''} flex flex-wrap justify-center gap-1.5 pb-1`;
            let wrapStyle = '';
            if (ss === 'dock_floating') {
                wrapCls = `${isGrid2 ? 'col-span-2' : ''} flex flex-wrap justify-center gap-1.5 px-3 py-1.5 rounded-full border mx-auto w-fit`;
                wrapStyle = `background-color:${st.isDark ? 'rgba(255,255,255,0.14)' : 'rgba(255,255,255,0.85)'}; border-color:${st.isDark ? 'rgba(255,255,255,0.22)' : '#e2e8f0'}; backdrop-filter:blur(10px);`;
            }

            html += `<div class="${wrapCls}" style="${wrapStyle}">` +
                socials.map(soc => {
                    const socColor = soc.style_options?.custom_color || soc.custom_color || st.accent;
                    const hasCustom = Boolean(soc.style_options?.custom_color || soc.custom_color);
                    if (ss === 'pill_labeled') {
                        const bg = st.isDark ? 'rgba(255,255,255,0.12)' : '#ffffff';
                        const brd = hasCustom ? socColor : (st.isDark ? 'rgba(255,255,255,0.22)' : '#e2e8f0');
                        const clr = hasCustom ? socColor : (st.isDark ? '#ffffff' : '#0f172a');
                        return `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border text-[10px] font-bold" style="background:${bg}; border-color:${escapeHtml(brd)}; color:${escapeHtml(clr)};">${renderLinkHubIcon(soc.icon || 'globe', 'w-3 h-3')}<span>${escapeHtml(soc.label)}</span></span>`;
                    }
                    if (ss === 'brand_filled') {
                        return `<span class="w-8 h-8 rounded-xl flex items-center justify-center text-white shadow-xs" style="background-color:${escapeHtml(socColor)};" title="${escapeHtml(soc.label)}">${renderLinkHubIcon(soc.icon || 'globe', 'w-3.5 h-3.5')}</span>`;
                    }
                    const shape = ss === 'icon_circle' ? 'rounded-full' : 'rounded-xl';
                    const clr = hasCustom ? socColor : (st.isDark ? '#ffffff' : '#0f172a');
                    const brd = hasCustom ? socColor : (st.isDark ? 'rgba(255,255,255,0.2)' : '#e2e8f0');
                    const bg = ss === 'dock_floating' ? 'transparent' : (st.isDark ? 'rgba(255,255,255,0.12)' : '#ffffff');
                    const extraCls = ss === 'dock_floating' ? 'border-0' : 'border';
                    return `<span class="w-8 h-8 ${shape} ${extraCls} flex items-center justify-center" style="background-color:${bg}; border-color:${escapeHtml(brd)}; color:${escapeHtml(clr)};" title="${escapeHtml(soc.label)}">${renderLinkHubIcon(soc.icon || 'globe', 'w-3.5 h-3.5')}</span>`;
                }).join('') + '</div>';
        }

        // 2. Render Body Items (Headers + Notices + Standalone Links + Parent/Child Folders)
        topBody.forEach((item, idx) => {
            const itemStyle = item.style_options || item;
            const itemColor = itemStyle.custom_color || st.accent;

            if (item.type === 'header') {
                const ht = itemStyle.header_template || 'divider_center';
                if (ht === 'pill_badge') {
                    html += `<div class="${isGrid2 ? 'col-span-2' : ''} pt-2 flex flex-col items-center gap-1"><span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[9.5px] font-extrabold uppercase tracking-wider" style="background:${hexToRgba(itemColor, 0.16)}; color:${escapeHtml(itemColor)};">${item.icon && item.icon !== 'link' ? renderLinkHubIcon(item.icon, 'w-3 h-3') : ''}${escapeHtml(item.label)}</span>${item.subtitle ? `<p class="text-[9.5px] opacity-75 text-center">${escapeHtml(item.subtitle)}</p>` : ''}</div>`;
                } else if (ht === 'left_accent') {
                    html += `<div class="${isGrid2 ? 'col-span-2' : ''} pt-2 flex items-center gap-2 pl-2 border-l-[3px]" style="border-color:${escapeHtml(itemColor)};">${item.icon && item.icon !== 'link' ? `<span class="w-6 h-6 rounded-lg flex items-center justify-center flex-shrink-0" style="background:${hexToRgba(itemColor, 0.14)}; color:${escapeHtml(itemColor)};">${renderLinkHubIcon(item.icon, 'w-3 h-3')}</span>` : ''}<div><p class="text-[11px] font-extrabold tracking-tight">${escapeHtml(item.label)}</p>${item.subtitle ? `<p class="text-[9.5px] opacity-75">${escapeHtml(item.subtitle)}</p>` : ''}</div></div>`;
                } else if (ht === 'gradient_banner') {
                    html += `<div class="${isGrid2 ? 'col-span-2' : ''} pt-1"><div class="p-2.5 rounded-xl text-white flex items-center gap-2 shadow-xs" style="background:linear-gradient(135deg, ${escapeHtml(itemColor)}, ${hexToRgba(itemColor, 0.78)});"><span class="w-6 h-6 rounded-lg bg-white/20 flex items-center justify-center flex-shrink-0">${renderLinkHubIcon(item.icon || 'sparkles', 'w-3.5 h-3.5')}</span><div class="min-w-0"><p class="text-[10.5px] font-extrabold truncate">${escapeHtml(item.label)}</p>${item.subtitle ? `<p class="text-[9px] text-white/85 truncate">${escapeHtml(item.subtitle)}</p>` : ''}</div></div></div>`;
                } else if (ht === 'minimal_caps') {
                    html += `<div class="${isGrid2 ? 'col-span-2' : ''} pt-2.5 pb-0.5"><p class="text-[9.5px] font-extrabold uppercase tracking-[0.2em] opacity-65">${escapeHtml(item.label)}</p>${item.subtitle ? `<p class="text-[9.5px] opacity-65 mt-0.5">${escapeHtml(item.subtitle)}</p>` : ''}</div>`;
                } else {
                    html += `<div class="${isGrid2 ? 'col-span-2' : ''} pt-2 space-y-0.5"><div class="flex items-center gap-2"><div class="h-px flex-1" style="background:${st.isDark ? 'rgba(255,255,255,0.18)' : 'rgba(15,23,42,0.14)'};"></div><p class="text-[9.5px] font-extrabold uppercase tracking-widest opacity-75">${escapeHtml(item.label)}</p><div class="h-px flex-1" style="background:${st.isDark ? 'rgba(255,255,255,0.18)' : 'rgba(15,23,42,0.14)'};"></div></div>${item.subtitle ? `<p class="text-center text-[9.5px] opacity-70">${escapeHtml(item.subtitle)}</p>` : ''}</div>`;
                }
            } else if (item.type === 'notice') {
                const noticeColor = resolveNoticeColor(st, itemStyle.custom_color, itemStyle.notice_tone);
                html += `<div class="${isGrid2 ? 'col-span-2' : ''}">${renderNoticeBlockHtml(st, {
                    label: item.label,
                    subtitle: item.subtitle,
                    icon: item.icon || 'megaphone',
                    badge: item.badge_text,
                    color: noticeColor,
                    template: itemStyle.notice_template || 'accent_left',
                    anim: itemStyle.highlight_anim || 'none',
                    compact: true,
                })}</div>`;
            } else {
                const variant = itemStyle.variant || 'default';
                const anim = itemStyle.highlight_anim || 'none';
                const animCls = anim === 'shimmer' ? 'lh-anim-shimmer' : (anim === 'pulse' ? 'lh-anim-pulse' : '');
                const { cardStyle, iconStyle, badgeStyle } = renderPreviewCardStyles(st, itemColor, variant);
                const children = childMap.get(keyOf(item)) || [];
                const isFolder = Boolean(itemStyle.is_folder) || children.length > 0;

                if (isFolder) {
                    const ft = itemStyle.folder_template || 'accordion_card';
                    if (ft === 'drilldown_page') {
                        html += `
                            <button type="button" onclick="openPreviewDrilldown('${escapeHtml(keyOf(item))}')"
                                class="${isGrid2 ? 'col-span-2' : ''} w-full text-left flex items-center gap-2.5 p-2.5 ${radiusCls} border ${animCls} cursor-pointer" style="${cardStyle}">
                                <span class="w-7 h-7 ${st.buttonStyle === 'pill' ? 'rounded-full' : 'rounded-lg'} flex items-center justify-center flex-shrink-0" style="${iconStyle}">
                                    ${renderLinkHubIcon(item.icon || 'folder-open', 'w-3.5 h-3.5')}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5">
                                        <p class="text-[11px] font-bold truncate">${escapeHtml(item.label)}</p>
                                        <span class="px-1.5 py-0.5 rounded-full text-[8px] font-extrabold shrink-0" style="${badgeStyle}">${children.length} link</span>
                                    </div>
                                    ${item.subtitle ? `<p class="text-[9.5px] opacity-75 truncate">${escapeHtml(item.subtitle)}</p>` : ''}
                                </div>
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 opacity-60 flex-shrink-0"></i>
                            </button>
                        `;
                    } else {
                        const uid = `${idx}_${escapeHtml(keyOf(item))}`;
                        const isOpen = Boolean(itemStyle.default_open);
                        const subCls = ft === 'bento_subgrid' ? 'grid grid-cols-2 gap-1.5 pt-1.5' : (ft === 'tree_indent' ? 'pl-3 ml-3 border-l-2 space-y-1.5 pt-1.5' : 'space-y-1.5 pt-1.5');
                        const subStyle = ft === 'tree_indent' ? `border-color:${hexToRgba(itemColor, 0.4)};` : '';

                        html += `<div class="${isGrid2 ? 'col-span-2' : ''} space-y-1">`;
                        html += `
                            <button type="button" onclick="togglePreviewFolder('${uid}')" class="w-full text-left flex items-center gap-2.5 p-2.5 ${radiusCls} border ${animCls} cursor-pointer" style="${cardStyle}">
                                <span class="w-7 h-7 ${st.buttonStyle === 'pill' ? 'rounded-full' : 'rounded-lg'} flex items-center justify-center flex-shrink-0" style="${iconStyle}">
                                    ${renderLinkHubIcon(item.icon || 'folder-open', 'w-3.5 h-3.5')}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5">
                                        <p class="text-[11px] font-bold truncate">${escapeHtml(item.label)}</p>
                                        <span class="px-1.5 py-0.5 rounded-full text-[8px] font-extrabold shrink-0" style="${badgeStyle}">${children.length} link</span>
                                    </div>
                                    ${item.subtitle ? `<p class="text-[9.5px] opacity-75 truncate">${escapeHtml(item.subtitle)}</p>` : ''}
                                </div>
                                <span id="previewFolderChev_${uid}" class="transition-transform opacity-60 flex-shrink-0" style="transform:rotate(${isOpen ? '180deg' : '0deg'});">
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                </span>
                            </button>
                        `;

                        html += `<div id="previewFolderBody_${uid}" class="${isOpen ? '' : 'hidden'} ${subCls}" style="${subStyle}">`;
                        if (!children.length) {
                            html += `<p class="text-[9.5px] opacity-60 italic px-2 py-1">Belum ada sub-tautan.</p>`;
                        } else {
                            children.forEach(ch => {
                                const chSt = ch.style_options || ch;
                                const chCol = chSt.custom_color || itemColor;
                                const chStyles = renderPreviewCardStyles(st, chCol, chSt.variant || 'default');
                                html += `
                                    <div class="flex items-center gap-2 p-2 rounded-xl border text-[10.5px]" style="${chStyles.cardStyle}">
                                        <span class="w-6 h-6 rounded-lg flex items-center justify-center flex-shrink-0" style="${chStyles.iconStyle}">
                                            ${renderLinkHubIcon(ch.icon || 'link', 'w-3 h-3')}
                                        </span>
                                        <span class="font-bold truncate flex-1">${escapeHtml(ch.label)}</span>
                                        <i data-lucide="chevron-right" class="w-3 h-3 opacity-50 flex-shrink-0"></i>
                                    </div>
                                `;
                            });
                        }
                        html += `</div></div>`;
                    }
                } else {
                    const badgeHtml = item.badge_text
                        ? `<span class="px-1.5 py-0.5 rounded-full text-[8px] font-extrabold uppercase shrink-0" style="${badgeStyle}">${escapeHtml(item.badge_text)}</span>`
                        : '';

                    html += `
                        <div class="flex ${isGrid2 ? 'flex-col items-start gap-1.5 p-2.5' : 'items-center gap-2.5 p-2.5'} ${radiusCls} border ${animCls}" style="${cardStyle}">
                            <div class="${isGrid2 ? 'w-full flex items-center justify-between' : 'flex-shrink-0'}">
                                <span class="w-7 h-7 ${st.buttonStyle === 'pill' ? 'rounded-full' : 'rounded-lg'} flex items-center justify-center" style="${iconStyle}">
                                    ${renderLinkHubIcon(item.icon || 'link', 'w-3.5 h-3.5')}
                                </span>
                                ${isGrid2 ? badgeHtml : ''}
                            </div>
                            <div class="min-w-0 flex-1 w-full">
                                <div class="flex items-center gap-1.5">
                                    <p class="text-[11px] font-bold truncate">${escapeHtml(item.label)}</p>
                                    ${!isGrid2 ? badgeHtml : ''}
                                </div>
                                ${item.subtitle ? `<p class="text-[9.5px] opacity-75 truncate">${escapeHtml(item.subtitle)}</p>` : ''}
                            </div>
                            ${!isGrid2 ? '<i data-lucide="chevron-right" class="w-3.5 h-3.5 opacity-50 flex-shrink-0"></i>' : ''}
                        </div>
                    `;
                }
            }
        });

        phoneItemsEl.innerHTML = html;
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    /* ==================== MODAL CONTROLLERS ==================== */
    function populateParentDropdown(prefix, excludeKey = null, preselectedParent = '') {
        const select = document.getElementById(`${prefix}ParentSelect`);
        if (!select) return;

        const list = IS_EDIT_MODE ? editItems : draftItems;
        const candidates = list.filter(it => {
            if (it.type !== 'link') return false;
            const pk = IS_EDIT_MODE ? it.parent_id : it.parent_temp_id;
            if (pk) return false;
            const k = IS_EDIT_MODE ? String(it.id) : String(it.temp_id);
            if (excludeKey && k === String(excludeKey)) return false;
            return true;
        });

        select.innerHTML = '<option value="">&mdash; Tampil Mandiri (Top-Level) &mdash;</option>' +
            candidates.map(p => {
                const val = IS_EDIT_MODE ? p.id : p.temp_id;
                return `<option value="${escapeHtml(val)}">${escapeHtml(p.label)}</option>`;
            }).join('');

        if (preselectedParent) {
            select.value = String(preselectedParent);
        }
    }

    function openBlockModal(titleText) {
        document.getElementById('blockModalHeading').textContent = titleText;
        document.getElementById('blockModal')?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        updateBlockModalPreview();
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function applyThemedSurfaceStyles(canvasEl, patternEl, st, baseClass) {
        if (!canvasEl) return;
        const fontCss = st.fontFamily === 'inter'
            ? "'Inter', sans-serif"
            : (st.fontFamily === 'poppins' ? "'Poppins', sans-serif" : (st.fontFamily === 'playfair' ? "'Playfair Display', serif" : "'Plus Jakarta Sans', sans-serif"));
        const bodyCss = st.fontFamily === 'playfair' ? "'Inter', sans-serif" : fontCss;

        canvasEl.style.fontFamily = bodyCss;
        canvasEl.style.background = '';
        canvasEl.style.backgroundColor = '';

        let bgCls = baseClass + ' ';
        if (st.bgMode === 'custom_gradient') {
            canvasEl.style.background = `linear-gradient(135deg, ${st.bgColor1} 0%, ${st.bgColor2} 100%)`;
            bgCls += st.isDark ? 'text-white' : 'text-slate-900';
        } else if (st.bgMode === 'custom_solid') {
            canvasEl.style.backgroundColor = st.bgColor1;
            bgCls += st.isDark ? 'text-white' : 'text-slate-900';
        } else {
            const themeBgMap = {
                unj_official: 'bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-950 text-white',
                dark_minimal: 'bg-gradient-to-br from-slate-950 via-zinc-900 to-slate-900 text-white',
                ocean_breeze: 'bg-gradient-to-br from-cyan-950 via-sky-900 to-blue-950 text-white',
                royal_violet: 'bg-gradient-to-br from-indigo-950 via-violet-900 to-purple-950 text-white',
                academic_clean: 'bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 text-slate-900',
                bento_cream: 'bg-gradient-to-br from-stone-100 via-amber-50/70 to-stone-50 text-stone-900',
                sunset_glow: 'bg-gradient-to-br from-rose-50 via-pink-50 to-orange-50 text-slate-900',
                feb_modern: 'bg-gradient-to-br from-orange-50 via-amber-50 to-white text-slate-900',
            };
            bgCls += themeBgMap[st.theme] || themeBgMap.feb_modern;
        }
        canvasEl.className = bgCls;

        if (patternEl) {
            patternEl.style.backgroundImage = '';
            patternEl.style.backgroundSize = '';
            if (st.bgPattern === 'dots') {
                const c = st.isDark ? 'rgba(255,255,255,0.13)' : 'rgba(15,23,42,0.09)';
                patternEl.style.backgroundImage = `radial-gradient(${c} 1.2px, transparent 1.2px)`;
                patternEl.style.backgroundSize = '18px 18px';
            } else if (st.bgPattern === 'grid') {
                const c = st.isDark ? 'rgba(255,255,255,0.08)' : 'rgba(15,23,42,0.06)';
                patternEl.style.backgroundImage = `linear-gradient(to right, ${c} 1px, transparent 1px), linear-gradient(to bottom, ${c} 1px, transparent 1px)`;
                patternEl.style.backgroundSize = '22px 22px';
            } else if (st.bgPattern === 'mesh') {
                patternEl.style.backgroundImage = `radial-gradient(circle at 90% 8%, ${hexToRgba(st.accent, 0.22)}, transparent 45%), radial-gradient(circle at 10% 92%, ${hexToRgba(st.accent, 0.16)}, transparent 45%)`;
            }
        }
    }

    function updateBlockModalPreview() {
        const modal = document.getElementById('blockModal');
        if (!modal || modal.classList.contains('hidden')) return;

        const prefix = IS_EDIT_MODE ? 'item' : 'draft';
        const st = getPreviewAppearanceState();

        const canvasEl = document.getElementById('modalPreviewCanvas');
        const patternEl = document.getElementById('modalPreviewPatternLayer');
        const hostEl = document.getElementById('modalPreviewCardHost');
        const hintEl = document.getElementById('modalPreviewHintText');

        applyThemedSurfaceStyles(
            canvasEl,
            patternEl,
            st,
            'rounded-2xl p-4 sm:p-5 min-h-[170px] lg:min-h-[300px] flex flex-col justify-center relative overflow-hidden shadow-inner border border-black/10 transition-all'
        );

        const type = document.getElementById(`${prefix}TypeInput`)?.value || 'link';
        const label = (document.getElementById(`${prefix}LabelInput`)?.value || '').trim();
        const subtitle = (document.getElementById(`${prefix}SubtitleInput`)?.value || '').trim();
        const badgeText = (document.getElementById(`${prefix}BadgeInput`)?.value || '').trim();
        const icon = document.getElementById(`${prefix}IconInput`)?.value || 'link';
        const variant = document.getElementById(`${prefix}VariantInput`)?.value || 'default';
        const customColor = document.getElementById(`${prefix}CustomColorInput`)?.value || '';
        const anim = document.getElementById(`${prefix}AnimInput`)?.value || 'none';
        const headerTpl = document.getElementById(`${prefix}HeaderTemplateInput`)?.value || 'divider_center';
        const noticeTpl = document.getElementById(`${prefix}NoticeTemplateInput`)?.value || 'accent_left';
        const noticeTone = document.getElementById(`${prefix}NoticeToneInput`)?.value || 'theme';
        const isFolder = document.getElementById(`${prefix}IsFolderInput`)?.value === '1';
        const folderTpl = document.getElementById(`${prefix}FolderTemplateInput`)?.value || 'accordion_card';
        const defaultOpen = Boolean(document.getElementById(`${prefix}DefaultOpenInput`)?.checked);
        const parentSelect = document.getElementById(`${prefix}ParentSelect`);
        const parentVal = parentSelect?.value || '';
        const parentLabel = parentVal && parentSelect?.selectedIndex >= 0
            ? parentSelect.options[parentSelect.selectedIndex].text
            : '';

        const itemColor = customColor || st.accent;
        const radiusCls = st.buttonStyle === 'pill' ? 'rounded-full' : (st.buttonStyle === 'brutal' ? 'rounded-xl' : 'rounded-2xl');
        let html = '';
        let hintText = 'Tampilan mengikuti tema, font, dan gaya tombol halaman saat ini.';

        if (type === 'header') {
            const hdrTitle = label || 'CONTOH HEADER KATEGORI';
            if (headerTpl === 'pill_badge') {
                html += `<div class="flex flex-col items-center gap-1"><span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-[10.5px] font-extrabold uppercase tracking-wider" style="background:${hexToRgba(itemColor, 0.16)}; color:${escapeHtml(itemColor)};">${icon ? renderLinkHubIcon(icon, 'w-3.5 h-3.5') : ''}<span>${escapeHtml(hdrTitle)}</span></span>${subtitle ? `<p class="text-[11px] opacity-75 text-center">${escapeHtml(subtitle)}</p>` : ''}</div>`;
            } else if (headerTpl === 'left_accent') {
                html += `<div class="pl-3 border-l-4 flex items-center gap-2.5" style="border-color:${escapeHtml(itemColor)};">${icon && icon !== 'link' ? `<span class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0" style="background:${hexToRgba(itemColor, 0.14)}; color:${escapeHtml(itemColor)};">${renderLinkHubIcon(icon, 'w-3.5 h-3.5')}</span>` : ''}<div><p class="text-xs font-extrabold tracking-tight">${escapeHtml(hdrTitle)}</p>${subtitle ? `<p class="text-[11px] opacity-75">${escapeHtml(subtitle)}</p>` : ''}</div></div>`;
            } else if (headerTpl === 'gradient_banner') {
                html += `<div class="rounded-2xl px-4 py-3 text-white shadow-md flex items-center gap-3" style="background:linear-gradient(135deg, ${escapeHtml(itemColor)}, ${hexToRgba(itemColor, 0.78)});"><span class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">${renderLinkHubIcon(icon || 'sparkles', 'w-4 h-4')}</span><div class="min-w-0"><p class="text-xs font-extrabold truncate">${escapeHtml(hdrTitle)}</p>${subtitle ? `<p class="text-[11px] text-white/85 truncate">${escapeHtml(subtitle)}</p>` : ''}</div></div>`;
            } else if (headerTpl === 'minimal_caps') {
                html += `<div class="px-1"><p class="text-[10.5px] font-extrabold uppercase tracking-[0.2em] opacity-75">${escapeHtml(hdrTitle)}</p>${subtitle ? `<p class="text-[11px] opacity-65 mt-0.5">${escapeHtml(subtitle)}</p>` : ''}</div>`;
            } else {
                html += `<div class="space-y-1"><div class="flex items-center gap-2.5"><div class="h-px flex-1" style="background:${st.isDark ? 'rgba(255,255,255,0.22)' : 'rgba(15,23,42,0.16)'};"></div><p class="text-[10.5px] font-extrabold uppercase tracking-[0.18em] opacity-80">${escapeHtml(hdrTitle)}</p><div class="h-px flex-1" style="background:${st.isDark ? 'rgba(255,255,255,0.22)' : 'rgba(15,23,42,0.16)'};"></div></div>${subtitle ? `<p class="text-center text-[11px] opacity-75">${escapeHtml(subtitle)}</p>` : ''}</div>`;
            }
            html += `<div class="mt-3 p-2.5 rounded-xl border opacity-35 pointer-events-none flex items-center gap-2.5" style="background:${st.isDark ? 'rgba(255,255,255,0.08)' : '#ffffff'}; border-color:${st.isDark ? 'rgba(255,255,255,0.15)' : '#e2e8f0'};"><span class="w-6 h-6 rounded-lg" style="background:${escapeHtml(st.accent)};"></span><span class="h-2.5 w-32 rounded-full" style="background:currentColor; opacity:0.35;"></span></div>`;
            hintText = `Template Header: "${headerTpl}". Kartu transparan di bawah hanya ilustrasi jarak konten.`;
        } else if (type === 'notice') {
            const nColor = resolveNoticeColor(st, customColor, noticeTone);
            html = renderNoticeBlockHtml(st, {
                label: label || 'Informasi Penting FEB UNJ',
                subtitle: subtitle || 'Isi keterangan atau jadwal layanan akan muncul rapi di sini.',
                icon: icon || 'megaphone',
                badge: badgeText,
                color: nColor,
                template: noticeTpl,
                anim: anim,
                compact: false,
            });
            hintText = `Template Pengumuman: "${noticeTpl}" • Nuansa "${noticeTone}". Mendukung badge sorotan & efek animasi.`;
        } else if (type === 'social') {
            const sLabel = label || 'Instagram FEB';
            const ss = st.socialStyle || 'icon_squircle';
            const hasCustom = Boolean(customColor);
            let itemHtml = '';
            if (ss === 'pill_labeled') {
                const bg = st.isDark ? 'rgba(255,255,255,0.12)' : '#ffffff';
                const brd = hasCustom ? customColor : (st.isDark ? 'rgba(255,255,255,0.22)' : '#e2e8f0');
                const clr = hasCustom ? customColor : (st.isDark ? '#ffffff' : '#0f172a');
                itemHtml = `<span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border text-xs font-bold shadow-xs" style="background:${bg}; border-color:${escapeHtml(brd)}; color:${escapeHtml(clr)};">${renderLinkHubIcon(icon || 'instagram', 'w-4 h-4')}<span>${escapeHtml(sLabel)}</span></span>`;
            } else if (ss === 'brand_filled') {
                itemHtml = `<span class="w-11 h-11 rounded-2xl flex items-center justify-center text-white shadow-md" style="background-color:${escapeHtml(itemColor)};">${renderLinkHubIcon(icon || 'instagram', 'w-5 h-5')}</span>`;
            } else if (ss === 'dock_floating') {
                itemHtml = `<span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border shadow-md" style="background:${st.isDark ? 'rgba(255,255,255,0.14)' : 'rgba(255,255,255,0.88)'}; border-color:${st.isDark ? 'rgba(255,255,255,0.22)' : '#e2e8f0'}; color:${hasCustom ? escapeHtml(customColor) : (st.isDark ? '#ffffff' : '#0f172a')};">${renderLinkHubIcon(icon || 'instagram', 'w-5 h-5')}<span class="opacity-25">•</span><span class="w-4 h-4 rounded-full bg-current opacity-20"></span></span>`;
            } else {
                const shape = ss === 'icon_circle' ? 'rounded-full' : 'rounded-2xl';
                const bg = st.isDark ? 'rgba(255,255,255,0.12)' : '#ffffff';
                const brd = hasCustom ? customColor : (st.isDark ? 'rgba(255,255,255,0.2)' : '#e2e8f0');
                const clr = hasCustom ? customColor : (st.isDark ? '#ffffff' : '#0f172a');
                itemHtml = `<span class="w-11 h-11 ${shape} border flex items-center justify-center shadow-xs" style="background:${bg}; border-color:${escapeHtml(brd)}; color:${escapeHtml(clr)};">${renderLinkHubIcon(icon || 'instagram', 'w-5 h-5')}</span>`;
            }
            html = `<div class="flex flex-col items-center gap-2.5">${itemHtml}<span class="text-[10px] opacity-70 font-semibold">${escapeHtml(sLabel)}</span></div>`;
            hintText = `Bar Sosmed memakai template "${ss}". Anda dapat mengganti template bar sosmed di tab Profil, Tema & Tampilan.`;
        } else {
            // type === 'link'
            const lTitle = label || (isFolder ? 'Layanan Mahasiswa FEB UNJ' : 'Contoh Tombol Tautan Resmi');
            const animCls = anim === 'shimmer' ? 'lh-anim-shimmer' : (anim === 'pulse' ? 'lh-anim-pulse' : '');
            const styles = renderPreviewCardStyles(st, itemColor, variant);

            if (isFolder) {
                let existingChildren = [];
                if (currentModalEditKey) {
                    const source = IS_EDIT_MODE ? editItems : draftItems;
                    existingChildren = source.filter(ch => {
                        const pk = IS_EDIT_MODE ? String(ch.parent_id || '') : String(ch.parent_temp_id || '');
                        return pk === String(currentModalEditKey);
                    }).slice(0, 3);
                }
                const sampleChildren = existingChildren.length
                    ? existingChildren
                    : [
                        { label: 'Contoh Sub-Tautan 1', icon: 'file-text' },
                        { label: 'Contoh Sub-Tautan 2', icon: 'external-link' },
                    ];

                if (folderTpl === 'drilldown_page') {
                    html = `
                        <div class="rounded-2xl p-3 border space-y-2.5"
                            style="background-color:${st.isDark ? 'rgba(255,255,255,0.08)' : 'rgba(255,255,255,0.78)'}; border-color:${st.isDark ? 'rgba(255,255,255,0.16)' : 'rgba(226,232,240,0.95)'}; backdrop-filter:blur(12px);">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border text-[10px] font-extrabold"
                                    style="background-color:${st.isDark ? 'rgba(255,255,255,0.16)' : '#ffffff'}; border-color:${st.isDark ? 'rgba(255,255,255,0.26)' : '#e2e8f0'}; color:${st.isDark ? '#ffffff' : '#0f172a'};">
                                    <i data-lucide="arrow-left" class="w-3 h-3"></i>
                                    <span>Kembali</span>
                                </span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full border text-[9px] font-extrabold uppercase tracking-wide"
                                    style="background-color:${st.isDark ? 'rgba(255,255,255,0.14)' : '#f1f5f9'}; border-color:${st.isDark ? 'rgba(255,255,255,0.22)' : '#e2e8f0'}; color:${st.isDark ? 'rgba(255,255,255,0.95)' : '#334155'};">
                                    <i data-lucide="folder-open" class="w-2.5 h-2.5"></i>
                                    <span>Sub-Menu &bull; ${sampleChildren.length} tautan</span>
                                </span>
                            </div>
                            <div class="relative overflow-hidden rounded-xl p-3 text-white shadow-sm"
                                style="background:linear-gradient(135deg, ${escapeHtml(itemColor)} 0%, ${hexToRgba(itemColor, 0.78)} 100%); box-shadow:0 8px 20px -8px ${hexToRgba(itemColor, 0.55)};">
                                <div class="flex items-center gap-2.5 relative z-10">
                                    <span class="w-9 h-9 rounded-xl bg-white/20 border border-white/30 flex items-center justify-center text-white flex-shrink-0">
                                        ${renderLinkHubIcon(icon || 'folder-open', 'w-4 h-4')}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[8px] font-bold uppercase tracking-widest text-white/80">Kategori Menu</p>
                                        <p class="text-xs font-extrabold truncate text-white">${escapeHtml(lTitle)}</p>
                                        ${subtitle ? `<p class="text-[9.5px] text-white/85 truncate">${escapeHtml(subtitle)}</p>` : ''}
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 px-0.5">
                                <span class="text-[8.5px] font-extrabold uppercase tracking-widest ${st.isDark ? 'text-white/65' : 'text-slate-500'}">Pilih Tautan</span>
                                <span class="h-px flex-1" style="background:${st.isDark ? 'rgba(255,255,255,0.15)' : '#e2e8f0'};"></span>
                            </div>
                            <div class="space-y-1.5">
                                ${sampleChildren.map(ch => {
                                    const chSt = renderPreviewCardStyles(st, itemColor, 'default');
                                    return `
                                        <div class="flex items-center gap-2 p-2.5 rounded-xl border text-[11px]" style="${chSt.cardStyle}">
                                            <span class="w-6 h-6 rounded-lg flex items-center justify-center flex-shrink-0" style="${chSt.iconStyle}">${renderLinkHubIcon(ch.icon || 'link', 'w-3 h-3')}</span>
                                            <span class="font-bold truncate flex-1">${escapeHtml(ch.label)}</span>
                                            <i data-lucide="chevron-right" class="w-3.5 h-3.5 opacity-50"></i>
                                        </div>
                                    `;
                                }).join('')}
                            </div>
                        </div>
                    `;
                    hintText = 'Mode Halaman Sub-Menu: klik di halaman utama akan masuk ke tampilan menu khusus dengan tombol Kembali.';
                } else {
                    const subWrapCls = folderTpl === 'bento_subgrid'
                        ? 'grid grid-cols-2 gap-1.5 pt-2'
                        : (folderTpl === 'tree_indent' ? 'pl-3 ml-3 border-l-2 space-y-1.5 pt-2' : 'space-y-1.5 pt-2 px-0.5');
                    const subWrapStyle = folderTpl === 'tree_indent' ? `border-color:${hexToRgba(itemColor, 0.45)};` : '';

                    html = `
                        <div class="space-y-1">
                            <div class="flex items-center gap-3 p-3 ${radiusCls} border ${animCls}" style="${styles.cardStyle}">
                                <span class="w-9 h-9 ${st.buttonStyle === 'pill' ? 'rounded-full' : 'rounded-xl'} flex items-center justify-center flex-shrink-0" style="${styles.iconStyle}">
                                    ${renderLinkHubIcon(icon || 'folder-open', 'w-4 h-4')}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5">
                                        <p class="text-xs font-bold truncate">${escapeHtml(lTitle)}</p>
                                        <span class="px-1.5 py-0.5 rounded-full text-[8.5px] font-extrabold shrink-0" style="${styles.badgeStyle}">${sampleChildren.length} tautan</span>
                                    </div>
                                    ${subtitle ? `<p class="text-[10px] opacity-80 truncate">${escapeHtml(subtitle)}</p>` : ''}
                                </div>
                                <i data-lucide="chevron-down" class="w-4 h-4 opacity-60 flex-shrink-0"></i>
                            </div>
                            <div class="${subWrapCls}" style="${subWrapStyle}">
                                ${sampleChildren.map(ch => {
                                    const chSt = renderPreviewCardStyles(st, itemColor, 'default');
                                    return `
                                        <div class="flex items-center gap-2 p-2 rounded-xl border text-[10.5px]" style="${chSt.cardStyle}">
                                            <span class="w-6 h-6 rounded-lg flex items-center justify-center flex-shrink-0" style="${chSt.iconStyle}">${renderLinkHubIcon(ch.icon || 'link', 'w-3 h-3')}</span>
                                            <span class="font-bold truncate flex-1">${escapeHtml(ch.label)}</span>
                                            <i data-lucide="chevron-right" class="w-3 h-3 opacity-50"></i>
                                        </div>
                                    `;
                                }).join('')}
                            </div>
                        </div>
                    `;
                    hintText = `Mode Induk Folder (${folderTpl})${defaultOpen ? ' — terbuka otomatis saat halaman dibuka.' : ' — pengunjung klik untuk membuka sub-tautan.'}`;
                }
            } else {
                const badgeHtml = badgeText
                    ? `<span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase shrink-0" style="${styles.badgeStyle}">${escapeHtml(badgeText)}</span>`
                    : '';

                html = `
                    ${parentLabel ? `<div class="mb-2 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold" style="background:${hexToRgba(itemColor, 0.16)}; color:${escapeHtml(itemColor)};"><i data-lucide="corner-down-right" class="w-3 h-3"></i><span>Sub dari: ${escapeHtml(parentLabel)}</span></div>` : ''}
                    <div class="flex items-center gap-3 p-3.5 ${radiusCls} border ${animCls}" style="${styles.cardStyle}">
                        <span class="w-9 h-9 ${st.buttonStyle === 'pill' ? 'rounded-full' : 'rounded-xl'} flex items-center justify-center flex-shrink-0" style="${styles.iconStyle}">
                            ${renderLinkHubIcon(icon || 'link', 'w-4 h-4')}
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5">
                                <p class="text-xs font-bold truncate">${escapeHtml(lTitle)}</p>
                                ${badgeHtml}
                            </div>
                            ${subtitle ? `<p class="text-[10.5px] opacity-80 truncate mt-0.5">${escapeHtml(subtitle)}</p>` : ''}
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 opacity-50 flex-shrink-0"></i>
                    </div>
                `;
                hintText = parentLabel
                    ? `Tombol ini akan tampil di dalam grup folder "${parentLabel}".`
                    : `Gaya kartu: ${variant}${anim !== 'none' ? ' + efek ' + anim : ''}.`;
            }
        }

        if (hostEl) hostEl.innerHTML = html;
        if (hintEl) hintEl.textContent = hintText;
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function closeBlockModal() {
        document.getElementById('blockModal')?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function openCreateBlockModal(presetParentKey = '') {
        const prefix = IS_EDIT_MODE ? 'item' : 'draft';
        if (IS_EDIT_MODE) {
            resetItemForm();
            populateParentDropdown('item', null, presetParentKey);
            if (presetParentKey) {
                setBlockType('item', 'link');
                setBlockFolderMode('item', false);
                onBlockParentChange('item');
            }
            openBlockModal(presetParentKey ? 'Tambah Sub-Tautan' : 'Tambah Blok Baru');
        } else {
            resetDraftItemForm();
            populateParentDropdown('draft', null, presetParentKey);
            if (presetParentKey) {
                setBlockType('draft', 'link');
                setBlockFolderMode('draft', false);
                onBlockParentChange('draft');
            }
            openBlockModal(presetParentKey ? 'Tambah Sub-Tautan Awal' : 'Tambah Blok Tautan Awal');
        }
    }

    function openDeleteBlockModal(actionUrl, title, childCount = 0) {
        const form = document.getElementById('deleteBlockForm');
        if (form && actionUrl) form.action = actionUrl;
        document.getElementById('deleteBlockTitle').textContent = `"${title}"`;
        const warn = document.getElementById('deleteBlockChildWarning');
        const cntEl = document.getElementById('deleteBlockChildCount');
        if (warn && cntEl) {
            cntEl.textContent = String(childCount);
            warn.classList.toggle('hidden', childCount <= 0);
        }
        document.getElementById('deleteBlockModal')?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function openDeleteDraftModal(idx) {
        const item = draftItems[idx];
        if (!item) return;
        pendingDeleteDraftIndex = idx;
        const childCount = draftItems.filter(it => it.parent_temp_id && it.parent_temp_id === item.temp_id).length;
        openDeleteBlockModal('', item.label, childCount);
    }

    function closeDeleteBlockModal() {
        pendingDeleteDraftIndex = null;
        document.getElementById('deleteBlockModal')?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function confirmDeleteDraftBlock() {
        if (pendingDeleteDraftIndex === null) return;
        const target = draftItems[pendingDeleteDraftIndex];
        if (target) {
            const removedTempId = target.temp_id;
            draftItems = draftItems.filter((it, i) => i !== pendingDeleteDraftIndex && it.parent_temp_id !== removedTempId);
        }
        closeDeleteBlockModal();
        renderDraftItems();
    }

    /* ==================== SHARED BLOCK PICKER & STYLE HELPERS ('item' | 'draft') ==================== */
    const BLOCK_TYPE_META = {
        link: {
            badgeLabel: 'Tombol Link',
            badgeCls: 'px-2 py-0.5 rounded-full bg-orange-100 text-[#FF4D00] text-[9.5px] font-extrabold uppercase tracking-wide',
            activeCard: 'bg-orange-50/90 border-[#FF4D00] text-gray-900 ring-2 ring-[#FF4D00]/20 shadow-xs',
            activeIcon: 'bg-[#FF4D00] text-white',
            idleIcon: 'bg-orange-50 text-[#FF4D00]',
            activeCheck: 'bg-[#FF4D00] border-[#FF4D00] text-white',
            bannerCls: 'flex items-start gap-2 px-3 py-2 rounded-xl bg-orange-50/70 border border-orange-200/70 text-[11px] text-orange-950',
            bannerIconColor: 'text-[#FF4D00]',
            bannerHtml: '<strong>Tombol Link:</strong> Mengarahkan pengunjung ke URL tujuan atau berfungsi sebagai <em>Induk Folder</em> berisi sub-tautan. Wajib isi nama tombol (dan URL untuk tombol langsung).',
            labelTitle: 'Nama Tombol Tautan',
            labelPlaceholder: 'Contoh: Pendaftaran Magang Merdeka FEB UNJ',
            subtitleTitle: 'Keterangan Singkat',
            subtitlePlaceholder: 'Opsional: Tambahkan deskripsi singkat di bawah judul tombol',
            urlTitle: 'URL Tujuan (https:// / mailto: / tel:)',
            urlPlaceholder: 'https://forms.gle/...',
            badgePlaceholder: 'Contoh: BARU',
        },
        header: {
            badgeLabel: 'Header Kategori',
            badgeCls: 'px-2 py-0.5 rounded-full bg-sky-100 text-sky-700 text-[9.5px] font-extrabold uppercase tracking-wide',
            activeCard: 'bg-sky-50/90 border-sky-500 text-gray-900 ring-2 ring-sky-500/20 shadow-xs',
            activeIcon: 'bg-sky-600 text-white',
            idleIcon: 'bg-sky-50 text-sky-600',
            activeCheck: 'bg-sky-600 border-sky-600 text-white',
            bannerCls: 'flex items-start gap-2 px-3 py-2 rounded-xl bg-sky-50/80 border border-sky-200/80 text-[11px] text-sky-950',
            bannerIconColor: 'text-sky-600',
            bannerHtml: '<strong>Header Kategori:</strong> Pemisah antar kelompok layanan agar daftar link terlihat terstruktur rapi. Tidak membutuhkan URL tujuan.',
            labelTitle: 'Judul Kategori / Bagian',
            labelPlaceholder: 'Contoh: LAYANAN AKADEMIK & KEMAHASISWAAN',
            subtitleTitle: 'Sub-judul Bagian',
            subtitlePlaceholder: 'Opsional: Keterangan pendek di bawah judul kategori',
            urlTitle: 'URL Tujuan',
            urlPlaceholder: 'https://...',
            badgePlaceholder: 'Opsional',
        },
        notice: {
            badgeLabel: 'Pengumuman',
            badgeCls: 'px-2 py-0.5 rounded-full bg-violet-100 text-violet-700 text-[9.5px] font-extrabold uppercase tracking-wide',
            activeCard: 'bg-violet-50/90 border-violet-500 text-gray-900 ring-2 ring-violet-500/20 shadow-xs',
            activeIcon: 'bg-violet-600 text-white',
            idleIcon: 'bg-violet-50 text-violet-600',
            activeCheck: 'bg-violet-600 border-violet-600 text-white',
            bannerCls: 'flex items-start gap-2 px-3 py-2 rounded-xl bg-violet-50/80 border border-violet-200/80 text-[11px] text-violet-950',
            bannerIconColor: 'text-violet-600',
            bannerHtml: '<strong>Pengumuman:</strong> Kartu informasi penting, jadwal loket, atau himbauan resmi tanpa link keluar. Pilih 1 dari 6 template di Bagian 3.',
            labelTitle: 'Judul Pengumuman',
            labelPlaceholder: 'Contoh: Pengisian KRS Semester Genap 2026/2027',
            subtitleTitle: 'Isi Pesan / Detail Jadwal',
            subtitlePlaceholder: 'Contoh: Loket pelayanan dibuka Senin–Jumat pukul 08.00–16.00 WIB',
            urlTitle: 'URL Tujuan',
            urlPlaceholder: 'https://...',
            badgePlaceholder: 'Contoh: PENTING',
        },
        social: {
            badgeLabel: 'Ikon Sosmed',
            badgeCls: 'px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[9.5px] font-extrabold uppercase tracking-wide',
            activeCard: 'bg-rose-50/90 border-rose-500 text-gray-900 ring-2 ring-rose-500/20 shadow-xs',
            activeIcon: 'bg-rose-600 text-white',
            idleIcon: 'bg-rose-50 text-rose-600',
            activeCheck: 'bg-rose-600 border-rose-600 text-white',
            bannerCls: 'flex items-start gap-2 px-3 py-2 rounded-xl bg-rose-50/80 border border-rose-200/80 text-[11px] text-rose-950',
            bannerIconColor: 'text-rose-600',
            bannerHtml: '<strong>Ikon Sosmed:</strong> Tampil sebagai deretan ikon cepat media sosial resmi. Wajib isi nama akun/platform dan URL profil tujuan.',
            labelTitle: 'Nama Platform / Akun Sosmed',
            labelPlaceholder: 'Contoh: Instagram FEB UNJ',
            subtitleTitle: 'Keterangan',
            subtitlePlaceholder: '',
            urlTitle: 'URL Profil Media Sosial',
            urlPlaceholder: 'https://instagram.com/febunj_official',
            badgePlaceholder: 'Opsional',
        },
    };

    function setBlockType(prefix, type) {
        const typeInput = document.getElementById(`${prefix}TypeInput`);
        if (typeInput) typeInput.value = type;
        const meta = BLOCK_TYPE_META[type] || BLOCK_TYPE_META.link;

        document.querySelectorAll(`#${prefix}TypePills button[data-type-val]`).forEach(btn => {
            const btnType = btn.dataset.typeVal;
            const btnMeta = BLOCK_TYPE_META[btnType] || BLOCK_TYPE_META.link;
            const active = btnType === type;
            btn.className = 'group relative flex items-center gap-3 p-3 rounded-2xl border text-left transition-all cursor-pointer ' +
                (active ? btnMeta.activeCard : 'bg-white border-gray-200 text-gray-600 hover:border-gray-300 hover:bg-gray-50/70');

            const iconWrap = btn.querySelector('[data-type-icon]');
            if (iconWrap) {
                iconWrap.className = 'w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors ' +
                    (active ? btnMeta.activeIcon : btnMeta.idleIcon);
            }
            const checkWrap = btn.querySelector('[data-type-check]');
            if (checkWrap) {
                checkWrap.className = 'w-5 h-5 rounded-full border flex items-center justify-center flex-shrink-0 transition-all ' +
                    (active ? btnMeta.activeCheck : 'border-gray-300 bg-white text-transparent');
            }
        });

        const bannerEl = document.getElementById(`${prefix}TypeContextBanner`);
        if (bannerEl) {
            bannerEl.className = meta.bannerCls;
            bannerEl.innerHTML = `<i data-lucide="sparkles" class="w-3.5 h-3.5 ${meta.bannerIconColor} flex-shrink-0 mt-0.5"></i><span>${meta.bannerHtml}</span>`;
        }

        const previewTypeBadge = document.getElementById('modalPreviewTypeBadge');
        if (previewTypeBadge) {
            previewTypeBadge.className = meta.badgeCls;
            previewTypeBadge.textContent = meta.badgeLabel;
        }

        const lblTitle = document.getElementById(`${prefix}LabelFieldTitle`);
        const lblInput = document.getElementById(`${prefix}LabelInput`);
        const subTitle = document.getElementById(`${prefix}SubtitleFieldTitle`);
        const subInput = document.getElementById(`${prefix}SubtitleInput`);
        const urlTitle = document.getElementById(`${prefix}UrlFieldTitle`);
        const urlInput = document.getElementById(`${prefix}UrlInput`);
        const badgeInput = document.getElementById(`${prefix}BadgeInput`);
        if (lblTitle) lblTitle.textContent = meta.labelTitle;
        if (lblInput) lblInput.placeholder = meta.labelPlaceholder;
        if (subTitle) subTitle.textContent = meta.subtitleTitle;
        if (subInput && meta.subtitlePlaceholder) subInput.placeholder = meta.subtitlePlaceholder;
        if (urlTitle) urlTitle.textContent = meta.urlTitle;
        if (urlInput) urlInput.placeholder = meta.urlPlaceholder;
        if (badgeInput) badgeInput.placeholder = meta.badgePlaceholder;

        const showUrl = type === 'link' || type === 'social';
        const showBadge = type === 'link' || type === 'notice';
        document.getElementById(`${prefix}HierarchyWrap`)?.classList.toggle('hidden', type !== 'link');
        document.getElementById(`${prefix}HeaderTplWrap`)?.classList.toggle('hidden', type !== 'header');
        document.getElementById(`${prefix}NoticeTplWrap`)?.classList.toggle('hidden', type !== 'notice');
        document.getElementById(`${prefix}UrlRow`)?.classList.toggle('hidden', !showUrl);
        document.getElementById(`${prefix}UrlFieldWrap`)?.classList.toggle('hidden', !showUrl);
        document.getElementById(`${prefix}BadgeWrap`)?.classList.toggle('hidden', !showBadge);
        const labelWrap = document.getElementById(`${prefix}LabelFieldWrap`);
        if (labelWrap) {
            labelWrap.classList.toggle('sm:col-span-8', showBadge);
            labelWrap.classList.toggle('sm:col-span-12', !showBadge);
        }
        document.getElementById(`${prefix}SubtitleWrap`)?.classList.toggle('hidden', type === 'social');
        document.getElementById(`${prefix}IconWrap`)?.classList.remove('hidden');
        document.getElementById(`${prefix}StyleWrap`)?.classList.remove('hidden');
        document.getElementById(`${prefix}VariantWrap`)?.classList.toggle('hidden', type !== 'link');
        document.getElementById(`${prefix}AnimWrap`)?.classList.toggle('hidden', type !== 'link' && type !== 'notice');

        if (type === 'notice' && document.getElementById(`${prefix}IconInput`)?.value === 'link') {
            setBlockIcon(prefix, 'megaphone');
        }

        const brandWrap = document.getElementById(`${prefix}BrandPresetsWrap`);
        if (brandWrap) {
            brandWrap.classList.toggle('hidden', type !== 'social');
            brandWrap.classList.toggle('flex', type === 'social');
        }

        if (type !== 'link') {
            setBlockFolderMode(prefix, false);
        } else {
            syncUrlRequiredState(prefix);
        }
        updateBlockModalPreview();
    }

    function setBlockFolderMode(prefix, isFolder) {
        const hidden = document.getElementById(`${prefix}IsFolderInput`);
        if (hidden) hidden.value = isFolder ? '1' : '0';

        document.querySelectorAll(`#${prefix}LinkRolePills button[data-role-val]`).forEach(btn => {
            const active = (btn.dataset.roleVal === '1') === Boolean(isFolder);
            btn.className = 'py-1.5 px-2.5 rounded-lg border text-[11px] font-bold transition-all cursor-pointer ' +
                (active ? 'bg-gray-900 border-gray-900 text-white' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-100');
        });

        const parentSelect = document.getElementById(`${prefix}ParentSelect`);
        if (isFolder && parentSelect) parentSelect.value = '';

        document.getElementById(`${prefix}ParentSelectWrap`)?.classList.toggle('hidden', Boolean(isFolder));
        document.getElementById(`${prefix}FolderOptionsWrap`)?.classList.toggle('hidden', !isFolder);

        if (isFolder && document.getElementById(`${prefix}IconInput`)?.value === 'link') {
            setBlockIcon(prefix, 'folder-open');
        }
        syncUrlRequiredState(prefix);
        updateBlockModalPreview();
    }

    function onBlockParentChange(prefix) {
        const parentVal = document.getElementById(`${prefix}ParentSelect`)?.value || '';
        if (parentVal !== '') {
            setBlockFolderMode(prefix, false);
        }
        updateBlockModalPreview();
    }

    function syncUrlRequiredState(prefix) {
        const type = document.getElementById(`${prefix}TypeInput`)?.value || 'link';
        const isFolder = document.getElementById(`${prefix}IsFolderInput`)?.value === '1';
        const urlOptional = type === 'link' && isFolder;
        document.getElementById(`${prefix}UrlRequiredStar`)?.classList.toggle('hidden', urlOptional);
        document.getElementById(`${prefix}UrlOptionalHint`)?.classList.toggle('hidden', !urlOptional);
        document.getElementById(`${prefix}UrlReqBadge`)?.classList.toggle('hidden', urlOptional);
        document.getElementById(`${prefix}UrlOptBadge`)?.classList.toggle('hidden', !urlOptional);
    }

    function setBlockFolderTemplate(prefix, tpl) {
        const input = document.getElementById(`${prefix}FolderTemplateInput`);
        if (input) input.value = tpl;
        document.querySelectorAll(`#${prefix}FolderTemplatePills button[data-folder-tpl]`).forEach(btn => {
            const active = btn.dataset.folderTpl === tpl;
            btn.className = 'p-2 rounded-xl border text-left transition-all cursor-pointer ' +
                (active ? 'bg-orange-50 border-[#FF4D00] text-[#FF4D00]' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-100');
        });
        document.getElementById(`${prefix}DefaultOpenWrap`)?.classList.toggle('hidden', tpl === 'drilldown_page');
        updateBlockModalPreview();
    }

    function setBlockHeaderTemplate(prefix, tpl) {
        const input = document.getElementById(`${prefix}HeaderTemplateInput`);
        if (input) input.value = tpl;
        document.querySelectorAll(`#${prefix}HeaderTemplatePills button[data-header-tpl]`).forEach(btn => {
            const active = btn.dataset.headerTpl === tpl;
            btn.className = 'p-2 rounded-xl border text-left transition-all cursor-pointer ' +
                (active ? 'bg-gray-900 border-gray-900 text-white' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-100');
        });
        updateBlockModalPreview();
    }

    function setBlockNoticeTemplate(prefix, tpl) {
        const input = document.getElementById(`${prefix}NoticeTemplateInput`);
        if (input) input.value = tpl;
        document.querySelectorAll(`#${prefix}NoticeTemplatePills button[data-notice-tpl]`).forEach(btn => {
            const active = btn.dataset.noticeTpl === tpl;
            btn.className = 'p-2 rounded-xl border text-left transition-all cursor-pointer ' +
                (active ? 'bg-gray-900 border-gray-900 text-white' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-100');
        });
        updateBlockModalPreview();
    }

    function setBlockNoticeTone(prefix, tone, preserveCustom = false) {
        const input = document.getElementById(`${prefix}NoticeToneInput`);
        if (input) input.value = tone;
        document.querySelectorAll(`#${prefix}NoticeTonePills button[data-notice-tone]`).forEach(btn => {
            const active = btn.dataset.noticeTone === tone;
            btn.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[10.5px] font-bold transition-all cursor-pointer ' +
                (active ? 'bg-gray-900 border-gray-900 text-white shadow-xs' : 'bg-white border-gray-200 text-gray-700 hover:bg-gray-100');
        });
        if (!preserveCustom) {
            clearBlockCustomColor(prefix);
        } else {
            updateBlockModalPreview();
        }
    }

    function setBlockIcon(prefix, icon) {
        const input = document.getElementById(`${prefix}IconInput`);
        if (input) input.value = icon;
        const iconNameEl = document.getElementById(`${prefix}SelectedIconName`);
        if (iconNameEl) iconNameEl.textContent = icon || 'link';
        document.querySelectorAll(`#${prefix}IconGrid button[data-icon-val]`).forEach(btn => {
            const active = btn.dataset.iconVal === icon;
            btn.className = 'h-9 rounded-xl border flex items-center justify-center transition-all cursor-pointer ' +
                (active ? 'bg-orange-50 border-[#FF4D00] text-[#FF4D00] ring-2 ring-orange-500/20' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-100');
        });
        updateBlockModalPreview();
    }

    function setBlockVariant(prefix, variant) {
        const input = document.getElementById(`${prefix}VariantInput`);
        if (input) input.value = variant;
        document.querySelectorAll(`#${prefix}VariantPills button[data-variant-val]`).forEach(btn => {
            const active = btn.dataset.variantVal === variant;
            btn.className = 'py-1.5 px-2 rounded-lg border text-[10.5px] font-bold transition-all cursor-pointer ' +
                (active ? 'bg-gray-900 border-gray-900 text-white' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-100');
        });
        updateBlockModalPreview();
    }

    function setBlockAnim(prefix, anim) {
        const input = document.getElementById(`${prefix}AnimInput`);
        if (input) input.value = anim;
        document.querySelectorAll(`#${prefix}AnimPills button[data-anim-val]`).forEach(btn => {
            const active = btn.dataset.animVal === anim;
            btn.className = 'px-2.5 py-1 rounded-full border text-[10px] font-bold transition-all cursor-pointer ' +
                (active ? 'bg-orange-50 border-[#FF4D00] text-[#FF4D00]' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-100');
        });
        updateBlockModalPreview();
    }

    function setBlockCustomColor(prefix, hex) {
        const clean = String(hex || '').toUpperCase();
        const hidden = document.getElementById(`${prefix}CustomColorInput`);
        const picker = document.getElementById(`${prefix}CustomColorPicker`);
        const lbl = document.getElementById(`${prefix}CustomColorLabel`);
        const resetBtn = document.getElementById(`${prefix}CustomColorResetBtn`);
        if (hidden) hidden.value = clean;
        if (picker && clean) picker.value = clean;
        if (lbl) lbl.textContent = clean || 'Ikuti Tema';
        resetBtn?.classList.toggle('hidden', !clean);
        updateBlockModalPreview();
    }

    function clearBlockCustomColor(prefix) {
        const hidden = document.getElementById(`${prefix}CustomColorInput`);
        const lbl = document.getElementById(`${prefix}CustomColorLabel`);
        const resetBtn = document.getElementById(`${prefix}CustomColorResetBtn`);
        if (hidden) hidden.value = '';
        if (lbl) lbl.textContent = 'Ikuti Tema';
        resetBtn?.classList.add('hidden');
        updateBlockModalPreview();
    }

    /* ==================== EDIT MODE BLOCK & DRAG-DROP HANDLERS ==================== */
    function editItemRow(item, updateUrl) {
        currentModalEditKey = String(item.id);
        const form = document.getElementById('itemBuilderForm');
        form.action = updateUrl;
        document.getElementById('itemFormMethod').value = 'PUT';
        document.getElementById('itemSubmitBtn').textContent = 'Simpan Perubahan';

        const st = item.style_options || {};
        const hasChildren = editItems.some(it => Number(it.parent_id) === Number(item.id));
        populateParentDropdown('item', hasChildren ? null : item.id, item.parent_id || '');
        if (hasChildren) {
            document.getElementById('itemParentSelect').innerHTML = '<option value="">(Blok Induk memiliki sub-tautan)</option>';
        }

        setBlockType('item', item.type || 'link');
        setBlockIcon('item', item.icon || 'link');
        setBlockVariant('item', st.variant || 'default');
        setBlockHeaderTemplate('item', st.header_template || 'divider_center');
        setBlockNoticeTemplate('item', st.notice_template || 'accent_left');
        setBlockNoticeTone('item', st.notice_tone || 'theme', true);
        setBlockFolderMode('item', Boolean(st.is_folder) || hasChildren);
        setBlockFolderTemplate('item', st.folder_template || 'accordion_card');
        document.getElementById('itemDefaultOpenInput').checked = Boolean(st.default_open);

        if (st.custom_color) setBlockCustomColor('item', st.custom_color);
        else clearBlockCustomColor('item');
        setBlockAnim('item', st.highlight_anim || 'none');

        const liveItem = editItems.find(it => Number(it.id) === Number(item.id));
        const currentIsActive = liveItem ? Boolean(liveItem.is_active) : Boolean(item.is_active);

        document.getElementById('itemLabelInput').value = item.label || '';
        document.getElementById('itemUrlInput').value = item.url || '';
        document.getElementById('itemBadgeInput').value = item.badge_text || '';
        document.getElementById('itemSubtitleInput').value = item.subtitle || '';
        document.getElementById('itemActiveInput').checked = currentIsActive;
        document.getElementById('itemStartsInput').value = item.starts_at ? item.starts_at.slice(0, 16) : '';
        document.getElementById('itemEndsInput').value = item.ends_at ? item.ends_at.slice(0, 16) : '';

        openBlockModal(`Edit Blok: ${item.label}`);
    }

    function resetItemForm() {
        currentModalEditKey = null;
        const form = document.getElementById('itemBuilderForm');
        form.action = ITEM_STORE_URL;
        document.getElementById('itemFormMethod').value = 'POST';
        document.getElementById('itemSubmitBtn').textContent = 'Simpan Blok';
        form.reset();
        document.getElementById('itemActiveInput').checked = true;
        document.getElementById('itemDefaultOpenInput').checked = false;
        setBlockType('item', 'link');
        setBlockFolderMode('item', false);
        setBlockFolderTemplate('item', 'accordion_card');
        setBlockHeaderTemplate('item', 'divider_center');
        setBlockNoticeTemplate('item', 'accent_left');
        setBlockNoticeTone('item', 'theme', true);
        setBlockIcon('item', 'link');
        setBlockVariant('item', 'default');
        clearBlockCustomColor('item');
        setBlockAnim('item', 'none');
    }

    async function persistEditOrder() {
        const list = document.getElementById('builderItemsList');
        if (!list) return;
        const orderedIds = Array.from(list.querySelectorAll('[data-item-id]')).map(el => parseInt(el.dataset.itemId, 10));
        if (!REORDER_URL || !orderedIds.length) return;

        const itemMap = new Map(editItems.map(it => [Number(it.id), it]));
        editItems = orderedIds.map(id => itemMap.get(id)).filter(Boolean);
        renderPhonePreview(editItems);

        await fetch(REORDER_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ ordered_ids: orderedIds }),
        });
    }

    async function moveGroupRow(btn, dir) {
        const group = btn.closest('[data-parent-group]');
        const list = document.getElementById('builderItemsList');
        if (!group || !list) return;

        if (dir < 0 && group.previousElementSibling) {
            list.insertBefore(group, group.previousElementSibling);
        } else if (dir > 0 && group.nextElementSibling) {
            list.insertBefore(group.nextElementSibling, group);
        } else {
            return;
        }
        await persistEditOrder();
    }

    async function moveChildRow(btn, dir) {
        const row = btn.closest('[data-item-id]');
        const container = row?.parentElement;
        if (!row || !container) return;

        if (dir < 0 && row.previousElementSibling) {
            container.insertBefore(row, row.previousElementSibling);
        } else if (dir > 0 && row.nextElementSibling) {
            container.insertBefore(row.nextElementSibling, row);
        } else {
            return;
        }
        await persistEditOrder();
    }

    function handleEditDragStart(e, group) {
        draggedGroupEl = group;
        group.classList.add('opacity-40');
        if (e.dataTransfer) e.dataTransfer.effectAllowed = 'move';
    }

    function handleEditDragOver(e, group) {
        e.preventDefault();
        if (!draggedGroupEl || draggedGroupEl === group) return;
        const list = document.getElementById('builderItemsList');
        const rect = group.getBoundingClientRect();
        const after = (e.clientY - rect.top) > (rect.height / 2);
        list.insertBefore(draggedGroupEl, after ? group.nextElementSibling : group);
    }

    async function handleEditDrop(e) {
        e.preventDefault();
        await persistEditOrder();
    }

    function handleEditDragEnd(group) {
        group.classList.remove('opacity-40');
        draggedGroupEl = null;
    }

    async function toggleEditItemActive(itemId, toggleUrl, btn) {
        btn.disabled = true;
        try {
            const res = await fetch(toggleUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            if (!res.ok) return;
            const data = await res.json();
            const isActive = Boolean(data.is_active);
            const isSmall = btn.classList.contains('w-8');

            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            btn.title = isActive ? 'Nonaktifkan blok sementara' : 'Aktifkan kembali blok';
            btn.className = `${isSmall ? 'w-8 h-4.5' : 'w-9 h-5'} rounded-full transition-colors relative cursor-pointer flex items-center px-0.5 ` +
                (isActive ? 'bg-emerald-500' : 'bg-gray-300');
            const knob = btn.querySelector('.toggle-knob');
            if (knob) {
                knob.className = `toggle-knob ${isSmall ? 'w-3.5 h-3.5' : 'w-4 h-4'} rounded-full bg-white shadow-xs transition-transform ` +
                    (isActive ? (isSmall ? 'translate-x-3.5' : 'translate-x-4') : 'translate-x-0');
            }

            const row = btn.closest('[data-item-id]');
            if (row) {
                row.classList.toggle('opacity-65', !isActive);
                const inactiveBadge = row.querySelector('[data-inactive-badge]');
                if (inactiveBadge) {
                    inactiveBadge.classList.toggle('hidden', isActive);
                }
            }

            const target = editItems.find(it => Number(it.id) === Number(itemId));
            if (target) {
                target.is_active = isActive;
                renderPhonePreview(editItems);
            }
        } finally {
            btn.disabled = false;
        }
    }

    /* ==================== CREATE MODE DRAFT LINKS & HIERARCHY HANDLERS ==================== */
    function isValidDraftUrl(url) {
        return /^(https?:\/\/|mailto:|tel:)/i.test(String(url || '').trim());
    }

    function showDraftError(msg) {
        const box = document.getElementById('draftItemError');
        if (!box) return;
        if (msg) {
            box.textContent = msg;
            box.classList.remove('hidden');
        } else {
            box.textContent = '';
            box.classList.add('hidden');
        }
    }

    function saveDraftItem() {
        const type = document.getElementById('draftTypeInput')?.value || 'link';
        const label = (document.getElementById('draftLabelInput')?.value || '').trim();
        const url = (document.getElementById('draftUrlInput')?.value || '').trim();
        const badge_text = (document.getElementById('draftBadgeInput')?.value || '').trim();
        const subtitle = (document.getElementById('draftSubtitleInput')?.value || '').trim();
        const icon = document.getElementById('draftIconInput')?.value || 'link';
        const variant = document.getElementById('draftVariantInput')?.value || 'default';
        const custom_color = document.getElementById('draftCustomColorInput')?.value || '';
        const highlight_anim = document.getElementById('draftAnimInput')?.value || 'none';
        const header_template = document.getElementById('draftHeaderTemplateInput')?.value || 'divider_center';
        const notice_template = document.getElementById('draftNoticeTemplateInput')?.value || 'accent_left';
        const notice_tone = document.getElementById('draftNoticeToneInput')?.value || 'theme';
        const parent_temp_id = type === 'link' ? (document.getElementById('draftParentSelect')?.value || '') : '';
        const is_folder = type === 'link' && !parent_temp_id && document.getElementById('draftIsFolderInput')?.value === '1';
        const folder_template = document.getElementById('draftFolderTemplateInput')?.value || 'accordion_card';
        const default_open = is_folder && Boolean(document.getElementById('draftDefaultOpenInput')?.checked);

        if (!label) {
            showDraftError('Judul / teks utama blok wajib diisi.');
            document.getElementById('draftLabelInput')?.focus();
            return;
        }

        if (type === 'social' && !isValidDraftUrl(url)) {
            showDraftError('URL tujuan wajib diawali http://, https://, mailto:, atau tel:.');
            document.getElementById('draftUrlInput')?.focus();
            return;
        }
        if (type === 'link') {
            if (!is_folder && !isValidDraftUrl(url)) {
                showDraftError('URL tujuan wajib diawali http://, https://, mailto:, atau tel:.');
                document.getElementById('draftUrlInput')?.focus();
                return;
            }
            if (is_folder && url !== '' && !isValidDraftUrl(url)) {
                showDraftError('URL opsional untuk folder, namun jika diisi harus diawali http://, https://, mailto:, atau tel:.');
                document.getElementById('draftUrlInput')?.focus();
                return;
            }
        }

        showDraftError('');

        const existingTempId = (editingDraftIndex !== null && draftItems[editingDraftIndex])
            ? draftItems[editingDraftIndex].temp_id
            : ('tmp_' + Date.now() + '_' + Math.random().toString(36).slice(2, 6));

        const payload = {
            temp_id: existingTempId,
            parent_temp_id,
            type,
            label,
            url: (type === 'link' || type === 'social') ? url : '',
            badge_text: (type === 'link' || type === 'notice') ? badge_text : '',
            subtitle: type === 'social' ? '' : subtitle,
            icon,
            variant: type === 'link' ? variant : 'default',
            custom_color,
            highlight_anim: (type === 'link' || type === 'notice') ? highlight_anim : 'none',
            header_template: type === 'header' ? header_template : 'divider_center',
            notice_template: type === 'notice' ? notice_template : 'accent_left',
            notice_tone: type === 'notice' ? notice_tone : 'theme',
            is_folder,
            folder_template,
            default_open,
        };

        if (editingDraftIndex !== null && draftItems[editingDraftIndex]) {
            draftItems[editingDraftIndex] = payload;
        } else {
            draftItems.push(payload);
        }

        if (parent_temp_id) {
            const pObj = draftItems.find(it => it.temp_id === parent_temp_id);
            if (pObj) pObj.is_folder = true;
        }

        closeBlockModal();
        resetDraftItemForm();
        renderDraftItems();
    }

    function editDraftItem(idx) {
        const item = draftItems[idx];
        if (!item) return;
        editingDraftIndex = idx;
        currentModalEditKey = String(item.temp_id);

        document.getElementById('draftSubmitBtn').innerHTML = '<i data-lucide="check" class="w-4 h-4"></i><span>Simpan Perubahan</span>';
        const hasChildren = draftItems.some(it => it.parent_temp_id === item.temp_id);
        populateParentDropdown('draft', hasChildren ? null : item.temp_id, item.parent_temp_id || '');
        if (hasChildren) {
            document.getElementById('draftParentSelect').innerHTML = '<option value="">(Blok Induk memiliki sub-tautan)</option>';
        }

        setBlockType('draft', item.type || 'link');
        setBlockIcon('draft', item.icon || 'link');
        setBlockVariant('draft', item.variant || 'default');
        setBlockHeaderTemplate('draft', item.header_template || 'divider_center');
        setBlockNoticeTemplate('draft', item.notice_template || 'accent_left');
        setBlockNoticeTone('draft', item.notice_tone || 'theme', true);
        setBlockFolderMode('draft', Boolean(item.is_folder) || hasChildren);
        setBlockFolderTemplate('draft', item.folder_template || 'accordion_card');
        document.getElementById('draftDefaultOpenInput').checked = Boolean(item.default_open);

        if (item.custom_color) setBlockCustomColor('draft', item.custom_color);
        else clearBlockCustomColor('draft');
        setBlockAnim('draft', item.highlight_anim || 'none');

        document.getElementById('draftLabelInput').value = item.label || '';
        document.getElementById('draftUrlInput').value = item.url || '';
        document.getElementById('draftBadgeInput').value = item.badge_text || '';
        document.getElementById('draftSubtitleInput').value = item.subtitle || '';

        showDraftError('');
        openBlockModal(`Edit Blok: ${item.label}`);
    }

    function resetDraftItemForm() {
        editingDraftIndex = null;
        currentModalEditKey = null;
        const submitBtn = document.getElementById('draftSubmitBtn');
        if (submitBtn) submitBtn.innerHTML = '<i data-lucide="plus" class="w-4 h-4"></i><span>Tambah ke Daftar</span>';

        setBlockType('draft', 'link');
        setBlockFolderMode('draft', false);
        setBlockFolderTemplate('draft', 'accordion_card');
        setBlockHeaderTemplate('draft', 'divider_center');
        setBlockNoticeTemplate('draft', 'accent_left');
        setBlockNoticeTone('draft', 'theme', true);
        setBlockIcon('draft', 'link');
        setBlockVariant('draft', 'default');
        clearBlockCustomColor('draft');
        setBlockAnim('draft', 'none');

        if (document.getElementById('draftDefaultOpenInput')) document.getElementById('draftDefaultOpenInput').checked = false;
        if (document.getElementById('draftLabelInput')) document.getElementById('draftLabelInput').value = '';
        if (document.getElementById('draftUrlInput')) document.getElementById('draftUrlInput').value = '';
        if (document.getElementById('draftBadgeInput')) document.getElementById('draftBadgeInput').value = '';
        if (document.getElementById('draftSubtitleInput')) document.getElementById('draftSubtitleInput').value = '';

        showDraftError('');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function moveDraftTopGroup(tempId, dir) {
        const topList = draftItems.filter(it => !it.parent_temp_id);
        const pos = topList.findIndex(it => it.temp_id === tempId);
        const targetPos = pos + dir;
        if (pos < 0 || targetPos < 0 || targetPos >= topList.length) return;

        const [moved] = topList.splice(pos, 1);
        topList.splice(targetPos, 0, moved);

        const rebuilt = [];
        topList.forEach(p => {
            rebuilt.push(p);
            draftItems.filter(ch => ch.parent_temp_id === p.temp_id).forEach(ch => rebuilt.push(ch));
        });
        draftItems = rebuilt;
        renderDraftItems();
    }

    function moveDraftChild(tempId, dir) {
        const child = draftItems.find(it => it.temp_id === tempId);
        if (!child || !child.parent_temp_id) return;
        const siblings = draftItems.filter(it => it.parent_temp_id === child.parent_temp_id);
        const pos = siblings.findIndex(it => it.temp_id === tempId);
        const targetPos = pos + dir;
        if (pos < 0 || targetPos < 0 || targetPos >= siblings.length) return;

        const idxA = draftItems.findIndex(it => it.temp_id === siblings[pos].temp_id);
        const idxB = draftItems.findIndex(it => it.temp_id === siblings[targetPos].temp_id);
        const tmp = draftItems[idxA];
        draftItems[idxA] = draftItems[idxB];
        draftItems[idxB] = tmp;
        renderDraftItems();
    }

    function renderDraftItems() {
        if (IS_EDIT_MODE) return;

        const listEl = document.getElementById('draftItemsList');
        const hiddenEl = document.getElementById('draftItemsHiddenInputs');
        const countEl = document.getElementById('tabLinksCount');

        if (countEl) countEl.textContent = String(draftItems.length);

        if (hiddenEl) {
            hiddenEl.innerHTML = draftItems.map((item, i) => `
                <input type="hidden" name="initial_items[${i}][temp_id]" value="${escapeHtml(item.temp_id)}">
                <input type="hidden" name="initial_items[${i}][parent_temp_id]" value="${escapeHtml(item.parent_temp_id || '')}">
                <input type="hidden" name="initial_items[${i}][type]" value="${escapeHtml(item.type)}">
                <input type="hidden" name="initial_items[${i}][label]" value="${escapeHtml(item.label)}">
                <input type="hidden" name="initial_items[${i}][url]" value="${escapeHtml(item.url || '')}">
                <input type="hidden" name="initial_items[${i}][subtitle]" value="${escapeHtml(item.subtitle || '')}">
                <input type="hidden" name="initial_items[${i}][badge_text]" value="${escapeHtml(item.badge_text || '')}">
                <input type="hidden" name="initial_items[${i}][icon]" value="${escapeHtml(item.icon || 'link')}">
                <input type="hidden" name="initial_items[${i}][variant]" value="${escapeHtml(item.variant || 'default')}">
                <input type="hidden" name="initial_items[${i}][custom_color]" value="${escapeHtml(item.custom_color || '')}">
                <input type="hidden" name="initial_items[${i}][highlight_anim]" value="${escapeHtml(item.highlight_anim || 'none')}">
                <input type="hidden" name="initial_items[${i}][header_template]" value="${escapeHtml(item.header_template || 'divider_center')}">
                <input type="hidden" name="initial_items[${i}][notice_template]" value="${escapeHtml(item.notice_template || 'accent_left')}">
                <input type="hidden" name="initial_items[${i}][notice_tone]" value="${escapeHtml(item.notice_tone || 'theme')}">
                <input type="hidden" name="initial_items[${i}][is_folder]" value="${item.is_folder ? '1' : '0'}">
                <input type="hidden" name="initial_items[${i}][folder_template]" value="${escapeHtml(item.folder_template || 'accordion_card')}">
                <input type="hidden" name="initial_items[${i}][default_open]" value="${item.default_open ? '1' : '0'}">
            `).join('');
        }

        if (listEl) {
            if (!draftItems.length) {
                listEl.innerHTML = `
                    <div class="p-10 text-center rounded-2xl border border-dashed border-gray-200 space-y-3">
                        <div class="w-11 h-11 rounded-2xl bg-orange-50 text-[#FF4D00] flex items-center justify-center mx-auto">
                            <i data-lucide="plus-circle" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-700">Belum ada tautan ditambahkan</p>
                            <p class="text-[11px] text-gray-400 mt-0.5">Klik tombol <b>Tambah Blok Baru</b> di kanan atas untuk membuat tombol link, folder parent-child, header, atau sosmed.</p>
                        </div>
                    </div>
                `;
            } else {
                const topItems = draftItems.filter(it => !it.parent_temp_id);
                listEl.innerHTML = topItems.map(item => {
                    const idx = draftItems.findIndex(x => x.temp_id === item.temp_id);
                    const children = draftItems.filter(ch => ch.parent_temp_id === item.temp_id);
                    const isFolder = item.type === 'link' && (Boolean(item.is_folder) || children.length > 0);
                    const iconName = escapeHtml(item.icon || (item.type === 'header' ? 'minus' : (item.type === 'notice' ? 'megaphone' : (isFolder ? 'folder-open' : 'link'))));
                    const badgeHtml = item.badge_text ? `<span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-orange-100 text-[#FF4D00]">${escapeHtml(item.badge_text)}</span>` : '';
                    const folderBadge = isFolder ? `<span class="px-1.5 py-0.5 rounded text-[9.5px] font-extrabold bg-amber-100 text-amber-800">Folder (${children.length})</span>` : '';
                    const subLine = item.url
                        ? `<p class="text-[11px] font-mono text-gray-400 truncate">${escapeHtml(item.url)}</p>`
                        : (item.subtitle ? `<p class="text-[11px] text-gray-500 truncate">${escapeHtml(item.subtitle)}</p>` : '');
                    const iconBoxStyle = item.custom_color ? `style="background-color:${escapeHtml(item.custom_color)};"` : '';
                    const iconBoxCls = item.custom_color ? 'text-white' : (isFolder ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-700');

                    const childrenHtml = children.length ? `
                        <div class="pl-6 sm:pl-9 space-y-1.5 border-l-2 border-amber-200 ml-5">
                            ${children.map(ch => {
                                const cIdx = draftItems.findIndex(x => x.temp_id === ch.temp_id);
                                const cStyle = ch.custom_color ? `style="background-color:${escapeHtml(ch.custom_color)};"` : '';
                                const cCls = ch.custom_color ? 'text-white' : 'bg-white border border-gray-200 text-slate-700';
                                return `
                                    <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl border bg-slate-50/80 border-gray-200">
                                        <div class="flex items-center gap-2 min-w-0 flex-1">
                                            <div class="flex flex-col gap-0.5 flex-shrink-0">
                                                <button type="button" onclick="moveDraftChild('${escapeHtml(ch.temp_id)}', -1)" class="w-4 h-3.5 rounded bg-gray-200/80 hover:bg-gray-300 text-gray-600 flex items-center justify-center text-[8px] font-bold cursor-pointer">&uarr;</button>
                                                <button type="button" onclick="moveDraftChild('${escapeHtml(ch.temp_id)}', 1)" class="w-4 h-3.5 rounded bg-gray-200/80 hover:bg-gray-300 text-gray-600 flex items-center justify-center text-[8px] font-bold cursor-pointer">&darr;</button>
                                            </div>
                                            <div class="w-7 h-7 rounded-lg ${cCls} flex items-center justify-center flex-shrink-0" ${cStyle}>
                                                ${renderLinkHubIcon(ch.icon || 'link', 'w-3.5 h-3.5')}
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center gap-1.5 flex-wrap">
                                                    <span class="px-1.5 py-0.5 rounded text-[8.5px] font-extrabold uppercase bg-amber-50 text-amber-700 border border-amber-200/70">Sub</span>
                                                    <span class="text-xs font-bold text-gray-900 truncate">${escapeHtml(ch.label)}</span>
                                                </div>
                                                ${ch.url ? `<p class="text-[10.5px] font-mono text-gray-400 truncate">${escapeHtml(ch.url)}</p>` : ''}
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1.5 flex-shrink-0">
                                            <button type="button" onclick="editDraftItem(${cIdx})" class="px-2 py-1 rounded-lg bg-white border border-gray-200 hover:bg-gray-100 text-gray-700 text-[10.5px] font-bold cursor-pointer">Edit</button>
                                            <button type="button" onclick="openDeleteDraftModal(${cIdx})" class="p-1 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50 cursor-pointer"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
                                        </div>
                                    </div>
                                `;
                            }).join('')}
                        </div>
                    ` : '';

                    return `
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between gap-2.5 p-3 rounded-2xl border bg-white border-gray-200">
                                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                    <div class="flex flex-col gap-0.5 flex-shrink-0">
                                        <button type="button" onclick="moveDraftTopGroup('${escapeHtml(item.temp_id)}', -1)" class="w-5 h-4 rounded bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center text-[9px] font-bold cursor-pointer">&uarr;</button>
                                        <button type="button" onclick="moveDraftTopGroup('${escapeHtml(item.temp_id)}', 1)" class="w-5 h-4 rounded bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center text-[9px] font-bold cursor-pointer">&darr;</button>
                                    </div>
                                    <div class="w-9 h-9 rounded-xl ${iconBoxCls} flex items-center justify-center flex-shrink-0" ${iconBoxStyle}>
                                        ${renderLinkHubIcon(iconName, 'w-4 h-4')}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="px-1.5 py-0.5 rounded text-[9.5px] font-extrabold uppercase bg-slate-100 text-slate-600">${escapeHtml(item.type)}</span>
                                            ${folderBadge}
                                            <span class="text-xs font-bold text-gray-900 truncate">${escapeHtml(item.label)}</span>
                                            ${badgeHtml}
                                        </div>
                                        ${subLine}
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    ${isFolder ? `<button type="button" onclick="openCreateBlockModal('${escapeHtml(item.temp_id)}')" class="inline-flex items-center gap-1 px-2 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-[10.5px] font-bold cursor-pointer"><i data-lucide="plus" class="w-3 h-3"></i><span>Sub-Link</span></button>` : ''}
                                    <button type="button" onclick="editDraftItem(${idx})" class="px-2.5 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-[11px] font-bold cursor-pointer">Edit</button>
                                    <button type="button" onclick="openDeleteDraftModal(${idx})" class="p-1.5 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50 cursor-pointer" title="Hapus"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
                                </div>
                            </div>
                            ${childrenHtml}
                        </div>
                    `;
                }).join('');
            }
        }

        renderPhonePreview(draftItems);
    }

    document.addEventListener('DOMContentLoaded', () => {
        toggleCustomBgPickers();
        if (!IS_EDIT_MODE) {
            resetDraftItemForm();
            renderDraftItems();
            updateLivePreview();

            const createForm = document.getElementById('createPageForm');
            if (createForm) {
                createForm.addEventListener('invalid', (e) => {
                    const target = e.target;
                    const settingsPanel = document.getElementById('panelSettings');
                    if (settingsPanel && settingsPanel.contains(target)) {
                        if (settingsPanel.classList.contains('hidden')) switchBuilderTab('settings');
                        switchSettingsSubTab('profile');
                    }
                }, true);

                createForm.addEventListener('submit', (e) => {
                    const titleEl = document.getElementById('builderTitleInput');
                    const slugEl = document.getElementById('builderSlugInput');
                    if (!titleEl?.value.trim() || !slugEl?.value.trim()) {
                        e.preventDefault();
                        switchBuilderTab('settings');
                        switchSettingsSubTab('profile');
                        const missing = !titleEl?.value.trim() ? titleEl : slugEl;
                        missing?.focus();
                        missing?.reportValidity();
                    }
                });
            }
        } else {
            resetItemForm();
            updateLivePreview();

            if (HAS_BLOCK_MODAL_ERRORS) {
                populateParentDropdown('item', null, @json(old('parent_id', '')));
                setBlockType('item', @json(old('type', 'link')));
                setBlockIcon('item', @json(old('icon', 'link')));
                setBlockVariant('item', @json(old('style_variant', 'default')));
                setBlockHeaderTemplate('item', @json(old('style_header_template', 'divider_center')));
                setBlockFolderMode('item', @json((bool) old('style_is_folder')));
                setBlockFolderTemplate('item', @json(old('style_folder_template', 'accordion_card')));
                setBlockAnim('item', @json(old('style_highlight_anim', 'none')));
                const oldClr = @json(old('style_custom_color', ''));
                if (oldClr) setBlockCustomColor('item', oldClr);
                document.getElementById('itemLabelInput').value = @json(old('label', ''));
                document.getElementById('itemUrlInput').value = @json(old('url', ''));
                document.getElementById('itemBadgeInput').value = @json(old('badge_text', ''));
                document.getElementById('itemSubtitleInput').value = @json(old('subtitle', ''));
                openBlockModal('Periksa Input Blok');
            }
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeBlockModal();
                closeDeleteBlockModal();
            }
        });
        if (typeof lucide !== 'undefined') lucide.createIcons();
    });
</script>
@endpush
