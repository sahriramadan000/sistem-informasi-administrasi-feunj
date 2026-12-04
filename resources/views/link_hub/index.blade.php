@extends('layouts.app')

@section('title', 'Link Hub - Bio Link FEB UNJ')

@push('styles')
<style>
    .lh-mac-card {
        background: #ffffff;
        border-radius: 1.25rem;
        border: 1px solid rgba(226, 232, 240, 0.85);
        box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.03), 0 2px 6px -1px rgba(0, 0, 0, 0.02);
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .lh-mac-card:hover {
        border-color: rgba(254, 215, 170, 0.95);
        box-shadow: 0 12px 28px -6px rgba(255, 77, 0, 0.08), 0 4px 10px -2px rgba(0, 0, 0, 0.03);
        transform: translateY(-2px);
    }
    .lh-tab-active {
        background: #ffffff;
        color: #111827;
        font-weight: 700;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06), 0 1px 2px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(226, 232, 240, 0.9);
    }
    .lh-tab-inactive {
        color: #64748b;
        font-weight: 500;
        background: transparent;
        border: 1px solid transparent;
    }
    .lh-tab-inactive:hover {
        color: #0f172a;
        background: rgba(255, 255, 255, 0.65);
    }
</style>
@endpush

@section('content')
<div class="w-full space-y-6 pb-10">
    {{-- Page Header (Apple macOS Toolbar Style) --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-gray-200/80">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#FF4D00] to-amber-500 flex items-center justify-center text-white shadow-xs flex-shrink-0">
                <i data-lucide="link-2" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Link Hub (Bio Link)</h1>
                <p class="text-xs sm:text-sm text-gray-500">Portal microsite multi-halaman untuk tautan layanan, informasi resmi, QR poster, dan analitik klik FEB UNJ.</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <a href="{{ route('tools.qr-barcode') }}"
                class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-white hover:bg-gray-50 border border-gray-200/90 text-gray-700 text-xs font-semibold shadow-2xs transition-all">
                <i data-lucide="qr-code" class="w-4 h-4 text-[#FF4D00]"></i>
                <span>QR Studio</span>
            </a>
            <a href="{{ route('link-hub.create') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] text-white text-xs font-bold shadow-xs transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Buat Halaman Link Hub</span>
            </a>
        </div>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs font-semibold flex items-center gap-2.5 shadow-2xs">
            <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
            </span>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-800 text-xs font-semibold flex items-center gap-2.5 shadow-2xs">
            <span class="w-6 h-6 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0">
                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
            </span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- 4 KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="lh-mac-card p-4 flex items-center justify-between gap-3">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Total Halaman</span>
                <p class="text-2xl font-extrabold text-gray-900 mt-1 tabular-nums">{{ number_format($summary['total_pages']) }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Microsite terdaftar</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-orange-50 text-[#FF4D00] flex items-center justify-center flex-shrink-0">
                <i data-lucide="layers" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="lh-mac-card p-4 flex items-center justify-between gap-3">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Halaman Aktif</span>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1 tabular-nums">{{ number_format($summary['active_pages']) }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Tayang ke publik</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <i data-lucide="globe" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="lh-mac-card p-4 flex items-center justify-between gap-3">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Total Kunjungan</span>
                <p class="text-2xl font-extrabold text-blue-600 mt-1 tabular-nums">{{ number_format($summary['total_views']) }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Akumulasi page views</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                <i data-lucide="eye" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="lh-mac-card p-4 flex items-center justify-between gap-3">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Total Klik Tautan</span>
                <p class="text-2xl font-extrabold text-indigo-600 mt-1 tabular-nums">{{ number_format($summary['total_clicks']) }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Akumulasi klik blok</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0">
                <i data-lucide="mouse-pointer-click" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    {{-- Segmented Status Tabs & Search Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        @php
            $statusTabs = [
                'all' => 'Semua Halaman',
                'active' => 'Aktif',
                'inactive' => 'Nonaktif',
                'pinned' => 'Terkunci PIN',
            ];
        @endphp
        <div class="inline-flex flex-wrap items-center p-1 rounded-xl bg-gray-100/90 border border-gray-200/80 gap-1 self-start sm:self-auto">
            @foreach ($statusTabs as $stKey => $stLbl)
                <a href="{{ route('link-hub.index', array_filter(['status' => $stKey === 'all' ? null : $stKey, 'q' => $search !== '' ? $search : null])) }}"
                    class="px-3.5 py-1.5 rounded-lg text-xs transition-all {{ $status === $stKey ? 'lh-tab-active' : 'lh-tab-inactive' }}">
                    {{ $stLbl }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('link-hub.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
            @if ($status !== 'all')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="relative flex-1 sm:w-72">
                <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul, slug (/l/...), atau bio..."
                    class="w-full pl-10 {{ $search !== '' ? 'pr-8' : 'pr-3.5' }} py-2 text-xs bg-white border border-gray-200/90 rounded-xl shadow-2xs focus:outline-none focus:border-[#FF4D00] focus:ring-2 focus:ring-orange-500/15 transition-all">
                @if ($search !== '')
                    <a href="{{ route('link-hub.index', array_filter(['status' => $status !== 'all' ? $status : null])) }}"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700" title="Bersihkan pencarian">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl bg-gray-900 hover:bg-black text-white text-xs font-bold shadow-2xs cursor-pointer transition-colors">
                Cari
            </button>
        </form>
    </div>

    {{-- Microsite Cards Grid --}}
    @if ($pages->isEmpty())
        <div class="bg-white rounded-3xl border border-gray-200/80 p-12 text-center space-y-3.5 shadow-2xs">
            <div class="w-14 h-14 rounded-2xl bg-orange-50 text-[#FF4D00] flex items-center justify-center mx-auto">
                <i data-lucide="link-2" class="w-7 h-7"></i>
            </div>
            <div class="space-y-1">
                <h3 class="text-base font-extrabold text-gray-900">
                    {{ $search !== '' || $status !== 'all' ? 'Tidak ada halaman yang cocok' : 'Belum ada halaman Link Hub' }}
                </h3>
                <p class="text-xs text-gray-500 max-w-md mx-auto">
                    @if ($search !== '' || $status !== 'all')
                        Coba ubah filter status atau kata kunci pencarian untuk melihat halaman Link Hub lainnya.
                    @else
                        Buat microsite bio link untuk layanan mahasiswa, PKL, portal unit, atau acara FEB UNJ lengkap dengan proteksi PIN opsional dan analitik.
                    @endif
                </p>
            </div>
            <div class="pt-1 flex items-center justify-center gap-2">
                @if ($search !== '' || $status !== 'all')
                    <a href="{{ route('link-hub.index') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition-colors">
                        Reset Filter
                    </a>
                @endif
                <a href="{{ route('link-hub.create') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#FF4D00] to-amber-500 text-white text-xs font-bold shadow-xs">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Buat Halaman Pertama</span>
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($pages as $page)
                @php
                    $themeMeta = $themes[$page->theme] ?? $themes['unj_official'];
                    $app = $page->appearance_config;
                    $bgMode = $app['bg_mode'] ?? 'theme';
                    $bannerStyle = '';
                    if ($bgMode === 'custom_gradient') {
                        $c1 = $app['bg_color_1'] ?? '#0F172A';
                        $c2 = $app['bg_color_2'] ?? '#1E293B';
                        $bannerStyle = "background: linear-gradient(135deg, {$c1} 0%, {$c2} 100%);";
                    } elseif ($bgMode === 'custom_solid') {
                        $c1 = $app['bg_color_1'] ?? '#0F172A';
                        $bannerStyle = "background-color: {$c1};";
                    }
                    $totalItemClicks = (int) ($page->items_sum_click_count ?? 0);
                @endphp
                <div class="lh-mac-card group overflow-hidden flex flex-col justify-between">
                    {{-- Cover / Theme Hero Strip --}}
                    <div class="relative h-24 w-full overflow-hidden {{ !$page->cover_url && $bannerStyle === '' ? 'bg-gradient-to-br ' . $themeMeta['preview_bg'] : 'bg-slate-900' }}"
                        @if (!$page->cover_url && $bannerStyle !== '') style="{{ $bannerStyle }}" @endif>
                        @if ($page->cover_url)
                            <img src="{{ $page->cover_url }}" alt="Banner {{ $page->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-black/15 to-transparent"></div>
                        @else
                            <div class="absolute -right-6 -top-6 w-28 h-28 rounded-full opacity-25 blur-2xl pointer-events-none"
                                style="background-color: {{ $page->accent_color }};"></div>
                        @endif
                        <div class="absolute top-0 inset-x-0 h-1" style="background-color: {{ $page->accent_color }};"></div>

                        {{-- Floating Status & PIN Pills --}}
                        <div class="absolute top-3 right-3 flex items-center gap-1.5">
                            @if ($page->hasPin())
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/90 text-white backdrop-blur-md shadow-2xs" title="Dilindungi PIN 4-6 digit">
                                    <i data-lucide="lock" class="w-2.5 h-2.5"></i>
                                    <span>PIN</span>
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold backdrop-blur-md shadow-2xs {{ $page->is_active ? 'bg-emerald-500/90 text-white' : 'bg-slate-800/80 text-white/90' }}">
                                @if ($page->is_active)
                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                @endif
                                <span>{{ $page->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </span>
                        </div>
                    </div>

                    <div class="px-5 pb-5 pt-0 space-y-4 flex-1 flex flex-col justify-between">
                        <div class="space-y-3">
                            {{-- Overlapping Avatar + Title --}}
                            <div class="flex items-end gap-3 -mt-8 relative z-10">
                                <img src="{{ $page->avatar_url }}" alt="{{ $page->title }}"
                                    class="w-14 h-14 rounded-2xl object-cover ring-4 ring-white border border-gray-200 bg-white shadow-sm flex-shrink-0">
                                <div class="min-w-0 flex-1 pb-0.5">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9.5px] font-bold bg-slate-100 text-slate-600 border border-slate-200/70">
                                        <span class="w-2 h-2 rounded-full" style="background-color: {{ $page->accent_color }};"></span>
                                        <span>{{ $themeMeta['name'] }}</span>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-sm font-extrabold text-gray-900 truncate" title="{{ $page->title }}">{{ $page->title }}</h3>
                                @if ($page->bio)
                                    <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed mt-1">{{ $page->bio }}</p>
                                @else
                                    <p class="text-xs text-gray-400 italic mt-1">Belum ada bio singkat.</p>
                                @endif
                            </div>

                            {{-- Public Slug Box --}}
                            <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/80">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <i data-lucide="globe" class="w-3.5 h-3.5 text-gray-400 flex-shrink-0"></i>
                                    <span class="text-[11px] font-mono font-semibold text-gray-700 truncate">/l/{{ $page->slug }}</span>
                                </div>
                                <div class="flex items-center gap-1 flex-shrink-0">
                                    <button type="button" onclick='copyLinkHubUrl(@json($page->public_url), this)'
                                        class="px-2.5 py-1 rounded-lg bg-white hover:bg-gray-100 border border-gray-200 text-[10px] font-bold text-gray-700 cursor-pointer transition-colors" title="Salin URL Publik">
                                        Salin
                                    </button>
                                    <a href="{{ $page->public_url }}" target="_blank" rel="noopener noreferrer"
                                        class="p-1.5 rounded-lg bg-white hover:bg-orange-50 border border-gray-200 text-gray-600 hover:text-[#FF4D00] transition-colors" title="Buka Halaman Publik">
                                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                    </a>
                                </div>
                            </div>

                            {{-- Metrics Strip --}}
                            <div class="grid grid-cols-3 gap-2 text-center">
                                <div class="p-2 rounded-xl bg-slate-50/90 border border-slate-200/60">
                                    <span class="block text-[10px] text-gray-400 font-semibold">Blok</span>
                                    <span class="text-xs font-extrabold text-gray-900 tabular-nums">{{ $page->items_count }}</span>
                                </div>
                                <div class="p-2 rounded-xl bg-blue-50/60 border border-blue-100">
                                    <span class="block text-[10px] text-blue-500 font-semibold">Views</span>
                                    <span class="text-xs font-extrabold text-blue-700 tabular-nums">{{ number_format($page->view_count) }}</span>
                                </div>
                                <div class="p-2 rounded-xl bg-indigo-50/60 border border-indigo-100">
                                    <span class="block text-[10px] text-indigo-500 font-semibold">Klik</span>
                                    <span class="text-xs font-extrabold text-indigo-700 tabular-nums">{{ number_format($totalItemClicks) }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Card Actions --}}
                        <div class="pt-3 border-t border-gray-100 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('link-hub.edit', $page) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-gray-900 hover:bg-black text-white text-[11px] font-bold transition-colors shadow-2xs">
                                    <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
                                    <span>Kelola Tautan</span>
                                </a>
                                <a href="{{ route('link-hub.analytics', $page) }}"
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80 text-[11px] font-bold transition-colors" title="Lihat Analitik & Grafik Harian">
                                    <i data-lucide="bar-chart-3" class="w-3.5 h-3.5"></i>
                                    <span>Analitik</span>
                                </a>
                            </div>

                            <div class="flex items-center gap-1">
                                <a href="{{ route('tools.qr-barcode', ['url' => $page->public_url]) }}"
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-[#FF4D00] border border-orange-200/80 text-[11px] font-bold transition-colors" title="Buat Poster QR Code untuk halaman ini">
                                    <i data-lucide="qr-code" class="w-3.5 h-3.5"></i>
                                    <span>QR</span>
                                </a>
                                <button type="button"
                                    onclick='openLinkHubActionModal("duplicate", @json(route("link-hub.duplicate", $page)), @json($page->title))'
                                    class="p-1.5 rounded-xl text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors cursor-pointer" title="Duplikat Halaman">
                                    <i data-lucide="copy-plus" class="w-3.5 h-3.5"></i>
                                </button>
                                <button type="button"
                                    onclick='openLinkHubActionModal("delete", @json(route("link-hub.destroy", $page)), @json($page->title))'
                                    class="p-1.5 rounded-xl text-gray-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer" title="Hapus Halaman">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($pages->hasPages())
            <div class="pt-2">{{ $pages->links() }}</div>
        @endif
    @endif
</div>

{{-- Modern Confirmation Modal for Duplicate & Delete --}}
<div id="linkHubActionModal" onclick="if (event.target === this) closeLinkHubActionModal()"
    class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-6 border border-gray-200 space-y-4">
        <div class="flex items-start gap-3">
            <div id="lhActionIconWrap" class="w-10 h-10 rounded-2xl flex items-center justify-center flex-shrink-0">
                <i id="lhActionIcon" data-lucide="alert-triangle" class="w-5 h-5"></i>
            </div>
            <div class="min-w-0 flex-1">
                <h3 id="lhActionTitle" class="text-sm font-extrabold text-gray-900">Konfirmasi Aksi</h3>
                <p id="lhActionDesc" class="text-xs text-gray-500 mt-1 leading-relaxed"></p>
            </div>
        </div>

        <form id="lhActionForm" method="POST" action="" class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100">
            @csrf
            <input type="hidden" name="_method" id="lhActionMethod" value="POST">
            <button type="button" onclick="closeLinkHubActionModal()"
                class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold cursor-pointer">
                Batal
            </button>
            <button type="submit" id="lhActionSubmitBtn"
                class="px-4 py-2 rounded-xl text-white text-xs font-extrabold shadow-xs cursor-pointer transition-colors">
                Lanjutkan
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function copyLinkHubUrl(url, btn) {
        navigator.clipboard?.writeText(url);
        const orig = btn.textContent;
        btn.textContent = 'Tersalin!';
        btn.classList.add('text-emerald-700', 'border-emerald-300', 'bg-emerald-50');
        setTimeout(() => {
            btn.textContent = orig;
            btn.classList.remove('text-emerald-700', 'border-emerald-300', 'bg-emerald-50');
        }, 1400);
    }

    function openLinkHubActionModal(mode, actionUrl, pageTitle) {
        const modal = document.getElementById('linkHubActionModal');
        const form = document.getElementById('lhActionForm');
        const methodInput = document.getElementById('lhActionMethod');
        const iconWrap = document.getElementById('lhActionIconWrap');
        const titleEl = document.getElementById('lhActionTitle');
        const descEl = document.getElementById('lhActionDesc');
        const submitBtn = document.getElementById('lhActionSubmitBtn');

        if (!modal || !form) return;
        form.action = actionUrl;

        if (mode === 'delete') {
            methodInput.value = 'DELETE';
            iconWrap.className = 'w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0';
            iconWrap.innerHTML = '<i data-lucide="trash-2" class="w-5 h-5"></i>';
            titleEl.textContent = 'Hapus Halaman Link Hub?';
            descEl.innerHTML = `Halaman <strong>${escapeHtml(pageTitle)}</strong> beserta seluruh blok tautan dan riwayat statistiknya akan dihapus permanen.`;
            submitBtn.className = 'px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-xs cursor-pointer transition-colors';
            submitBtn.textContent = 'Ya, Hapus Halaman';
        } else {
            methodInput.value = 'POST';
            iconWrap.className = 'w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0';
            iconWrap.innerHTML = '<i data-lucide="copy-plus" class="w-5 h-5"></i>';
            titleEl.textContent = 'Duplikat Halaman Link Hub?';
            descEl.innerHTML = `Salinan baru dari <strong>${escapeHtml(pageTitle)}</strong> beserta seluruh blok tautan &amp; temanya akan dibuat (dalam status Nonaktif sebagai draf).`;
            submitBtn.className = 'px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold shadow-xs cursor-pointer transition-colors';
            submitBtn.textContent = 'Duplikat Sekarang';
        }

        modal.classList.remove('hidden');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function closeLinkHubActionModal() {
        document.getElementById('linkHubActionModal')?.classList.add('hidden');
    }

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeLinkHubActionModal();
    });
</script>
@endpush
