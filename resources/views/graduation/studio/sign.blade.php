@extends('layouts.app')

@section('title', 'Studio TTD Dokumen — ' . $submission->student->name)
@section('disable_layout_alerts', true)

@push('styles')
    <style>
        .studio-stage-bg {
            background-color: #EBEEF3;
            background-image: radial-gradient(#CBD5E1 0.85px, transparent 0.85px);
            background-size: 20px 20px;
        }
        .checkerboard-mini {
            background-color: #f8fafc;
            background-image:
                linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
                linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
                linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
            background-size: 10px 10px;
            background-position: 0 0, 0 5px, 5px -5px, -5px 0px;
        }
        .studio-scroll::-webkit-scrollbar,
        .filmstrip-scroll::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        .studio-scroll::-webkit-scrollbar-track,
        .filmstrip-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .studio-scroll::-webkit-scrollbar-thumb,
        .filmstrip-scroll::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 9999px;
        }
        .studio-scroll::-webkit-scrollbar-thumb:hover,
        .filmstrip-scroll::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }
        .shortcut-chip {
            transition: all 0.15s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .shortcut-chip:hover {
            transform: translateY(-1px);
        }
        .shortcut-chip:active {
            transform: scale(0.97);
        }
        .rail-btn {
            color: #64748B;
            transition: all 0.15s ease;
        }
        .rail-btn:hover {
            color: #0F172A;
            background-color: #F1F5F9;
        }
        .rail-btn.active {
            color: #FF4D00;
            background-color: #FFF7ED;
            box-shadow: inset 0 0 0 1px rgba(255, 77, 0, 0.18);
        }
        .studio-toggle-pill:has(input:checked) {
            background-color: #EEF2FF;
            color: #4338CA;
            border-color: #C7D2FE;
        }
        .approve-toggle-pill:has(input:checked) {
            background-color: #ECFDF5;
            color: #047857;
            border-color: #A7F3D0;
        }
    </style>
@endpush

@section('content')
@php
    $currentUser = auth()->user();
    $backStage = $submission->document->stage === 'ijazah' ? 'ijazah' : 'wisuda';
    $backUrl = route('graduation.verifications.show', ['student' => $submission->student_id, 'stage' => $backStage]);

    $defaultSigAllowed = $defaultSignatory ? $defaultSignatory->canUserUseSignature($currentUser) : false;
    $defaultSigHasFile = $defaultSignatory && $defaultSignatory->getAbsoluteSignaturePath() && \Illuminate\Support\Facades\File::exists($defaultSignatory->getAbsoluteSignaturePath());

    $otherSigs = $signatories->filter(function ($s) use ($defaultSignatoryId) {
        if ($defaultSignatoryId && $s->id === $defaultSignatoryId) {
            return false;
        }
        $abs = $s->getAbsoluteSignaturePath();
        return !empty($abs) && \Illuminate\Support\Facades\File::exists($abs);
    })->values();
@endphp

<div class="-m-4 sm:-m-6 lg:-m-8 lg:h-[calc(100vh-4rem)] min-h-[640px] flex flex-col bg-[#EBEEF3] lg:overflow-hidden relative">
    {{-- Floating Toast --}}
    <div id="studioToast" class="fixed top-5 left-1/2 -translate-x-1/2 z-[9999] hidden items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-slate-900/95 text-white text-xs font-semibold shadow-2xl backdrop-blur-md">
        <i id="studioToastIcon" data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i>
        <span id="studioToastText"></span>
    </div>

    {{-- ── 1. UNIFIED SLIM TOP STUDIO BAR ── --}}
    <header class="h-14 bg-white border-b border-gray-200/80 px-3 sm:px-4 flex items-center justify-between gap-2 z-20 flex-shrink-0">
        {{-- Left: Back, Icon & Document Meta --}}
        <div class="flex items-center gap-2.5 min-w-0">
            <a href="{{ $backUrl }}"
                class="w-8 h-8 rounded-lg hover:bg-gray-100 text-gray-600 hover:text-gray-900 flex items-center justify-center transition-colors flex-shrink-0"
                title="Kembali ke Verifikasi">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div class="w-px h-5 bg-gray-200 flex-shrink-0"></div>
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-[#FF4D00] to-amber-500 text-white flex items-center justify-center flex-shrink-0">
                    <i data-lucide="pen-tool" class="w-4 h-4"></i>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-extrabold text-gray-900 tracking-tight whitespace-nowrap">Studio TTD Dokumen</span>
                        <span class="hidden md:inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-orange-50 text-[#FF4D00] border border-orange-200/80 whitespace-nowrap font-mono">
                            {{ $submission->student->nim }}
                        </span>
                    </div>
                    <p class="hidden sm:block text-[10.5px] text-gray-500 truncate max-w-[260px] xl:max-w-[320px] leading-tight">
                        {{ $submission->student->name }} &bull; {{ $submission->document->name }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Center: Canvas Tools --}}
        <div class="hidden xl:flex items-center gap-1 bg-gray-50/90 border border-gray-200/80 rounded-xl px-1.5 py-1 flex-shrink-0">
            <button type="button" id="btnUndo" onclick="undoCanvas()" disabled
                class="w-7 h-7 rounded-lg hover:bg-white disabled:opacity-35 text-gray-700 flex items-center justify-center transition-colors cursor-pointer" title="Undo (Ctrl+Z)">
                <i data-lucide="undo-2" class="w-3.5 h-3.5"></i>
            </button>
            <button type="button" id="btnRedo" onclick="redoCanvas()" disabled
                class="w-7 h-7 rounded-lg hover:bg-white disabled:opacity-35 text-gray-700 flex items-center justify-center transition-colors cursor-pointer" title="Redo (Ctrl+Y)">
                <i data-lucide="redo-2" class="w-3.5 h-3.5"></i>
            </button>

            <div class="w-px h-4 bg-gray-200 mx-0.5"></div>

            <button type="button" onclick="adjustZoom(-0.15)" class="w-7 h-7 rounded-lg hover:bg-white flex items-center justify-center text-gray-700 text-xs font-bold cursor-pointer" title="Perkecil">-</button>
            <button type="button" onclick="resetZoom()" id="zoomBadge" class="px-2 h-7 rounded-lg hover:bg-white font-mono text-[11px] font-bold text-gray-700 cursor-pointer" title="Fit ke layar">Fit</button>
            <button type="button" onclick="adjustZoom(0.15)" class="w-7 h-7 rounded-lg hover:bg-white flex items-center justify-center text-gray-700 text-xs font-bold cursor-pointer" title="Perbesar">+</button>

            <div class="w-px h-4 bg-gray-200 mx-0.5"></div>

            <label class="studio-toggle-pill inline-flex items-center gap-1 px-2 h-7 rounded-lg border border-transparent text-[11px] font-semibold text-gray-600 hover:bg-white cursor-pointer select-none" title="Panduan rata tengah otomatis">
                <input type="checkbox" id="snapToggle" checked class="sr-only">
                <i data-lucide="magnet" class="w-3 h-3"></i>
                <span>Snap</span>
            </label>
            <label class="studio-toggle-pill inline-flex items-center gap-1 px-2 h-7 rounded-lg border border-transparent text-[11px] font-semibold text-gray-600 hover:bg-white cursor-pointer select-none" title="Tampilkan garis grid 3x3">
                <input type="checkbox" id="gridToggle" onchange="renderCanvas()" class="sr-only">
                <i data-lucide="grid-3x3" class="w-3 h-3"></i>
                <span>Grid</span>
            </label>

            <div class="w-px h-4 bg-gray-200 mx-0.5"></div>

            <button type="button" onclick="openFullscreenPreview()"
                class="inline-flex items-center gap-1.5 px-2.5 h-7 rounded-lg bg-white hover:bg-indigo-50 text-gray-700 hover:text-indigo-700 border border-gray-200/80 text-[11px] font-bold transition-colors cursor-pointer"
                title="Pratinjau bersih layar penuh">
                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                <span>Pratinjau</span>
            </button>

            {{-- Keyboard Shortcut Help Popover --}}
            <div id="shortcutPopoverWrap" class="relative">
                <button type="button" onclick="toggleShortcutPopover()"
                    class="w-7 h-7 rounded-lg hover:bg-white text-gray-500 hover:text-gray-800 flex items-center justify-center transition-colors cursor-pointer"
                    title="Pintasan Keyboard">
                    <i data-lucide="help-circle" class="w-3.5 h-3.5"></i>
                </button>
                <div id="shortcutPopoverMenu" class="hidden absolute right-0 mt-2 w-60 bg-white rounded-xl border border-gray-200 shadow-xl p-3 z-50 space-y-2 text-[11px]">
                    <div class="font-bold text-gray-900 pb-1.5 border-b border-gray-100">Pintasan Keyboard</div>
                    <div class="flex justify-between text-gray-600"><span>Geser 1px / 10px</span><kbd class="font-mono bg-gray-100 px-1.5 py-0.5 rounded">Panah / Shift</kbd></div>
                    <div class="flex justify-between text-gray-600"><span>Tengah Horizontal</span><kbd class="font-mono bg-gray-100 px-1.5 py-0.5 rounded">Ctrl+E</kbd></div>
                    <div class="flex justify-between text-gray-600"><span>Duplikat Layer</span><kbd class="font-mono bg-gray-100 px-1.5 py-0.5 rounded">Ctrl+D</kbd></div>
                    <div class="flex justify-between text-gray-600"><span>Undo / Redo</span><kbd class="font-mono bg-gray-100 px-1.5 py-0.5 rounded">Ctrl+Z / Y</kbd></div>
                    <div class="flex justify-between text-gray-600"><span>Hapus Layer</span><kbd class="font-mono bg-gray-100 px-1.5 py-0.5 rounded">Delete</kbd></div>
                    <div class="flex justify-between text-gray-600"><span>Ganti Halaman</span><kbd class="font-mono bg-gray-100 px-1.5 py-0.5 rounded">PgUp / PgDn</kbd></div>
                </div>
            </div>
        </div>

        {{-- Right: Mobile Preview, Auto-Approve Pill & Primary Save CTA --}}
        <div class="flex items-center gap-1.5 sm:gap-2 flex-shrink-0">
            <button type="button" onclick="openFullscreenPreview()"
                class="xl:hidden w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 flex items-center justify-center cursor-pointer"
                title="Pratinjau">
                <i data-lucide="eye" class="w-4 h-4"></i>
            </button>

            <label class="approve-toggle-pill inline-flex items-center gap-1.5 px-2.5 sm:px-3 h-9 rounded-xl bg-gray-50 border border-gray-200 text-[11px] font-bold text-gray-600 cursor-pointer select-none transition-colors"
                title="Otomatis tandai softcopy sebagai Disetujui setelah disimpan">
                <input type="checkbox" id="autoApproveCheck" checked class="rounded border-emerald-300 text-emerald-600 focus:ring-emerald-500">
                <span class="hidden sm:inline">Sekaligus Approve</span>
                <span class="sm:hidden">Approve</span>
            </label>

            <button type="button" id="btnSaveSigned" onclick="saveSignedDocument()"
                class="inline-flex items-center gap-1.5 px-3 sm:px-4 h-9 text-xs font-bold text-white bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] rounded-xl shadow-xs transition-all cursor-pointer disabled:opacity-50"
                title="Tempel TTD asli di server & timpa berkas lama di Google Drive">
                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                <span class="hidden sm:inline">Simpan &amp; Timpa</span>
                <span class="sm:hidden">Simpan</span>
            </button>
        </div>
    </header>

    {{-- ── 2. CANVA / PHOTOSHOP STUDIO WORKSPACE ── --}}
    <div class="flex-1 flex flex-col lg:flex-row min-h-0 overflow-hidden">

        {{-- A. LEFT VERTICAL ICON RAIL (64px) --}}
        <aside class="lg:w-[64px] bg-white border-b lg:border-b-0 lg:border-r border-gray-200/80 flex lg:flex-col items-center justify-between px-2 py-1.5 lg:py-3 z-20 flex-shrink-0">
            <nav class="flex lg:flex-col items-center gap-1.5">
                <button type="button" data-tool-tab="signature" onclick="switchLeftTool('signature')"
                    class="rail-btn active w-12 h-12 rounded-xl flex flex-col items-center justify-center gap-0.5 cursor-pointer" title="Tanda Tangan">
                    <i data-lucide="pen-tool" class="w-4 h-4"></i>
                    <span class="text-[9.5px] font-bold">TTD</span>
                </button>
                <button type="button" data-tool-tab="stamp" onclick="switchLeftTool('stamp')"
                    class="rail-btn w-12 h-12 rounded-xl flex flex-col items-center justify-center gap-0.5 cursor-pointer" title="Stempel Resmi">
                    <i data-lucide="stamp" class="w-4 h-4"></i>
                    <span class="text-[9.5px] font-bold">Stempel</span>
                </button>
                <button type="button" data-tool-tab="layers" onclick="switchLeftTool('layers')"
                    class="rail-btn relative w-12 h-12 rounded-xl flex flex-col items-center justify-center gap-0.5 cursor-pointer" title="Urutan &amp; Kunci Layer">
                    <i data-lucide="layers" class="w-4 h-4"></i>
                    <span class="text-[9.5px] font-bold">Layer</span>
                    <span id="railLayerCount" class="hidden absolute top-1 right-1 min-w-[15px] h-[15px] px-1 rounded-full bg-indigo-600 text-white text-[9px] font-bold flex items-center justify-center">0</span>
                </button>
            </nav>

            <button type="button" id="btnFocusMode" onclick="toggleFocusMode()"
                class="hidden lg:flex w-10 h-10 rounded-xl hover:bg-gray-100 text-gray-500 hover:text-gray-900 items-center justify-center transition-colors cursor-pointer"
                title="Mode Fokus (Sembunyikan Panel)">
                <i id="focusModeIcon" data-lucide="maximize-2" class="w-4 h-4"></i>
            </button>
        </aside>

        {{-- B. LEFT COLLAPSIBLE TOOL DRAWER (260px) --}}
        <aside id="leftToolDrawer" class="w-full lg:w-[260px] bg-white border-b lg:border-b-0 lg:border-r border-gray-200/80 flex flex-col max-h-72 lg:max-h-none min-h-0 z-10 flex-shrink-0">
            <div class="h-11 px-3.5 border-b border-gray-100 flex items-center justify-between flex-shrink-0">
                <span id="leftDrawerTitle" class="text-xs font-extrabold text-gray-900 uppercase tracking-wider">Tanda Tangan</span>
                <button type="button" onclick="collapseLeftDrawer()" class="hidden lg:flex w-7 h-7 rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-700 items-center justify-center cursor-pointer" title="Tutup Panel">
                    <i data-lucide="panel-left-close" class="w-3.5 h-3.5"></i>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto studio-scroll p-3.5 space-y-3.5">
                {{-- Tool Panel: Signatures --}}
                <div id="toolPanel-signature" class="space-y-3">
                    @if ($defaultSignatory)
                        <div class="p-3 rounded-2xl {{ $defaultSigAllowed ? 'bg-emerald-50/50 border-emerald-200/80' : 'bg-gray-50 border-gray-200' }} border space-y-2">
                            <div class="min-w-0 flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="text-[9.5px] font-extrabold uppercase tracking-wider {{ $defaultSigAllowed ? 'text-emerald-700' : 'text-gray-500' }}">Penandatangan Dokumen</span>
                                    <p class="text-xs font-bold text-gray-900 truncate">{{ $defaultSignatory->name }}</p>
                                    <p class="text-[10.5px] text-gray-500 truncate">{{ $defaultSignatory->position }}</p>
                                </div>
                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold {{ $defaultSigAllowed ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }} flex-shrink-0"
                                    title="{{ $defaultSigAllowed ? 'TTD disimpan aman di private server' : 'Akses TTD ini dibatasi' }}">
                                    <i data-lucide="{{ $defaultSigAllowed ? 'shield-check' : 'lock' }}" class="w-2.5 h-2.5"></i>
                                </span>
                            </div>

                            <div id="primarySigSlot">
                                @if (!$defaultSigAllowed)
                                    <div class="p-2 rounded-xl bg-amber-50 border border-amber-200 text-[10.5px] text-amber-800 font-semibold flex items-center gap-1.5">
                                        <i data-lucide="lock" class="w-3.5 h-3.5 flex-shrink-0"></i>
                                        <span>Anda belum terdaftar untuk memakai TTD pejabat ini.</span>
                                    </div>
                                @elseif ($defaultSigHasFile)
                                    <button type="button"
                                        data-sig-id="{{ $defaultSignatory->id }}"
                                        data-sig-name="{{ $defaultSignatory->name }}"
                                        data-sig-url="{{ route('graduation.studio.signature-preview', $defaultSignatory) }}"
                                        onclick="addSignatureFromBtn(this)"
                                        class="shortcut-chip w-full flex items-center gap-2.5 p-2 rounded-xl bg-white border border-emerald-200 hover:border-emerald-400 cursor-pointer">
                                        <div class="w-9 h-8 rounded-lg bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-700 flex-shrink-0">
                                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                                        </div>
                                        <div class="flex-1 text-left min-w-0">
                                            <span class="text-xs font-bold text-emerald-800 block">Tempel TTD</span>
                                            <span class="text-[9.5px] text-gray-400 block truncate">Terproteksi Server</span>
                                        </div>
                                        <i data-lucide="plus-circle" class="w-4 h-4 text-emerald-600 flex-shrink-0"></i>
                                    </button>
                                @else
                                    <button type="button"
                                        data-sig-id="{{ $defaultSignatory->id }}"
                                        data-sig-name="{{ $defaultSignatory->name }}"
                                        onclick="openQuickUploadModal('signature', this.dataset.sigId, this.dataset.sigName)"
                                        class="w-full flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-white border border-dashed border-emerald-300 text-[11px] font-bold text-emerald-700 hover:bg-emerald-50 cursor-pointer">
                                        <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                                        <span>Upload TTD Pejabat Ini</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="space-y-1.5">
                        <span class="block text-[10.5px] font-extrabold uppercase tracking-wider text-gray-400">
                            {{ $defaultSignatory ? 'Pejabat / TTD Lainnya' : 'Daftar TTD Tersedia' }}
                        </span>
                        <div class="space-y-1.5" id="otherSignaturesList">
                            @forelse ($otherSigs as $sig)
                                @php $canUseSig = $sig->canUserUseSignature($currentUser); @endphp
                                @if ($canUseSig)
                                    <button type="button"
                                        data-sig-id="{{ $sig->id }}"
                                        data-sig-name="{{ $sig->name }}"
                                        data-sig-url="{{ route('graduation.studio.signature-preview', $sig) }}"
                                        onclick="addSignatureFromBtn(this)"
                                        class="shortcut-chip w-full flex items-center gap-2 p-2 rounded-xl bg-gray-50 hover:bg-emerald-50/70 border border-gray-200/80 hover:border-emerald-300 text-left cursor-pointer"
                                        title="Tempel gambar TTD terproteksi">
                                        <div class="w-7 h-7 rounded-lg bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
                                            <i data-lucide="pen-tool" class="w-3.5 h-3.5"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-[11px] font-bold text-gray-800 truncate">{{ $sig->name }}</p>
                                            <p class="text-[10px] text-gray-400 truncate">{{ $sig->position }}</p>
                                        </div>
                                        <i data-lucide="plus-circle" class="w-3.5 h-3.5 text-emerald-600 flex-shrink-0"></i>
                                    </button>
                                @else
                                    <div class="flex items-center gap-2 p-2 rounded-xl bg-gray-100/70 border border-gray-200/60 opacity-65" title="Akses TTD ini dibatasi hanya untuk user terdaftar">
                                        <div class="w-7 h-7 rounded-lg bg-gray-200 flex items-center justify-center text-gray-500 flex-shrink-0">
                                            <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-[11px] font-bold text-gray-600 truncate">{{ $sig->name }}</p>
                                            <p class="text-[9.5px] text-amber-700 font-semibold truncate">Akses TTD Terbatas</p>
                                        </div>
                                    </div>
                                @endif
                            @empty
                                <div id="emptySigNotice" class="text-center py-4 px-2.5 rounded-2xl bg-gray-50 border border-dashed border-gray-200 text-[11px] text-gray-500">
                                    Belum ada TTD tersimpan lainnya. Klik tombol di bawah untuk menambah TTD baru.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <button type="button" onclick="openQuickUploadModal('signature')"
                        class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl border border-dashed border-emerald-300 text-emerald-700 hover:bg-emerald-50 text-xs font-bold transition-colors cursor-pointer">
                        <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                        <span>+ Tambah TTD Baru</span>
                    </button>

                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/70 text-[10.5px] text-slate-600 leading-relaxed flex items-start gap-2">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-600 flex-shrink-0 mt-0.5"></i>
                        <span>Mode <strong>Zero-Exposure</strong>: pratinjau memakai watermark. TTD asli ditempel aman di server saat disimpan.</span>
                    </div>
                </div>

                {{-- Tool Panel: Stamps --}}
                <div id="toolPanel-stamp" class="hidden space-y-3">
                    <div id="stampsGallery" class="grid grid-cols-2 gap-2">
                        @forelse ($stamps as $stamp)
                            <button type="button"
                                data-stamp-name="{{ $stamp->name }}"
                                data-stamp-url="{{ $stamp->file_url }}"
                                data-stamp-opacity="{{ $stamp->default_opacity }}"
                                onclick="addStampFromBtn(this)"
                                class="shortcut-chip flex flex-col items-center gap-1.5 p-2.5 rounded-2xl bg-gray-50 hover:bg-purple-50/70 border border-gray-200/80 hover:border-purple-300 text-center cursor-pointer"
                                title="Tempel {{ $stamp->name }}">
                                <div class="w-12 h-12 checkerboard-mini rounded-xl flex items-center justify-center p-1">
                                    <img src="{{ $stamp->file_url }}" alt="{{ $stamp->name }}" class="max-h-full max-w-full object-contain" style="opacity: {{ $stamp->default_opacity / 100 }}">
                                </div>
                                <span class="text-[11px] font-bold text-gray-800 truncate w-full">{{ $stamp->name }}</span>
                            </button>
                        @empty
                            <div id="emptyStampNotice" class="col-span-2 text-center py-4 px-2 rounded-2xl bg-gray-50 border border-dashed border-gray-200 text-[11px] text-gray-500">
                                Belum ada stempel aktif.
                            </div>
                        @endforelse
                    </div>

                    <button type="button" onclick="openQuickUploadModal('stamp')"
                        class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl border border-dashed border-purple-300 text-purple-700 hover:bg-purple-50 text-xs font-bold transition-colors cursor-pointer">
                        <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                        <span>+ Upload Stempel Baru</span>
                    </button>
                </div>

                {{-- Tool Panel: Layer Stack --}}
                <div id="toolPanel-layers" class="hidden space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-gray-500">Layer Halaman Aktif</span>
                        <span id="layerCountBadge" class="text-[11px] font-bold text-gray-400">0 elemen</span>
                    </div>
                    <div id="layerListContainer" class="space-y-1.5 text-xs text-gray-500">
                        <p class="text-[11px] text-gray-400 italic">Belum ada elemen di halaman ini.</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- C. CENTER ARTBOARD STAGE --}}
        <section id="centerStudioCol" class="flex-1 flex flex-col min-w-0 min-h-0 bg-[#EBEEF3] relative">
            {{-- Artboard Viewport --}}
            <div id="stageWrapper" class="flex-1 min-h-0 studio-stage-bg flex overflow-auto p-4 sm:p-6 relative">
                {{-- Loading Spinner Overlay --}}
                <div id="stageLoadingOverlay" class="absolute inset-0 z-20 bg-white/80 backdrop-blur-[2px] flex items-center justify-center">
                    <div class="flex items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-white shadow-lg border border-gray-200 text-xs font-bold text-gray-800">
                        <span class="w-4 h-4 border-2 border-[#FF4D00] border-t-transparent rounded-full animate-spin"></span>
                        <span id="stageLoadingText">Memuat dokumen mahasiswa...</span>
                    </div>
                </div>

                {{-- Error State --}}
                <div id="stageErrorState" class="hidden m-auto text-center max-w-sm space-y-3 p-8 rounded-3xl bg-white border border-rose-200 shadow-sm">
                    <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center mx-auto">
                        <i data-lucide="alert-triangle" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-sm font-extrabold text-gray-900">Dokumen Gagal Dimuat</h3>
                    <p id="stageErrorText" class="text-xs text-gray-500"></p>
                    <a href="{{ $backUrl }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gray-900 text-white text-xs font-bold">
                        &larr; Kembali ke Verifikasi
                    </a>
                </div>

                {{-- Interactive Canvas --}}
                <canvas id="studioCanvas" oncontextmenu="return false" class="hidden m-auto flex-shrink-0 rounded-lg shadow-[0_12px_40px_rgba(15,23,42,0.14)] ring-1 ring-black/5 bg-white touch-none select-none"></canvas>
            </div>

            {{-- Bottom Filmstrip Dock --}}
            <div id="filmstripCard" class="hidden bg-white border-t border-gray-200/80 px-3.5 py-2 flex-shrink-0 space-y-2 z-10">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="text-[11px] font-extrabold text-gray-800 flex items-center gap-1.5">
                            <i data-lucide="gallery-horizontal-end" class="w-3.5 h-3.5 text-[#FF4D00]"></i>
                            <span>Halaman</span>
                        </span>
                        <span id="filmstripCountBadge" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700">1 halaman</span>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="switchPage(currentPage - 1)" id="btnPrevPage"
                            class="w-6 h-6 rounded-md bg-gray-100 hover:bg-gray-200 disabled:opacity-35 flex items-center justify-center text-gray-700 cursor-pointer" title="Halaman Sebelumnya (PageUp)">
                            <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
                        </button>
                        <span id="filmstripPagePos" class="text-[11px] font-mono font-bold text-gray-700 px-1">1 / 1</span>
                        <button type="button" onclick="switchPage(currentPage + 1)" id="btnNextPage"
                            class="w-6 h-6 rounded-md bg-gray-100 hover:bg-gray-200 disabled:opacity-35 flex items-center justify-center text-gray-700 cursor-pointer" title="Halaman Berikutnya (PageDown)">
                            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                        </button>
                        <button type="button" id="btnToggleFilmstrip" onclick="toggleFilmstripTray()"
                            class="ml-1 w-6 h-6 rounded-md hover:bg-gray-100 text-gray-400 hover:text-gray-700 flex items-center justify-center cursor-pointer" title="Lipat / Buka Strip Halaman">
                            <i id="filmstripToggleIcon" data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                </div>

                <div id="filmstripContainer" class="filmstrip-scroll flex items-stretch gap-2 overflow-x-auto pb-1"></div>
            </div>
        </section>

        {{-- D. RIGHT CONTEXTUAL PROPERTIES INSPECTOR (272px) --}}
        <aside id="rightStudioCol" class="w-full lg:w-[272px] bg-white border-t lg:border-t-0 lg:border-l border-gray-200/80 flex flex-col min-h-0 z-10 flex-shrink-0">
            <div class="h-11 px-3.5 border-b border-gray-100 flex items-center justify-between flex-shrink-0">
                <span class="text-xs font-extrabold text-gray-900 uppercase tracking-wider">Properti</span>
                <div class="flex items-center gap-1.5">
                    <button type="button" id="btnInspectorLock" onclick="toggleSelectedLock()" class="hidden px-2 py-0.5 rounded-md border text-[10px] font-bold cursor-pointer"></button>
                    <span id="selectedLayerTypeBadge" class="hidden px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200"></span>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto studio-scroll">
                {{-- Empty State --}}
                <div id="inspectorEmpty" class="p-6 text-center space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-gray-50 border border-gray-200/80 text-gray-400 flex items-center justify-center mx-auto">
                        <i data-lucide="mouse-pointer-click" class="w-5 h-5"></i>
                    </div>
                    <p class="text-[11.5px] text-gray-500 leading-relaxed">Pilih TTD atau Stempel dari panel kiri, lalu klik elemen di kanvas untuk mengatur ukuran, rotasi, opacity, dan posisi.</p>
                </div>

                {{-- Selected Layer Quick Action Bar --}}
                <div id="inspectorCommon" class="hidden px-3.5 py-2.5 border-b border-gray-100 flex items-center justify-between gap-1 bg-gray-50/50">
                    <button type="button" onclick="centerSelectedLayer()" class="flex-1 h-7 rounded-lg bg-white hover:bg-blue-50 border border-gray-200/80 text-gray-700 hover:text-blue-700 flex items-center justify-center cursor-pointer" title="Tengah Horizontal (Ctrl+E)">
                        <i data-lucide="align-center-horizontal" class="w-3.5 h-3.5"></i>
                    </button>
                    <button type="button" onclick="bringSelectedForward()" class="flex-1 h-7 rounded-lg bg-white hover:bg-gray-100 border border-gray-200/80 text-gray-700 flex items-center justify-center cursor-pointer" title="Naikkan Layer">
                        <i data-lucide="arrow-up-to-line" class="w-3.5 h-3.5"></i>
                    </button>
                    <button type="button" onclick="sendSelectedBackward()" class="flex-1 h-7 rounded-lg bg-white hover:bg-gray-100 border border-gray-200/80 text-gray-700 flex items-center justify-center cursor-pointer" title="Turunkan Layer">
                        <i data-lucide="arrow-down-to-line" class="w-3.5 h-3.5"></i>
                    </button>
                    <button type="button" onclick="duplicateSelectedLayer()" class="flex-1 h-7 rounded-lg bg-white hover:bg-indigo-50 border border-gray-200/80 text-gray-700 hover:text-indigo-700 flex items-center justify-center cursor-pointer" title="Duplikat (Ctrl+D)">
                        <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                    </button>
                    <button type="button" onclick="deleteSelectedLayer()" class="flex-1 h-7 rounded-lg bg-white hover:bg-rose-50 border border-gray-200/80 text-rose-600 flex items-center justify-center cursor-pointer" title="Hapus Elemen">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    </button>
                </div>

                {{-- Image Inspector (TTD / Stamp) --}}
                <div id="inspectorImage" class="hidden divide-y divide-gray-100">
                    <div class="p-3.5 space-y-1 bg-gray-50/40">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-gray-400">Elemen Terpilih</span>
                        <p id="propLayerName" class="text-xs font-extrabold text-gray-900 truncate">-</p>
                    </div>

                    <div class="p-3.5 space-y-3">
                        <div>
                            <div class="flex items-center justify-between text-[11px] font-bold text-gray-600 mb-1">
                                <span>Ukuran</span>
                                <span id="propImgScaleLabel" class="font-mono text-gray-900">20%</span>
                            </div>
                            <input type="range" id="propImgScale" min="4" max="105" step="0.5" value="20"
                                oninput="updateSelectedImageScale(parseFloat(this.value))"
                                onchange="pushHistory()"
                                class="w-full accent-indigo-600">
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-[11px] font-bold text-gray-600 mb-1">
                                <span>Rotasi</span>
                                <span id="propImgRotationLabel" class="font-mono text-gray-900">0°</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="range" id="propImgRotation" min="-45" max="45" step="1" value="0"
                                    oninput="updateSelectedProp('rotation', parseFloat(this.value))"
                                    onchange="pushHistory()"
                                    class="flex-1 accent-indigo-600">
                                <button type="button" onclick="updateSelectedProp('rotation', 0); pushHistory();" class="px-2 py-0.5 text-[10px] font-bold bg-gray-100 hover:bg-gray-200 rounded-md cursor-pointer">0°</button>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-[11px] font-bold text-gray-600 mb-1">
                                <span>Opacity</span>
                                <span id="propImgOpacityLabel" class="font-mono text-gray-900">100%</span>
                            </div>
                            <input type="range" id="propImgOpacity" min="15" max="100" step="1" value="100"
                                oninput="updateSelectedProp('opacity', parseInt(this.value))"
                                onchange="pushHistory()"
                                class="w-full accent-purple-600">
                        </div>
                    </div>

                    <div class="p-3.5">
                        <div class="p-2.5 rounded-xl bg-indigo-50/60 border border-indigo-200/70 space-y-2">
                            <label class="flex items-center justify-between gap-2 cursor-pointer">
                                <span class="text-[11px] font-bold text-indigo-950 flex items-center gap-1.5">
                                    <i data-lucide="eraser" class="w-3.5 h-3.5 text-indigo-600"></i>
                                    Hapus Background Putih
                                </span>
                                <input type="checkbox" id="propRemoveBg" onchange="toggleSelectedRemoveBg(this.checked)"
                                    class="rounded border-indigo-300 text-indigo-600">
                            </label>
                            <div id="propThresholdWrap" class="hidden space-y-1">
                                <div class="flex justify-between text-[10px] text-indigo-800 font-semibold">
                                    <span>Sensitivitas</span>
                                    <span id="propBgThresholdLabel">225</span>
                                </div>
                                <input type="range" id="propBgThreshold" min="175" max="250" value="225"
                                    oninput="updateSelectedBgThreshold(parseInt(this.value))"
                                    onchange="pushHistory()"
                                    class="w-full accent-indigo-600">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Fine Nudge D-Pad --}}
                <div id="inspectorNudgeWrap" class="hidden p-3.5 border-t border-gray-100">
                    <div class="flex items-center justify-between bg-gray-50 border border-gray-200/70 rounded-xl px-3 py-2">
                        <span class="text-[11px] font-bold text-gray-600">Geser Halus</span>
                        <div class="flex items-center gap-1">
                            <button type="button" onclick="nudgeSelectedLayer(-4, 0)" class="w-6 h-6 rounded-lg bg-white border border-gray-200 hover:bg-gray-100 flex items-center justify-center text-gray-700 cursor-pointer" title="Kiri"><i data-lucide="arrow-left" class="w-3 h-3"></i></button>
                            <button type="button" onclick="nudgeSelectedLayer(0, -4)" class="w-6 h-6 rounded-lg bg-white border border-gray-200 hover:bg-gray-100 flex items-center justify-center text-gray-700 cursor-pointer" title="Atas"><i data-lucide="arrow-up" class="w-3 h-3"></i></button>
                            <button type="button" onclick="nudgeSelectedLayer(0, 4)" class="w-6 h-6 rounded-lg bg-white border border-gray-200 hover:bg-gray-100 flex items-center justify-center text-gray-700 cursor-pointer" title="Bawah"><i data-lucide="arrow-down" class="w-3 h-3"></i></button>
                            <button type="button" onclick="nudgeSelectedLayer(4, 0)" class="w-6 h-6 rounded-lg bg-white border border-gray-200 hover:bg-gray-100 flex items-center justify-center text-gray-700 cursor-pointer" title="Kanan"><i data-lucide="arrow-right" class="w-3 h-3"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>

{{-- Modal: Fullscreen Clean Preview --}}
<div id="previewLightboxModal" class="hidden fixed inset-0 z-[9997] flex items-center justify-center p-4 sm:p-6 bg-slate-950/85 backdrop-blur-md">
    <div class="max-w-5xl w-full flex flex-col gap-3 max-h-[94vh]">
        <div class="flex items-center justify-between text-white">
            <div class="flex items-center gap-2.5">
                <span class="px-2.5 py-1 rounded-full bg-white/10 text-xs font-bold">Pratinjau Dokumen</span>
                <span id="lightboxPageTitle" class="text-xs text-gray-300 font-mono"></span>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" id="lightboxPrevBtn" onclick="lightboxSwitch(-1)" class="hidden px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold cursor-pointer">&larr; Prev</button>
                <button type="button" id="lightboxNextBtn" onclick="lightboxSwitch(1)" class="hidden px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold cursor-pointer">Next &rarr;</button>
                <button type="button" onclick="closeFullscreenPreview()" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white text-gray-900 text-xs font-bold hover:bg-gray-100 cursor-pointer">
                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    <span>Tutup</span>
                </button>
            </div>
        </div>
        <div class="flex-1 overflow-auto flex items-center justify-center rounded-2xl bg-black/30 p-2">
            <img id="lightboxPreviewImg" src="" alt="Pratinjau Dokumen" class="max-h-[82vh] max-w-full object-contain rounded-xl shadow-2xl">
        </div>
    </div>
</div>

{{-- Modal: Batch Progress --}}
<div id="batchProgressModal" class="hidden fixed inset-0 z-[9998] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white rounded-3xl shadow-2xl max-w-sm w-full border border-slate-200 p-6 space-y-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-orange-50 border border-orange-200 text-[#FF4D00] flex items-center justify-center flex-shrink-0">
                <span class="w-5 h-5 border-2 border-[#FF4D00] border-t-transparent rounded-full animate-spin"></span>
            </div>
            <div>
                <h3 id="batchProgressTitle" class="text-sm font-extrabold text-gray-900">Memproses Dokumen...</h3>
                <p id="batchProgressText" class="text-xs text-gray-500 mt-0.5">Menyiapkan halaman 1 dari 1...</p>
            </div>
        </div>
        <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
            <div id="batchProgressBar" class="h-full bg-gradient-to-r from-[#FF4D00] to-amber-500 rounded-full transition-all duration-200" style="width: 0%"></div>
        </div>
    </div>
</div>

{{-- Modal: Quick Upload TTD / Stempel --}}
<div id="quickAssetModal" class="hidden fixed inset-0 z-[9996] flex items-center justify-center p-4 bg-slate-900/45 backdrop-blur-sm">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full border border-slate-200 overflow-hidden">
        <form id="quickAssetForm" onsubmit="submitQuickAsset(event)">
            @csrf
            <input type="hidden" id="qa_type" name="asset_type" value="signature">
            <input type="hidden" id="qa_signatory_id" name="signatory_id" value="">
            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <h3 id="qaModalTitle" class="text-base font-bold text-gray-900">Tambah TTD Baru</h3>
                    <button type="button" onclick="closeQuickUploadModal()" class="p-1.5 text-gray-400 hover:text-gray-600 rounded-xl cursor-pointer">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <div class="space-y-3">
                    <div>
                        <label id="qaNameLabel" class="block text-xs font-bold text-gray-700 mb-1">Nama Pemilik TTD</label>
                        <input type="text" id="qa_name" name="name" required placeholder="Misal: Dr. Budi Santoso"
                            class="w-full px-3.5 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00]">
                    </div>
                    <div id="qaOpacityWrap" class="hidden">
                        <label class="block text-xs font-bold text-gray-700 mb-1">Opacity Default Stempel (%)</label>
                        <input type="number" id="qa_opacity" name="default_opacity" min="10" max="100" value="88"
                            class="w-full px-3.5 py-2 text-sm font-mono border border-gray-200 rounded-xl focus:outline-none focus:border-purple-500">
                    </div>
                    <div>
                        <label id="qaFileLabel" class="block text-xs font-bold text-gray-700 mb-1">File Gambar (PNG/JPG/WEBP, maks. 15 MB)</label>
                        <input type="file" id="qa_file" name="asset_file" accept=".png,.jpg,.jpeg,.webp" required
                            class="block w-full text-xs text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white cursor-pointer">
                    </div>
                    <p id="qaHintText" class="text-[11px] text-gray-500 leading-relaxed">
                        Hanya nama dan file gambar TTD. Disimpan aman di penyimpanan privat server dan langsung siap ditempel.
                    </p>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                    <button type="button" onclick="closeQuickUploadModal()" class="px-4 py-2 text-xs font-semibold bg-gray-100 hover:bg-gray-200 rounded-xl cursor-pointer">Batal</button>
                    <button type="submit" id="qaSubmitBtn" class="px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl cursor-pointer">Upload &amp; Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
(() => {
    const STUDIO_CFG = {
        sourceUrl: @json(route('graduation.studio.source', $submission)),
        stampUrl: @json(route('graduation.studio.stamp', $submission)),
        saveUrl: @json(route('graduation.studio.save', $submission)),
        quickAssetUrl: @json(route('graduation.studio.quick-asset')),
        csrfToken: document.querySelector('meta[name="csrf-token"]')?.content || @json(csrf_token()),
        mimeType: @json($submission->mime_type ?? 'application/pdf'),
        isPdf: @json(str_contains(strtolower($submission->mime_type ?? ''), 'pdf') || str_ends_with(strtolower($submission->original_filename ?? ''), '.pdf')),
        defaultSignatoryId: @json($defaultSignatoryId),
        defaultSignatoryName: @json($defaultSignatory?->name ?? ''),
    };

    if (window.pdfjsLib) {
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    }

    const canvas = document.getElementById('studioCanvas');
    const ctx = canvas.getContext('2d');
    const wrapper = document.getElementById('stageWrapper');

    let pdfDoc = null;
    let loadedImage = null;
    let totalPages = 1;
    let currentPage = 1;
    let baseWidth = 1000;
    let baseHeight = 1414;
    let displayScale = 1;
    let manualZoom = 1;
    let isFocusMode = false;
    let activeLeftTool = 'signature';
    let isFilmstripCollapsed = false;

    // Per-page state: { pageNum -> { layers, history, redo, thumbDataUrl } }
    const pageStates = new Map();
    let selectedLayerId = null;
    let dragState = null;
    let snapGuides = { x: null, y: null };

    const imageCache = new Map();
    const cleanedCache = new Map();

    const LEFT_TOOL_TITLES = {
        signature: 'Tanda Tangan',
        stamp: 'Stempel Resmi',
        layers: 'Daftar Layer',
    };

    function uid(prefix = 'lyr_') {
        return prefix + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 6);
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = String(str ?? '');
        return div.innerHTML;
    }

    function showStudioToast(msg, isError = false) {
        const el = document.getElementById('studioToast');
        const txt = document.getElementById('studioToastText');
        const icon = document.getElementById('studioToastIcon');
        if (!el || !txt) return;

        txt.textContent = msg;
        if (icon) {
            icon.setAttribute('data-lucide', isError ? 'alert-circle' : 'check-circle-2');
            icon.className = isError ? 'w-4 h-4 text-rose-400' : 'w-4 h-4 text-emerald-400';
        }
        el.classList.remove('hidden');
        el.classList.add('flex');
        if (typeof lucide !== 'undefined') lucide.createIcons();

        clearTimeout(window.__gradStudioToastTimer);
        window.__gradStudioToastTimer = setTimeout(() => {
            el.classList.add('hidden');
            el.classList.remove('flex');
        }, 3200);
    }

    function setBatchProgress(visible, title = '', text = '', percent = 0) {
        const modal = document.getElementById('batchProgressModal');
        if (!modal) return;
        if (!visible) {
            modal.classList.add('hidden');
            return;
        }
        modal.classList.remove('hidden');
        document.getElementById('batchProgressTitle').textContent = title;
        document.getElementById('batchProgressText').textContent = text;
        document.getElementById('batchProgressBar').style.width = `${Math.min(100, Math.max(0, percent))}%`;
    }

    function getPageState(pageNum) {
        if (!pageStates.has(pageNum)) {
            pageStates.set(pageNum, {
                layers: [],
                history: ['[]'],
                redo: [],
                thumbDataUrl: null,
            });
        }
        return pageStates.get(pageNum);
    }

    function getLayers() {
        return getPageState(currentPage).layers;
    }

    function setLayers(newLayers) {
        getPageState(currentPage).layers = newLayers;
    }

    function getSelectedLayer() {
        return getLayers().find(l => l.id === selectedLayerId) || null;
    }

    // ── Image Loading & White-Background Removal ──
    function loadImage(url) {
        if (imageCache.has(url)) {
            return Promise.resolve(imageCache.get(url));
        }
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => {
                imageCache.set(url, img);
                resolve(img);
            };
            img.onerror = () => reject(new Error('Gagal memuat gambar: ' + url));
            img.src = url;
        });
    }

    function getDrawableImage(layer) {
        const img = imageCache.get(layer.url);
        if (!img) return null;
        if (!layer.removeBg) return img;

        const key = `${layer.url}|${layer.bgThreshold}`;
        if (cleanedCache.has(key)) return cleanedCache.get(key);

        const off = document.createElement('canvas');
        off.width = img.naturalWidth || img.width;
        off.height = img.naturalHeight || img.height;
        const octx = off.getContext('2d');
        octx.drawImage(img, 0, 0);

        try {
            const imgData = octx.getImageData(0, 0, off.width, off.height);
            const d = imgData.data;
            const threshold = layer.bgThreshold ?? 225;
            const softBand = 25;
            for (let i = 0; i < d.length; i += 4) {
                const a = d[i + 3];
                if (a === 0) continue;
                const lum = 0.299 * d[i] + 0.587 * d[i + 1] + 0.114 * d[i + 2];
                const spread = Math.max(d[i], d[i + 1], d[i + 2]) - Math.min(d[i], d[i + 1], d[i + 2]);
                if (lum >= threshold && spread < 40) {
                    d[i + 3] = 0;
                } else if (lum >= threshold - softBand && spread < 35) {
                    const factor = (threshold - lum) / softBand;
                    d[i + 3] = Math.round(a * Math.max(0, Math.min(1, factor)));
                }
            }
            octx.putImageData(imgData, 0, 0);
        } catch (err) {
            return img;
        }

        cleanedCache.set(key, off);
        return off;
    }

    // ── Base Page Rendering ──
    let basePageCanvas = document.createElement('canvas');
    let basePageCtx = basePageCanvas.getContext('2d');

    async function loadDocument() {
        try {
            if (STUDIO_CFG.isPdf) {
                pdfDoc = await pdfjsLib.getDocument(STUDIO_CFG.sourceUrl).promise;
                totalPages = pdfDoc.numPages;
            } else {
                loadedImage = await loadImage(STUDIO_CFG.sourceUrl);
                totalPages = 1;
            }

            await renderBasePage(1);
            canvas.classList.remove('hidden');
            document.getElementById('stageLoadingOverlay')?.classList.add('hidden');

            if (totalPages > 1) {
                document.getElementById('filmstripCard')?.classList.remove('hidden');
                await buildFilmstripThumbnails();
            } else {
                document.getElementById('filmstripCard')?.classList.add('hidden');
            }

            fitCanvasToWrapper();
            syncInspector();
            renderLayerList();
            updateHistoryButtons();
            if (typeof lucide !== 'undefined') lucide.createIcons();
        } catch (err) {
            document.getElementById('stageLoadingOverlay')?.classList.add('hidden');
            const errBox = document.getElementById('stageErrorState');
            const errTxt = document.getElementById('stageErrorText');
            if (errTxt) errTxt.textContent = err.message || 'Gagal membuka berkas dokumen.';
            errBox?.classList.remove('hidden');
        }
    }

    async function renderBasePage(num) {
        if (STUDIO_CFG.isPdf && pdfDoc) {
            const page = await pdfDoc.getPage(num);
            const vp = page.getViewport({ scale: 1.6 });
            baseWidth = Math.round(vp.width);
            baseHeight = Math.round(vp.height);
            basePageCanvas.width = baseWidth;
            basePageCanvas.height = baseHeight;
            basePageCtx.fillStyle = '#ffffff';
            basePageCtx.fillRect(0, 0, baseWidth, baseHeight);
            await page.render({ canvasContext: basePageCtx, viewport: vp }).promise;
        } else if (loadedImage) {
            const maxDim = 1800;
            const natW = loadedImage.naturalWidth || loadedImage.width;
            const natH = loadedImage.naturalHeight || loadedImage.height;
            const scale = Math.min(1, maxDim / Math.max(natW, natH));
            baseWidth = Math.max(1, Math.round(natW * scale));
            baseHeight = Math.max(1, Math.round(natH * scale));
            basePageCanvas.width = baseWidth;
            basePageCanvas.height = baseHeight;
            basePageCtx.fillStyle = '#ffffff';
            basePageCtx.fillRect(0, 0, baseWidth, baseHeight);
            basePageCtx.drawImage(loadedImage, 0, 0, baseWidth, baseHeight);
        }

        canvas.width = baseWidth;
        canvas.height = baseHeight;
        currentPage = num;

        // Preload images for this page's layers
        const state = getPageState(num);
        await Promise.all(state.layers.map(l => loadImage(l.url).catch(() => null)));

        updateFilmstripUI();
        renderCanvas();
    }

    async function buildFilmstripThumbnails() {
        const container = document.getElementById('filmstripContainer');
        if (!container) return;
        container.innerHTML = '';

        for (let p = 1; p <= totalPages; p++) {
            const state = getPageState(p);
            if (!state.thumbDataUrl && STUDIO_CFG.isPdf && pdfDoc) {
                const page = await pdfDoc.getPage(p);
                const vp = page.getViewport({ scale: 0.22 });
                const tc = document.createElement('canvas');
                tc.width = Math.round(vp.width);
                tc.height = Math.round(vp.height);
                await page.render({ canvasContext: tc.getContext('2d'), viewport: vp }).promise;
                state.thumbDataUrl = tc.toDataURL('image/jpeg', 0.72);
            }

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.dataset.pageNum = String(p);
            btn.className = 'filmstrip-item relative flex-shrink-0 flex flex-col items-center gap-1 p-1.5 rounded-xl border-2 transition-all cursor-pointer bg-white';
            btn.onclick = () => switchPage(p);

            const imgWrap = document.createElement('div');
            imgWrap.className = 'w-14 h-20 rounded-md overflow-hidden border border-gray-200 bg-gray-50 flex items-center justify-center relative';
            if (state.thumbDataUrl) {
                const im = document.createElement('img');
                im.src = state.thumbDataUrl;
                im.alt = `Halaman ${p}`;
                im.className = 'w-full h-full object-contain';
                imgWrap.appendChild(im);
            }

            const countBadge = document.createElement('span');
            countBadge.className = 'filmstrip-layer-badge hidden absolute top-0.5 right-0.5 min-w-[16px] h-[16px] px-1 rounded-full bg-[#FF4D00] text-white text-[9px] font-bold flex items-center justify-center';
            imgWrap.appendChild(countBadge);

            const lbl = document.createElement('span');
            lbl.className = 'text-[10px] font-bold text-gray-600';
            lbl.textContent = `Hal. ${p}`;

            btn.appendChild(imgWrap);
            btn.appendChild(lbl);
            container.appendChild(btn);
        }

        updateFilmstripUI();
    }

    function updateFilmstripUI() {
        const countBadge = document.getElementById('filmstripCountBadge');
        const pagePos = document.getElementById('filmstripPagePos');
        const prevBtn = document.getElementById('btnPrevPage');
        const nextBtn = document.getElementById('btnNextPage');

        if (countBadge) countBadge.textContent = `${totalPages} halaman`;
        if (pagePos) pagePos.textContent = `${currentPage} / ${totalPages}`;
        if (prevBtn) prevBtn.disabled = currentPage <= 1;
        if (nextBtn) nextBtn.disabled = currentPage >= totalPages;

        document.querySelectorAll('.filmstrip-item').forEach(btn => {
            const p = parseInt(btn.dataset.pageNum, 10);
            const active = p === currentPage;
            btn.classList.toggle('border-[#FF4D00]', active);
            btn.classList.toggle('ring-2', active);
            btn.classList.toggle('ring-orange-100', active);
            btn.classList.toggle('border-gray-200', !active);

            const badge = btn.querySelector('.filmstrip-layer-badge');
            const layerCount = getPageState(p).layers.length;
            if (badge) {
                badge.textContent = String(layerCount);
                badge.classList.toggle('hidden', layerCount === 0);
            }
        });
    }

    async function switchPage(pageNum) {
        if (pageNum < 1 || pageNum > totalPages || pageNum === currentPage) return;
        selectedLayerId = null;
        await renderBasePage(pageNum);
        fitCanvasToWrapper();
        syncInspector();
        renderLayerList();
        updateHistoryButtons();
    }

    // ── Fit & Zoom ──
    function fitCanvasToWrapper() {
        if (!wrapper || !baseWidth || !baseHeight) return;
        const pad = 40;
        const availW = Math.max(240, wrapper.clientWidth - pad);
        const availH = Math.max(240, wrapper.clientHeight - pad);
        const fitScale = Math.min(availW / baseWidth, availH / baseHeight, 1.25);
        displayScale = Math.max(0.15, fitScale * manualZoom);
        canvas.style.width = Math.round(baseWidth * displayScale) + 'px';
        canvas.style.height = Math.round(baseHeight * displayScale) + 'px';

        const zb = document.getElementById('zoomBadge');
        if (zb) {
            zb.textContent = Math.abs(manualZoom - 1) < 0.01 ? 'Fit' : `${Math.round(manualZoom * 100)}%`;
        }
    }

    window.addEventListener('resize', () => fitCanvasToWrapper());

    function adjustZoom(delta) {
        manualZoom = Math.max(0.4, Math.min(2.5, manualZoom + delta));
        fitCanvasToWrapper();
    }

    function resetZoom() {
        manualZoom = 1;
        fitCanvasToWrapper();
    }

    // ── Layer Geometry Helpers ──
    function getLayerBox(layer, w = baseWidth, h = baseHeight) {
        const img = imageCache.get(layer.url);
        const ratio = img && (img.naturalWidth || img.width)
            ? (img.naturalHeight || img.height) / (img.naturalWidth || img.width)
            : 0.45;
        const lw = layer.widthPct * w;
        const lh = lw * ratio;
        const cx = layer.xPct * w;
        const cy = layer.yPct * h;
        return { cx, cy, lw, lh, left: cx - lw / 2, top: cy - lh / 2 };
    }

    function renderCanvas(exportMode = false, targetCtx = ctx, w = baseWidth, h = baseHeight, drawBase = true, layersOverride = null) {
        if (drawBase && targetCtx === ctx) {
            targetCtx.clearRect(0, 0, w, h);
            targetCtx.drawImage(basePageCanvas, 0, 0, w, h);
        }

        // Optional 3x3 Grid overlay
        if (!exportMode && document.getElementById('gridToggle')?.checked) {
            targetCtx.save();
            targetCtx.strokeStyle = 'rgba(79, 70, 229, 0.28)';
            targetCtx.lineWidth = Math.max(1, 1 / displayScale);
            targetCtx.setLineDash([6, 6]);
            for (let i = 1; i <= 2; i++) {
                targetCtx.beginPath();
                targetCtx.moveTo((w * i) / 3, 0);
                targetCtx.lineTo((w * i) / 3, h);
                targetCtx.stroke();
                targetCtx.beginPath();
                targetCtx.moveTo(0, (h * i) / 3);
                targetCtx.lineTo(w, (h * i) / 3);
                targetCtx.stroke();
            }
            targetCtx.restore();
        }

        const list = layersOverride || getLayers();
        for (const layer of list) {
            const drawable = getDrawableImage(layer);
            if (!drawable) continue;

            const box = getLayerBox(layer, w, h);
            targetCtx.save();
            targetCtx.translate(box.cx, box.cy);
            targetCtx.rotate(((layer.rotation || 0) * Math.PI) / 180);
            targetCtx.globalAlpha = Math.max(0.05, Math.min(1, (layer.opacity ?? 100) / 100));
            targetCtx.drawImage(drawable, -box.lw / 2, -box.lh / 2, box.lw, box.lh);

            if (!exportMode && layer.id === selectedLayerId) {
                targetCtx.globalAlpha = 1;
                const strokeColor = layer.locked ? '#F59E0B' : (layer.type === 'stamp' ? '#7C3AED' : '#FF4D00');
                targetCtx.strokeStyle = strokeColor;
                targetCtx.lineWidth = Math.max(1.5, 2 / displayScale);
                targetCtx.setLineDash(layer.locked ? [5, 4] : []);
                targetCtx.strokeRect(-box.lw / 2, -box.lh / 2, box.lw, box.lh);

                if (!layer.locked) {
                    const hr = Math.max(5, 6.5 / displayScale);
                    const corners = [
                        [-box.lw / 2, -box.lh / 2],
                        [box.lw / 2, -box.lh / 2],
                        [-box.lw / 2, box.lh / 2],
                        [box.lw / 2, box.lh / 2],
                    ];
                    targetCtx.setLineDash([]);
                    for (const [cx, cy] of corners) {
                        targetCtx.beginPath();
                        targetCtx.arc(cx, cy, hr, 0, Math.PI * 2);
                        targetCtx.fillStyle = '#ffffff';
                        targetCtx.fill();
                        targetCtx.lineWidth = Math.max(1.5, 2 / displayScale);
                        targetCtx.strokeStyle = strokeColor;
                        targetCtx.stroke();
                    }
                }
            }
            targetCtx.restore();
        }

        // Snap center guide lines
        if (!exportMode && (snapGuides.x !== null || snapGuides.y !== null)) {
            targetCtx.save();
            targetCtx.strokeStyle = '#EC4899';
            targetCtx.lineWidth = Math.max(1.2, 1.5 / displayScale);
            targetCtx.setLineDash([5, 4]);
            if (snapGuides.x !== null) {
                targetCtx.beginPath();
                targetCtx.moveTo(snapGuides.x, 0);
                targetCtx.lineTo(snapGuides.x, h);
                targetCtx.stroke();
            }
            if (snapGuides.y !== null) {
                targetCtx.beginPath();
                targetCtx.moveTo(0, snapGuides.y);
                targetCtx.lineTo(w, snapGuides.y);
                targetCtx.stroke();
            }
            targetCtx.restore();
        }
    }

    // ── Pointer Drag & Corner Resize ──
    function canvasPoint(e) {
        const rect = canvas.getBoundingClientRect();
        return {
            x: (e.clientX - rect.left) * (canvas.width / rect.width),
            y: (e.clientY - rect.top) * (canvas.height / rect.height),
        };
    }

    function toLocalCoords(pt, box, rotationDeg) {
        const rad = (-(rotationDeg || 0) * Math.PI) / 180;
        const dx = pt.x - box.cx;
        const dy = pt.y - box.cy;
        return {
            lx: dx * Math.cos(rad) - dy * Math.sin(rad),
            ly: dx * Math.sin(rad) + dy * Math.cos(rad),
        };
    }

    function hitTestHandle(pt, layer) {
        if (!layer || layer.locked) return null;
        const box = getLayerBox(layer);
        const { lx, ly } = toLocalCoords(pt, box, layer.rotation);
        const tol = Math.max(12, 14 / displayScale);
        const corners = [
            { name: 'nw', x: -box.lw / 2, y: -box.lh / 2 },
            { name: 'ne', x: box.lw / 2, y: -box.lh / 2 },
            { name: 'sw', x: -box.lw / 2, y: box.lh / 2 },
            { name: 'se', x: box.lw / 2, y: box.lh / 2 },
        ];
        for (const c of corners) {
            if (Math.hypot(lx - c.x, ly - c.y) <= tol) return c.name;
        }
        return null;
    }

    function hitTestLayer(pt) {
        const list = getLayers();
        for (let i = list.length - 1; i >= 0; i--) {
            const layer = list[i];
            const box = getLayerBox(layer);
            const { lx, ly } = toLocalCoords(pt, box, layer.rotation);
            if (Math.abs(lx) <= box.lw / 2 && Math.abs(ly) <= box.lh / 2) {
                return layer;
            }
        }
        return null;
    }

    canvas.addEventListener('pointerdown', (e) => {
        const pt = canvasPoint(e);
        const selected = getSelectedLayer();
        const handle = selected ? hitTestHandle(pt, selected) : null;

        if (handle && selected) {
            const box = getLayerBox(selected);
            dragState = {
                mode: 'resize',
                layerId: selected.id,
                startDist: Math.max(20, Math.hypot(pt.x - box.cx, pt.y - box.cy)),
                origWidthPct: selected.widthPct,
                changed: false,
            };
            canvas.setPointerCapture(e.pointerId);
            return;
        }

        const hit = hitTestLayer(pt);
        if (hit) {
            selectedLayerId = hit.id;
            const box = getLayerBox(hit);
            dragState = {
                mode: hit.locked ? 'select' : 'move',
                layerId: hit.id,
                offsetX: pt.x - box.cx,
                offsetY: pt.y - box.cy,
                changed: false,
            };
            canvas.setPointerCapture(e.pointerId);
        } else {
            selectedLayerId = null;
            dragState = null;
        }
        syncInspector();
        renderLayerList();
        renderCanvas();
    });

    canvas.addEventListener('pointermove', (e) => {
        const pt = canvasPoint(e);
        if (!dragState) {
            const selected = getSelectedLayer();
            const handle = selected ? hitTestHandle(pt, selected) : null;
            if (handle) {
                canvas.style.cursor = (handle === 'nw' || handle === 'se') ? 'nwse-resize' : 'nesw-resize';
            } else if (hitTestLayer(pt)) {
                canvas.style.cursor = 'move';
            } else {
                canvas.style.cursor = 'default';
            }
            return;
        }

        const layer = getLayers().find(l => l.id === dragState.layerId);
        if (!layer || dragState.mode === 'select') return;

        if (dragState.mode === 'move') {
            let cx = pt.x - dragState.offsetX;
            let cy = pt.y - dragState.offsetY;
            snapGuides = { x: null, y: null };

            if (document.getElementById('snapToggle')?.checked) {
                const snapTol = 12;
                if (Math.abs(cx - baseWidth / 2) < snapTol) {
                    cx = baseWidth / 2;
                    snapGuides.x = baseWidth / 2;
                }
                if (Math.abs(cy - baseHeight / 2) < snapTol) {
                    cy = baseHeight / 2;
                    snapGuides.y = baseHeight / 2;
                }
            }

            layer.xPct = Math.max(0.02, Math.min(0.98, cx / baseWidth));
            layer.yPct = Math.max(0.02, Math.min(0.98, cy / baseHeight));
            dragState.changed = true;
            renderCanvas();
        } else if (dragState.mode === 'resize') {
            const box = getLayerBox(layer);
            const curDist = Math.max(20, Math.hypot(pt.x - box.cx, pt.y - box.cy));
            const nextWidthPct = dragState.origWidthPct * (curDist / dragState.startDist);
            layer.widthPct = Math.max(0.04, Math.min(1.05, nextWidthPct));
            dragState.changed = true;
            syncInspector();
            renderCanvas();
        }
    });

    function endPointerDrag() {
        if (!dragState) return;
        const changed = dragState.changed;
        dragState = null;
        snapGuides = { x: null, y: null };
        if (changed) {
            pushHistory();
        }
        renderCanvas();
    }
    canvas.addEventListener('pointerup', endPointerDrag);
    canvas.addEventListener('pointercancel', endPointerDrag);

    // ── History (Undo / Redo per Page) ──
    function pushHistory() {
        const state = getPageState(currentPage);
        const snap = JSON.stringify(state.layers);
        if (state.history[state.history.length - 1] === snap) return;
        state.history.push(snap);
        if (state.history.length > 40) state.history.shift();
        state.redo = [];
        updateHistoryButtons();
        updateFilmstripUI();
    }

    function undoCanvas() {
        const state = getPageState(currentPage);
        if (state.history.length <= 1) return;
        state.redo.push(state.history.pop());
        state.layers = JSON.parse(state.history[state.history.length - 1]);
        if (selectedLayerId && !state.layers.some(l => l.id === selectedLayerId)) {
            selectedLayerId = null;
        }
        updateHistoryButtons();
        syncInspector();
        renderLayerList();
        updateFilmstripUI();
        renderCanvas();
    }

    function redoCanvas() {
        const state = getPageState(currentPage);
        if (state.redo.length === 0) return;
        const snap = state.redo.pop();
        state.history.push(snap);
        state.layers = JSON.parse(snap);
        updateHistoryButtons();
        syncInspector();
        renderLayerList();
        updateFilmstripUI();
        renderCanvas();
    }

    function updateHistoryButtons() {
        const state = getPageState(currentPage);
        const btnUndo = document.getElementById('btnUndo');
        const btnRedo = document.getElementById('btnRedo');
        if (btnUndo) btnUndo.disabled = state.history.length <= 1;
        if (btnRedo) btnRedo.disabled = state.redo.length === 0;
    }

    // ── Add Layers ──
    async function addImageLayer(type, url, name, defaultOpacity = 100, signatoryId = null) {
        try {
            await loadImage(url);
        } catch (err) {
            showStudioToast(err.message || 'Gagal memuat gambar aset.', true);
            return;
        }

        const existingCount = getLayers().length;
        const offset = (existingCount % 5) * 0.02;
        const layer = {
            id: uid(type === 'stamp' ? 'st_' : 'sig_'),
            type,
            name: name || (type === 'stamp' ? 'Stempel' : 'Tanda Tangan'),
            url,
            signatoryId: signatoryId ? Number(signatoryId) : null,
            xPct: type === 'stamp' ? 0.56 + offset : 0.72 - offset,
            yPct: type === 'stamp' ? 0.76 - offset : 0.76 - offset,
            widthPct: type === 'stamp' ? 0.16 : 0.22,
            rotation: 0,
            opacity: defaultOpacity,
            removeBg: false,
            bgThreshold: 225,
            locked: false,
        };

        getLayers().push(layer);
        selectedLayerId = layer.id;
        pushHistory();
        syncInspector();
        renderLayerList();
        renderCanvas();
        showStudioToast(`${type === 'stamp' ? 'Stempel' : 'TTD'} "${layer.name}" ditambahkan ke Halaman ${currentPage}.`);
    }

    function addSignatureFromBtn(btn) {
        addImageLayer('signature', btn.dataset.sigUrl, btn.dataset.sigName, 100, btn.dataset.sigId);
    }

    function addStampFromBtn(btn) {
        const op = parseInt(btn.dataset.stampOpacity || '88', 10);
        addImageLayer('stamp', btn.dataset.stampUrl, btn.dataset.stampName, op, null);
    }

    // ── Inspector & Layer Controls ──
    function syncInspector() {
        const layer = getSelectedLayer();
        const emptyEl = document.getElementById('inspectorEmpty');
        const commonEl = document.getElementById('inspectorCommon');
        const imageEl = document.getElementById('inspectorImage');
        const nudgeEl = document.getElementById('inspectorNudgeWrap');
        const badgeEl = document.getElementById('selectedLayerTypeBadge');
        const lockBtn = document.getElementById('btnInspectorLock');

        const has = !!layer;
        emptyEl?.classList.toggle('hidden', has);
        commonEl?.classList.toggle('hidden', !has);
        imageEl?.classList.toggle('hidden', !has);
        nudgeEl?.classList.toggle('hidden', !has);
        badgeEl?.classList.toggle('hidden', !has);
        lockBtn?.classList.toggle('hidden', !has);

        if (!layer) return;

        badgeEl.textContent = layer.type === 'stamp' ? 'Stempel' : 'TTD';
        badgeEl.className = layer.type === 'stamp'
            ? 'px-2 py-0.5 rounded-md text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200'
            : 'px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200';

        lockBtn.textContent = layer.locked ? 'Terkunci' : 'Kunci';
        lockBtn.className = layer.locked
            ? 'px-2 py-0.5 rounded-md border text-[10px] font-bold bg-amber-50 text-amber-700 border-amber-300 cursor-pointer'
            : 'px-2 py-0.5 rounded-md border text-[10px] font-bold bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100 cursor-pointer';

        document.getElementById('propLayerName').textContent = layer.name;
        const pct = Math.round(layer.widthPct * 1000) / 10;
        document.getElementById('propImgScale').value = String(pct);
        document.getElementById('propImgScaleLabel').textContent = `${pct}%`;

        document.getElementById('propImgRotation').value = String(layer.rotation || 0);
        document.getElementById('propImgRotationLabel').textContent = `${layer.rotation || 0}°`;

        document.getElementById('propImgOpacity').value = String(layer.opacity ?? 100);
        document.getElementById('propImgOpacityLabel').textContent = `${layer.opacity ?? 100}%`;

        document.getElementById('propRemoveBg').checked = !!layer.removeBg;
        document.getElementById('propThresholdWrap').classList.toggle('hidden', !layer.removeBg);
        document.getElementById('propBgThreshold').value = String(layer.bgThreshold ?? 225);
        document.getElementById('propBgThresholdLabel').textContent = String(layer.bgThreshold ?? 225);
    }

    function updateSelectedImageScale(val) {
        const layer = getSelectedLayer();
        if (!layer || layer.locked) return;
        layer.widthPct = Math.max(0.04, Math.min(1.05, val / 100));
        document.getElementById('propImgScaleLabel').textContent = `${val}%`;
        renderCanvas();
    }

    function updateSelectedProp(prop, val) {
        const layer = getSelectedLayer();
        if (!layer || layer.locked) return;
        layer[prop] = val;
        if (prop === 'rotation') {
            document.getElementById('propImgRotation').value = String(val);
            document.getElementById('propImgRotationLabel').textContent = `${val}°`;
        } else if (prop === 'opacity') {
            document.getElementById('propImgOpacity').value = String(val);
            document.getElementById('propImgOpacityLabel').textContent = `${val}%`;
        }
        renderCanvas();
    }

    function toggleSelectedRemoveBg(checked) {
        const layer = getSelectedLayer();
        if (!layer || layer.locked) return;
        layer.removeBg = !!checked;
        document.getElementById('propThresholdWrap').classList.toggle('hidden', !checked);
        pushHistory();
        renderCanvas();
    }

    function updateSelectedBgThreshold(val) {
        const layer = getSelectedLayer();
        if (!layer || layer.locked) return;
        layer.bgThreshold = val;
        document.getElementById('propBgThresholdLabel').textContent = String(val);
        renderCanvas();
    }

    function toggleSelectedLock() {
        const layer = getSelectedLayer();
        if (!layer) return;
        layer.locked = !layer.locked;
        pushHistory();
        syncInspector();
        renderLayerList();
        renderCanvas();
    }

    function centerSelectedLayer() {
        const layer = getSelectedLayer();
        if (!layer || layer.locked) return;
        layer.xPct = 0.5;
        pushHistory();
        renderCanvas();
    }

    function nudgeSelectedLayer(dxPx, dyPx) {
        const layer = getSelectedLayer();
        if (!layer || layer.locked) return;
        layer.xPct = Math.max(0.02, Math.min(0.98, layer.xPct + dxPx / baseWidth));
        layer.yPct = Math.max(0.02, Math.min(0.98, layer.yPct + dyPx / baseHeight));
        pushHistory();
        renderCanvas();
    }

    function bringSelectedForward() {
        const list = getLayers();
        const idx = list.findIndex(l => l.id === selectedLayerId);
        if (idx === -1 || idx >= list.length - 1) return;
        const [item] = list.splice(idx, 1);
        list.splice(idx + 1, 0, item);
        pushHistory();
        renderLayerList();
        renderCanvas();
    }

    function sendSelectedBackward() {
        const list = getLayers();
        const idx = list.findIndex(l => l.id === selectedLayerId);
        if (idx <= 0) return;
        const [item] = list.splice(idx, 1);
        list.splice(idx - 1, 0, item);
        pushHistory();
        renderLayerList();
        renderCanvas();
    }

    function duplicateSelectedLayer() {
        const layer = getSelectedLayer();
        if (!layer) return;
        const copy = {
            ...layer,
            id: uid(layer.type === 'stamp' ? 'st_' : 'sig_'),
            xPct: Math.min(0.95, layer.xPct + 0.03),
            yPct: Math.min(0.95, layer.yPct + 0.03),
            locked: false,
        };
        getLayers().push(copy);
        selectedLayerId = copy.id;
        pushHistory();
        syncInspector();
        renderLayerList();
        renderCanvas();
    }

    function deleteSelectedLayer() {
        const list = getLayers();
        const idx = list.findIndex(l => l.id === selectedLayerId);
        if (idx === -1) return;
        list.splice(idx, 1);
        selectedLayerId = null;
        pushHistory();
        syncInspector();
        renderLayerList();
        renderCanvas();
    }

    function renderLayerList() {
        const list = getLayers();
        const container = document.getElementById('layerListContainer');
        const badge = document.getElementById('layerCountBadge');
        const railBadge = document.getElementById('railLayerCount');

        if (badge) badge.textContent = `${list.length} elemen`;
        if (railBadge) {
            railBadge.textContent = String(list.length);
            railBadge.classList.toggle('hidden', list.length === 0);
        }
        if (!container) return;

        container.innerHTML = '';
        if (list.length === 0) {
            const p = document.createElement('p');
            p.className = 'text-[11px] text-gray-400 italic';
            p.textContent = 'Belum ada elemen di halaman ini.';
            container.appendChild(p);
            return;
        }

        [...list].reverse().forEach(layer => {
            const active = layer.id === selectedLayerId;
            const row = document.createElement('div');
            row.className = `flex items-center gap-2 p-2 rounded-xl border transition-colors cursor-pointer ${active ? 'bg-orange-50/70 border-orange-300' : 'bg-gray-50 border-gray-200/80 hover:bg-gray-100'}`;
            row.onclick = () => {
                selectedLayerId = layer.id;
                syncInspector();
                renderLayerList();
                renderCanvas();
            };

            const iconWrap = document.createElement('div');
            iconWrap.className = `w-6 h-6 rounded-lg flex items-center justify-center flex-shrink-0 ${layer.type === 'stamp' ? 'bg-purple-100 text-purple-700' : 'bg-emerald-100 text-emerald-700'}`;
            const ico = document.createElement('i');
            ico.setAttribute('data-lucide', layer.type === 'stamp' ? 'stamp' : 'pen-tool');
            ico.className = 'w-3 h-3';
            iconWrap.appendChild(ico);

            const info = document.createElement('div');
            info.className = 'min-w-0 flex-1';
            const title = document.createElement('p');
            title.className = 'text-[11px] font-bold text-gray-800 truncate';
            title.textContent = layer.name;
            const meta = document.createElement('p');
            meta.className = 'text-[9.5px] text-gray-400';
            meta.textContent = `${layer.type === 'stamp' ? 'Stempel' : 'TTD'}${layer.locked ? ' · Terkunci' : ''}`;
            info.appendChild(title);
            info.appendChild(meta);

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'w-6 h-6 rounded-lg hover:bg-rose-100 text-gray-400 hover:text-rose-600 flex items-center justify-center flex-shrink-0 cursor-pointer';
            delBtn.title = 'Hapus layer';
            delBtn.onclick = (e) => {
                e.stopPropagation();
                selectedLayerId = layer.id;
                deleteSelectedLayer();
            };
            const delIco = document.createElement('i');
            delIco.setAttribute('data-lucide', 'trash-2');
            delIco.className = 'w-3 h-3';
            delBtn.appendChild(delIco);

            row.appendChild(iconWrap);
            row.appendChild(info);
            row.appendChild(delBtn);
            container.appendChild(row);
        });

        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    // ── Left Rail & Popovers ──
    function switchLeftTool(tabName) {
        const drawer = document.getElementById('leftToolDrawer');
        const titleEl = document.getElementById('leftDrawerTitle');

        if (activeLeftTool === tabName && drawer && !drawer.classList.contains('hidden')) {
            collapseLeftDrawer();
            return;
        }

        activeLeftTool = tabName;
        if (isFocusMode) {
            isFocusMode = false;
            document.getElementById('rightStudioCol')?.classList.remove('hidden');
            const icon = document.getElementById('focusModeIcon');
            if (icon) {
                icon.setAttribute('data-lucide', 'maximize-2');
                if (typeof lucide !== 'undefined') lucide.createIcons();
            }
        }

        drawer?.classList.remove('hidden');
        if (titleEl) titleEl.textContent = LEFT_TOOL_TITLES[tabName] || 'Alat Studio';

        document.querySelectorAll('[id^="toolPanel-"]').forEach(el => {
            el.classList.toggle('hidden', el.id !== `toolPanel-${tabName}`);
        });
        document.querySelectorAll('[data-tool-tab]').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.toolTab === tabName);
        });

        requestAnimationFrame(fitCanvasToWrapper);
    }

    function collapseLeftDrawer() {
        document.getElementById('leftToolDrawer')?.classList.add('hidden');
        document.querySelectorAll('[data-tool-tab]').forEach(btn => btn.classList.remove('active'));
        requestAnimationFrame(fitCanvasToWrapper);
    }

    function toggleFocusMode() {
        isFocusMode = !isFocusMode;
        document.getElementById('leftToolDrawer')?.classList.toggle('hidden', isFocusMode);
        document.getElementById('rightStudioCol')?.classList.toggle('hidden', isFocusMode);

        if (isFocusMode) {
            document.querySelectorAll('[data-tool-tab]').forEach(btn => btn.classList.remove('active'));
        } else if (activeLeftTool) {
            document.querySelectorAll('[data-tool-tab]').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.toolTab === activeLeftTool);
            });
        }

        const icon = document.getElementById('focusModeIcon');
        if (icon) {
            icon.setAttribute('data-lucide', isFocusMode ? 'minimize-2' : 'maximize-2');
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }
        requestAnimationFrame(fitCanvasToWrapper);
    }

    function toggleFilmstripTray() {
        isFilmstripCollapsed = !isFilmstripCollapsed;
        document.getElementById('filmstripContainer')?.classList.toggle('hidden', isFilmstripCollapsed);
        const icon = document.getElementById('filmstripToggleIcon');
        if (icon) {
            icon.setAttribute('data-lucide', isFilmstripCollapsed ? 'chevron-up' : 'chevron-down');
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }
        requestAnimationFrame(fitCanvasToWrapper);
    }

    function toggleShortcutPopover() {
        document.getElementById('shortcutPopoverMenu')?.classList.toggle('hidden');
    }

    document.addEventListener('click', (e) => {
        if (!e.target.closest('#shortcutPopoverWrap')) {
            document.getElementById('shortcutPopoverMenu')?.classList.add('hidden');
        }
    });

    // ── Lightbox Preview ──
    function openFullscreenPreview() {
        if (canvas.classList.contains('hidden')) return;
        const off = document.createElement('canvas');
        off.width = baseWidth;
        off.height = baseHeight;
        const octx = off.getContext('2d');
        octx.drawImage(basePageCanvas, 0, 0);
        renderCanvas(true, octx, baseWidth, baseHeight, false, getLayers());

        document.getElementById('lightboxPreviewImg').src = off.toDataURL('image/png');
        document.getElementById('lightboxPageTitle').textContent = `Halaman ${currentPage} / ${totalPages}`;
        document.getElementById('lightboxPrevBtn').classList.toggle('hidden', totalPages <= 1);
        document.getElementById('lightboxNextBtn').classList.toggle('hidden', totalPages <= 1);
        document.getElementById('previewLightboxModal').classList.remove('hidden');
    }

    function closeFullscreenPreview() {
        document.getElementById('previewLightboxModal').classList.add('hidden');
    }

    async function lightboxSwitch(delta) {
        const next = currentPage + delta;
        if (next < 1 || next > totalPages) return;
        await switchPage(next);
        openFullscreenPreview();
    }

    // ── Quick Upload Modal (TTD / Stempel) ──
    function openQuickUploadModal(type, signatoryId = null, signatoryName = '') {
        document.getElementById('qa_type').value = type;
        document.getElementById('qa_signatory_id').value = signatoryId || '';
        const qaFile = document.getElementById('qa_file');
        const qaName = document.getElementById('qa_name');
        const qaSubmit = document.getElementById('qaSubmitBtn');
        if (qaFile) qaFile.value = '';

        if (type === 'signature') {
            document.getElementById('qaModalTitle').textContent = signatoryId ? 'Upload TTD Pejabat' : 'Tambah TTD Baru';
            document.getElementById('qaNameLabel').textContent = signatoryId ? 'Nama Pejabat' : 'Nama Pemilik TTD';
            qaName.placeholder = 'Misal: Dr. Budi Santoso';
            document.getElementById('qaFileLabel').textContent = 'File Gambar TTD (PNG/JPG/WEBP, maks. 15 MB)';
            document.getElementById('qaHintText').textContent = 'Hanya nama dan file gambar TTD. Disimpan aman di penyimpanan privat server dan langsung siap ditempel.';
            qaFile.className = 'block w-full text-xs text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white cursor-pointer';
            qaSubmit.className = 'px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl cursor-pointer';
        } else {
            document.getElementById('qaModalTitle').textContent = 'Upload Stempel Resmi';
            document.getElementById('qaNameLabel').textContent = 'Nama Stempel';
            qaName.placeholder = 'Misal: Stempel FEB UNJ';
            document.getElementById('qaFileLabel').textContent = 'File Gambar Stempel (PNG/JPG/WEBP, maks. 15 MB)';
            document.getElementById('qaHintText').textContent = 'Stempel akan tersimpan di galeri bersama dan dapat dipakai kembali di Studio Sertifikat maupun Studio TTD Dokumen.';
            qaFile.className = 'block w-full text-xs text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-purple-600 file:text-white cursor-pointer';
            qaSubmit.className = 'px-5 py-2 text-xs font-bold text-white bg-purple-600 hover:bg-purple-700 rounded-xl cursor-pointer';
        }

        qaName.value = signatoryName || '';
        document.getElementById('qaOpacityWrap').classList.toggle('hidden', type !== 'stamp');
        document.getElementById('quickAssetModal').classList.remove('hidden');
        setTimeout(() => qaName.focus(), 50);
    }

    function closeQuickUploadModal() {
        document.getElementById('quickAssetModal').classList.add('hidden');
    }

    function appendSignatureCard(asset) {
        const list = document.getElementById('otherSignaturesList');
        if (!list) return;
        document.getElementById('emptySigNotice')?.remove();

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'shortcut-chip w-full flex items-center gap-2 p-2 rounded-xl bg-gray-50 hover:bg-emerald-50/70 border border-gray-200/80 hover:border-emerald-300 text-left cursor-pointer';
        btn.dataset.sigId = String(asset.signatory_id);
        btn.dataset.sigName = asset.name;
        btn.dataset.sigUrl = asset.url;
        btn.title = 'Tempel gambar TTD terproteksi';
        btn.addEventListener('click', () => addSignatureFromBtn(btn));

        btn.innerHTML = `
            <div class="w-7 h-7 rounded-lg bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
                <i data-lucide="pen-tool" class="w-3.5 h-3.5"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-[11px] font-bold text-gray-800 truncate">${escapeHtml(asset.name)}</p>
                <p class="text-[10px] text-gray-400 truncate">${escapeHtml(asset.position || 'TTD Dokumen')}</p>
            </div>
            <i data-lucide="plus-circle" class="w-3.5 h-3.5 text-emerald-600 flex-shrink-0"></i>
        `;
        list.prepend(btn);
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function appendStampCard(asset) {
        const gallery = document.getElementById('stampsGallery');
        if (!gallery) return;
        document.getElementById('emptyStampNotice')?.remove();

        const op = Number(asset.default_opacity || 88);
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'shortcut-chip flex flex-col items-center gap-1.5 p-2.5 rounded-2xl bg-gray-50 hover:bg-purple-50/70 border border-gray-200/80 hover:border-purple-300 text-center cursor-pointer';
        btn.dataset.stampName = asset.name;
        btn.dataset.stampUrl = asset.url;
        btn.dataset.stampOpacity = String(op);
        btn.title = `Tempel ${asset.name}`;
        btn.addEventListener('click', () => addStampFromBtn(btn));

        btn.innerHTML = `
            <div class="w-12 h-12 checkerboard-mini rounded-xl flex items-center justify-center p-1">
                <img src="${escapeHtml(asset.url)}" alt="${escapeHtml(asset.name)}" class="max-h-full max-w-full object-contain" style="opacity: ${op / 100}">
            </div>
            <span class="text-[11px] font-bold text-gray-800 truncate w-full">${escapeHtml(asset.name)}</span>
        `;
        gallery.prepend(btn);
    }

    async function submitQuickAsset(e) {
        e.preventDefault();
        const btn = document.getElementById('qaSubmitBtn');
        btn.disabled = true;
        btn.textContent = 'Mengunggah...';

        try {
            const fd = new FormData(document.getElementById('quickAssetForm'));
            const resp = await fetch(STUDIO_CFG.quickAssetUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': STUDIO_CFG.csrfToken, 'Accept': 'application/json' },
                body: fd,
            });
            const data = await resp.json().catch(() => ({}));
            if (!resp.ok || !data.success || !data.asset) {
                const firstErr = data.errors ? Object.values(data.errors)[0]?.[0] : null;
                throw new Error(firstErr || data.message || 'Gagal mengunggah aset.');
            }

            const asset = data.asset;
            closeQuickUploadModal();

            if (asset.type === 'signature') {
                if (STUDIO_CFG.defaultSignatoryId && Number(asset.signatory_id) === Number(STUDIO_CFG.defaultSignatoryId)) {
                    const slot = document.getElementById('primarySigSlot');
                    if (slot) {
                        slot.innerHTML = `
                            <button type="button"
                                data-sig-id="${escapeHtml(asset.signatory_id)}"
                                data-sig-name="${escapeHtml(asset.name)}"
                                data-sig-url="${escapeHtml(asset.url)}"
                                class="shortcut-chip w-full flex items-center gap-2.5 p-2 rounded-xl bg-white border border-emerald-200 hover:border-emerald-400 cursor-pointer">
                                <div class="w-9 h-8 rounded-lg bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-700 flex-shrink-0">
                                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                                </div>
                                <div class="flex-1 text-left min-w-0">
                                    <span class="text-xs font-bold text-emerald-800 block">Tempel TTD</span>
                                    <span class="text-[9.5px] text-gray-400 block truncate">Terproteksi Server</span>
                                </div>
                                <i data-lucide="plus-circle" class="w-4 h-4 text-emerald-600 flex-shrink-0"></i>
                            </button>
                        `;
                        slot.querySelector('button')?.addEventListener('click', function () { addSignatureFromBtn(this); });
                        if (typeof lucide !== 'undefined') lucide.createIcons();
                    }
                } else {
                    appendSignatureCard(asset);
                }
                await addImageLayer('signature', asset.url, asset.name, 100, asset.signatory_id);
            } else {
                appendStampCard(asset);
                await addImageLayer('stamp', asset.url, asset.name, asset.default_opacity || 88, null);
            }

            showStudioToast(data.message);
        } catch (err) {
            showStudioToast(err.message || 'Terjadi kesalahan saat mengunggah aset.', true);
        } finally {
            btn.disabled = false;
            btn.textContent = 'Upload & Simpan';
        }
    }

    // ── Save & Server-Side Zero-Exposure Stamping Pipeline ──
    async function renderHighResPageCanvas(pageNum) {
        const c = document.createElement('canvas');
        const cx = c.getContext('2d');
        if (STUDIO_CFG.isPdf && pdfDoc) {
            const page = await pdfDoc.getPage(pageNum);
            const vp = page.getViewport({ scale: 2.0 });
            c.width = Math.round(vp.width);
            c.height = Math.round(vp.height);
            cx.fillStyle = '#ffffff';
            cx.fillRect(0, 0, c.width, c.height);
            await page.render({ canvasContext: cx, viewport: vp }).promise;
        } else if (loadedImage) {
            const natW = loadedImage.naturalWidth || loadedImage.width;
            const natH = loadedImage.naturalHeight || loadedImage.height;
            const maxDim = 2400;
            const scale = Math.min(1, maxDim / Math.max(natW, natH));
            c.width = Math.max(1, Math.round(natW * scale));
            c.height = Math.max(1, Math.round(natH * scale));
            cx.fillStyle = '#ffffff';
            cx.fillRect(0, 0, c.width, c.height);
            cx.drawImage(loadedImage, 0, 0, c.width, c.height);
        }
        return c;
    }

    async function saveSignedDocument() {
        let totalPlaced = 0;
        let firstSignatoryId = null;

        for (let p = 1; p <= totalPages; p++) {
            const st = getPageState(p);
            totalPlaced += st.layers.length;
            if (!firstSignatoryId) {
                const sigLayer = st.layers.find(l => l.type === 'signature' && l.signatoryId);
                if (sigLayer) firstSignatoryId = sigLayer.signatoryId;
            }
        }

        if (totalPlaced === 0) {
            showStudioToast('Tempel minimal 1 TTD atau Stempel sebelum menyimpan.', true);
            return;
        }

        const btn = document.getElementById('btnSaveSigned');
        btn.disabled = true;
        setBatchProgress(true, 'Menandatangani Dokumen...', `Memproses halaman 1 dari ${totalPages}...`, 10);

        try {
            const { jsPDF } = window.jspdf;
            let outPdf = null;

            for (let p = 1; p <= totalPages; p++) {
                const pct = Math.round((p / (totalPages + 1)) * 90);
                setBatchProgress(true, 'Menandatangani Dokumen...', `Memproses halaman ${p} dari ${totalPages}...`, pct);

                const pageCanvas = await renderHighResPageCanvas(p);
                const pageCtx = pageCanvas.getContext('2d');
                const pLayers = getPageState(p).layers;
                const stampLayers = pLayers.filter(l => l.type === 'stamp');
                const sigLayers = pLayers.filter(l => l.type === 'signature' && l.signatoryId);

                // Ensure assets loaded
                await Promise.all(stampLayers.map(l => loadImage(l.url).catch(() => null)));

                // Draw stamp layers onto high-res page canvas before sending to server
                if (stampLayers.length > 0) {
                    renderCanvas(true, pageCtx, pageCanvas.width, pageCanvas.height, false, stampLayers);
                }

                let pageDataUrl;
                if (sigLayers.length > 0) {
                    const pageBlob = await new Promise((res) => pageCanvas.toBlob(res, 'image/jpeg', 0.93));
                    const fd = new FormData();
                    fd.append('page_image', pageBlob, `page_${p}.jpg`);
                    fd.append('signatures', JSON.stringify(sigLayers.map(l => ({
                        signatory_id: Number(l.signatoryId),
                        xPct: l.xPct,
                        yPct: l.yPct,
                        widthPct: l.widthPct,
                        rotation: l.rotation || 0,
                        opacity: l.opacity ?? 100,
                        removeBg: !!l.removeBg,
                        bgThreshold: l.bgThreshold ?? 225,
                    }))));

                    const stampRes = await fetch(STUDIO_CFG.stampUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': STUDIO_CFG.csrfToken, 'Accept': 'application/json' },
                        body: fd,
                    });
                    if (!stampRes.ok) {
                        const errJson = await stampRes.json().catch(() => ({}));
                        throw new Error(errJson.message || `Gagal menempelkan TTD di halaman ${p}.`);
                    }
                    const stampedBlob = await stampRes.blob();
                    pageDataUrl = await new Promise((res) => {
                        const reader = new FileReader();
                        reader.onload = () => res(reader.result);
                        reader.readAsDataURL(stampedBlob);
                    });
                } else {
                    pageDataUrl = pageCanvas.toDataURL('image/jpeg', 0.92);
                }

                const orientation = pageCanvas.width > pageCanvas.height ? 'l' : 'p';
                if (!outPdf) {
                    outPdf = new jsPDF({ orientation, unit: 'px', format: [pageCanvas.width, pageCanvas.height] });
                } else {
                    outPdf.addPage([pageCanvas.width, pageCanvas.height], orientation);
                }
                outPdf.addImage(pageDataUrl, 'JPEG', 0, 0, pageCanvas.width, pageCanvas.height);
            }

            setBatchProgress(true, 'Menyimpan Dokumen...', 'Menimpa berkas lama di Google Drive...', 95);

            const pdfBlob = outPdf.output('blob');
            const saveFd = new FormData();
            saveFd.append('signed_file', pdfBlob, 'signed_document.pdf');
            if (firstSignatoryId) {
                saveFd.append('signatory_id', String(firstSignatoryId));
            }
            saveFd.append('auto_approve', document.getElementById('autoApproveCheck')?.checked ? '1' : '0');

            const saveRes = await fetch(STUDIO_CFG.saveUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': STUDIO_CFG.csrfToken, 'Accept': 'application/json' },
                body: saveFd,
            });
            const saveJson = await saveRes.json().catch(() => ({}));
            if (!saveRes.ok || !saveJson.success) {
                throw new Error(saveJson.message || 'Gagal menyimpan dokumen bertanda tangan.');
            }

            setBatchProgress(true, 'Selesai!', 'Mengarahkan kembali ke halaman verifikasi...', 100);
            showStudioToast(saveJson.message || 'Dokumen berhasil ditandatangani!');
            window.location.href = saveJson.redirect_url;
        } catch (err) {
            setBatchProgress(false);
            showStudioToast(err.message || 'Gagal menyimpan dokumen.', true);
            btn.disabled = false;
        }
    }

    // ── Keyboard Shortcuts ──
    document.addEventListener('keydown', (e) => {
        const tag = (e.target?.tagName || '').toLowerCase();
        if (tag === 'input' || tag === 'textarea' || tag === 'select') return;

        if (e.key === 'Escape') {
            closeFullscreenPreview();
            closeQuickUploadModal();
            return;
        }

        const ctrl = e.ctrlKey || e.metaKey;
        if (ctrl && e.key.toLowerCase() === 'z' && !e.shiftKey) {
            e.preventDefault();
            undoCanvas();
            return;
        }
        if (ctrl && (e.key.toLowerCase() === 'y' || (e.shiftKey && e.key.toLowerCase() === 'z'))) {
            e.preventDefault();
            redoCanvas();
            return;
        }
        if (ctrl && e.key.toLowerCase() === 'e' && selectedLayerId) {
            e.preventDefault();
            centerSelectedLayer();
            return;
        }
        if (ctrl && e.key.toLowerCase() === 'd' && selectedLayerId) {
            e.preventDefault();
            duplicateSelectedLayer();
            return;
        }
        if (e.key === 'PageUp') {
            e.preventDefault();
            switchPage(currentPage - 1);
            return;
        }
        if (e.key === 'PageDown') {
            e.preventDefault();
            switchPage(currentPage + 1);
            return;
        }
        if ((e.key === 'Delete' || e.key === 'Backspace') && selectedLayerId) {
            e.preventDefault();
            deleteSelectedLayer();
            return;
        }

        if (selectedLayerId && ['ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight'].includes(e.key)) {
            e.preventDefault();
            const step = e.shiftKey ? 10 : 1;
            const dx = e.key === 'ArrowLeft' ? -step : (e.key === 'ArrowRight' ? step : 0);
            const dy = e.key === 'ArrowUp' ? -step : (e.key === 'ArrowDown' ? step : 0);
            nudgeSelectedLayer(dx, dy);
        }
    });

    // Expose functions used by inline HTML attributes
    Object.assign(window, {
        switchLeftTool,
        collapseLeftDrawer,
        toggleFocusMode,
        toggleFilmstripTray,
        toggleShortcutPopover,
        adjustZoom,
        resetZoom,
        undoCanvas,
        redoCanvas,
        openFullscreenPreview,
        closeFullscreenPreview,
        lightboxSwitch,
        openQuickUploadModal,
        closeQuickUploadModal,
        submitQuickAsset,
        addSignatureFromBtn,
        addStampFromBtn,
        updateSelectedImageScale,
        updateSelectedProp,
        toggleSelectedRemoveBg,
        updateSelectedBgThreshold,
        toggleSelectedLock,
        centerSelectedLayer,
        nudgeSelectedLayer,
        bringSelectedForward,
        sendSelectedBackward,
        duplicateSelectedLayer,
        deleteSelectedLayer,
        switchPage,
        saveSignedDocument,
        renderCanvas,
        pushHistory,
    });

    loadDocument();
})();
</script>
@endpush
