@extends('layouts.app')

@section('title', 'Dashboard Anak Magang / PKL - FEB UNJ')
@section('breadcrumb', 'Dashboard Magang')
@section('page_title', 'Dashboard Pemantauan Anak Magang / PKL')

@section('content')
@php
    $maxMonthly = max($monthlyTotals ?: [1]);
    if ($maxMonthly < 1) $maxMonthly = 1;
@endphp
<div class="space-y-6">
    {{-- Header + Period Filter --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Dashboard Anak Magang &amp; PKL</h1>
            <p class="text-sm text-gray-500 mt-0.5">
                Pantau sebaran instansi asal, jumlah peserta aktif setiap bulan, dan lokasi penempatan periode <strong>{{ $periodLabel }}</strong>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <form method="GET" action="{{ route('interns.dashboard') }}" class="inline-flex items-center gap-2 bg-white border border-gray-200 rounded-xl p-1 shadow-2xs">
                <select name="mode" onchange="this.form.submit()" class="px-2.5 py-1.5 text-xs font-bold text-gray-700 bg-transparent focus:outline-none cursor-pointer">
                    <option value="academic" {{ $periodMode === 'academic' ? 'selected' : '' }}>Periode Jul – Jun</option>
                    <option value="calendar" {{ $periodMode === 'calendar' ? 'selected' : '' }}>Tahun Jan – Des</option>
                </select>
                <span class="w-px h-4 bg-gray-200"></span>
                <select name="year" onchange="this.form.submit()" class="px-2.5 py-1.5 text-xs font-bold text-[#FF4D00] bg-transparent focus:outline-none cursor-pointer">
                    @for ($y = now()->year - 2; $y <= now()->year + 2; $y++)
                        <option value="{{ $y }}" {{ $baseYear === $y ? 'selected' : '' }}>
                            {{ $periodMode === 'academic' ? "{$y}/" . ($y + 1) : $y }}
                        </option>
                    @endfor
                </select>
            </form>

            <a href="{{ route('interns.index') }}"
                class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-white hover:bg-gray-50 border border-gray-200 text-gray-800 text-xs font-bold shadow-2xs transition-colors">
                <i data-lucide="users" class="w-4 h-4 text-gray-600"></i>
                <span>Data &amp; Master</span>
            </a>
            <a href="{{ route('interns.attendance-preview') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#FF4D00] hover:bg-[#e04400] text-white text-xs font-bold shadow-sm transition-colors">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Export Absensi PDF</span>
            </a>
        </div>
    </div>

    {{-- 4 KPI Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-gray-200/80 p-4 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Aktif Bulan Ini</span>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="user-check" class="w-4 h-4"></i>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-gray-900 mt-2">{{ $kpi['active_now'] }}</p>
            <p class="text-[11px] text-gray-500 mt-0.5">Peserta aktif {{ now()->translatedFormat('M Y') }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200/80 p-4 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Total 1 Tahun</span>
                <span class="w-9 h-9 rounded-xl bg-orange-50 text-[#FF4D00] flex items-center justify-center">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-gray-900 mt-2">{{ $kpi['total_year'] }}</p>
            <p class="text-[11px] text-gray-500 mt-0.5">Puncak: {{ $kpi['peak_count'] }} siswa ({{ $kpi['peak_label'] }})</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200/80 p-4 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Instansi / Sekolah</span>
                <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-gray-900 mt-2">{{ $kpi['schools_count'] }}</p>
            <p class="text-[11px] text-gray-500 mt-0.5">Sekolah/kampus dalam periode ini</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200/80 p-4 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Lokasi Penempatan</span>
                <span class="w-9 h-9 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
                    <i data-lucide="map-pin" class="w-4 h-4"></i>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-gray-900 mt-2">{{ $kpi['placements_count'] }}</p>
            <p class="text-[11px] text-gray-500 mt-0.5">Unit / lantai penempatan aktif</p>
        </div>
    </div>

    {{-- Chart + Placement Breakdown --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        {{-- Monthly Bar Chart (12 Months) --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-gray-200/80 p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-extrabold text-gray-900">Grafik Jumlah Anak Magang per Bulan</h2>
                    <p class="text-[11px] text-gray-500">Klik batang bulan untuk langsung melihat / mencetak absensi bulan tersebut.</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-[#FF4D00] text-[11px] font-bold">{{ $periodLabel }}</span>
            </div>

            <div class="grid grid-cols-12 gap-2 items-end pt-4 border-b border-gray-100 pb-2" style="height: 200px;">
                @foreach ($monthsList as $idx => $m)
                    @php
                        $cnt = $monthlyTotals[$idx] ?? 0;
                        $barPx = $cnt > 0 ? max(14, round(($cnt / $maxMonthly) * 132)) : 4;
                        $barColor = $m['is_current'] ? '#FF4D00' : ($cnt > 0 ? '#1E293B' : '#E2E8F0');
                    @endphp
                    <a href="{{ route('interns.attendance-preview', ['month' => $m['month'], 'year' => $m['year']]) }}"
                        class="group flex flex-col items-center justify-end gap-1.5"
                        title="{{ $m['label'] }}: {{ $cnt }} siswa — Klik untuk cetak absensi">
                        <span class="text-[11px] font-extrabold {{ $cnt > 0 ? 'text-gray-800' : 'text-gray-300' }}">{{ $cnt }}</span>
                        <div class="rounded-t-lg transition-all duration-200"
                            style="width: 26px; height: {{ $barPx }}px; background-color: {{ $barColor }};"></div>
                        <span class="text-[10px] font-bold {{ $m['is_current'] ? 'text-[#FF4D00]' : 'text-gray-500' }} whitespace-nowrap">{{ $m['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Placement Breakdown --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-gray-200/80 p-5 shadow-2xs flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-extrabold text-gray-900">Sebaran Penempatan</h2>
                    <p class="text-[11px] text-gray-500">Aktif bulan ini vs total 1 tahun</p>
                </div>
            </div>

            <div class="space-y-3 flex-1">
                @forelse ($placementBreakdown as $pl)
                    @php
                        $share = $kpi['total_year'] > 0 ? round(($pl['total_year'] / $kpi['total_year']) * 100) : 0;
                    @endphp
                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-100 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-900">{{ $pl['name'] }}</span>
                            <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">
                                {{ $pl['active_now'] }} aktif
                            </span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-gray-200 overflow-hidden">
                            <div class="h-full rounded-full" style="width: {{ $share }}%; background-color: #FF4D00;"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-gray-500">
                            <span>Total periode ini: <strong>{{ $pl['total_year'] }} siswa</strong></span>
                            <span>{{ $share }}%</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 italic py-6 text-center">Belum ada data penempatan.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Rekap 1 Tahun: Asal Sekolah x 12 Bulan (Mirroring Sheet 1 Absen PKL.xlsx) --}}
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-2xs overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-sm font-extrabold text-gray-900">Rekap Siswa PKL per Asal Sekolah &amp; Bulan</h2>
                <p class="text-[11px] text-gray-500">Otomatis dihitung dari data peserta aktif setiap bulannya ({{ $periodLabel }}).</p>
            </div>
            <a href="{{ route('interns.index') }}" class="text-xs font-bold text-[#FF4D00] hover:underline">Lihat Semua Peserta →</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-left text-xs">
                <thead>
                    <tr class="bg-gray-50/80">
                        <th class="pl-5 pr-2 py-3 text-center text-[11px] font-bold uppercase text-gray-500 w-10">No</th>
                        <th class="px-3 py-3 text-[11px] font-bold uppercase text-gray-500 min-w-[200px]">Asal Sekolah / Instansi</th>
                        @foreach ($monthsList as $m)
                            <th class="px-2 py-3 text-center text-[11px] font-bold uppercase {{ $m['is_current'] ? 'bg-orange-50 text-[#FF4D00]' : 'text-gray-500' }}">
                                {{ $m['label'] }}
                            </th>
                        @endforeach
                        <th class="pl-3 pr-5 py-3 text-center text-[11px] font-bold uppercase text-gray-700 bg-gray-100/70">Total Siswa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($schoolMatrix as $idx => $row)
                        <tr class="hover:bg-orange-50/20 transition-colors">
                            <td class="pl-5 pr-2 py-3 text-center text-gray-400 font-semibold">{{ $idx + 1 }}</td>
                            <td class="px-3 py-3 font-bold text-gray-900">{{ $row['name'] }}</td>
                            @foreach ($monthsList as $mIdx => $m)
                                @php $val = $row['counts'][$mIdx] ?? 0; @endphp
                                <td class="px-2 py-3 text-center font-mono {{ $m['is_current'] ? 'bg-orange-50/40 font-bold text-[#FF4D00]' : ($val > 0 ? 'font-semibold text-gray-800' : 'text-gray-300') }}">
                                    {{ $val > 0 ? $val : '·' }}
                                </td>
                            @endforeach
                            <td class="pl-3 pr-5 py-3 text-center font-extrabold text-gray-900 bg-gray-50/70">{{ $row['unique_students'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="15" class="py-10 text-center text-xs text-gray-400">Belum ada peserta magang pada periode {{ $periodLabel }}.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if (count($schoolMatrix) > 0)
                    <tfoot>
                        <tr class="bg-gray-900 text-white font-bold">
                            <td colspan="2" class="pl-5 pr-3 py-3 text-xs uppercase tracking-wider">TOTAL AKTIF PER BULAN</td>
                            @foreach ($monthsList as $mIdx => $m)
                                <td class="px-2 py-3 text-center font-mono text-xs {{ $m['is_current'] ? 'text-amber-300' : '' }}">
                                    {{ $monthlyTotals[$mIdx] ?? 0 }}
                                </td>
                            @endforeach
                            <td class="pl-3 pr-5 py-3 text-center font-mono text-xs bg-black/30">{{ $kpi['total_year'] }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
