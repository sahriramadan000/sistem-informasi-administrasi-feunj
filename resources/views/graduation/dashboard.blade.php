@extends('layouts.app')

@section('title', 'Dashboard Wisuda & Pengambilan Ijazah')

@push('styles')
    <style>
        .mac-card {
            background: #ffffff;
            border-radius: 1.25rem;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 2px 12px -2px rgba(0, 0, 0, 0.03);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .mac-card-link:hover {
            border-color: rgba(254, 215, 170, 0.9);
            box-shadow: 0 8px 20px -4px rgba(255, 77, 0, 0.06);
        }
        .stage-metric-tile {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.625rem 0.85rem;
            border-radius: 0.85rem;
            border: 1px solid #f1f5f9;
            background: #f8fafc;
            transition: all 0.16s ease;
        }
        .stage-metric-tile:hover {
            background: #ffffff;
            border-color: #cbd5e1;
            box-shadow: 0 4px 10px -4px rgba(15, 23, 42, 0.07);
            transform: translateY(-1px);
        }
        .dash-period-wrap .select2-container--default .select2-selection--single {
            height: 38px !important;
            border-radius: 9999px !important;
            border-color: #e2e8f0 !important;
            background-color: #ffffff !important;
            display: flex !important;
            align-items: center !important;
        }
        .dash-period-wrap .select2-container--default .select2-selection--single .select2-selection__rendered {
            font-size: 0.75rem !important;
            font-weight: 600 !important;
            line-height: 36px !important;
            padding-left: 0.9rem !important;
            padding-right: 1.9rem !important;
            color: #1f2937 !important;
        }
        .dash-period-wrap .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
            right: 6px !important;
        }
    </style>
@endpush

@section('content')
@php
    $total = max(0, (int) $stats['students_total']);
    $activeAccounts = max(0, (int) ($stats['students_active'] ?? 0));
    $inactiveAccounts = max(0, $total - $activeAccounts);
    $wisudaTotal = max(0, (int) ($stats['wisuda_active_total'] ?? $total));
    $ijazahTotal = max(0, (int) ($stats['ijazah_active_total'] ?? 0));
    $onboardPct = $total > 0 ? (int) round(($stats['students_onboarded'] / $total) * 100) : 0;
    $wisudaDonePct = $wisudaTotal > 0 ? (int) round(($stats['wisuda_completed'] / $wisudaTotal) * 100) : 0;
    $ijazahDonePct = $ijazahTotal > 0 ? (int) round(($stats['ijazah_picked_up'] / $ijazahTotal) * 100) : 0;
    $periodQuery = $selectedPeriod ? ['period_id' => $selectedPeriod->id] : [];
    $gdriveUnsynced = (int) ($stats['sync_failed'] ?? 0) + (int) ($stats['sync_pending'] ?? 0);

@endphp

<div class="space-y-6 pb-10">
    {{-- ── Page Header (Apple macOS Toolbar Style — konsisten seluruh modul Wisuda & Ijazah) ── --}}
    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 pb-4 border-b border-gray-200/80">
        <div class="flex items-center gap-3.5 min-w-0">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#FF4D00] to-amber-500 flex items-center justify-center text-white shadow-xs flex-shrink-0">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
            </div>
            <div class="min-w-0">
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight truncate">Dashboard Wisuda &amp; Ijazah</h1>
                <p class="text-xs sm:text-sm text-gray-500 truncate">
                    Ringkasan pemberkasan lulusan
                    @if($selectedPeriod)
                        periode <strong class="text-gray-700">{{ $selectedPeriod->name }}</strong>
                    @else
                        untuk <strong class="text-gray-700">Semua Periode</strong>
                    @endif
                </p>
            </div>
        </div>

        <div class="flex flex-wrap xl:flex-nowrap items-center gap-2 flex-shrink-0">
            <form id="dashPeriodForm" method="GET" action="{{ route('graduation.dashboard') }}" class="dash-period-wrap w-[225px] flex-shrink-0">
                <select id="dash_period_id" name="period_id" class="w-full text-xs">
                    <option value="all" {{ !$selectedPeriod ? 'selected' : '' }}>Semua Periode</option>
                    @foreach($periods as $p)
                        <option value="{{ $p->id }}" {{ $selectedPeriod && $selectedPeriod->id === $p->id ? 'selected' : '' }}>
                            {{ $p->name }}{{ $p->is_active ? ' (Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </form>

            <a href="{{ route('graduation.verifications.export', $periodQuery) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 text-xs font-semibold shadow-2xs transition-all whitespace-nowrap">
                <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-emerald-600"></i>
                <span>Export Akreditasi</span>
            </a>

            <a href="{{ $portalUrl }}" target="_blank" rel="noopener"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] text-white text-xs font-bold shadow-xs hover:shadow-md transition-all active:scale-[0.98] whitespace-nowrap">
                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                <span>Portal Mahasiswa</span>
            </a>
        </div>
    </div>

    {{-- ── Zona 1: 4 Ringkasan Umum (Tanpa Duplikasi dengan Kartu Tahap 1 & 2) ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <a href="{{ route('graduation.students.index', $periodQuery) }}" class="mac-card mac-card-link p-5 flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-xs font-semibold text-gray-500">Total Lulusan</p>
                <p class="text-3xl font-extrabold text-gray-900 tracking-tight mt-1.5 tabular-nums">{{ number_format($total, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500 mt-1.5 truncate">{{ $onboardPct }}% sudah lengkapi profil</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-slate-700 to-slate-900 text-white flex items-center justify-center flex-shrink-0">
                <i data-lucide="users" class="w-5 h-5"></i>
            </div>
        </a>

        <a href="{{ route('graduation.students.index', array_merge(['status' => 'active'], $periodQuery)) }}" class="mac-card mac-card-link p-5 flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-xs font-semibold text-gray-500">Akun Portal Aktif</p>
                <p class="text-3xl font-extrabold text-gray-900 tracking-tight mt-1.5 tabular-nums">{{ number_format($activeAccounts, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500 mt-1.5 truncate">{{ number_format($inactiveAccounts, 0, ',', '.') }} akun nonaktif / selesai</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-500 text-white flex items-center justify-center flex-shrink-0">
                <i data-lucide="user-check" class="w-5 h-5"></i>
            </div>
        </a>

        <a href="{{ route('graduation.verifications.index', array_merge(['stage' => 'wisuda'], $periodQuery)) }}" class="mac-card mac-card-link p-5 flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-xs font-semibold text-gray-500">Sinkronisasi GDrive</p>
                @if($stats['sync_failed'] > 0)
                    <p class="text-3xl font-extrabold text-rose-600 tracking-tight mt-1.5 tabular-nums">{{ number_format($stats['sync_failed'], 0, ',', '.') }}</p>
                    <p class="text-xs text-rose-600 font-medium mt-1.5 truncate">Berkas gagal sync (klik cek)</p>
                @elseif($stats['sync_pending'] > 0)
                    <p class="text-3xl font-extrabold text-amber-600 tracking-tight mt-1.5 tabular-nums">{{ number_format($stats['sync_pending'], 0, ',', '.') }}</p>
                    <p class="text-xs text-amber-700 font-medium mt-1.5 truncate">Berkas dalam antrean sync</p>
                @else
                    <p class="text-2xl font-extrabold text-emerald-600 tracking-tight mt-2">Tersinkron</p>
                    <p class="text-xs text-gray-500 mt-2 truncate">Auto-sync berjalan tiap 1 menit</p>
                @endif
            </div>
            <div class="w-11 h-11 rounded-2xl {{ $stats['sync_failed'] > 0 ? 'bg-gradient-to-br from-rose-500 to-red-600' : ($stats['sync_pending'] > 0 ? 'bg-gradient-to-br from-amber-500 to-orange-500' : 'bg-gradient-to-br from-sky-500 to-blue-600') }} text-white flex items-center justify-center flex-shrink-0">
                <i data-lucide="{{ $stats['sync_failed'] > 0 ? 'cloud-off' : ($stats['sync_pending'] > 0 ? 'cloud-upload' : 'cloud-check') }}" class="w-5 h-5"></i>
            </div>
        </a>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('graduation.documents.index') }}" class="mac-card mac-card-link p-5 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-gray-500">Syarat Dokumen Aktif</p>
                    <p class="text-3xl font-extrabold text-gray-900 tracking-tight mt-1.5 tabular-nums">{{ number_format($stats['documents_total'], 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1.5 truncate">{{ $stats['study_programs'] }} Prodi &bull; {{ $stats['active_periods'] }} Periode aktif</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#FF4D00] to-amber-500 text-white flex items-center justify-center flex-shrink-0">
                    <i data-lucide="file-check-2" class="w-5 h-5"></i>
                </div>
            </a>
        @else
            <a href="{{ route('graduation.verifications.export', $periodQuery) }}" class="mac-card mac-card-link p-5 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-gray-500">Cakupan Master Data</p>
                    <p class="text-3xl font-extrabold text-gray-900 tracking-tight mt-1.5 tabular-nums">{{ number_format($stats['study_programs'], 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1.5 truncate">Program Studi &bull; {{ $stats['documents_total'] }} syarat</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#FF4D00] to-amber-500 text-white flex items-center justify-center flex-shrink-0">
                    <i data-lucide="building-2" class="w-5 h-5"></i>
                </div>
            </a>
        @endif
    </div>

    {{-- ── Zona 2: Ringkasan Progres 2 Tahap (Compact Modern Cards, Simetris 50:50) ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        {{-- Tahap 1: Pemberkasan Wisuda --}}
        <div class="mac-card p-5 space-y-3.5 flex flex-col justify-between">
                {{-- Header Compact 1 Baris --}}
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-orange-50 border border-orange-200/70 text-[#FF4D00] flex items-center justify-center flex-shrink-0">
                            <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <h2 class="text-sm font-extrabold text-gray-900 truncate">Pemberkasan Wisuda</h2>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-orange-50 text-[#FF4D00] border border-orange-200/70 whitespace-nowrap">Tahap 1</span>
                            </div>
                            <p class="text-[11px] text-gray-500 mt-0.5">{{ number_format($wisudaTotal, 0, ',', '.') }} peserta aktif &bull; <strong class="text-gray-700">{{ $wisudaDonePct }}%</strong> selesai</p>
                        </div>
                    </div>
                    <a href="{{ route('graduation.verifications.index', array_merge(['stage' => 'wisuda'], $periodQuery)) }}"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-orange-50 hover:bg-[#FF4D00] text-[#FF4D00] hover:text-white text-[11px] font-bold transition-colors whitespace-nowrap flex-shrink-0">
                        <span>Buka</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>

                {{-- Slim Completion Progress Bar (sesuai persentase Selesai & Final) --}}
                <div class="space-y-1">
                    <div class="w-full h-2 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-[#FF4D00] to-amber-500 transition-all"
                            style="width: {{ $wisudaDonePct }}%"></div>
                    </div>
                    <div class="flex items-center justify-between text-[10px] text-gray-400 font-medium">
                        <span>Progres finalisasi ({{ $stats['wisuda_completed'] }}/{{ $wisudaTotal }})</span>
                        <span>{{ $wisudaDonePct }}%</span>
                    </div>
                </div>

                {{-- Compact Horizontal 2x2 Status Pills --}}
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('graduation.verifications.index', array_merge(['stage' => 'wisuda', 'status' => 'needs_review'], $periodQuery)) }}" class="stage-metric-tile group">
                        <span class="text-xs font-semibold text-gray-600 group-hover:text-gray-900 flex items-center gap-2 truncate">
                            <span class="w-2 h-2 rounded-full bg-[#FF4D00] flex-shrink-0"></span>
                            <span class="truncate">Perlu Review</span>
                        </span>
                        <span class="text-sm font-extrabold {{ $stats['wisuda_pending'] > 0 ? 'text-[#FF4D00]' : 'text-gray-900' }} tabular-nums flex-shrink-0">{{ $stats['wisuda_pending'] }}</span>
                    </a>
                    <a href="{{ route('graduation.verifications.index', array_merge(['stage' => 'wisuda', 'status' => 'revision_needed'], $periodQuery)) }}" class="stage-metric-tile group">
                        <span class="text-xs font-semibold text-gray-600 group-hover:text-gray-900 flex items-center gap-2 truncate">
                            <span class="w-2 h-2 rounded-full bg-rose-500 flex-shrink-0"></span>
                            <span class="truncate">Perlu Revisi</span>
                        </span>
                        <span class="text-sm font-extrabold {{ $stats['wisuda_revision'] > 0 ? 'text-rose-600' : 'text-gray-900' }} tabular-nums flex-shrink-0">{{ $stats['wisuda_revision'] }}</span>
                    </a>
                    <a href="{{ route('graduation.verifications.index', array_merge(['stage' => 'wisuda', 'status' => 'draft'], $periodQuery)) }}" class="stage-metric-tile group">
                        <span class="text-xs font-semibold text-gray-600 group-hover:text-gray-900 flex items-center gap-2 truncate">
                            <span class="w-2 h-2 rounded-full bg-slate-300 flex-shrink-0"></span>
                            <span class="truncate">Belum Lengkap</span>
                        </span>
                        <span class="text-sm font-extrabold text-gray-900 tabular-nums flex-shrink-0">{{ $stats['wisuda_draft'] }}</span>
                    </a>
                    <a href="{{ route('graduation.verifications.index', array_merge(['stage' => 'wisuda', 'status' => 'completed'], $periodQuery)) }}" class="stage-metric-tile group">
                        <span class="text-xs font-semibold text-gray-600 group-hover:text-gray-900 flex items-center gap-2 truncate">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0"></span>
                            <span class="truncate">Selesai &amp; Final</span>
                        </span>
                        <span class="text-sm font-extrabold {{ $stats['wisuda_completed'] > 0 ? 'text-emerald-600' : 'text-gray-900' }} tabular-nums flex-shrink-0">{{ $stats['wisuda_completed'] }}</span>
                    </a>
                </div>
        </div>

        {{-- Tahap 2: Pengambilan Ijazah --}}
        <div class="mac-card p-5 space-y-3.5 flex flex-col justify-between">
                {{-- Header Compact 1 Baris --}}
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-sky-50 border border-sky-200/70 text-sky-600 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="award" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <h2 class="text-sm font-extrabold text-gray-900 truncate">Pengambilan Ijazah</h2>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-sky-50 text-sky-700 border border-sky-200/70 whitespace-nowrap">Tahap 2</span>
                            </div>
                            <p class="text-[11px] text-gray-500 mt-0.5">{{ number_format($ijazahTotal, 0, ',', '.') }} peserta aktif &bull; <strong class="text-gray-700">{{ $ijazahDonePct }}%</strong> sudah diambil</p>
                        </div>
                    </div>
                    <a href="{{ route('graduation.verifications.index', array_merge(['stage' => 'ijazah'], $periodQuery)) }}"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-sky-50 hover:bg-sky-600 text-sky-700 hover:text-white text-[11px] font-bold transition-colors whitespace-nowrap flex-shrink-0">
                        <span>Buka</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>

                {{-- Slim Completion Progress Bar (sesuai persentase Sudah Diambil) --}}
                <div class="space-y-1">
                    <div class="w-full h-2 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-sky-500 to-blue-600 transition-all"
                            style="width: {{ $ijazahDonePct }}%"></div>
                    </div>
                    <div class="flex items-center justify-between text-[10px] text-gray-400 font-medium">
                        <span>Progres pengambilan ({{ $stats['ijazah_picked_up'] }}/{{ $ijazahTotal }})</span>
                        <span>{{ $ijazahDonePct }}%</span>
                    </div>
                </div>

                {{-- Compact Horizontal 2x2 Status Pills --}}
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('graduation.verifications.index', array_merge(['stage' => 'ijazah', 'status' => 'needs_review'], $periodQuery)) }}" class="stage-metric-tile group">
                        <span class="text-xs font-semibold text-gray-600 group-hover:text-gray-900 flex items-center gap-2 truncate">
                            <span class="w-2 h-2 rounded-full bg-[#FF4D00] flex-shrink-0"></span>
                            <span class="truncate">Perlu Review</span>
                        </span>
                        <span class="text-sm font-extrabold {{ $stats['ijazah_pending'] > 0 ? 'text-[#FF4D00]' : 'text-gray-900' }} tabular-nums flex-shrink-0">{{ $stats['ijazah_pending'] }}</span>
                    </a>
                    <a href="{{ route('graduation.verifications.index', array_merge(['stage' => 'ijazah', 'status' => 'revision_needed'], $periodQuery)) }}" class="stage-metric-tile group">
                        <span class="text-xs font-semibold text-gray-600 group-hover:text-gray-900 flex items-center gap-2 truncate">
                            <span class="w-2 h-2 rounded-full bg-rose-500 flex-shrink-0"></span>
                            <span class="truncate">Perlu Revisi</span>
                        </span>
                        <span class="text-sm font-extrabold {{ $stats['ijazah_revision'] > 0 ? 'text-rose-600' : 'text-gray-900' }} tabular-nums flex-shrink-0">{{ $stats['ijazah_revision'] }}</span>
                    </a>
                    <a href="{{ route('graduation.verifications.index', array_merge(['stage' => 'ijazah', 'status' => 'verified_done'], $periodQuery)) }}" class="stage-metric-tile group">
                        <span class="text-xs font-semibold text-gray-600 group-hover:text-gray-900 flex items-center gap-2 truncate">
                            <span class="w-2 h-2 rounded-full bg-sky-500 flex-shrink-0"></span>
                            <span class="truncate">Siap Diambil</span>
                        </span>
                        <span class="text-sm font-extrabold {{ $stats['ijazah_ready'] > 0 ? 'text-sky-600' : 'text-gray-900' }} tabular-nums flex-shrink-0">{{ $stats['ijazah_ready'] }}</span>
                    </a>
                    <a href="{{ route('graduation.verifications.index', array_merge(['stage' => 'ijazah', 'status' => 'picked_up'], $periodQuery)) }}" class="stage-metric-tile group">
                        <span class="text-xs font-semibold text-gray-600 group-hover:text-gray-900 flex items-center gap-2 truncate">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0"></span>
                            <span class="truncate">Sudah Diambil</span>
                        </span>
                        <span class="text-sm font-extrabold {{ $stats['ijazah_picked_up'] > 0 ? 'text-emerald-600' : 'text-gray-900' }} tabular-nums flex-shrink-0">{{ $stats['ijazah_picked_up'] }}</span>
                    </a>
                </div>
        </div>
    </div>

    {{-- ── Zona 3: Antrean Verifikasi Masuk ── --}}
    <div class="mac-card overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-extrabold text-gray-900">Antrean Verifikasi Masuk</h2>
                <p class="text-xs text-gray-500 mt-0.5">Berkas terbaru yang menunggu pemeriksaan petugas.</p>
            </div>
            <a href="{{ route('graduation.verifications.index', array_merge(['stage' => $stats['wisuda_pending'] > 0 ? 'wisuda' : 'ijazah'], $periodQuery)) }}"
                class="text-xs font-bold text-[#FF4D00] hover:underline whitespace-nowrap">
                Lihat Semua &rarr;
            </a>
        </div>

        @if($priorityQueue->isEmpty())
            <div class="p-10 text-center flex flex-col items-center justify-center">
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                    <i data-lucide="check-check" class="w-5 h-5"></i>
                </div>
                <p class="text-sm font-bold text-gray-900">Tidak ada antrean menunggu</p>
                <p class="text-xs text-gray-500 mt-1">Semua berkas masuk pada periode ini sudah diperiksa.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 text-xs">
                    <thead class="bg-gray-50/70">
                        <tr class="text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                            <th class="px-6 py-3">Mahasiswa</th>
                            <th class="px-4 py-3">Program Studi</th>
                            <th class="px-4 py-3">Tahap</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($priorityQueue as $stu)
                            @php
                                $needWisuda = $stu->canAccessWisuda() && in_array($stu->wisuda_status, [\App\Models\Student::WISUDA_SUBMITTED, \App\Models\Student::WISUDA_RESUBMITTED], true);
                                $needIjazah = $stu->canAccessIjazah() && in_array($stu->ijazah_status, [\App\Models\Student::IJAZAH_SUBMITTED, \App\Models\Student::IJAZAH_RESUBMITTED], true);
                                $stageTarget = $needWisuda ? 'wisuda' : 'ijazah';
                                $isResub = ($needWisuda && $stu->wisuda_status === \App\Models\Student::WISUDA_RESUBMITTED)
                                    || ($needIjazah && $stu->ijazah_status === \App\Models\Student::IJAZAH_RESUBMITTED);
                            @endphp
                            <tr class="hover:bg-gray-50/70 transition-colors">
                                <td class="px-6 py-3.5">
                                    <div class="font-bold text-gray-900">{{ $stu->name }}</div>
                                    <div class="text-[11px] text-gray-500 font-mono">{{ $stu->nim }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-gray-700">
                                    <div class="font-medium">{{ $stu->studyProgram?->full_label ?? '-' }}</div>
                                    <div class="text-[11px] text-gray-400">{{ $stu->updated_at?->diffForHumans() }}</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @if($needWisuda)
                                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-orange-50 text-orange-700">Wisuda</span>
                                        @endif
                                        @if($needIjazah)
                                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-sky-50 text-sky-700">Ijazah</span>
                                        @endif
                                        @if($isResub)
                                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700">Perbaikan</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <a href="{{ route('graduation.verifications.show', ['student' => $stu->id, 'stage' => $stageTarget]) }}"
                                        class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-xl bg-gray-900 hover:bg-[#FF4D00] text-white text-xs font-bold transition-colors">
                                        Periksa &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- ── Zona 4: Sebaran & Progres per Program Studi ── --}}
    <div class="mac-card overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-gray-900">Rekap per Program Studi</h2>
                <p class="text-xs text-gray-500 mt-0.5">Perbandingan kelengkapan berkas wisuda dan pengambilan ijazah tiap prodi.</p>
            </div>
            <span class="text-xs font-semibold text-gray-500">{{ $prodiBreakdown->count() }} Prodi</span>
        </div>

        @if($prodiBreakdown->isEmpty())
            <div class="p-8 text-center">
                <p class="text-xs font-semibold text-gray-500">Belum ada data mahasiswa pada periode ini.</p>
                <a href="{{ route('graduation.students.index') }}" class="inline-flex items-center gap-1.5 mt-3 px-4 py-2 rounded-xl bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold">
                    Import Data Mahasiswa
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 text-xs">
                    <thead class="bg-gray-50/70">
                        <tr class="text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                            <th class="px-6 py-3">Program Studi</th>
                            <th class="px-4 py-3 text-center">Lulusan</th>
                            <th class="px-4 py-3 text-center">Wisuda Final</th>
                            <th class="px-4 py-3 text-center">Ijazah Diambil</th>
                            <th class="px-6 py-3 w-52">Progres Wisuda</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($prodiBreakdown as $row)
                            <tr class="hover:bg-gray-50/60 transition-colors">
                                <td class="px-6 py-3.5 font-semibold text-gray-900">{{ $row['name'] }}</td>
                                <td class="px-4 py-3.5 text-center font-bold text-gray-700 tabular-nums">{{ $row['total'] }}</td>
                                <td class="px-4 py-3.5 text-center font-bold text-orange-600 tabular-nums">{{ $row['wisuda_done'] }}</td>
                                <td class="px-4 py-3.5 text-center font-bold text-emerald-600 tabular-nums">{{ $row['ijazah_done'] }}</td>
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-2.5">
                                        <div class="flex-1 h-2 rounded-full bg-gray-100 overflow-hidden">
                                            <div class="h-full rounded-full bg-[#FF4D00]" style="width: {{ $row['wisuda_pct'] }}%"></div>
                                        </div>
                                        <span class="text-[11px] font-bold text-gray-600 tabular-nums w-9 text-right">{{ $row['wisuda_pct'] }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#dash_period_id').select2({
            minimumResultsForSearch: 6,
            width: '100%'
        }).on('change', function() {
            document.getElementById('dashPeriodForm').submit();
        });
    }
});
</script>
@endpush
@endsection
