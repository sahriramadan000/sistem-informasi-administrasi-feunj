@extends('layouts.app')

@section('title', 'Tools Administrasi')

@push('styles')
<style>
    .mac-card {
        background: #ffffff;
        border-radius: 1.25rem;
        border: 1px solid rgba(226, 232, 240, 0.85);
        box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.03), 0 2px 6px -1px rgba(0, 0, 0, 0.02);
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .mac-card:hover {
        border-color: rgba(254, 215, 170, 0.9);
        box-shadow: 0 12px 28px -6px rgba(255, 77, 0, 0.07), 0 4px 10px -2px rgba(0, 0, 0, 0.03);
        transform: translateY(-2px);
    }
    .mac-tab-active {
        background: #ffffff;
        color: #111827;
        font-weight: 700;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06), 0 1px 2px rgba(0, 0, 0, 0.04);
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
        background: rgba(255, 255, 255, 0.6);
    }
</style>
@endpush

@section('content')
<div class="w-full space-y-6 pb-12">
    {{-- Page Header (Apple macOS Toolbar Style) --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-gray-200/80">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#FF4D00] to-amber-500 flex items-center justify-center text-white shadow-xs flex-shrink-0">
                <i data-lucide="wrench" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Tools Administrasi</h1>
                <p class="text-xs sm:text-sm text-gray-500">Utilitas dokumen PDF, konversi &amp; kompresi file, QR &amp; Barcode, dan helper administrasi.</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <a href="{{ route('tools.pdf-image') }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white hover:bg-gray-50 border border-gray-200/90 text-gray-700 text-xs font-semibold shadow-2xs transition-all">
                <i data-lucide="arrow-left-right" class="w-4 h-4 text-emerald-600"></i>
                <span>Konversi &amp; Kompres</span>
            </a>
            <a href="{{ route('tools.qr-barcode') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] text-white text-xs font-bold shadow-xs transition-all">
                <i data-lucide="qr-code" class="w-4 h-4"></i>
                <span>QR &amp; Barcode Studio</span>
            </a>
        </div>
    </div>

    {{-- Filter & Search Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="inline-flex flex-wrap items-center p-1 rounded-xl bg-gray-100/90 border border-gray-200/80 gap-1 self-start sm:self-auto" id="toolsCategoryTabs">
            <button type="button" data-filter="all" class="tool-cat-btn mac-tab-active px-3.5 py-1.5 rounded-lg text-xs transition-all cursor-pointer">
                Semua (6)
            </button>
            <button type="button" data-filter="pdf" class="tool-cat-btn mac-tab-inactive px-3.5 py-1.5 rounded-lg text-xs transition-all cursor-pointer">
                Dokumen &amp; File
            </button>
            <button type="button" data-filter="qr" class="tool-cat-btn mac-tab-inactive px-3.5 py-1.5 rounded-lg text-xs transition-all cursor-pointer">
                QR &amp; Barcode
            </button>
            <button type="button" data-filter="helper" class="tool-cat-btn mac-tab-inactive px-3.5 py-1.5 rounded-lg text-xs transition-all cursor-pointer">
                Helper
            </button>
        </div>

        <div class="relative w-full sm:w-72">
            <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            <input type="text" id="toolsHubSearch" placeholder="Cari tool (mis. konversi, kompres, qr)..."
                class="w-full pl-10 pr-3.5 py-2 text-xs bg-white border border-gray-200/90 rounded-xl shadow-2xs focus:outline-none focus:border-[#FF4D00] focus:ring-2 focus:ring-orange-500/15 transition-all">
        </div>
    </div>

    {{-- Tools Grid (5 Unified Studios) --}}
    <div id="toolsCardsGrid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-5">
        {{-- 1. Konversi File (PDF <-> Gambar) --}}
        <a href="{{ route('tools.pdf-image', ['tab' => 'pdf-to-img']) }}" data-cat="pdf" data-kw="konversi convert pdf jpg png gambar foto scan a4 f4 zip"
            class="tool-card mac-card group p-5 flex flex-col justify-between gap-4">
            <div class="space-y-3.5">
                <div class="flex items-start justify-between">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-600 text-white flex items-center justify-center shadow-xs group-hover:scale-105 transition-transform duration-200">
                        <i data-lucide="arrow-left-right" class="w-5 h-5"></i>
                    </div>
                    <i data-lucide="arrow-up-right" class="w-4 h-4 text-gray-300 group-hover:text-emerald-600 transition-colors"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900 group-hover:text-emerald-700 transition-colors">Konversi File</h3>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">Ubah halaman PDF ke gambar JPG/PNG atau gabungkan beberapa gambar menjadi satu file PDF.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-1.5 pt-2 border-t border-gray-100">
                <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-semibold">PDF &rarr; Gambar</span>
                <span class="px-2 py-0.5 rounded-md bg-sky-50 text-sky-700 text-[11px] font-semibold">Gambar &rarr; PDF</span>
            </div>
        </a>

        {{-- 2. Kompres File (PDF & Gambar) --}}
        <a href="{{ route('tools.pdf-image', ['tab' => 'compress']) }}" data-cat="pdf" data-kw="kompres compress kecilkan ukuran pdf jpg png webp batch"
            class="tool-card mac-card group p-5 flex flex-col justify-between gap-4">
            <div class="space-y-3.5">
                <div class="flex items-start justify-between">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 text-white flex items-center justify-center shadow-xs group-hover:scale-105 transition-transform duration-200">
                        <i data-lucide="minimize-2" class="w-5 h-5"></i>
                    </div>
                    <i data-lucide="arrow-up-right" class="w-4 h-4 text-gray-300 group-hover:text-amber-600 transition-colors"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900 group-hover:text-amber-700 transition-colors">Kompres File</h3>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">Perkecil ukuran dokumen PDF hasil scan maupun gambar JPG/PNG/WebP secara batch.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-1.5 pt-2 border-t border-gray-100">
                <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 text-[11px] font-semibold">Kompres Gambar</span>
                <span class="px-2 py-0.5 rounded-md bg-orange-50 text-[#FF4D00] text-[11px] font-semibold">Kompres PDF</span>
            </div>
        </a>

        {{-- 3. Kelola & Watermark PDF --}}
        <a href="{{ route('tools.pdf-manager', ['tab' => 'merge']) }}" data-cat="pdf" data-kw="kelola gabung merge pisah split putar rotate hapus watermark cap pdf"
            class="tool-card mac-card group p-5 flex flex-col justify-between gap-4">
            <div class="space-y-3.5">
                <div class="flex items-start justify-between">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-rose-600 to-pink-600 text-white flex items-center justify-center shadow-xs group-hover:scale-105 transition-transform duration-200">
                        <i data-lucide="files" class="w-5 h-5"></i>
                    </div>
                    <i data-lucide="arrow-up-right" class="w-4 h-4 text-gray-300 group-hover:text-rose-600 transition-colors"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900 group-hover:text-rose-700 transition-colors">Kelola &amp; Watermark PDF</h3>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">Gabungkan banyak PDF, putar atau hapus halaman, ekstrak halaman, dan pasang watermark.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-1.5 pt-2 border-t border-gray-100">
                <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 text-[11px] font-semibold">Gabung</span>
                <span class="px-2 py-0.5 rounded-md bg-purple-50 text-purple-700 text-[11px] font-semibold">Pisah &amp; Putar</span>
                <span class="px-2 py-0.5 rounded-md bg-teal-50 text-teal-700 text-[11px] font-semibold">Watermark</span>
            </div>
        </a>

        {{-- 5. Studio Foto & Background --}}
        <a href="{{ route('tools.photo-studio') }}" data-cat="pdf" data-kw="remove background hapus latar belakang ganti warna foto pas foto 3x4 4x6 2x3 crop resize"
            class="tool-card mac-card group p-5 flex flex-col justify-between gap-4">
            <div class="space-y-3.5">
                <div class="flex items-start justify-between">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-violet-600 to-indigo-600 text-white flex items-center justify-center shadow-xs group-hover:scale-105 transition-transform duration-200">
                        <i data-lucide="wand-2" class="w-5 h-5"></i>
                    </div>
                    <i data-lucide="arrow-up-right" class="w-4 h-4 text-gray-300 group-hover:text-violet-600 transition-colors"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900 group-hover:text-violet-700 transition-colors">Studio Foto &amp; Background</h3>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">Hapus background otomatis, ganti warna atau gambar latar, serta atur ukuran pas foto siap cetak.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-1.5 pt-2 border-t border-gray-100">
                <span class="px-2 py-0.5 rounded-md bg-violet-50 text-violet-700 text-[11px] font-semibold">Hapus BG</span>
                <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-[11px] font-semibold">Ganti BG</span>
                <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[11px] font-semibold">Pas Foto</span>
            </div>
        </a>
        {{-- 4. QR & Barcode Studio --}}
        <a href="{{ route('tools.qr-barcode', ['tab' => 'qr']) }}" data-cat="qr" data-kw="qr code barcode code128 code39 ean13 link url logo custom template png svg pdf"
            class="tool-card mac-card group p-5 flex flex-col justify-between gap-4">
            <div class="space-y-3.5">
                <div class="flex items-start justify-between">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-orange-500 to-amber-500 text-white flex items-center justify-center shadow-xs group-hover:scale-105 transition-transform duration-200">
                        <i data-lucide="qr-code" class="w-5 h-5"></i>
                    </div>
                    <i data-lucide="arrow-up-right" class="w-4 h-4 text-gray-300 group-hover:text-[#FF4D00] transition-colors"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900 group-hover:text-[#FF4D00] transition-colors">QR &amp; Barcode Studio</h3>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">Buat QR Code berlogo tengah siap cetak atau Barcode 1D untuk label inventaris dan arsip.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-1.5 pt-2 border-t border-gray-100">
                <span class="px-2 py-0.5 rounded-md bg-orange-50 text-[#FF4D00] text-[11px] font-semibold">QR Custom</span>
                <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-[11px] font-semibold">Barcode 1D</span>
            </div>
        </a>

        {{-- 5. Helper Administrasi --}}
        <a href="{{ route('tools.admin-helper') }}" data-cat="helper" data-kw="terbilang rupiah nama gelar capslock romawi tanggal pkl whatsapp gdrive link"
            class="tool-card mac-card group p-5 flex flex-col justify-between gap-4">
            <div class="space-y-3.5">
                <div class="flex items-start justify-between">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-slate-700 to-slate-900 text-white flex items-center justify-center shadow-xs group-hover:scale-105 transition-transform duration-200">
                        <i data-lucide="sparkles" class="w-5 h-5"></i>
                    </div>
                    <i data-lucide="arrow-up-right" class="w-4 h-4 text-gray-300 group-hover:text-slate-800 transition-colors"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900 group-hover:text-slate-900 transition-colors">Helper Administrasi</h3>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">Terbilang Rupiah, perapih Nama &amp; Gelar, durasi PKL, Romawi, serta generator link WA/GDrive.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-1.5 pt-2 border-t border-gray-100">
                <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-semibold">Terbilang</span>
                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold">Nama &amp; Gelar</span>
                <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-[11px] font-semibold">Durasi &amp; Link</span>
            </div>
        </a>
    </div>

    <div id="toolsEmptyState" class="hidden mac-card text-center py-12">
        <i data-lucide="search-x" class="w-8 h-8 text-gray-300 mx-auto mb-2"></i>
        <p class="text-sm font-bold text-gray-700">Tool tidak ditemukan</p>
        <p class="text-xs text-gray-500 mt-0.5">Coba kata kunci lain atau pilih tab Semua.</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const cards = Array.from(document.querySelectorAll('#toolsCardsGrid .tool-card'));
    const catBtns = Array.from(document.querySelectorAll('#toolsCategoryTabs .tool-cat-btn'));
    const searchInput = document.getElementById('toolsHubSearch');
    const emptyState = document.getElementById('toolsEmptyState');
    let activeCat = 'all';

    function filterTools() {
        const q = (searchInput?.value || '').trim().toLowerCase();
        let shown = 0;
        cards.forEach(card => {
            const catOk = activeCat === 'all' || card.dataset.cat === activeCat;
            const hay = (card.textContent + ' ' + (card.dataset.kw || '')).toLowerCase();
            const qOk = !q || hay.includes(q);
            const show = catOk && qOk;
            card.classList.toggle('hidden', !show);
            if (show) shown++;
        });
        emptyState?.classList.toggle('hidden', shown > 0);
    }

    catBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            activeCat = btn.dataset.filter || 'all';
            catBtns.forEach(b => {
                const isAct = b === btn;
                b.classList.toggle('mac-tab-active', isAct);
                b.classList.toggle('mac-tab-inactive', !isAct);
            });
            filterTools();
        });
    });

    searchInput?.addEventListener('input', filterTools);
});
</script>
@endpush
