@extends('layouts.app')

@section('title', 'Data & Akun Mahasiswa')

@push('styles')
    <style>
        .mac-card {
            background: #ffffff;
            border-radius: 1.5rem;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.03), 0 2px 6px -1px rgba(0, 0, 0, 0.02);
        }
        .std-input {
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 0.75rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.75rem;
            color: #0f172a;
            outline: none;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }
        .std-input:hover {
            background-color: #ffffff;
        }
        .std-input:focus {
            background-color: #ffffff;
            border-color: #FF4D00;
            box-shadow: 0 0 0 3px rgba(255, 77, 0, 0.12);
        }
        .std-search {
            padding-left: 2.4rem !important;
        }
        /* Selaraskan tinggi Select2 & Flatpickr dengan toolbar filter */
        .std-toolbar .select2-container--default .select2-selection--single {
            height: 36px !important;
            border-radius: 0.75rem !important;
            border-color: #e2e8f0 !important;
            background-color: #f8fafc !important;
            display: flex !important;
            align-items: center !important;
        }
        .std-toolbar .select2-container--default .select2-selection--single .select2-selection__rendered {
            font-size: 0.75rem !important;
            line-height: 34px !important;
            padding-left: 0.75rem !important;
            padding-right: 1.75rem !important;
            color: #0f172a !important;
        }
        .std-toolbar .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 34px !important;
        }
        .std-checkbox {
            width: 1rem;
            height: 1rem;
            border-radius: 0.35rem;
            border: 1.5px solid #cbd5e1;
            accent-color: #FF4D00;
            cursor: pointer;
        }
    </style>
@endpush

@section('content')
@php
    $wisudaStatusLabels = [
        'draft' => 'Belum Mengunggah',
        'submitted' => 'Menunggu Review',
        'resubmitted' => 'Review Ulang',
        'revision_needed' => 'Perlu Revisi',
        'completed' => 'Selesai & Final',
    ];
    $ijazahStatusLabels = [
        'draft' => 'Belum Mengunggah',
        'submitted' => 'Menunggu Review',
        'resubmitted' => 'Review Ulang',
        'revision_needed' => 'Perlu Revisi',
        'verified_done' => 'Siap Diambil',
        'picked_up' => 'Sudah Diambil',
    ];
    $hasActiveFilters = request()->hasAny([
        'search', 'period_id', 'study_program_id', 'status',
        'graduation_date_range', 'graduated_month_from', 'graduated_month_to',
    ]);
    $advancedFilterCount = collect([
        request('study_program_id'),
        request('period_id'),
        request('status'),
    ])->filter(fn ($v) => $v !== null && $v !== '')->count();
@endphp

<div class="space-y-5 pb-12">
    {{-- ── Page Header (Apple macOS Toolbar Style — konsisten Master Pengguna) ── --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-4 border-b border-gray-200/80">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#FF4D00] to-amber-500 flex items-center justify-center text-white shadow-xs flex-shrink-0">
                <i data-lucide="graduation-cap" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Data &amp; Akun Mahasiswa</h1>
                <p class="text-xs sm:text-sm text-gray-500">
                    Kelola akun portal mahasiswa &amp; atur tahap Wisuda / Ijazah yang tampil di dashboard mereka
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
            <a href="{{ route('graduation.students.template') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-gray-700 bg-white hover:bg-gray-50 border border-gray-200 rounded-full shadow-2xs transition-all whitespace-nowrap">
                <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-emerald-600"></i>
                <span>Template Excel</span>
            </a>
            <button type="button" onclick="openImportModal()"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-full transition-all cursor-pointer whitespace-nowrap">
                <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                <span>Import Excel</span>
            </button>
            <a href="{{ route('graduation.students.create') }}"
                class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] rounded-full shadow-xs hover:shadow-md transition-all active:scale-[0.98] whitespace-nowrap">
                <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                <span>Tambah Mahasiswa</span>
            </a>
        </div>
    </div>

    {{-- Row errors from Excel import if any --}}
    @if(session('import_errors') && count(session('import_errors')) > 0)
        <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 text-xs text-amber-900">
            <div class="font-bold flex items-center gap-1.5 mb-1.5">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600"></i>
                <span>Beberapa baris dilewati saat import Excel:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 max-h-40 overflow-y-auto">
                @foreach(session('import_errors') as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ── Unified Main Card: Compact Filter Bar + Bulk Bar + Table + Footer Pagination ── --}}
    <div class="mac-card overflow-hidden">
        {{-- ── Modern 2-Tier Filter Bar (Baris Utama Lega + Panel Filter Lanjutan Collapsible) ── --}}
        <form method="GET" action="{{ route('graduation.students.index') }}" class="border-b border-gray-100">
            @if(request('per_page'))
                <input type="hidden" name="per_page" value="{{ $perPage }}">
            @endif

            {{-- Tier 1: Search Utama + Rentang Tanggal Lulus (Flatpickr) + Toggle Filter Lanjutan --}}
            <div class="px-5 py-4 flex flex-col lg:flex-row lg:items-center gap-2.5">
                {{-- Pencarian Lega --}}
                <div class="relative flex-1 min-w-0">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari berdasarkan NIM atau Nama Mahasiswa..."
                        class="std-input std-search w-full h-10 pr-4 text-xs sm:text-sm">
                </div>

                {{-- Kalender Flatpickr Rentang Tanggal Lulus --}}
                <div class="relative w-full lg:w-[270px] flex-shrink-0">
                    <i data-lucide="calendar" class="w-4 h-4 text-[#FF4D00] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none z-10"></i>
                    <input type="text" id="graduation_date_range" name="graduation_date_range"
                        value="{{ request('graduation_date_range') }}"
                        placeholder="Rentang tanggal lulus..."
                        class="std-input std-search w-full h-10 pr-3 text-xs cursor-pointer">
                </div>

                {{-- Tombol Filter Lanjutan + Cari + Reset --}}
                <div class="flex items-center gap-2 flex-shrink-0">
                    <button type="button" id="toggleAdvancedFilterBtn" onclick="toggleAdvancedFilters()"
                        class="inline-flex items-center gap-1.5 px-3.5 h-10 rounded-xl text-xs font-bold border transition-all cursor-pointer {{ $advancedFilterCount > 0 ? 'bg-orange-50 border-orange-200 text-[#FF4D00]' : 'bg-white hover:bg-gray-50 border-gray-200 text-gray-700' }}">
                        <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
                        <span>Filter</span>
                        @if($advancedFilterCount > 0)
                            <span class="px-1.5 py-0.5 rounded-md bg-[#FF4D00] text-white text-[10px] font-extrabold leading-none">
                                {{ $advancedFilterCount }}
                            </span>
                        @endif
                    </button>

                    <button type="submit"
                        class="inline-flex items-center gap-1.5 px-4 h-10 rounded-xl bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold shadow-2xs transition-all active:scale-[0.98] cursor-pointer">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        <span>Cari</span>
                    </button>

                    @if($hasActiveFilters)
                        <a href="{{ route('graduation.students.index') }}"
                            class="inline-flex items-center justify-center gap-1 px-3 h-10 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold transition-colors"
                            title="Reset semua filter">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            <span class="hidden sm:inline">Reset</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Tier 2: Panel Filter Lanjutan (Prodi, Periode, Status Akun — Select2 Lega 3 Kolom) --}}
            <div id="advancedFilterPanel" class="{{ $advancedFilterCount > 0 ? '' : 'hidden' }} px-5 py-4 bg-slate-50/70 border-t border-gray-100">
                <div class="std-toolbar grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div class="space-y-1.5">
                        <label for="filter_study_program_id" class="text-[11px] font-bold text-gray-600 flex items-center gap-1.5">
                            <i data-lucide="building-2" class="w-3.5 h-3.5 text-gray-400"></i>
                            <span>Program Studi</span>
                        </label>
                        <select id="filter_study_program_id" name="study_program_id" class="w-full text-xs">
                            <option value="">Semua Program Studi</option>
                            @foreach($programs as $prog)
                                <option value="{{ $prog->id }}" {{ request('study_program_id') == $prog->id ? 'selected' : '' }}>{{ $prog->full_label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="filter_period_id" class="text-[11px] font-bold text-gray-600 flex items-center gap-1.5">
                            <i data-lucide="calendar-range" class="w-3.5 h-3.5 text-gray-400"></i>
                            <span>Periode Semester</span>
                        </label>
                        <select id="filter_period_id" name="period_id" class="w-full text-xs">
                            <option value="">Semua Periode</option>
                            @foreach($periods as $p)
                                <option value="{{ $p->id }}" {{ request('period_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="filter_status" class="text-[11px] font-bold text-gray-600 flex items-center gap-1.5">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-gray-400"></i>
                            <span>Status Akun</span>
                        </label>
                        <select id="filter_status" name="status" class="w-full text-xs">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Akun Aktif</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Akun Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
        </form>

        {{-- ── Contextual Bulk Action Bar (Muncul tepat di atas tabel saat >= 1 mahasiswa dicentang) ── --}}
        <div id="bulkActionBar" class="hidden border-b border-orange-200/80 bg-gradient-to-r from-orange-50/90 via-amber-50/40 to-sky-50/80 px-5 py-3">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg bg-[#FF4D00] text-white text-xs font-extrabold">
                        <span id="selectedCount">0</span>&nbsp;dipilih
                    </span>
                    <span class="text-xs font-semibold text-gray-700">Atur tahap yang tampil di dashboard mahasiswa:</span>
                    <button type="button" onclick="clearSelection()"
                        class="text-[11px] font-bold text-gray-500 hover:text-gray-800 underline cursor-pointer">
                        Batal
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-white border border-orange-200/80 shadow-2xs">
                        <span class="px-2 text-[11px] font-extrabold text-orange-700">Wisuda:</span>
                        <button type="button" onclick="submitBulkStage('wisuda', 1)"
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#FF4D00] hover:bg-[#e64500] text-white text-[11px] font-bold transition-colors cursor-pointer">
                            <i data-lucide="eye" class="w-3 h-3"></i>
                            <span>Aktifkan</span>
                        </button>
                        <button type="button" onclick="submitBulkStage('wisuda', 0)"
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold transition-colors cursor-pointer">
                            <i data-lucide="eye-off" class="w-3 h-3"></i>
                            <span>Nonaktifkan</span>
                        </button>
                    </div>

                    <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-white border border-sky-200/80 shadow-2xs">
                        <span class="px-2 text-[11px] font-extrabold text-sky-700">Ijazah:</span>
                        <button type="button" onclick="submitBulkStage('ijazah', 1)"
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-[11px] font-bold transition-colors cursor-pointer">
                            <i data-lucide="eye" class="w-3 h-3"></i>
                            <span>Aktifkan</span>
                        </button>
                        <button type="button" onclick="submitBulkStage('ijazah', 0)"
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold transition-colors cursor-pointer">
                            <i data-lucide="eye-off" class="w-3 h-3"></i>
                            <span>Nonaktifkan</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Hidden Form for Bulk Stage Update --}}
        <form id="bulkStageForm" method="POST" action="{{ route('graduation.students.bulk-stage') }}" class="hidden">
            @csrf
            <input type="hidden" name="stage" id="bulkStageInput">
            <input type="hidden" name="enabled" id="bulkEnabledInput">
            <div id="bulkStudentIdsContainer"></div>
        </form>

        {{-- Table --}}
        <div class="overflow-x-auto">
            @if($students->count() > 0)
                <table class="min-w-full divide-y divide-gray-100 text-xs">
                    <thead>
                        <tr class="bg-gray-50/60 border-b border-gray-100 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                            <th class="pl-5 pr-2 py-3 text-left w-10">
                                <input type="checkbox" id="checkAllStudents" class="std-checkbox"
                                    title="Pilih semua mahasiswa di halaman ini">
                            </th>
                            <th class="px-3 py-3 text-left">Mahasiswa</th>
                            <th class="px-4 py-3 text-left">Prodi &amp; Periode</th>
                            <th class="px-4 py-3 text-left">Tanggal Lulus</th>
                            <th class="px-4 py-3 text-center">Tahap Wisuda</th>
                            <th class="px-4 py-3 text-center">Tahap Ijazah</th>
                            <th class="px-4 py-3 text-center">Akun</th>
                            <th class="pl-4 pr-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($students as $st)
                            @php
                                $initials = collect(explode(' ', $st->name))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                                    ->join('') ?: 'M';
                            @endphp
                            <tr class="hover:bg-orange-50/25 transition-colors student-row group">
                                <td class="pl-5 pr-2 py-3.5 align-middle">
                                    <input type="checkbox" value="{{ $st->id }}" class="std-checkbox student-checkbox">
                                </td>
                                <td class="px-3 py-3.5 align-middle">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-orange-100 to-amber-100 border border-orange-200/70 text-orange-700 font-bold text-xs flex items-center justify-center flex-shrink-0">
                                            {{ $initials }}
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('graduation.students.edit', $st) }}" class="text-xs sm:text-sm font-bold text-gray-900 group-hover:text-[#FF4D00] transition-colors truncate block">
                                                {{ $st->name }}
                                            </a>
                                            <div class="text-[11px] text-gray-500 mt-0.5">
                                                {{ $st->nim }}@if($st->phone) &bull; {{ $st->phone }}@endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 align-middle">
                                    <div class="font-semibold text-gray-800">{{ $st->studyProgram?->full_label ?? $st->degree_level }}</div>
                                    <div class="text-[11px] text-gray-400 mt-0.5">{{ $st->graduationPeriod?->name ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3.5 align-middle whitespace-nowrap">
                                    <span class="font-semibold text-gray-700">{{ $st->graduation_date?->format('d M Y') ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-center align-middle">
                                    <div class="inline-flex flex-col items-center gap-1">
                                        @if($st->canAccessWisuda())
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-50 text-[#FF4D00] border border-orange-200/80">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#FF4D00]"></span> Tampil
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-400 border border-gray-200/80">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Nonaktif
                                            </span>
                                        @endif
                                        <span class="text-[10px] font-semibold {{ $st->wisuda_status === 'completed' ? 'text-emerald-600' : ($st->wisuda_status === 'revision_needed' ? 'text-rose-600' : 'text-gray-400') }}">
                                            {{ $wisudaStatusLabels[$st->wisuda_status] ?? ucfirst($st->wisuda_status) }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-center align-middle">
                                    <div class="inline-flex flex-col items-center gap-1">
                                        @if($st->canAccessIjazah())
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200/80">
                                                <span class="w-1.5 h-1.5 rounded-full bg-sky-600"></span> Tampil
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-400 border border-gray-200/80">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Nonaktif
                                            </span>
                                        @endif
                                        <span class="text-[10px] font-semibold {{ in_array($st->ijazah_status, ['verified_done', 'picked_up']) ? 'text-emerald-600' : ($st->ijazah_status === 'revision_needed' ? 'text-rose-600' : 'text-gray-400') }}">
                                            {{ $ijazahStatusLabels[$st->ijazah_status] ?? ucfirst($st->ijazah_status) }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-center align-middle">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold {{ $st->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $st->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="pl-4 pr-6 py-3.5 text-right align-middle whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('graduation.students.edit', $st) }}"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-[11px] font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 transition-colors">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            <span>Edit</span>
                                        </a>
                                        <form method="POST" action="{{ route('graduation.students.reset-password', $st) }}"
                                            onsubmit="return confirm('Reset password {{ addslashes($st->name) }} kembali ke NIM ({{ $st->nim }})?')">
                                            @csrf
                                            <button type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-[11px] font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/70 transition-colors cursor-pointer"
                                                title="Reset Password kembali ke NIM">
                                                <i data-lucide="key-round" class="w-3.5 h-3.5"></i>
                                                <span>Reset PW</span>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('graduation.students.toggle', $st) }}">
                                            @csrf
                                            <button type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-[11px] font-semibold transition-colors cursor-pointer {{ $st->is_active ? 'text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200/70' : 'text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/70' }}">
                                                <span>{{ $st->is_active ? 'Blokir' : 'Aktifkan' }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- ── Table Footer: Per-Page & Info di Kiri, Pagination Selalu Tampil di Kanan ── --}}
                <div class="px-5 py-3.5 border-t border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-gray-500">
                    <div class="flex flex-wrap items-center gap-3">
                        <form method="GET" action="{{ route('graduation.students.index') }}" class="inline-flex items-center gap-2 m-0">
                            @foreach(request()->except(['per_page', 'page']) as $k => $v)
                                @if(!is_array($v) && $v !== null && $v !== '')
                                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                                @endif
                            @endforeach
                            <label for="footer_per_page" class="font-medium text-gray-500">Tampilkan</label>
                            <select name="per_page" id="footer_per_page" onchange="this.form.submit()"
                                class="px-2.5 py-1 text-xs font-bold text-gray-700 border border-gray-200 rounded-lg bg-white hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-[#FF4D00] cursor-pointer">
                                @foreach([25, 50, 100] as $opt)
                                    <option value="{{ $opt }}" {{ $perPage === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </form>

                        <span class="text-gray-300">|</span>
                        <span>
                            Menampilkan <strong class="text-gray-800">{{ $students->firstItem() }}–{{ $students->lastItem() }}</strong> dari <strong class="text-gray-800">{{ $students->total() }}</strong> mahasiswa
                        </span>
                    </div>

                    {{-- Pagination selalu tampil rapi di sisi kanan --}}
                    <div class="flex items-center justify-end gap-1.5">
                        @if($students->onFirstPage())
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-gray-200 bg-white text-gray-300 cursor-not-allowed">
                                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                            </span>
                        @else
                            <a href="{{ $students->previousPageUrl() }}"
                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 text-gray-600 transition-colors"
                                title="Halaman sebelumnya">
                                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                            </a>
                        @endif

                        @php
                            $startPage = max(1, $students->currentPage() - 2);
                            $endPage = min($students->lastPage(), $students->currentPage() + 2);
                        @endphp
                        @for($page = $startPage; $page <= $endPage; $page++)
                            @if($page === $students->currentPage())
                                <span class="inline-flex items-center justify-center min-w-[2rem] h-8 px-2.5 rounded-lg bg-[#FF4D00] text-white font-bold text-xs shadow-2xs">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $students->url($page) }}"
                                    class="inline-flex items-center justify-center min-w-[2rem] h-8 px-2.5 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 font-semibold text-xs transition-colors">
                                    {{ $page }}
                                </a>
                            @endif
                        @endfor

                        @if($students->hasMorePages())
                            <a href="{{ $students->nextPageUrl() }}"
                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 text-gray-600 transition-colors"
                                title="Halaman berikutnya">
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        @else
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-gray-200 bg-white text-gray-300 cursor-not-allowed">
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </span>
                        @endif
                    </div>
                </div>
            @else
                <div class="text-center py-14 px-6">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-gray-100 flex items-center justify-center text-gray-400 mb-3">
                        <i data-lucide="users" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900">Tidak ada data mahasiswa</h3>
                    <p class="mt-1 text-xs text-gray-500">Ubah filter pencarian/bulan lulus atau tambahkan akun mahasiswa baru.</p>
                    <div class="mt-5">
                        <a href="{{ route('graduation.students.create') }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold text-white bg-gradient-to-r from-[#FF4D00] to-amber-500 rounded-xl shadow-xs hover:shadow-md transition-all">
                            <i data-lucide="user-plus" class="w-4 h-4"></i>
                            <span>Tambah Mahasiswa</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ── Modal Import Excel ── --}}
<div id="importModal" class="hidden fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="mac-card max-w-lg w-full shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                </div>
                <h3 class="text-sm font-extrabold text-gray-900">Import Akun Mahasiswa via Excel</h3>
            </div>
            <button type="button" onclick="closeImportModal()" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('graduation.students.import') }}" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
            @csrf
            <div class="p-3.5 rounded-xl bg-sky-50 border border-sky-100 text-sky-900 space-y-1.5">
                <div class="font-bold">Ketentuan Import Excel:</div>
                <p>Kolom wajib: <strong>nim, nama, program_studi, jenjang, lulusan_semester, tanggal_lulus</strong>. Kolom opsional: <strong>no_hp, gender</strong>.</p>
                <p>Password awal otomatis menggunakan <strong>NIM</strong> (wajib diganti saat login pertama). Default akses portal: <strong>Wisuda Aktif</strong>, <strong>Ijazah Nonaktif</strong>.</p>
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-gray-700">Periode Default (opsional)</label>
                <select id="import_graduation_period_id" name="graduation_period_id" class="w-full text-xs">
                    <option value="">-- Ikuti kolom lulusan_semester di Excel --</option>
                    @foreach($periods as $p)
                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-gray-700">File Excel (.xlsx / .xls / .csv) <span class="text-rose-500">*</span></label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                    class="w-full text-xs border border-dashed border-gray-300 rounded-xl p-3 bg-gray-50 hover:bg-white transition-colors">
            </div>
            <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100">
                <button type="button" onclick="closeImportModal()"
                    class="px-4 py-2 text-xs font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl cursor-pointer">Batal</button>
                <button type="submit"
                    class="px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs cursor-pointer">
                    Mulai Import
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const checkAllBox = document.getElementById('checkAllStudents');
const rowCheckboxes = () => Array.from(document.querySelectorAll('.student-checkbox'));
const bulkBar = document.getElementById('bulkActionBar');
const selectedCountEl = document.getElementById('selectedCount');

function updateBulkBar() {
    const boxes = rowCheckboxes();
    const checked = boxes.filter(b => b.checked);
    selectedCountEl.textContent = checked.length;
    bulkBar.classList.toggle('hidden', checked.length === 0);

    if (checkAllBox) {
        checkAllBox.checked = boxes.length > 0 && checked.length === boxes.length;
        checkAllBox.indeterminate = checked.length > 0 && checked.length < boxes.length;
    }

    boxes.forEach(b => {
        b.closest('tr')?.classList.toggle('bg-orange-50/50', b.checked);
    });
}

if (checkAllBox) {
    checkAllBox.addEventListener('change', () => {
        rowCheckboxes().forEach(b => { b.checked = checkAllBox.checked; });
        updateBulkBar();
    });
}

document.addEventListener('change', (e) => {
    if (e.target.classList.contains('student-checkbox')) {
        updateBulkBar();
    }
});

function clearSelection() {
    rowCheckboxes().forEach(b => { b.checked = false; });
    updateBulkBar();
}

function submitBulkStage(stage, enabled) {
    const ids = rowCheckboxes().filter(b => b.checked).map(b => b.value);
    if (ids.length === 0) return;

    const stageLabel = stage === 'ijazah' ? 'Pengambilan Ijazah' : 'Pemberkasan Wisuda';
    const actionLabel = enabled ? 'MENGAKTIFKAN (menampilkan)' : 'MENONAKTIFKAN (menyembunyikan)';
    if (!confirm(`Yakin ingin ${actionLabel} tahap ${stageLabel} di dashboard portal untuk ${ids.length} mahasiswa terpilih?`)) {
        return;
    }

    document.getElementById('bulkStageInput').value = stage;
    document.getElementById('bulkEnabledInput').value = enabled ? '1' : '0';

    const container = document.getElementById('bulkStudentIdsContainer');
    container.innerHTML = '';
    ids.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'student_ids[]';
        input.value = id;
        container.appendChild(input);
    });

    document.getElementById('bulkStageForm').submit();
}

function toggleAdvancedFilters() {
    const panel = document.getElementById('advancedFilterPanel');
    const btn = document.getElementById('toggleAdvancedFilterBtn');
    if (!panel) return;
    const willOpen = panel.classList.contains('hidden');
    panel.classList.toggle('hidden', !willOpen);
    if (btn && {{ $advancedFilterCount }} === 0) {
        btn.classList.toggle('bg-orange-50', willOpen);
        btn.classList.toggle('border-orange-200', willOpen);
        btn.classList.toggle('text-[#FF4D00]', willOpen);
        btn.classList.toggle('bg-white', !willOpen);
        btn.classList.toggle('border-gray-200', !willOpen);
        btn.classList.toggle('text-gray-700', !willOpen);
    }
}

function openImportModal() {
    document.getElementById('importModal').classList.remove('hidden');
}
function closeImportModal() {
    document.getElementById('importModal').classList.add('hidden');
}
document.getElementById('importModal')?.addEventListener('click', (e) => {
    if (e.target.id === 'importModal') closeImportModal();
});
</script>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof flatpickr !== 'undefined') {
        flatpickr('#graduation_date_range', {
            mode: 'range',
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'd M Y',
            altInputClass: 'std-input std-search w-full h-10 pr-3 text-xs cursor-pointer',
            locale: 'id',
            placeholder: 'Rentang tanggal lulus...'
        });
    }

    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#filter_study_program_id').select2({ placeholder: 'Semua Program Studi', allowClear: true, width: '100%' });
        $('#filter_period_id').select2({ placeholder: 'Semua Periode', allowClear: true, width: '100%' });
        $('#filter_status').select2({ placeholder: 'Semua Status', allowClear: true, minimumResultsForSearch: Infinity, width: '100%' });
        $('#import_graduation_period_id').select2({
            placeholder: '-- Ikuti kolom lulusan_semester di Excel --',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#importModal')
        });
    }
});
</script>
@endpush
@endsection
