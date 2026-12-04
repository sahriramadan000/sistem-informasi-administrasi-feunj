@extends('layouts.app')

@section('title', 'Analitik - ' . $page->title)

@push('styles')
<style>
    .lh-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }
    .lh-seg-active {
        background: #ffffff;
        color: #0f172a;
        font-weight: 600;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
    }
    .lh-seg-idle {
        color: #64748b;
        font-weight: 500;
    }
    .lh-seg-idle:hover {
        color: #0f172a;
    }
</style>
@endpush

@section('content')
@php
    $activeCount = $clickableItems->where('is_active', true)->count();
    $totalClickableCount = $clickableItems->count();
    $linkPct = $totalClicks > 0 ? round(($linkClicks / $totalClicks) * 100, 1) : 0;
    $socialPct = $totalClicks > 0 ? round(($socialClicks / $totalClicks) * 100, 1) : 0;
@endphp

<div class="w-full space-y-6 pb-10">
    {{-- Page Toolbar Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-5 border-b border-slate-200">
        <div class="flex items-center gap-3.5 min-w-0">
            <a href="{{ route('link-hub.index') }}"
                class="w-9 h-9 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 flex items-center justify-center transition-colors flex-shrink-0"
                title="Kembali ke Daftar Link Hub">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <img src="{{ $page->avatar_url }}" alt="{{ $page->title }}"
                class="w-11 h-11 rounded-xl object-cover border border-slate-200 bg-white flex-shrink-0">
            <div class="min-w-0">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight truncate">{{ $page->title }}</h1>
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium {{ $page->is_active ? 'text-slate-600' : 'text-slate-400' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $page->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                        <span>{{ $page->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </span>
                    @if ($page->hasPin())
                        <span class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-500">
                            <i data-lucide="lock" class="w-3 h-3"></i>
                            <span>PIN</span>
                        </span>
                    @endif
                </div>
                <div class="flex items-center gap-2 mt-0.5">
                    <a href="{{ $page->public_url }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-1 text-xs font-mono text-slate-500 hover:text-slate-900 transition-colors">
                        <span>/l/{{ $page->slug }}</span>
                        <i data-lucide="arrow-up-right" class="w-3 h-3"></i>
                    </a>
                    <span class="text-slate-300">&middot;</span>
                    <button type="button" onclick='copyAnalyticsUrl(@json($page->public_url), this)'
                        class="text-xs font-medium text-slate-500 hover:text-slate-900 cursor-pointer transition-colors">
                        Salin tautan
                    </button>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 self-start lg:self-auto">
            <div class="inline-flex p-0.5 rounded-xl bg-slate-100 border border-slate-200/80">
                @foreach ([7 => '7 Hari', 14 => '14 Hari', 30 => '30 Hari'] as $d => $dLbl)
                    <a href="{{ route('link-hub.analytics', ['linkPage' => $page, 'days' => $d]) }}"
                        class="px-3 py-1.5 rounded-[10px] text-xs transition-all {{ $days === $d ? 'lh-seg-active' : 'lh-seg-idle' }}">
                        {{ $dLbl }}
                    </a>
                @endforeach
            </div>

            <a href="{{ route('tools.qr-barcode', ['url' => $page->public_url]) }}"
                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                <i data-lucide="qr-code" class="w-3.5 h-3.5 text-slate-500"></i>
                <span>QR</span>
            </a>

            <a href="{{ route('link-hub.analytics.export', ['linkPage' => $page, 'days' => $days]) }}"
                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                <i data-lucide="download" class="w-3.5 h-3.5 text-slate-500"></i>
                <span>Export CSV</span>
            </a>

            <a href="{{ route('link-hub.edit', $page) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-black text-white text-xs font-semibold transition-colors">
                <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
                <span>Kelola Tautan</span>
            </a>
        </div>
    </div>

    {{-- Unified 4-Column Metric Strip --}}
    <div class="lh-panel grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200">
        {{-- Views --}}
        <div class="p-5 space-y-1.5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">Total Kunjungan</span>
                @if ($viewsDeltaPct !== null)
                    <span class="text-xs font-semibold tabular-nums {{ $viewsDeltaPct >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ $viewsDeltaPct >= 0 ? '+' : '' }}{{ $viewsDeltaPct }}%
                    </span>
                @endif
            </div>
            <p class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight tabular-nums">{{ number_format($totalViews) }}</p>
            <p class="text-xs text-slate-400 tabular-nums">
                {{ number_format($periodViews) }} dalam {{ $days }} hari &middot; ~{{ $avgDailyViews }}/hari
            </p>
        </div>

        {{-- Clicks --}}
        <div class="p-5 space-y-1.5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">Total Klik Tautan</span>
                @if ($clicksDeltaPct !== null)
                    <span class="text-xs font-semibold tabular-nums {{ $clicksDeltaPct >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ $clicksDeltaPct >= 0 ? '+' : '' }}{{ $clicksDeltaPct }}%
                    </span>
                @endif
            </div>
            <p class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight tabular-nums">{{ number_format($totalClicks) }}</p>
            <p class="text-xs text-slate-400 tabular-nums">
                {{ number_format($periodClicks) }} dalam {{ $days }} hari &middot; ~{{ $avgDailyClicks }}/hari
            </p>
        </div>

        {{-- CTR --}}
        <div class="p-5 space-y-1.5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">Rasio Klik (CTR)</span>
                <span class="text-xs font-medium text-slate-400 tabular-nums">{{ $days }}h: {{ $periodCtr }}%</span>
            </div>
            <p class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight tabular-nums">{{ $ctr }}%</p>
            <div class="pt-1">
                <div class="w-full h-1 rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full bg-[#FF4D00]" style="width: {{ $ctr > 0 ? min(100, max(3, $ctr)) : 0 }}%;"></div>
                </div>
            </div>
        </div>

        {{-- Active Links --}}
        <div class="p-5 space-y-1.5">
            <span class="block text-xs font-medium text-slate-500">Tautan Aktif</span>
            <p class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight tabular-nums">
                {{ $activeCount }}<span class="text-base font-medium text-slate-400"> / {{ $totalClickableCount }}</span>
            </p>
            <p class="text-xs text-slate-400">
                @if ($zeroClickCount > 0)
                    {{ $zeroClickCount }} tautan aktif belum memiliki klik
                @else
                    Semua tautan aktif telah diklik
                @endif
            </p>
        </div>
    </div>

    {{-- Chart + Compact Performance Summary --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        {{-- Left 8 Cols: Daily Trend Chart --}}
        <div class="lg:col-span-8 lh-panel p-5 flex flex-col justify-between gap-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Tren Harian ({{ $days }} Hari Terakhir)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Kunjungan halaman dibandingkan dengan jumlah klik tautan keluar.</p>
                </div>

                <div class="inline-flex p-0.5 rounded-xl bg-slate-100 border border-slate-200/80 self-start sm:self-auto" id="chartTypeSwitch">
                    <button type="button" data-chart-type="line" onclick="switchAnalyticsChartType('line')"
                        class="px-2.5 py-1 rounded-[10px] text-xs lh-seg-active cursor-pointer transition-all">
                        Area
                    </button>
                    <button type="button" data-chart-type="bar" onclick="switchAnalyticsChartType('bar')"
                        class="px-2.5 py-1 rounded-[10px] text-xs lh-seg-idle cursor-pointer transition-all">
                        Batang
                    </button>
                </div>
            </div>

            <div class="h-72 sm:h-80">
                <canvas id="linkHubDailyChart"></canvas>
            </div>
        </div>

        {{-- Right 4 Cols: Single Cohesive Summary Card --}}
        <div class="lg:col-span-4 lh-panel divide-y divide-slate-200 flex flex-col justify-between">
            {{-- 1. Top Performing Link --}}
            <div class="p-5 space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Tautan Teratas</span>
                    @if ($topItem)
                        <span class="text-xs font-semibold text-slate-900 tabular-nums">
                            {{ number_format($topItem->click_count) }} klik
                        </span>
                    @endif
                </div>

                @if ($topItem)
                    @php
                        $topShare = $totalClicks > 0 ? round(($topItem->click_count / $totalClicks) * 100, 1) : 0;
                    @endphp
                    <div>
                        <p class="text-sm font-semibold text-slate-900 truncate">{{ $topItem->label }}</p>
                        @if ($topItem->url)
                            <p class="text-xs font-mono text-slate-400 truncate mt-0.5">{{ $topItem->url }}</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 pt-0.5">
                        <div class="flex-1 h-1 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-[#FF4D00]" style="width: {{ min(100, max(4, $topShare)) }}%;"></div>
                        </div>
                        <span class="text-[11px] font-medium text-slate-500 tabular-nums">{{ $topShare }}%</span>
                    </div>
                @else
                    <p class="text-xs text-slate-400 py-1">Belum ada klik terekam pada halaman ini.</p>
                @endif
            </div>

            {{-- 2. Channel Proportion --}}
            <div class="p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Proporsi Kanal</span>
                    <span class="text-xs text-slate-400 tabular-nums">{{ number_format($totalClicks) }} total</span>
                </div>

                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden flex">
                    @if ($totalClicks > 0)
                        @if ($linkClicks > 0)
                            <div class="h-full bg-[#FF4D00]" style="width: {{ $linkPct }}%;"></div>
                        @endif
                        @if ($socialClicks > 0)
                            <div class="h-full bg-slate-800" style="width: {{ $socialPct }}%;"></div>
                        @endif
                    @endif
                </div>

                <div class="space-y-1.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-2 text-slate-600">
                            <span class="w-2 h-2 rounded-full bg-[#FF4D00]"></span>
                            <span>Tombol Link</span>
                        </span>
                        <span class="font-semibold text-slate-900 tabular-nums">
                            {{ number_format($linkClicks) }} <span class="text-slate-400 font-normal">({{ $linkPct }}%)</span>
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-2 text-slate-600">
                            <span class="w-2 h-2 rounded-full bg-slate-800"></span>
                            <span>Ikon Sosmed</span>
                        </span>
                        <span class="font-semibold text-slate-900 tabular-nums">
                            {{ number_format($socialClicks) }} <span class="text-slate-400 font-normal">({{ $socialPct }}%)</span>
                        </span>
                    </div>
                </div>
            </div>

            {{-- 3. Peak Activity Day --}}
            <div class="p-5 space-y-1.5">
                <span class="block text-xs font-medium text-slate-500">Hari Tersibuk ({{ $days }} Hari)</span>
                @if ($peakDay)
                    <p class="text-sm font-semibold text-slate-900">{{ $peakDay['label'] }}</p>
                    <p class="text-xs text-slate-500 tabular-nums">
                        {{ number_format($peakDay['views']) }} kunjungan &middot; {{ number_format($peakDay['clicks']) }} klik
                    </p>
                @else
                    <p class="text-xs text-slate-400">Belum ada aktivitas pada rentang ini.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Per-Link Breakdown Table --}}
    <div class="lh-panel overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Rincian Klik per Tautan</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ $clickableItems->count() }} tautan diurutkan berdasarkan jumlah klik terbanyak.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="inline-flex p-0.5 rounded-xl bg-slate-100 border border-slate-200/80" id="analyticsLinkFilterTabs">
                    <button type="button" data-filter="all" onclick="filterAnalyticsLinks('all', this)"
                        class="px-2.5 py-1 rounded-[10px] text-xs lh-seg-active cursor-pointer transition-all">Semua</button>
                    <button type="button" data-filter="link" onclick="filterAnalyticsLinks('link', this)"
                        class="px-2.5 py-1 rounded-[10px] text-xs lh-seg-idle cursor-pointer transition-all">Link</button>
                    <button type="button" data-filter="social" onclick="filterAnalyticsLinks('social', this)"
                        class="px-2.5 py-1 rounded-[10px] text-xs lh-seg-idle cursor-pointer transition-all">Sosmed</button>
                    <button type="button" data-filter="zero" onclick="filterAnalyticsLinks('zero', this)"
                        class="px-2.5 py-1 rounded-[10px] text-xs lh-seg-idle cursor-pointer transition-all">0 Klik</button>
                </div>

                <div class="relative w-full sm:w-56">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" id="analyticsLinkSearch" oninput="applyAnalyticsLinkFilters()"
                        placeholder="Cari judul atau URL..."
                        class="w-full pl-8 pr-3 py-1.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-slate-400">
                </div>
            </div>
        </div>

        @if ($clickableItems->isEmpty())
            <div class="p-10 text-center text-xs text-slate-400">Belum ada blok tautan pada halaman ini.</div>
        @else
            <div id="analyticsLinkRows" class="divide-y divide-slate-100">
                @foreach ($clickableItems as $idx => $item)
                    @php
                        $pct = $totalClicks > 0 ? round(($item->click_count / $totalClicks) * 100, 1) : 0;
                        $searchBlob = mb_strtolower(trim($item->label . ' ' . ($item->url ?? '')));
                    @endphp
                    <div data-analytics-row
                        data-type="{{ $item->type }}"
                        data-clicks="{{ (int) $item->click_count }}"
                        data-search="{{ $searchBlob }}"
                        class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/70 transition-colors">
                        <div class="flex items-center gap-3.5 min-w-0 flex-1">
                            <span class="w-6 text-xs font-mono font-medium text-slate-400 tabular-nums flex-shrink-0">
                                {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center flex-shrink-0">
                                @include('link_hub._icon', ['icon' => $item->icon ?: ($item->type === 'social' ? 'share-2' : 'link'), 'class' => 'w-4 h-4'])
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-xs sm:text-[13px] font-semibold text-slate-900 truncate">{{ $item->label }}</span>
                                    <span class="text-[11px] text-slate-400">{{ $item->type === 'social' ? 'Sosmed' : 'Link' }}</span>
                                    @if (!$item->is_active)
                                        <span class="text-[11px] font-medium text-slate-400">&middot; Nonaktif</span>
                                    @endif
                                </div>
                                @if ($item->url)
                                    <p class="text-[11px] text-slate-400 font-mono truncate mt-0.5">{{ $item->url }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-5 flex-shrink-0 pl-9 sm:pl-0">
                            <div class="hidden md:flex items-center gap-2.5 w-36">
                                <div class="flex-1 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full {{ $item->type === 'social' ? 'bg-slate-800' : 'bg-[#FF4D00]' }}"
                                        style="width: {{ $item->click_count > 0 ? min(100, max(3, $pct)) : 0 }}%;"></div>
                                </div>
                                <span class="text-[11px] font-medium text-slate-500 tabular-nums w-10 text-right">{{ $pct }}%</span>
                            </div>
                            <div class="text-right min-w-[64px]">
                                <p class="text-sm font-bold text-slate-900 tabular-nums">{{ number_format($item->click_count) }}</p>
                                <p class="text-[10.5px] text-slate-400 md:hidden tabular-nums">{{ $pct }}%</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div id="analyticsLinkEmpty" class="hidden p-8 text-center text-xs text-slate-400">
                Tidak ada tautan yang cocok dengan filter saat ini.
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    let dailyChartInstance = null;
    let currentFilterMode = 'all';

    function copyAnalyticsUrl(url, btn) {
        navigator.clipboard?.writeText(url);
        const orig = btn.textContent;
        btn.textContent = 'Tersalin';
        btn.classList.add('text-emerald-600');
        setTimeout(() => {
            btn.textContent = orig;
            btn.classList.remove('text-emerald-600');
        }, 1400);
    }

    function filterAnalyticsLinks(mode, btn) {
        currentFilterMode = mode;
        document.querySelectorAll('#analyticsLinkFilterTabs button').forEach(b => {
            const active = b === btn;
            b.className = 'px-2.5 py-1 rounded-[10px] text-xs cursor-pointer transition-all ' +
                (active ? 'lh-seg-active' : 'lh-seg-idle');
        });
        applyAnalyticsLinkFilters();
    }

    function applyAnalyticsLinkFilters() {
        const q = (document.getElementById('analyticsLinkSearch')?.value || '').trim().toLowerCase();
        const rows = document.querySelectorAll('#analyticsLinkRows [data-analytics-row]');
        let visible = 0;

        rows.forEach(row => {
            const type = row.dataset.type || 'link';
            const clicks = parseInt(row.dataset.clicks || '0', 10);
            const hay = row.dataset.search || '';

            const matchMode =
                currentFilterMode === 'all' ||
                (currentFilterMode === 'link' && type === 'link') ||
                (currentFilterMode === 'social' && type === 'social') ||
                (currentFilterMode === 'zero' && clicks === 0);

            const matchSearch = !q || hay.includes(q);
            const show = matchMode && matchSearch;
            row.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        document.getElementById('analyticsLinkEmpty')?.classList.toggle('hidden', visible > 0);
    }

    function buildDailyChart(chartType) {
        const canvas = document.getElementById('linkHubDailyChart');
        if (!canvas || typeof Chart === 'undefined') return;
        const ctx = canvas.getContext('2d');

        if (dailyChartInstance) {
            dailyChartInstance.destroy();
        }

        const slateGrad = ctx.createLinearGradient(0, 0, 0, 280);
        slateGrad.addColorStop(0, 'rgba(15, 23, 42, 0.14)');
        slateGrad.addColorStop(1, 'rgba(15, 23, 42, 0.00)');

        const orangeGrad = ctx.createLinearGradient(0, 0, 0, 280);
        orangeGrad.addColorStop(0, 'rgba(255, 77, 0, 0.16)');
        orangeGrad.addColorStop(1, 'rgba(255, 77, 0, 0.00)');

        const isBar = chartType === 'bar';

        dailyChartInstance = new Chart(ctx, {
            type: chartType,
            data: {
                labels: @json($labels),
                datasets: [
                    {
                        label: 'Kunjungan',
                        data: @json($dailyViews),
                        borderColor: '#0F172A',
                        backgroundColor: isBar ? '#0F172A' : slateGrad,
                        borderWidth: isBar ? 0 : 2,
                        borderRadius: isBar ? 5 : 0,
                        tension: 0.3,
                        fill: !isBar,
                        pointRadius: isBar ? 0 : 2.5,
                        pointHoverRadius: 5,
                    },
                    {
                        label: 'Klik Tautan',
                        data: @json($dailyClicks),
                        borderColor: '#FF4D00',
                        backgroundColor: isBar ? '#FF4D00' : orangeGrad,
                        borderWidth: isBar ? 0 : 2,
                        borderRadius: isBar ? 5 : 0,
                        tension: 0.3,
                        fill: !isBar,
                        pointRadius: isBar ? 0 : 2.5,
                        pointHoverRadius: 5,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: { usePointStyle: true, boxWidth: 7, padding: 14, color: '#475569', font: { size: 11, weight: '500' } }
                    },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        padding: 10,
                        cornerRadius: 8,
                        titleFont: { size: 11, weight: '600' },
                        bodyFont: { size: 11 },
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, font: { size: 11 }, color: '#94A3B8' },
                        grid: { color: '#F1F5F9' },
                        border: { display: false },
                    },
                    x: {
                        ticks: { font: { size: 11 }, color: '#94A3B8' },
                        grid: { display: false },
                        border: { display: false },
                    }
                }
            }
        });
    }

    function switchAnalyticsChartType(type) {
        document.querySelectorAll('#chartTypeSwitch button').forEach(btn => {
            const active = btn.dataset.chartType === type;
            btn.className = 'px-2.5 py-1 rounded-[10px] text-xs cursor-pointer transition-all ' +
                (active ? 'lh-seg-active' : 'lh-seg-idle');
        });
        buildDailyChart(type);
    }

    document.addEventListener('DOMContentLoaded', () => {
        buildDailyChart('line');
    });
</script>
@endpush
