@extends('layouts.app')

@section('title', 'Studio Foto & Background')

@push('styles')
<style>
    .studio-shell {
        background: #ffffff;
        border-radius: 1.25rem;
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 10px 35px -5px rgba(15, 23, 42, 0.07), 0 2px 10px -2px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }
    .studio-stage {
        background-color: #0f172a;
        background-image:
            radial-gradient(rgba(148, 163, 184, 0.16) 1px, transparent 1px);
        background-size: 18px 18px;
    }
    .checkerboard-bg {
        background-color: #f8fafc;
        background-image:
            linear-gradient(45deg, #cbd5e1 25%, transparent 25%),
            linear-gradient(-45deg, #cbd5e1 25%, transparent 25%),
            linear-gradient(45deg, transparent 75%, #cbd5e1 75%),
            linear-gradient(-45deg, transparent 75%, #cbd5e1 75%);
        background-size: 16px 16px;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0;
    }
    .rail-btn {
        color: #64748b;
        transition: all 0.15s ease;
    }
    .rail-btn:hover {
        color: #0f172a;
        background: #f1f5f9;
    }
    .rail-btn.active {
        color: #FF4D00;
        background: #FFF7ED;
        box-shadow: inset 0 0 0 1px rgba(255, 77, 0, 0.22);
    }
    .mac-tab-active {
        background: #ffffff;
        color: #111827;
        font-weight: 700;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.07);
        border: 1px solid rgba(226, 232, 240, 0.9);
    }
    .mac-tab-inactive {
        color: #64748b;
        font-weight: 500;
        background: transparent;
        border: 1px solid transparent;
    }
    .mac-tab-inactive:hover {
        color: #0f172a;
        background: rgba(255, 255, 255, 0.65);
    }
    .swatch-btn.active {
        outline: 2px solid #FF4D00;
        outline-offset: 2px;
    }
    .size-pill.active {
        border-color: #FF4D00;
        background-color: #FFF7ED;
        color: #C2410C;
        font-weight: 700;
    }
    .studio-scroll::-webkit-scrollbar {
        width: 5px;
        height: 5px;
    }
    .studio-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 9999px;
    }
</style>
@endpush

@section('content')
<div class="w-full space-y-4 pb-8">
    {{-- Toast --}}
    <div id="psToast" class="hidden fixed bottom-5 right-5 z-50 px-4 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-semibold shadow-xl flex items-center gap-2 border border-slate-700">
        <i data-lucide="sparkles" class="w-4 h-4 text-amber-400"></i>
        <span id="psToastText"></span>
    </div>

    {{-- Studio Top Bar (Canva / Photoshop Header) --}}
    <div class="studio-shell">
        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 bg-white border-b border-gray-200/80">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('tools.index') }}" class="w-9 h-9 rounded-xl bg-gray-50 hover:bg-gray-100 border border-gray-200/90 text-gray-700 flex items-center justify-center transition-colors flex-shrink-0" title="Kembali ke Semua Tools">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                </a>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h1 class="text-base sm:text-lg font-bold text-gray-900 tracking-tight truncate">Studio Foto &amp; Background</h1>
                        <span id="psOrigDimBadge" class="hidden px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-mono font-semibold"></span>
                    </div>
                    <p class="text-[11px] text-gray-500 hidden sm:block">Hapus background AI, atur pas foto, tingkatkan kualitas HD &amp; cetak A4.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <label class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold cursor-pointer transition-colors">
                    <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                    <span>Pilih Foto</span>
                    <input type="file" id="psPhotoInput" accept="image/png,image/jpeg,image/webp" class="hidden" onchange="handleMainPhotoUpload(this.files[0])">
                </label>

                <button type="button" id="psDlPngBtn" onclick="exportPhoto('png')" disabled
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] disabled:opacity-40 text-white text-xs font-bold shadow-xs cursor-pointer transition-all">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>PNG</span>
                </button>
                <button type="button" id="psDlJpgBtn" onclick="exportPhoto('jpeg')" disabled
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-gray-900 hover:bg-gray-800 disabled:opacity-40 text-white text-xs font-bold cursor-pointer transition-colors">
                    <i data-lucide="file-image" class="w-3.5 h-3.5"></i>
                    <span>JPG</span>
                </button>
                <div class="relative">
                    <button type="button" id="psDlPdfBtn" onclick="toggleA4Menu()" disabled
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 disabled:opacity-40 text-white text-xs font-bold cursor-pointer transition-colors">
                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                        <span>Cetak A4</span>
                        <i data-lucide="chevron-down" class="w-3 h-3"></i>
                    </button>
                    <div id="psA4Menu" class="hidden absolute right-0 mt-2 w-60 bg-white rounded-2xl border border-gray-200 shadow-xl p-2 z-40 space-y-1">
                        <button type="button" onclick="exportPasFotoA4Pdf('single'); toggleA4Menu(false);"
                            class="w-full text-left px-3 py-2 rounded-xl hover:bg-indigo-50 text-xs font-semibold text-gray-800 flex items-center justify-between cursor-pointer">
                            <span>Sesuai Ukuran Terpilih</span>
                            <span class="text-[10px] text-indigo-600 font-bold">Grid A4</span>
                        </button>
                        <button type="button" onclick="exportPasFotoA4Pdf('combo'); toggleA4Menu(false);"
                            class="w-full text-left px-3 py-2 rounded-xl hover:bg-indigo-50 text-xs font-semibold text-gray-800 flex items-center justify-between cursor-pointer">
                            <span>Paket Lengkap (4×6, 3×4, 2×3)</span>
                            <span class="text-[10px] text-emerald-600 font-bold">Hemat</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Studio Body: Left Icon Rail + Tool Drawer + Center Dark Canvas Stage --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 min-h-[620px]">
            {{-- Left Sidebar: Tool Rail + Drawer --}}
            <div class="lg:col-span-5 xl:col-span-4 flex flex-col sm:flex-row border-b lg:border-b-0 lg:border-r border-gray-200/80 bg-white">
                {{-- Icon Rail (Canva-style) --}}
                <div class="flex sm:flex-col items-center justify-around sm:justify-start gap-1.5 p-2 sm:py-3 sm:w-[74px] bg-gray-50/80 border-b sm:border-b-0 sm:border-r border-gray-200/80 flex-shrink-0">
                    <button type="button" id="railBtn-photo" onclick="switchStudioTab('photo')"
                        class="rail-btn active flex flex-col items-center justify-center gap-1 w-16 sm:w-14 py-2.5 rounded-xl cursor-pointer">
                        <i data-lucide="image-plus" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold">Foto</span>
                    </button>
                    <button type="button" id="railBtn-bg" onclick="switchStudioTab('bg')"
                        class="rail-btn flex flex-col items-center justify-center gap-1 w-16 sm:w-14 py-2.5 rounded-xl cursor-pointer">
                        <i data-lucide="palette" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold">Latar</span>
                    </button>
                    <button type="button" id="railBtn-size" onclick="switchStudioTab('size')"
                        class="rail-btn flex flex-col items-center justify-center gap-1 w-16 sm:w-14 py-2.5 rounded-xl cursor-pointer">
                        <i data-lucide="crop" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold">Ukuran</span>
                    </button>
                    <button type="button" id="railBtn-quality" onclick="switchStudioTab('quality')"
                        class="rail-btn flex flex-col items-center justify-center gap-1 w-16 sm:w-14 py-2.5 rounded-xl cursor-pointer">
                        <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
                        <span class="text-[10px] font-bold">Kualitas</span>
                    </button>
                </div>

                {{-- Active Tool Drawer --}}
                <div class="flex-1 p-4 sm:p-5 space-y-4 overflow-y-auto max-h-[640px] studio-scroll">
                    {{-- PANEL 1: FOTO --}}
                    <div id="studioTab-photo" class="space-y-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-gray-500">Pilih &amp; Kelola Foto</h2>
                        </div>

                        <label id="psDropzone"
                            class="flex flex-col items-center justify-center gap-2 p-5 border-2 border-dashed border-violet-300 hover:border-violet-500 rounded-2xl bg-violet-50/40 hover:bg-violet-50 transition-all cursor-pointer text-center">
                            <div class="w-10 h-10 rounded-xl bg-white border border-violet-200 text-violet-600 flex items-center justify-center shadow-2xs">
                                <i data-lucide="image-plus" class="w-5 h-5"></i>
                            </div>
                            <span id="psFileName" class="text-xs font-bold text-gray-800 truncate max-w-full">Klik atau seret foto ke sini</span>
                            <span class="text-[11px] text-gray-500">PNG, JPG, WEBP • Diproses lokal di browser</span>
                            <input type="file" accept="image/png,image/jpeg,image/webp" class="hidden" onchange="handleMainPhotoUpload(this.files[0])">
                        </label>

                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200/80 space-y-2.5">
                            <p class="text-[11px] text-gray-600 leading-relaxed">
                                Setelah memilih foto, buka tab <strong>Latar</strong> untuk menghapus background dengan AI dan mengganti warna pas foto.
                            </p>
                            <button type="button" id="psNextToBgBtn" onclick="switchStudioTab('bg')" disabled
                                class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-white hover:bg-gray-100 disabled:opacity-40 border border-gray-200 text-gray-700 text-xs font-bold cursor-pointer disabled:cursor-not-allowed transition-colors">
                                <i data-lucide="palette" class="w-3.5 h-3.5 text-[#FF4D00]"></i>
                                <span>Atur Latar &amp; Hapus Background</span>
                            </button>
                        </div>
                    </div>

                    {{-- PANEL 2: LATAR BELAKANG & AI --}}
                    <div id="studioTab-bg" class="hidden space-y-4">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-gray-500">Latar Belakang &amp; Hapus BG</h2>

                        {{-- AI Progress --}}
                        <div id="psAiProgressBox" class="hidden p-3.5 rounded-xl bg-violet-50 border border-violet-200 space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span id="psAiStatusText" class="font-bold text-violet-900 flex items-center gap-2">
                                    <span class="w-3.5 h-3.5 border-2 border-violet-600 border-t-transparent rounded-full animate-spin inline-block"></span>
                                    <span>Memproses AI...</span>
                                </span>
                                <span id="psAiPctText" class="font-mono font-bold text-violet-700">0%</span>
                            </div>
                            <div class="w-full h-1.5 bg-violet-200/70 rounded-full overflow-hidden">
                                <div id="psAiBar" class="h-full bg-gradient-to-r from-violet-600 to-indigo-600 transition-all duration-200" style="width: 0%"></div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <button type="button" id="psRemoveBgBtn" onclick="runAiBackgroundRemoval()" disabled
                                class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-700 hover:to-indigo-700 disabled:opacity-40 text-white text-xs font-bold shadow-xs cursor-pointer disabled:cursor-not-allowed transition-all">
                                <i data-lucide="wand-2" class="w-4 h-4"></i>
                                <span>Hapus Background (AI)</span>
                            </button>
                            <button type="button" id="psToggleOrigBtn" onclick="toggleOriginalSubject()" disabled
                                class="hidden px-3.5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold cursor-pointer transition-colors">
                                Pakai Asli
                            </button>
                        </div>

                        {{-- Edge Smooth for Cutout --}}
                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200/80 space-y-2">
                            <div class="flex justify-between text-[11px] font-bold text-gray-700">
                                <span>Haluskan Tepi Potongan</span>
                                <span id="psEdgeSmoothLbl" class="font-mono text-[#FF4D00]">0 px</span>
                            </div>
                            <input type="range" id="psEdgeSmooth" min="0" max="4" step="1" value="0"
                                oninput="document.getElementById('psEdgeSmoothLbl').textContent = this.value + ' px'; renderPhotoCanvas();"
                                class="w-full accent-[#FF4D00]">
                            <p class="text-[10px] text-gray-500">Melembutkan pinggiran rambut/bahu setelah hapus background.</p>
                        </div>

                        <div class="border-t border-gray-200/80 pt-3">
                            <p class="text-[11px] font-bold text-gray-600">Pilih Jenis Latar:</p>
                        </div>

                        <div class="grid grid-cols-4 p-1 rounded-xl bg-gray-100/90 border border-gray-200/80 gap-1">
                            <button type="button" id="bgModeBtn-transparent" onclick="setBgMode('transparent')" class="mac-tab-active py-1.5 rounded-lg text-[11px] cursor-pointer transition-all">Transparan</button>
                            <button type="button" id="bgModeBtn-color" onclick="setBgMode('color')" class="mac-tab-inactive py-1.5 rounded-lg text-[11px] cursor-pointer transition-all">Warna</button>
                            <button type="button" id="bgModeBtn-gradient" onclick="setBgMode('gradient')" class="mac-tab-inactive py-1.5 rounded-lg text-[11px] cursor-pointer transition-all">Gradien</button>
                            <button type="button" id="bgModeBtn-image" onclick="setBgMode('image')" class="mac-tab-inactive py-1.5 rounded-lg text-[11px] cursor-pointer transition-all">Gambar</button>
                        </div>

                        <div id="bgPanel-transparent" class="p-3.5 rounded-xl bg-gray-50 border border-gray-200/80 text-xs text-gray-600">
                            Latar belakang transparan. Gunakan format <strong>PNG</strong> untuk menyimpan transparansi.
                        </div>

                        <div id="bgPanel-color" class="hidden space-y-3">
                            <p class="text-[11px] font-semibold text-gray-500">Warna Standar Pas Foto &amp; Studio:</p>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <button type="button" onclick="selectSolidColor('#DC2626', this)" class="swatch-btn active w-8 h-8 rounded-full bg-[#DC2626] border border-black/10 cursor-pointer" title="Merah Pas Foto"></button>
                                <button type="button" onclick="selectSolidColor('#1D4ED8', this)" class="swatch-btn w-8 h-8 rounded-full bg-[#1D4ED8] border border-black/10 cursor-pointer" title="Biru Pas Foto"></button>
                                <button type="button" onclick="selectSolidColor('#FFFFFF', this)" class="swatch-btn w-8 h-8 rounded-full bg-white border border-gray-300 cursor-pointer" title="Putih"></button>
                                <button type="button" onclick="selectSolidColor('#E2E8F0', this)" class="swatch-btn w-8 h-8 rounded-full bg-[#E2E8F0] border border-gray-300 cursor-pointer" title="Abu-abu Studio"></button>
                                <button type="button" onclick="selectSolidColor('#0F172A', this)" class="swatch-btn w-8 h-8 rounded-full bg-[#0F172A] border border-black/10 cursor-pointer" title="Gelap"></button>
                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-gray-50 border border-gray-200 text-xs font-semibold text-gray-700 cursor-pointer ml-auto">
                                    <span>Custom</span>
                                    <input type="color" id="psBgColorPicker" value="#DC2626" oninput="selectSolidColor(this.value)" class="w-5 h-5 rounded cursor-pointer border-0 bg-transparent p-0">
                                </label>
                            </div>
                        </div>

                        <div id="bgPanel-gradient" class="hidden grid grid-cols-2 gap-2.5">
                            <button type="button" onclick="selectGradient('#1E3A8A', '#3B82F6', this)" class="grad-btn p-2 rounded-xl border border-gray-200 hover:border-blue-400 flex items-center gap-2 text-xs font-semibold text-gray-700 cursor-pointer">
                                <span class="w-6 h-6 rounded-lg bg-gradient-to-br from-[#1E3A8A] to-[#3B82F6]"></span> Biru Studio
                            </button>
                            <button type="button" onclick="selectGradient('#991B1B', '#EF4444', this)" class="grad-btn p-2 rounded-xl border border-gray-200 hover:border-red-400 flex items-center gap-2 text-xs font-semibold text-gray-700 cursor-pointer">
                                <span class="w-6 h-6 rounded-lg bg-gradient-to-br from-[#991B1B] to-[#EF4444]"></span> Merah Studio
                            </button>
                            <button type="button" onclick="selectGradient('#F8FAFC', '#CBD5E1', this)" class="grad-btn p-2 rounded-xl border border-gray-200 hover:border-gray-400 flex items-center gap-2 text-xs font-semibold text-gray-700 cursor-pointer">
                                <span class="w-6 h-6 rounded-lg bg-gradient-to-br from-[#F8FAFC] to-[#CBD5E1] border border-gray-200"></span> Abu Soft
                            </button>
                            <button type="button" onclick="selectGradient('#0F172A', '#334155', this)" class="grad-btn p-2 rounded-xl border border-gray-200 hover:border-slate-500 flex items-center gap-2 text-xs font-semibold text-gray-700 cursor-pointer">
                                <span class="w-6 h-6 rounded-lg bg-gradient-to-br from-[#0F172A] to-[#334155]"></span> Gelap Elegan
                            </button>
                        </div>

                        <div id="bgPanel-image" class="hidden space-y-3">
                            <label class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 border border-gray-200 cursor-pointer text-xs font-semibold text-gray-700">
                                <span id="psBgImgLabel" class="truncate">Pilih gambar background...</span>
                                <i data-lucide="image" class="w-4 h-4 text-gray-500 flex-shrink-0"></i>
                                <input type="file" accept="image/png,image/jpeg,image/webp" class="hidden" onchange="handleBgImageUpload(this.files[0])">
                            </label>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-600 mb-1">Mode Gambar</label>
                                    <select id="psBgFit" onchange="renderPhotoCanvas()" class="w-full px-2.5 py-1.5 text-xs bg-gray-50 border border-gray-200 rounded-xl font-semibold">
                                        <option value="cover">Penuh (Cover)</option>
                                        <option value="contain">Pas (Contain)</option>
                                    </select>
                                </div>
                                <div>
                                    <div class="flex justify-between text-[11px] font-bold text-gray-600 mb-1">
                                        <span>Blur Latar</span>
                                        <span id="psBgBlurLbl" class="font-mono text-[#FF4D00]">0px</span>
                                    </div>
                                    <input type="range" id="psBgBlur" min="0" max="20" value="0" oninput="document.getElementById('psBgBlurLbl').textContent = this.value + 'px'; renderPhotoCanvas();" class="w-full accent-[#FF4D00]">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PANEL 3: UKURAN & POSISI --}}
                    <div id="studioTab-size" class="hidden space-y-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-gray-500">Ukuran &amp; Posisi</h2>
                            <button type="button" onclick="resetTransform()" class="text-[11px] font-bold text-[#FF4D00] hover:underline cursor-pointer">Reset Posisi</button>
                        </div>

                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" onclick="setSizePreset('original', this)" class="size-pill active px-2.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-700 cursor-pointer transition-all">Asli</button>
                            <button type="button" onclick="setSizePreset('2x3', this)" class="size-pill px-2.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-700 cursor-pointer transition-all">2&times;3 cm</button>
                            <button type="button" onclick="setSizePreset('3x4', this)" class="size-pill px-2.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-700 cursor-pointer transition-all">3&times;4 cm</button>
                            <button type="button" onclick="setSizePreset('4x6', this)" class="size-pill px-2.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-700 cursor-pointer transition-all">4&times;6 cm</button>
                            <button type="button" onclick="setSizePreset('square', this)" class="size-pill px-2.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-700 cursor-pointer transition-all">1:1 Kotak</button>
                            <button type="button" onclick="setSizePreset('custom', this)" class="size-pill px-2.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-700 cursor-pointer transition-all">Custom</button>
                        </div>

                        <div id="psCustomSizeBox" class="hidden grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-gray-600 mb-1">Lebar (px)</label>
                                <input type="number" id="psCustomW" value="600" min="64" max="4000" oninput="renderPhotoCanvas()" class="w-full px-3 py-1.5 text-xs font-mono bg-gray-50 border border-gray-200 rounded-xl">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-gray-600 mb-1">Tinggi (px)</label>
                                <input type="number" id="psCustomH" value="800" min="64" max="4000" oninput="renderPhotoCanvas()" class="w-full px-3 py-1.5 text-xs font-mono bg-gray-50 border border-gray-200 rounded-xl">
                            </div>
                        </div>

                        {{-- Fit vs Cover + Rotate + Flip --}}
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" id="psFitContainBtn" onclick="setSubjectFit('contain')"
                                class="px-3 py-2 rounded-xl border border-gray-200 bg-gray-50 hover:bg-gray-100 text-[11px] font-bold text-gray-700 cursor-pointer transition-all">
                                Pas Bingkai (Fit)
                            </button>
                            <button type="button" id="psFitCoverBtn" onclick="setSubjectFit('cover')"
                                class="px-3 py-2 rounded-xl border border-[#FF4D00] bg-[#FFF7ED] text-[11px] font-bold text-[#C2410C] cursor-pointer transition-all">
                                Penuh (Cover)
                            </button>
                        </div>

                        <div class="space-y-2.5 pt-1">
                            <div>
                                <div class="flex justify-between text-[11px] font-bold text-gray-600 mb-1">
                                    <span>Zoom Subjek (15% – 300%)</span>
                                    <span id="psZoomLbl" class="font-mono text-[#FF4D00]">100%</span>
                                </div>
                                <input type="range" id="psZoom" min="15" max="300" value="100" oninput="document.getElementById('psZoomLbl').textContent = this.value + '%'; renderPhotoCanvas();" class="w-full accent-[#FF4D00]">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <div class="flex justify-between text-[11px] font-bold text-gray-600 mb-1">
                                        <span>Geser X</span>
                                        <span id="psOffsetXLbl" class="font-mono">0</span>
                                    </div>
                                    <input type="range" id="psOffsetX" min="-500" max="500" value="0" oninput="document.getElementById('psOffsetXLbl').textContent = this.value; renderPhotoCanvas();" class="w-full accent-gray-800">
                                </div>
                                <div>
                                    <div class="flex justify-between text-[11px] font-bold text-gray-600 mb-1">
                                        <span>Geser Y</span>
                                        <span id="psOffsetYLbl" class="font-mono">0</span>
                                    </div>
                                    <input type="range" id="psOffsetY" min="-500" max="500" value="0" oninput="document.getElementById('psOffsetYLbl').textContent = this.value; renderPhotoCanvas();" class="w-full accent-gray-800">
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-[11px] font-bold text-gray-600 mb-1">
                                    <span>Luruskan Kemiringan</span>
                                    <span id="psTiltLbl" class="font-mono">0°</span>
                                </div>
                                <input type="range" id="psTilt" min="-15" max="15" value="0" oninput="document.getElementById('psTiltLbl').textContent = this.value + '°'; renderPhotoCanvas();" class="w-full accent-gray-800">
                            </div>
                        </div>
                    </div>

                    {{-- PANEL 4: KUALITAS & ENHANCEMENT --}}
                    <div id="studioTab-quality" class="hidden space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-gray-500">Kualitas &amp; HD</h2>
                            <div class="flex items-center gap-2">
                                <button type="button" id="psAutoHdBtn" onclick="applyAutoHdEnhance()"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 text-[11px] font-bold cursor-pointer transition-colors">
                                    <i data-lucide="sparkles" class="w-3 h-3"></i>
                                    <span>Auto HD</span>
                                </button>
                                <button type="button" onclick="resetQualitySettings()" class="text-[11px] font-bold text-[#FF4D00] hover:underline cursor-pointer">Reset</button>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[11px] font-bold text-gray-600">Resolusi Output</span>
                                <span class="text-[10px] text-gray-400">Naikkan piksel untuk cetak</span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <button type="button" onclick="setQualityScale(1, this)" class="qscale-pill size-pill active px-2 py-2 rounded-xl border border-gray-200 text-xs text-gray-700 cursor-pointer transition-all">1&times; Standar</button>
                                <button type="button" onclick="setQualityScale(2, this)" class="qscale-pill size-pill px-2 py-2 rounded-xl border border-gray-200 text-xs text-gray-700 cursor-pointer transition-all">2&times; HD</button>
                                <button type="button" onclick="setQualityScale(3, this)" class="qscale-pill size-pill px-2 py-2 rounded-xl border border-gray-200 text-xs text-gray-700 cursor-pointer transition-all">3&times; Ultra</button>
                            </div>
                        </div>

                        <div class="space-y-3 pt-1">
                            <div>
                                <div class="flex justify-between text-[11px] font-bold text-gray-600 mb-1">
                                    <span>Ketajaman (Sharpen)</span>
                                    <span id="psSharpenLbl" class="font-mono text-[#FF4D00]">0%</span>
                                </div>
                                <input type="range" id="psSharpen" min="0" max="100" value="0" oninput="document.getElementById('psSharpenLbl').textContent = this.value + '%'; renderPhotoCanvas();" class="w-full accent-[#FF4D00]">
                            </div>
                            <div>
                                <div class="flex justify-between text-[11px] font-bold text-gray-600 mb-1">
                                    <span>Kecerahan</span>
                                    <span id="psBrightLbl" class="font-mono">100%</span>
                                </div>
                                <input type="range" id="psBright" min="75" max="135" value="100" oninput="document.getElementById('psBrightLbl').textContent = this.value + '%'; renderPhotoCanvas();" class="w-full accent-gray-800">
                            </div>
                            <div>
                                <div class="flex justify-between text-[11px] font-bold text-gray-600 mb-1">
                                    <span>Kontras</span>
                                    <span id="psContrastLbl" class="font-mono">100%</span>
                                </div>
                                <input type="range" id="psContrast" min="75" max="145" value="100" oninput="document.getElementById('psContrastLbl').textContent = this.value + '%'; renderPhotoCanvas();" class="w-full accent-gray-800">
                            </div>
                            <div>
                                <div class="flex justify-between text-[11px] font-bold text-gray-600 mb-1">
                                    <span>Saturasi Warna</span>
                                    <span id="psSaturateLbl" class="font-mono">100%</span>
                                </div>
                                <input type="range" id="psSaturate" min="60" max="150" value="100" oninput="document.getElementById('psSaturateLbl').textContent = this.value + '%'; renderPhotoCanvas();" class="w-full accent-gray-800">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Center / Right: Dark Studio Artboard Stage (Canva / Photoshop Feel) --}}
            <div class="lg:col-span-7 xl:col-span-8 studio-stage relative flex flex-col justify-between p-4 sm:p-6 min-h-[540px]">
                {{-- Stage Top Bar --}}
                <div class="flex flex-wrap items-center justify-between gap-2 z-10">
                    <span id="psOutDimBadge" class="px-3 py-1.5 rounded-full bg-slate-800/90 border border-slate-700 text-slate-200 text-[11px] font-mono font-semibold backdrop-blur-md">
                        Belum ada foto
                    </span>

                    <div class="flex items-center gap-2">
                        <button type="button" id="psGuideBtn" onclick="togglePasFotoGuide()" disabled
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-800/90 hover:bg-slate-700 disabled:opacity-40 disabled:cursor-not-allowed border border-slate-700 text-slate-200 text-[11px] font-semibold backdrop-blur-md cursor-pointer transition-colors"
                            title="Tampilkan garis bantu oval wajah untuk pas foto">
                            <i data-lucide="scan-face" class="w-3.5 h-3.5 text-amber-400"></i>
                            <span>Garis Bantu</span>
                        </button>
                        <button type="button" id="psCompareBtn"
                            onpointerdown="setCompareOriginal(true)" onpointerup="setCompareOriginal(false)" onpointerleave="setCompareOriginal(false)"
                            disabled
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-800/90 hover:bg-slate-700 disabled:opacity-40 border border-slate-700 text-slate-200 text-[11px] font-semibold backdrop-blur-md cursor-pointer transition-colors select-none">
                            <i data-lucide="eye" class="w-3.5 h-3.5 text-emerald-400"></i>
                            <span>Tahan: Asli</span>
                        </button>
                    </div>
                </div>

                {{-- Canvas Artboard --}}
                <div id="psStageContainer" class="flex-1 flex items-center justify-center my-4 relative">
                    <div id="psEmptyHint" class="text-center space-y-3 py-14 px-6 rounded-2xl border border-dashed border-slate-700 bg-slate-900/60 max-w-sm">
                        <div class="w-12 h-12 rounded-2xl bg-slate-800 border border-slate-700 text-slate-400 flex items-center justify-center mx-auto">
                            <i data-lucide="image" class="w-6 h-6"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-200">Kanvas Studio Siap</p>
                        <p class="text-xs text-slate-400">Pilih foto dari panel kiri untuk mulai mengedit, geser langsung di kanvas, atau scroll untuk zoom.</p>
                    </div>

                    <div id="psCanvasWrapper" class="hidden relative items-center justify-center checkerboard-bg rounded-xl shadow-2xl ring-1 ring-white/15 overflow-hidden">
                        <canvas id="psCanvas" class="max-w-full max-h-[460px] block cursor-grab active:cursor-grabbing"></canvas>
                        {{-- Pas Foto Face Guide SVG Overlay (Never Exported) --}}
                        <svg id="psGuideOverlay" viewBox="0 0 300 400" preserveAspectRatio="none"
                            class="hidden pointer-events-none absolute inset-0 w-full h-full opacity-80">
                            <ellipse cx="150" cy="145" rx="68" ry="88" fill="none" stroke="#FBBF24" stroke-width="2" stroke-dasharray="6 4" />
                            <path d="M 45 395 Q 65 280 150 275 Q 235 280 255 395" fill="none" stroke="#38BDF8" stroke-width="2" stroke-dasharray="6 4" />
                            <line x1="150" y1="0" x2="150" y2="400" stroke="rgba(255,255,255,0.28)" stroke-width="1" />
                        </svg>
                    </div>
                </div>

                {{-- Bottom Floating Glassmorphism Quick Toolbar --}}
                <div id="psBottomToolbar" class="flex justify-center z-10 opacity-40 pointer-events-none transition-opacity">
                    <div class="inline-flex flex-wrap items-center justify-center gap-1 sm:gap-1.5 px-3 py-2 rounded-2xl bg-white/95 backdrop-blur-md shadow-2xl border border-white/40 text-gray-700">
                        <button type="button" onclick="nudgeZoom(-15)" class="p-1.5 rounded-xl hover:bg-gray-100 text-xs font-bold cursor-pointer" title="Perkecil">
                            <i data-lucide="zoom-out" class="w-4 h-4"></i>
                        </button>
                        <span id="psQuickZoomLbl" class="px-1.5 text-[11px] font-mono font-bold text-gray-900 min-w-[44px] text-center">100%</span>
                        <button type="button" onclick="nudgeZoom(15)" class="p-1.5 rounded-xl hover:bg-gray-100 text-xs font-bold cursor-pointer" title="Perbesar">
                            <i data-lucide="zoom-in" class="w-4 h-4"></i>
                        </button>
                        <span class="w-px h-4 bg-gray-200 mx-1"></span>
                        <button type="button" onclick="setSubjectFit('contain')" class="px-2.5 py-1 rounded-xl hover:bg-gray-100 text-[11px] font-bold cursor-pointer" title="Pas di bingkai (perkecil penuh)">Fit</button>
                        <button type="button" onclick="setSubjectFit('cover')" class="px-2.5 py-1 rounded-xl hover:bg-gray-100 text-[11px] font-bold cursor-pointer" title="Penuhi bingkai">Fill</button>
                        <button type="button" onclick="resetTransform()" class="px-2.5 py-1 rounded-xl hover:bg-gray-100 text-[11px] font-bold cursor-pointer" title="Tengahkan ulang">Center</button>
                        <span class="w-px h-4 bg-gray-200 mx-1"></span>
                        <button type="button" onclick="rotateSubject90()" class="p-1.5 rounded-xl hover:bg-gray-100 cursor-pointer" title="Putar 90°">
                            <i data-lucide="rotate-cw" class="w-4 h-4"></i>
                        </button>
                        <button type="button" onclick="toggleFlipH()" class="p-1.5 rounded-xl hover:bg-gray-100 cursor-pointer" title="Balik Horizontal (Flip)">
                            <i data-lucide="flip-horizontal-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
    const SIZE_PRESETS = {
        '2x3': { w: 236, h: 354, cmW: 20, cmH: 30, label: '2×3 cm' },
        '3x4': { w: 354, h: 472, cmW: 30, cmH: 40, label: '3×4 cm' },
        '4x6': { w: 472, h: 709, cmW: 40, cmH: 60, label: '4×6 cm' },
        'square': { w: 1080, h: 1080, cmW: 50, cmH: 50, label: '1:1' },
    };

    let originalImg = null;
    let cutoutImg = null;
    let useCutout = false;
    let bgImg = null;

    let bgMode = 'transparent';
    let bgColor = '#DC2626';
    let bgGrad = ['#1E3A8A', '#3B82F6'];
    let sizePreset = 'original';
    let qualityScale = 1;
    let subjectFit = 'cover';
    let rotationDeg = 0;
    let flipH = false;
    let showGuide = false;
    let compareOrig = false;
    let baseFileName = 'foto-studio';

    function showPsToast(msg) {
        const el = document.getElementById('psToast');
        document.getElementById('psToastText').textContent = msg;
        el.classList.remove('hidden');
        clearTimeout(el._t);
        el._t = setTimeout(() => el.classList.add('hidden'), 3000);
    }

    function switchStudioTab(tab) {
        ['photo', 'bg', 'size', 'quality'].forEach(t => {
            document.getElementById(`studioTab-${t}`).classList.toggle('hidden', t !== tab);
            document.getElementById(`railBtn-${t}`).classList.toggle('active', t === tab);
        });
    }

    function toggleA4Menu(force) {
        const menu = document.getElementById('psA4Menu');
        if (typeof force === 'boolean') {
            menu.classList.toggle('hidden', !force);
        } else {
            menu.classList.toggle('hidden');
        }
    }

    function loadImageFromBlobOrUrl(src) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.onload = () => resolve(img);
            img.onerror = reject;
            img.src = src;
        });
    }

    async function handleMainPhotoUpload(file) {
        if (!file) return;
        baseFileName = file.name.replace(/\.[^.]+$/, '') || 'foto-studio';
        document.getElementById('psFileName').textContent = file.name;

        const url = URL.createObjectURL(file);
        try {
            originalImg = await loadImageFromBlobOrUrl(url);
            cutoutImg = null;
            useCutout = false;
            document.getElementById('psOrigDimBadge').textContent = `${originalImg.width} × ${originalImg.height} px`;
            document.getElementById('psOrigDimBadge').classList.remove('hidden');
            document.getElementById('psRemoveBgBtn').disabled = false;
            document.getElementById('psNextToBgBtn').disabled = false;
            document.getElementById('psGuideBtn').disabled = false;
            document.getElementById('psCompareBtn').disabled = false;
            document.getElementById('psToggleOrigBtn').classList.add('hidden');
            document.getElementById('psToggleOrigBtn').disabled = true;
            document.getElementById('psDlPngBtn').disabled = false;
            document.getElementById('psDlJpgBtn').disabled = false;
            document.getElementById('psDlPdfBtn').disabled = false;
            document.getElementById('psEmptyHint').classList.add('hidden');
            const canvasWrapper = document.getElementById('psCanvasWrapper');
            canvasWrapper.classList.remove('hidden');
            canvasWrapper.classList.add('inline-flex');
            document.getElementById('psBottomToolbar').classList.remove('opacity-40', 'pointer-events-none');

            resetTransform(false);
            renderPhotoCanvas();
        } catch (err) {
            showPsToast('Gagal membaca file gambar.');
        }
    }

    async function runAiBackgroundRemoval() {
        if (!originalImg) return;
        const btn = document.getElementById('psRemoveBgBtn');
        const box = document.getElementById('psAiProgressBox');
        const statusEl = document.getElementById('psAiStatusText').querySelector('span:last-child');
        const pctEl = document.getElementById('psAiPctText');
        const barEl = document.getElementById('psAiBar');

        btn.disabled = true;
        box.classList.remove('hidden');
        statusEl.textContent = 'Memuat model AI...';
        pctEl.textContent = '5%';
        barEl.style.width = '5%';

        try {
            const tmpCanvas = document.createElement('canvas');
            tmpCanvas.width = originalImg.width;
            tmpCanvas.height = originalImg.height;
            tmpCanvas.getContext('2d').drawImage(originalImg, 0, 0);
            const srcBlob = await new Promise(res => tmpCanvas.toBlob(res, 'image/png'));

            const mod = await import('https://esm.sh/@imgly/background-removal@1.4.5');
            const removeBackground = mod.default || mod.removeBackground;

            const resultBlob = await removeBackground(srcBlob, {
                progress: (key, current, total) => {
                    if (total > 0) {
                        const pct = Math.min(99, Math.max(5, Math.round((current / total) * 100)));
                        statusEl.textContent = key.includes('fetch') ? 'Mengunduh model AI...' : 'Menghapus background...';
                        pctEl.textContent = `${pct}%`;
                        barEl.style.width = `${pct}%`;
                    }
                }
            });

            const outUrl = URL.createObjectURL(resultBlob);
            cutoutImg = await loadImageFromBlobOrUrl(outUrl);
            useCutout = true;

            const toggleBtn = document.getElementById('psToggleOrigBtn');
            toggleBtn.classList.remove('hidden');
            toggleBtn.disabled = false;
            toggleBtn.textContent = 'Pakai Asli';

            if (bgMode === 'transparent') {
                setBgMode('color');
            } else {
                renderPhotoCanvas();
            }
            showPsToast('Background berhasil dihapus!');
            window.logToolActivity?.('photo_studio', 'ai_remove_bg', { size_preset: sizePreset });
        } catch (err) {
            console.error(err);
            showPsToast('Gagal menghapus background. Periksa koneksi internet.');
        } finally {
            btn.disabled = false;
            box.classList.add('hidden');
        }
    }

    function toggleOriginalSubject() {
        if (!cutoutImg) return;
        useCutout = !useCutout;
        document.getElementById('psToggleOrigBtn').textContent = useCutout ? 'Pakai Asli' : 'Pakai Hapus BG';
        renderPhotoCanvas();
    }

    function setCompareOriginal(active) {
        if (!originalImg) return;
        compareOrig = active;
        renderPhotoCanvas();
    }

    function togglePasFotoGuide() {
        showGuide = !showGuide;
        document.getElementById('psGuideOverlay').classList.toggle('hidden', !showGuide);
        const btn = document.getElementById('psGuideBtn');
        btn.classList.toggle('ring-2', showGuide);
        btn.classList.toggle('ring-amber-400', showGuide);
    }

    function setBgMode(mode) {
        bgMode = mode;
        ['transparent', 'color', 'gradient', 'image'].forEach(m => {
            const btn = document.getElementById(`bgModeBtn-${m}`);
            const pnl = document.getElementById(`bgPanel-${m}`);
            const act = m === mode;
            btn.className = act ? 'mac-tab-active py-1.5 rounded-lg text-[11px] cursor-pointer transition-all' : 'mac-tab-inactive py-1.5 rounded-lg text-[11px] cursor-pointer transition-all';
            if (pnl) pnl.classList.toggle('hidden', !act);
        });
        renderPhotoCanvas();
    }

    function selectSolidColor(hex, btnEl) {
        bgColor = hex;
        document.getElementById('psBgColorPicker').value = hex;
        document.querySelectorAll('.swatch-btn').forEach(b => b.classList.remove('active'));
        if (btnEl) btnEl.classList.add('active');
        renderPhotoCanvas();
    }

    function selectGradient(c1, c2, btnEl) {
        bgGrad = [c1, c2];
        document.querySelectorAll('.grad-btn').forEach(b => b.classList.remove('border-[#FF4D00]', 'bg-orange-50/40'));
        if (btnEl) btnEl.classList.add('border-[#FF4D00]', 'bg-orange-50/40');
        renderPhotoCanvas();
    }

    async function handleBgImageUpload(file) {
        if (!file) return;
        document.getElementById('psBgImgLabel').textContent = file.name;
        const url = URL.createObjectURL(file);
        try {
            bgImg = await loadImageFromBlobOrUrl(url);
            renderPhotoCanvas();
        } catch (err) {
            showPsToast('Gagal memuat gambar background.');
        }
    }

    function setSizePreset(preset, btnEl) {
        sizePreset = preset;
        document.querySelectorAll('.size-pill:not(.qscale-pill)').forEach(b => b.classList.remove('active'));
        if (btnEl) btnEl.classList.add('active');
        document.getElementById('psCustomSizeBox').classList.toggle('hidden', preset !== 'custom');

        // Auto-enable guide overlay for pas foto presets if user hasn't toggled it manually
        if (['2x3', '3x4', '4x6'].includes(preset) && !showGuide) {
            togglePasFotoGuide();
        }
        renderPhotoCanvas();
    }

    function setSubjectFit(mode) {
        subjectFit = mode;
        const containBtn = document.getElementById('psFitContainBtn');
        const coverBtn = document.getElementById('psFitCoverBtn');
        if (mode === 'contain') {
            containBtn.className = 'px-3 py-2 rounded-xl border border-[#FF4D00] bg-[#FFF7ED] text-[11px] font-bold text-[#C2410C] cursor-pointer transition-all';
            coverBtn.className = 'px-3 py-2 rounded-xl border border-gray-200 bg-gray-50 hover:bg-gray-100 text-[11px] font-bold text-gray-700 cursor-pointer transition-all';
        } else {
            coverBtn.className = 'px-3 py-2 rounded-xl border border-[#FF4D00] bg-[#FFF7ED] text-[11px] font-bold text-[#C2410C] cursor-pointer transition-all';
            containBtn.className = 'px-3 py-2 rounded-xl border border-gray-200 bg-gray-50 hover:bg-gray-100 text-[11px] font-bold text-gray-700 cursor-pointer transition-all';
        }
        renderPhotoCanvas();
    }

    function nudgeZoom(delta) {
        const el = document.getElementById('psZoom');
        const next = Math.min(300, Math.max(15, parseInt(el.value || '100', 10) + delta));
        el.value = next;
        document.getElementById('psZoomLbl').textContent = next + '%';
        document.getElementById('psQuickZoomLbl').textContent = next + '%';
        renderPhotoCanvas();
    }

    function rotateSubject90() {
        rotationDeg = (rotationDeg + 90) % 360;
        renderPhotoCanvas();
    }

    function toggleFlipH() {
        flipH = !flipH;
        renderPhotoCanvas();
    }

    function setQualityScale(scale, btnEl) {
        qualityScale = scale;
        document.querySelectorAll('.qscale-pill').forEach(b => b.classList.remove('active'));
        if (btnEl) btnEl.classList.add('active');
        renderPhotoCanvas();
    }

    function applyAutoHdEnhance() {
        const hdBtn = document.querySelectorAll('.qscale-pill')[1];
        setQualityScale(2, hdBtn);
        document.getElementById('psSharpen').value = 35;
        document.getElementById('psSharpenLbl').textContent = '35%';
        document.getElementById('psBright').value = 104;
        document.getElementById('psBrightLbl').textContent = '104%';
        document.getElementById('psContrast').value = 108;
        document.getElementById('psContrastLbl').textContent = '108%';
        document.getElementById('psSaturate').value = 106;
        document.getElementById('psSaturateLbl').textContent = '106%';
        renderPhotoCanvas();
        showPsToast('Mode Auto HD aktif (2× Resolusi + Ketajaman & Warna)');
    }

    function resetQualitySettings(redraw = true) {
        const stdBtn = document.querySelectorAll('.qscale-pill')[0];
        qualityScale = 1;
        document.querySelectorAll('.qscale-pill').forEach(b => b.classList.remove('active'));
        if (stdBtn) stdBtn.classList.add('active');
        document.getElementById('psSharpen').value = 0;
        document.getElementById('psSharpenLbl').textContent = '0%';
        document.getElementById('psBright').value = 100;
        document.getElementById('psBrightLbl').textContent = '100%';
        document.getElementById('psContrast').value = 100;
        document.getElementById('psContrastLbl').textContent = '100%';
        document.getElementById('psSaturate').value = 100;
        document.getElementById('psSaturateLbl').textContent = '100%';
        if (redraw) renderPhotoCanvas();
    }

    function resetTransform(redraw = true) {
        rotationDeg = 0;
        flipH = false;
        document.getElementById('psZoom').value = 100;
        document.getElementById('psZoomLbl').textContent = '100%';
        document.getElementById('psQuickZoomLbl').textContent = '100%';
        document.getElementById('psOffsetX').value = 0;
        document.getElementById('psOffsetXLbl').textContent = '0';
        document.getElementById('psOffsetY').value = 0;
        document.getElementById('psOffsetYLbl').textContent = '0';
        document.getElementById('psTilt').value = 0;
        document.getElementById('psTiltLbl').textContent = '0°';
        if (redraw) renderPhotoCanvas();
    }

    function getOutputDimensions() {
        if (!originalImg) return { w: 800, h: 800 };
        let base;
        if (sizePreset === 'original') {
            base = { w: originalImg.width, h: originalImg.height };
        } else if (sizePreset === 'custom') {
            const w = Math.min(4000, Math.max(64, parseInt(document.getElementById('psCustomW').value || '600', 10)));
            const h = Math.min(4000, Math.max(64, parseInt(document.getElementById('psCustomH').value || '800', 10)));
            base = { w, h };
        } else {
            base = SIZE_PRESETS[sizePreset] || { w: originalImg.width, h: originalImg.height };
        }

        let w = Math.round(base.w * qualityScale);
        let h = Math.round(base.h * qualityScale);
        const maxDim = 4096;
        if (w > maxDim || h > maxDim) {
            const cap = maxDim / Math.max(w, h);
            w = Math.round(w * cap);
            h = Math.round(h * cap);
        }
        return { w, h };
    }

    function applyUnsharpMask(ctx, w, h, strength) {
        if (strength <= 0 || w < 3 || h < 3) return;
        const imgData = ctx.getImageData(0, 0, w, h);
        const src = imgData.data;
        const copy = new Uint8ClampedArray(src);
        const amt = strength * 1.15;
        const rowStride = w * 4;

        for (let y = 1; y < h - 1; y++) {
            const row = y * rowStride;
            for (let x = 1; x < w - 1; x++) {
                const i = row + x * 4;
                if (copy[i + 3] === 0) continue;
                for (let c = 0; c < 3; c++) {
                    const idx = i + c;
                    const blur = (
                        copy[idx - rowStride] +
                        copy[idx - 4] +
                        copy[idx] * 4 +
                        copy[idx + 4] +
                        copy[idx + rowStride]
                    ) * 0.125;
                    const val = copy[idx] + (copy[idx] - blur) * amt;
                    src[idx] = val < 0 ? 0 : (val > 255 ? 255 : val);
                }
            }
        }
        ctx.putImageData(imgData, 0, 0);
    }

    function renderPhotoCanvas() {
        if (!originalImg) return;

        const { w, h } = getOutputDimensions();
        const canvas = document.getElementById('psCanvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.clearRect(0, 0, w, h);

        // Compare Original mode
        if (compareOrig) {
            const sc = Math.min(w / originalImg.width, h / originalImg.height);
            const dw = originalImg.width * sc;
            const dh = originalImg.height * sc;
            ctx.drawImage(originalImg, (w - dw) / 2, (h - dh) / 2, dw, dh);
            document.getElementById('psOutDimBadge').textContent = `ASLI • ${originalImg.width} × ${originalImg.height} px`;
            return;
        }

        const subject = useCutout && cutoutImg ? cutoutImg : originalImg;

        // 1. Background
        if (bgMode === 'color') {
            ctx.fillStyle = bgColor;
            ctx.fillRect(0, 0, w, h);
        } else if (bgMode === 'gradient') {
            const g = ctx.createLinearGradient(0, 0, w, h);
            g.addColorStop(0, bgGrad[0]);
            g.addColorStop(1, bgGrad[1]);
            ctx.fillStyle = g;
            ctx.fillRect(0, 0, w, h);
        } else if (bgMode === 'image' && bgImg) {
            const blurPx = parseInt(document.getElementById('psBgBlur').value || '0', 10) * qualityScale;
            const fit = document.getElementById('psBgFit').value;
            const scale = fit === 'cover'
                ? Math.max(w / bgImg.width, h / bgImg.height)
                : Math.min(w / bgImg.width, h / bgImg.height);
            const bw = bgImg.width * scale;
            const bh = bgImg.height * scale;
            ctx.save();
            if (blurPx > 0) ctx.filter = `blur(${blurPx}px)`;
            ctx.drawImage(bgImg, (w - bw) / 2, (h - bh) / 2, bw, bh);
            ctx.restore();
        }

        // 2. Subject
        const zoomVal = parseInt(document.getElementById('psZoom').value || '100', 10);
        document.getElementById('psQuickZoomLbl').textContent = zoomVal + '%';
        const zoom = zoomVal / 100;
        const offsetX = parseInt(document.getElementById('psOffsetX').value || '0', 10) * qualityScale;
        const offsetY = parseInt(document.getElementById('psOffsetY').value || '0', 10) * qualityScale;
        const tiltDeg = parseInt(document.getElementById('psTilt').value || '0', 10);

        const baseScale = subjectFit === 'contain'
            ? Math.min(w / subject.width, h / subject.height)
            : Math.max(w / subject.width, h / subject.height);
        const drawW = subject.width * baseScale * zoom;
        const drawH = subject.height * baseScale * zoom;
        const cx = w / 2 + offsetX;
        const cy = h / 2 + offsetY;

        const sharpen = parseInt(document.getElementById('psSharpen').value || '0', 10);
        const bright = parseInt(document.getElementById('psBright').value || '100', 10);
        const contrast = parseInt(document.getElementById('psContrast').value || '100', 10);
        const saturate = parseInt(document.getElementById('psSaturate').value || '100', 10);
        const edgeSmooth = parseInt(document.getElementById('psEdgeSmooth').value || '0', 10);

        const subjCanvas = document.createElement('canvas');
        subjCanvas.width = w;
        subjCanvas.height = h;
        const sctx = subjCanvas.getContext('2d');
        sctx.imageSmoothingEnabled = true;
        sctx.imageSmoothingQuality = 'high';

        const filters = [];
        if (bright !== 100) filters.push(`brightness(${bright}%)`);
        if (contrast !== 100) filters.push(`contrast(${contrast}%)`);
        if (saturate !== 100) filters.push(`saturate(${saturate}%)`);
        if (useCutout && edgeSmooth > 0) filters.push(`blur(${edgeSmooth * 0.35}px)`);
        if (filters.length) sctx.filter = filters.join(' ');

        sctx.save();
        sctx.translate(cx, cy);
        sctx.rotate(((rotationDeg + tiltDeg) * Math.PI) / 180);
        sctx.scale(flipH ? -1 : 1, 1);
        sctx.drawImage(subject, -drawW / 2, -drawH / 2, drawW, drawH);
        sctx.restore();
        sctx.filter = 'none';

        if (sharpen > 0) {
            applyUnsharpMask(sctx, w, h, sharpen / 100);
        }

        ctx.drawImage(subjCanvas, 0, 0);

        const presetLabel = SIZE_PRESETS[sizePreset]?.label ? ` • ${SIZE_PRESETS[sizePreset].label}` : '';
        const scaleLabel = qualityScale > 1 ? ` • ${qualityScale}× HD` : '';
        document.getElementById('psOutDimBadge').textContent = `${w} × ${h} px${presetLabel}${scaleLabel}`;
    }

    function exportPhoto(format) {
        const canvas = document.getElementById('psCanvas');
        if (!originalImg) return;

        let outCanvas = canvas;
        if (format === 'jpeg' && bgMode === 'transparent') {
            outCanvas = document.createElement('canvas');
            outCanvas.width = canvas.width;
            outCanvas.height = canvas.height;
            const octx = outCanvas.getContext('2d');
            octx.fillStyle = '#FFFFFF';
            octx.fillRect(0, 0, outCanvas.width, outCanvas.height);
            octx.drawImage(canvas, 0, 0);
        }

        const mime = format === 'jpeg' ? 'image/jpeg' : 'image/png';
        const ext = format === 'jpeg' ? 'jpg' : 'png';
        const dataUrl = outCanvas.toDataURL(mime, 0.98);
        const a = document.createElement('a');
        a.href = dataUrl;
        a.download = `${baseFileName}_${sizePreset}.${ext}`;
        a.click();
        window.logToolActivity?.('photo_studio', `export_${ext}`, { size_preset: sizePreset, quality_scale: qualityScale });
    }

    function exportPasFotoA4Pdf(mode = 'single') {
        if (!originalImg) return;
        const { jsPDF } = window.jspdf;
        const canvas = document.getElementById('psCanvas');

        const printCanvas = document.createElement('canvas');
        printCanvas.width = canvas.width;
        printCanvas.height = canvas.height;
        const pctx = printCanvas.getContext('2d');
        pctx.fillStyle = '#FFFFFF';
        pctx.fillRect(0, 0, printCanvas.width, printCanvas.height);
        pctx.drawImage(canvas, 0, 0);
        const imgData = printCanvas.toDataURL('image/jpeg', 0.98);

        const pdf = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
        const marginX = 15;
        let curY = 18;
        const gap = 5;

        if (mode === 'combo') {
            pdf.setFontSize(10);
            pdf.setTextColor(100);
            pdf.text('Paket Cetak Pas Foto (4×6, 3×4, 2×3 cm) — FEB UNJ', marginX, 12);

            const groups = [
                { cmW: 40, cmH: 60, count: 4 },
                { cmW: 30, cmH: 40, count: 5 },
                { cmW: 20, cmH: 30, count: 7 },
            ];
            groups.forEach(g => {
                for (let i = 0; i < g.count; i++) {
                    const x = marginX + i * (g.cmW + gap);
                    if (x + g.cmW > 195) break;
                    pdf.addImage(imgData, 'JPEG', x, curY, g.cmW, g.cmH);
                    pdf.setDrawColor(210);
                    pdf.setLineWidth(0.2);
                    pdf.rect(x, curY, g.cmW, g.cmH);
                }
                curY += g.cmH + 8;
            });
            pdf.save(`${baseFileName}_paket_a4.pdf`);
            window.logToolActivity?.('photo_studio', 'export_pdf_a4', { mode: 'combo', size_preset: sizePreset });
            return;
        }

        const preset = SIZE_PRESETS[sizePreset];
        const cellW = preset ? preset.cmW : 30;
        const cellH = preset ? preset.cmH : Math.round((canvas.height / canvas.width) * 30);
        const cols = Math.max(1, Math.floor((210 - marginX * 2 + gap) / (cellW + gap)));
        const rows = Math.min(3, Math.max(1, Math.floor((297 - curY * 2 + gap) / (cellH + gap))));

        pdf.setFontSize(10);
        pdf.setTextColor(100);
        pdf.text(`Cetak Pas Foto (${cellW}×${cellH} mm) — FEB UNJ`, marginX, 12);

        for (let r = 0; r < rows; r++) {
            for (let c = 0; c < cols; c++) {
                const x = marginX + c * (cellW + gap);
                const y = curY + r * (cellH + gap);
                pdf.addImage(imgData, 'JPEG', x, y, cellW, cellH);
                pdf.setDrawColor(210);
                pdf.setLineWidth(0.2);
                pdf.rect(x, y, cellW, cellH);
            }
        }

        pdf.save(`${baseFileName}_cetak_a4.pdf`);
        window.logToolActivity?.('photo_studio', 'export_pdf_a4', { mode, size_preset: sizePreset });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('psCanvas');
        let dragging = false;
        let startX = 0;
        let startY = 0;
        let origOx = 0;
        let origOy = 0;

        canvas.addEventListener('pointerdown', (e) => {
            if (!originalImg) return;
            dragging = true;
            startX = e.clientX;
            startY = e.clientY;
            origOx = parseInt(document.getElementById('psOffsetX').value || '0', 10);
            origOy = parseInt(document.getElementById('psOffsetY').value || '0', 10);
            canvas.setPointerCapture(e.pointerId);
        });

        canvas.addEventListener('pointermove', (e) => {
            if (!dragging) return;
            const rect = canvas.getBoundingClientRect();
            const scaleX = (canvas.width / Math.max(1, rect.width)) / qualityScale;
            const scaleY = (canvas.height / Math.max(1, rect.height)) / qualityScale;
            const nx = Math.max(-500, Math.min(500, Math.round(origOx + (e.clientX - startX) * scaleX)));
            const ny = Math.max(-500, Math.min(500, Math.round(origOy + (e.clientY - startY) * scaleY)));
            document.getElementById('psOffsetX').value = nx;
            document.getElementById('psOffsetXLbl').textContent = nx;
            document.getElementById('psOffsetY').value = ny;
            document.getElementById('psOffsetYLbl').textContent = ny;
            renderPhotoCanvas();
        });

        canvas.addEventListener('pointerup', () => { dragging = false; });
        canvas.addEventListener('pointercancel', () => { dragging = false; });

        // Scroll-wheel zoom on canvas
        canvas.addEventListener('wheel', (e) => {
            if (!originalImg) return;
            e.preventDefault();
            nudgeZoom(e.deltaY < 0 ? 8 : -8);
        }, { passive: false });

        // Close A4 menu on outside click
        document.addEventListener('click', (e) => {
            const btn = document.getElementById('psDlPdfBtn');
            const menu = document.getElementById('psA4Menu');
            if (!btn.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });

        const dz = document.getElementById('psDropzone');
        dz.addEventListener('dragover', (e) => { e.preventDefault(); dz.classList.add('border-violet-500', 'bg-violet-50'); });
        dz.addEventListener('dragleave', () => { dz.classList.remove('border-violet-500', 'bg-violet-50'); });
        dz.addEventListener('drop', (e) => {
            e.preventDefault();
            dz.classList.remove('border-violet-500', 'bg-violet-50');
            if (e.dataTransfer?.files?.[0]) handleMainPhotoUpload(e.dataTransfer.files[0]);
        });
    });
</script>
@endpush
