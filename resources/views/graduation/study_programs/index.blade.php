@extends('layouts.app')

@section('title', 'Master Program Studi')

@push('styles')
    <style>
        .mac-card {
            background: #ffffff;
            border-radius: 1.5rem;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.03), 0 2px 6px -1px rgba(0, 0, 0, 0.02);
        }
        .prodi-input {
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 0.75rem;
            padding: 0.55rem 0.85rem;
            font-size: 0.75rem;
            color: #0f172a;
            outline: none;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }
        .prodi-input:hover {
            background-color: #ffffff;
        }
        .prodi-input:focus {
            background-color: #ffffff;
            border-color: #FF4D00;
            box-shadow: 0 0 0 3px rgba(255, 77, 0, 0.12);
        }
        .prodi-search {
            padding-left: 2.4rem !important;
        }
        .prodi-toolbar .select2-container--default .select2-selection--single,
        .prodi-modal-form .select2-container--default .select2-selection--single {
            height: 40px !important;
            border-radius: 0.75rem !important;
            border: 1px solid #e2e8f0 !important;
            background-color: #f8fafc !important;
            display: flex !important;
            align-items: center !important;
        }
        .prodi-toolbar .select2-container--default .select2-selection--single {
            height: 36px !important;
            background-color: #ffffff !important;
        }
        .prodi-toolbar .select2-container--default .select2-selection--single .select2-selection__rendered,
        .prodi-modal-form .select2-container--default .select2-selection--single .select2-selection__rendered {
            font-size: 0.75rem !important;
            line-height: 38px !important;
            padding-left: 0.85rem !important;
            padding-right: 1.9rem !important;
            color: #0f172a !important;
        }
        .prodi-toolbar .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 34px !important;
        }
        .prodi-toolbar .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 34px !important;
        }
        .prodi-modal-form .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px !important;
        }
        .prodi-modal-form .prodi-input {
            height: 40px;
        }
    </style>
@endpush

@section('content')
@php
    $hasActiveFilters = request()->hasAny(['search', 'degree_label', 'status']);
    $advancedFilterCount = collect([request('degree_label'), request('status')])
        ->filter(fn ($v) => $v !== null && $v !== '')
        ->count();
@endphp

<div class="space-y-5 pb-12">
    {{-- ── Page Header (Apple macOS Toolbar Style — konsisten seluruh modul Wisuda & Ijazah) ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-gray-200/80">
        <div class="flex items-center gap-3.5 min-w-0">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#FF4D00] to-amber-500 flex items-center justify-center text-white shadow-xs flex-shrink-0">
                <i data-lucide="building-2" class="w-5 h-5"></i>
            </div>
            <div class="min-w-0">
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight truncate">Master Program Studi</h1>
                <p class="text-xs sm:text-sm text-gray-500">
                    Kelola program studi untuk pengelompokan mahasiswa, filter verifikasi, rekap akreditasi, &amp; sub-folder Google Drive
                </p>
            </div>
        </div>

        <button type="button" onclick="openProgramModal()"
            class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] rounded-full shadow-xs hover:shadow-md transition-all active:scale-[0.98] cursor-pointer whitespace-nowrap self-start sm:self-auto">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Program Studi</span>
        </button>
    </div>

    {{-- ── Unified Main Card: 2-Tier Filter + Table + Footer Pagination ── --}}
    <div class="mac-card overflow-hidden">
        {{-- 2-Tier Filter Bar --}}
        <form method="GET" action="{{ route('graduation.study-programs.index') }}" class="border-b border-gray-100">
            @if(request('per_page'))
                <input type="hidden" name="per_page" value="{{ $perPage }}">
            @endif

            <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center gap-2.5">
                <div class="relative flex-1 min-w-0">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama program studi, kode, atau jenjang (D3/D4/S1/S2/S3)..."
                        class="prodi-input prodi-search w-full h-10 pr-4 text-xs sm:text-sm">
                </div>

                <div class="flex items-center gap-2 flex-shrink-0">
                    <button type="button" id="toggleProdiFilterBtn" onclick="toggleProdiFilters()"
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
                        <a href="{{ route('graduation.study-programs.index') }}"
                            class="inline-flex items-center justify-center gap-1 px-3 h-10 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold transition-colors"
                            title="Reset filter">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            <span class="hidden sm:inline">Reset</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Panel Filter Lanjutan --}}
            <div id="prodiFilterPanel" class="{{ $advancedFilterCount > 0 ? '' : 'hidden' }} px-5 py-4 bg-slate-50/70 border-t border-gray-100">
                <div class="prodi-toolbar grid grid-cols-1 sm:grid-cols-2 gap-3.5 max-w-2xl">
                    <div class="space-y-1.5">
                        <label for="filter_degree_label" class="text-[11px] font-bold text-gray-600 flex items-center gap-1.5">
                            <i data-lucide="graduation-cap" class="w-3.5 h-3.5 text-gray-400"></i>
                            <span>Jenjang</span>
                        </label>
                        <select id="filter_degree_label" name="degree_label" class="w-full text-xs">
                            <option value="">Semua Jenjang</option>
                            @foreach(['D3', 'D4', 'S1', 'S2', 'S3'] as $deg)
                                <option value="{{ $deg }}" {{ request('degree_label') === $deg ? 'selected' : '' }}>{{ $deg }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="filter_prodi_status" class="text-[11px] font-bold text-gray-600 flex items-center gap-1.5">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-gray-400"></i>
                            <span>Status Program Studi</span>
                        </label>
                        <select id="filter_prodi_status" name="status" class="w-full text-xs">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
        </form>

        {{-- Table --}}
        <div class="overflow-x-auto">
            @if($programs->count() > 0)
                <table class="min-w-full divide-y divide-gray-100 text-xs">
                    <thead>
                        <tr class="bg-gray-50/60 border-b border-gray-100 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                            <th class="pl-6 pr-4 py-3 text-left">Program Studi</th>
                            <th class="px-4 py-3 text-left">Kode Prodi</th>
                            <th class="px-4 py-3 text-center">Mahasiswa</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="pl-4 pr-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($programs as $program)
                            @php
                                $degStyle = match($program->degree_label) {
                                    'D3', 'D4' => 'from-sky-50 to-blue-50 border-sky-200/80 text-sky-700',
                                    'S2', 'S3' => 'from-emerald-50 to-teal-50 border-emerald-200/80 text-emerald-700',
                                    default => 'from-orange-50 to-amber-50 border-orange-200/80 text-[#FF4D00]',
                                };
                            @endphp
                            <tr class="hover:bg-orange-50/25 transition-colors group">
                                <td class="pl-6 pr-4 py-3.5 align-middle">
                                    <div class="flex items-center gap-3">
                                        <span class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $degStyle }} border font-extrabold text-xs flex items-center justify-center flex-shrink-0">
                                            {{ $program->degree_label }}
                                        </span>
                                        <div class="min-w-0">
                                            <div class="text-xs sm:text-sm font-bold text-gray-900 group-hover:text-[#FF4D00] transition-colors truncate">
                                                {{ $program->name }}
                                            </div>
                                            @if($program->educationLevel)
                                                <div class="text-[11px] text-gray-400 mt-0.5">
                                                    Jenjang: {{ $program->educationLevel->name }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 align-middle whitespace-nowrap">
                                    @if($program->code)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-bold text-[11px]">
                                            {{ $program->code }}
                                        </span>
                                    @else
                                        <span class="text-gray-300">&mdash;</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-center align-middle">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-bold text-[11px]">
                                        <i data-lucide="users" class="w-3 h-3 text-slate-500"></i>
                                        {{ number_format($program->students_count) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-center align-middle">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold {{ $program->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $program->is_active ? 'bg-emerald-500' : 'bg-gray-400' }}"></span>
                                        {{ $program->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="pl-4 pr-6 py-3.5 text-right align-middle whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick='openProgramModal(@json($program))'
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-[11px] font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 transition-colors cursor-pointer">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            <span>Edit</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- ── Table Footer: Per-Page & Info di Kiri, Pagination Selalu Tampil di Kanan ── --}}
                <div class="px-5 py-3.5 border-t border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-gray-500">
                    <div class="flex flex-wrap items-center gap-3">
                        <form method="GET" action="{{ route('graduation.study-programs.index') }}" class="inline-flex items-center gap-2 m-0">
                            @foreach(request()->except(['per_page', 'page']) as $k => $v)
                                @if(!is_array($v) && $v !== null && $v !== '')
                                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                                @endif
                            @endforeach
                            <label for="prodi_per_page" class="font-medium text-gray-500">Tampilkan</label>
                            <select name="per_page" id="prodi_per_page" onchange="this.form.submit()"
                                class="px-2.5 py-1 text-xs font-bold text-gray-700 border border-gray-200 rounded-lg bg-white hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-[#FF4D00] cursor-pointer">
                                @foreach([15, 25, 50] as $opt)
                                    <option value="{{ $opt }}" {{ $perPage === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </form>

                        <span class="text-gray-300">|</span>
                        <span>
                            Menampilkan <strong class="text-gray-800">{{ $programs->firstItem() }}–{{ $programs->lastItem() }}</strong> dari <strong class="text-gray-800">{{ $programs->total() }}</strong> program studi
                        </span>
                    </div>

                    <div class="flex items-center justify-end gap-1.5">
                        @if($programs->onFirstPage())
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-gray-200 bg-white text-gray-300 cursor-not-allowed">
                                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                            </span>
                        @else
                            <a href="{{ $programs->previousPageUrl() }}"
                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 text-gray-600 transition-colors">
                                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                            </a>
                        @endif

                        @php
                            $startPage = max(1, $programs->currentPage() - 2);
                            $endPage = min($programs->lastPage(), $programs->currentPage() + 2);
                        @endphp
                        @for($page = $startPage; $page <= $endPage; $page++)
                            @if($page === $programs->currentPage())
                                <span class="inline-flex items-center justify-center min-w-[2rem] h-8 px-2.5 rounded-lg bg-[#FF4D00] text-white font-bold text-xs shadow-2xs">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $programs->url($page) }}"
                                    class="inline-flex items-center justify-center min-w-[2rem] h-8 px-2.5 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 font-semibold text-xs transition-colors">
                                    {{ $page }}
                                </a>
                            @endif
                        @endfor

                        @if($programs->hasMorePages())
                            <a href="{{ $programs->nextPageUrl() }}"
                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 text-gray-600 transition-colors">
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
                        <i data-lucide="building-2" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900">Tidak ada data program studi</h3>
                    <p class="mt-1 text-xs text-gray-500">Ubah filter pencarian atau tambahkan program studi baru.</p>
                    <div class="mt-5">
                        <button type="button" onclick="openProgramModal()"
                            class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold text-white bg-gradient-to-r from-[#FF4D00] to-amber-500 rounded-xl shadow-xs hover:shadow-md transition-all cursor-pointer">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span>Tambah Program Studi</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ── Modal Create / Edit Program Studi ── --}}
<div id="programModal" class="hidden fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="mac-card max-w-md w-full shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#FF4D00] to-amber-500 text-white flex items-center justify-center shadow-xs">
                    <i data-lucide="building-2" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 id="programModalTitle" class="text-sm font-extrabold text-gray-900">Tambah Program Studi</h3>
                    <p class="text-[11px] text-gray-500">Atur jenjang, kode, dan nama program studi</p>
                </div>
            </div>
            <button type="button" onclick="closeProgramModal()" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="programForm" method="POST" action="{{ route('graduation.study-programs.store') }}" class="prodi-modal-form p-6 space-y-4 text-xs">
            @csrf
            <input type="hidden" id="programMethod" name="_method" value="POST">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                <div>
                    <label for="p_code" class="block text-xs font-semibold text-gray-700 mb-1.5">Kode Prodi</label>
                    <input type="text" name="code" id="p_code" placeholder="Mis. S1-MNJ" class="prodi-input w-full">
                </div>
                <div>
                    <label for="p_degree" class="block text-xs font-semibold text-gray-700 mb-1.5">
                        Jenjang <span class="text-rose-500">*</span>
                    </label>
                    <select name="degree_label" id="p_degree" required class="w-full text-xs">
                        <option value="D3">D3</option>
                        <option value="D4">D4</option>
                        <option value="S1" selected>S1</option>
                        <option value="S2">S2</option>
                        <option value="S3">S3</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="p_name" class="block text-xs font-semibold text-gray-700 mb-1.5">
                    Nama Program Studi <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="name" id="p_name" required placeholder="Mis. Manajemen" class="prodi-input w-full">
            </div>

            @if($educationLevels->isNotEmpty())
                <div>
                    <label for="p_level" class="block text-xs font-semibold text-gray-700 mb-1.5">Relasi Master Jenjang <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <select name="education_level_id" id="p_level" class="w-full text-xs">
                        <option value="">-- Tidak dihubungkan --</option>
                        @foreach($educationLevels as $lvl)
                            <option value="{{ $lvl->id }}">{{ $lvl->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <label class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-50 border border-gray-200/80 hover:border-orange-200 hover:bg-orange-50/40 transition-colors cursor-pointer">
                <input type="checkbox" name="is_active" id="p_active" value="1" checked class="h-4 w-4 rounded border-gray-300 text-[#FF4D00] focus:ring-[#FF4D00] cursor-pointer">
                <div>
                    <div class="text-xs font-bold text-gray-900">Program Studi Aktif</div>
                    <div class="text-[11px] text-gray-500">Tampilkan pada pilihan program studi mahasiswa &amp; filter</div>
                </div>
            </label>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeProgramModal()"
                    class="px-4 py-2 text-xs font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="inline-flex items-center gap-1.5 px-5 py-2 text-xs font-bold text-white bg-[#FF4D00] hover:bg-[#e64500] rounded-xl shadow-xs transition-colors cursor-pointer">
                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                    <span>Simpan Program Studi</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleProdiFilters() {
    const panel = document.getElementById('prodiFilterPanel');
    const btn = document.getElementById('toggleProdiFilterBtn');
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

function openProgramModal(data = null) {
    const modal = document.getElementById('programModal');
    const form = document.getElementById('programForm');
    const method = document.getElementById('programMethod');
    const title = document.getElementById('programModalTitle');

    if (data) {
        title.textContent = 'Edit Program Studi';
        form.action = "{{ url('graduation/study-programs') }}/" + data.id;
        method.value = 'PUT';
        document.getElementById('p_code').value = data.code || '';
        document.getElementById('p_degree').value = data.degree_label || 'S1';
        document.getElementById('p_name').value = data.name || '';
        if (document.getElementById('p_level')) {
            document.getElementById('p_level').value = data.education_level_id || '';
        }
        document.getElementById('p_active').checked = !!data.is_active;
    } else {
        title.textContent = 'Tambah Program Studi';
        form.action = "{{ route('graduation.study-programs.store') }}";
        method.value = 'POST';
        form.reset();
        document.getElementById('p_degree').value = 'S1';
        document.getElementById('p_active').checked = true;
    }
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#p_degree').trigger('change');
        if ($('#p_level').length) $('#p_level').trigger('change');
    }
    modal.classList.remove('hidden');
}

function closeProgramModal() {
    document.getElementById('programModal').classList.add('hidden');
}

document.getElementById('programModal')?.addEventListener('click', (e) => {
    if (e.target.id === 'programModal') closeProgramModal();
});
</script>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#filter_degree_label').select2({ placeholder: 'Semua Jenjang', allowClear: true, minimumResultsForSearch: Infinity, width: '100%' });
        $('#filter_prodi_status').select2({ placeholder: 'Semua Status', allowClear: true, minimumResultsForSearch: Infinity, width: '100%' });
        $('#p_degree').select2({ minimumResultsForSearch: Infinity, width: '100%', dropdownParent: $('#programModal') });
        if ($('#p_level').length) {
            $('#p_level').select2({ placeholder: '-- Tidak dihubungkan --', allowClear: true, width: '100%', dropdownParent: $('#programModal') });
        }
    }
});
</script>
@endpush
@endsection
