@extends('layouts.app')

@section('title', $stage === 'ijazah' ? 'Verifikasi Pengambilan Ijazah' : 'Verifikasi Pemberkasan Wisuda')

@push('styles')
    <style>
        .mac-card {
            background: #ffffff;
            border-radius: 1.25rem;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 2px 12px -2px rgba(0, 0, 0, 0.03);
        }
        .verif-input {
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 0.75rem;
            padding: 0.55rem 0.85rem;
            font-size: 0.75rem;
            color: #0f172a;
            outline: none;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }
        .verif-input:focus {
            background-color: #ffffff;
            border-color: #FF4D00;
            box-shadow: 0 0 0 3px rgba(255, 77, 0, 0.12);
        }
        .verif-search {
            padding-left: 2.25rem;
        }
        .verif-toolbar .select2-container--default .select2-selection--single {
            height: 36px !important;
            border-radius: 0.75rem !important;
            border-color: #e2e8f0 !important;
            background-color: #f8fafc !important;
            display: flex !important;
            align-items: center !important;
        }
        .verif-toolbar .select2-container--default .select2-selection--single .select2-selection__rendered {
            font-size: 0.75rem !important;
            line-height: 34px !important;
            padding-left: 0.75rem !important;
            padding-right: 1.75rem !important;
            color: #0f172a !important;
        }
        .verif-toolbar .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 34px !important;
        }
    </style>
@endpush

@section('content')
@php
    $activeStatus = request('status', '');
    $isIjazah = $stage === 'ijazah';
@endphp

<div class="space-y-5 pb-10">
    {{-- ── Page Header (Apple macOS Toolbar Style — konsisten Data & Akun Mahasiswa) ── --}}
    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 pb-4 border-b border-gray-200/80">
        <div class="flex items-center gap-3.5 min-w-0">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br {{ $isIjazah ? 'from-sky-500 to-blue-600' : 'from-[#FF4D00] to-amber-500' }} flex items-center justify-center text-white shadow-xs flex-shrink-0">
                <i data-lucide="{{ $isIjazah ? 'award' : 'clipboard-check' }}" class="w-5 h-5"></i>
            </div>
            <div class="min-w-0">
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight truncate">
                    {{ $isIjazah ? 'Verifikasi Pengambilan Ijazah' : 'Verifikasi Pemberkasan Wisuda' }}
                </h1>
                <p class="text-xs sm:text-sm text-gray-500">
                    Mahasiswa yang baru mengunggah atau mengirim perbaikan otomatis berada di urutan teratas
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
            {{-- Segmented Control: Wisuda vs Ijazah --}}
            <div class="inline-flex items-center p-1 rounded-full bg-gray-100/90 border border-gray-200/80">
                <a href="{{ route('graduation.verifications.index', array_merge(request()->except(['page', 'status']), ['stage' => 'wisuda'])) }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold transition-all {{ !$isIjazah ? 'bg-white text-gray-900 shadow-xs' : 'text-gray-500 hover:text-gray-800' }}">
                    <span>Wisuda</span>
                    @if($counts['wisuda_review'] > 0)
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold leading-none {{ !$isIjazah ? 'bg-orange-100 text-[#FF4D00]' : 'bg-gray-200 text-gray-600' }}">
                            {{ $counts['wisuda_review'] }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('graduation.verifications.index', array_merge(request()->except(['page', 'status']), ['stage' => 'ijazah'])) }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold transition-all {{ $isIjazah ? 'bg-white text-gray-900 shadow-xs' : 'text-gray-500 hover:text-gray-800' }}">
                    <span>Ijazah</span>
                    @if($counts['ijazah_review'] > 0)
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold leading-none {{ $isIjazah ? 'bg-sky-100 text-sky-700' : 'bg-gray-200 text-gray-600' }}">
                            {{ $counts['ijazah_review'] }}
                        </span>
                    @endif
                </a>
            </div>

            @php $pendingDriveCount = $counts['pending_drive'] ?? 0; @endphp
            <form method="POST" action="{{ route('graduation.verifications.sync-pending') }}"
                onsubmit="const b=this.querySelector('button[type=submit]'); if(b){b.disabled=true; b.classList.add('opacity-70'); const t=b.querySelector('[data-sync-label]'); if(t) t.textContent='Memeriksa GDrive...';}">
                @csrf
                <input type="hidden" name="stage" value="{{ $stage }}">
                <button type="submit"
                    title="Cek koneksi Google Drive & masukkan semua berkas lokal yang belum tersinkron ke antrean queue"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-semibold shadow-2xs transition-all cursor-pointer whitespace-nowrap {{ $pendingDriveCount > 0 ? 'bg-amber-50 hover:bg-amber-100 border border-amber-300 text-amber-800' : 'bg-white hover:bg-gray-50 border border-gray-200 text-gray-700' }}">
                    <i data-lucide="{{ $pendingDriveCount > 0 ? 'cloud-upload' : 'cloud-check' }}"
                        class="w-3.5 h-3.5 {{ $pendingDriveCount > 0 ? 'text-amber-600' : 'text-sky-600' }}"></i>
                    <span data-sync-label>Cek &amp; Sync GDrive</span>
                    @if($pendingDriveCount > 0)
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold leading-none bg-amber-600 text-white">
                            {{ $pendingDriveCount }}
                        </span>
                    @endif
                </button>
            </form>

            <a href="{{ route('graduation.verifications.export', request()->only(['period_id', 'study_program_id'])) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 text-xs font-semibold shadow-2xs transition-all whitespace-nowrap">
                <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-emerald-600"></i>
                <span>Export Akreditasi</span>
            </a>
        </div>
    </div>

    {{-- ── Quick Status Filter Pills + Search/Dropdown Bar ── --}}
    <div class="mac-card p-4 space-y-3.5">
        {{-- Status Quick Tabs --}}
        <div class="flex flex-wrap items-center gap-1.5">
            @php
                $statusTabs = $isIjazah
                    ? [
                        '' => 'Semua',
                        'needs_review' => 'Perlu Verifikasi',
                        'revision_needed' => 'Revisi Mahasiswa',
                        'verified_done' => 'Siap Diambil' . ($counts['ijazah_ready'] > 0 ? " ({$counts['ijazah_ready']})" : ''),
                        'picked_up' => 'Sudah Diambil',
                    ]
                    : [
                        '' => 'Semua',
                        'needs_review' => 'Perlu Verifikasi',
                        'resubmitted' => 'Review Ulang',
                        'revision_needed' => 'Revisi Mahasiswa',
                        'completed' => 'Selesai & Final',
                    ];
            @endphp
            @foreach($statusTabs as $val => $label)
                @php $isActive = $activeStatus === $val; @endphp
                <a href="{{ route('graduation.verifications.index', array_merge(request()->except(['page', 'status']), ['stage' => $stage, 'status' => $val ?: null])) }}"
                    class="px-3 py-1.5 rounded-xl text-xs font-bold transition-colors {{ $isActive ? ($isIjazah ? 'bg-sky-600 text-white' : 'bg-[#FF4D00] text-white') : 'bg-gray-50 text-gray-600 hover:bg-gray-100 border border-gray-200/70' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Search & Filter Selects --}}
        <form id="verifFilterForm" method="GET" action="{{ route('graduation.verifications.index') }}" class="verif-toolbar grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 items-center">
            <input type="hidden" name="stage" value="{{ $stage }}">
            @if($activeStatus)
                <input type="hidden" name="status" value="{{ $activeStatus }}">
            @endif
            @if(request('per_page'))
                <input type="hidden" name="per_page" value="{{ $perPage }}">
            @endif

            <div class="lg:col-span-5 relative">
                <i data-lucide="search" class="w-3.5 h-3.5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="{{ $isIjazah ? 'Cari NIM, Nama, atau Kode Tanda Terima...' : 'Cari NIM atau Nama Mahasiswa...' }}"
                    class="verif-input verif-search w-full h-9">
            </div>

            <div class="lg:col-span-3">
                <select id="verif_period_id" name="period_id" class="w-full text-xs">
                    <option value="">Semua Periode</option>
                    @foreach($periods as $p)
                        <option value="{{ $p->id }}" {{ request('period_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-3">
                <select id="verif_study_program_id" name="study_program_id" class="w-full text-xs">
                    <option value="">Semua Program Studi</option>
                    @foreach($programs as $prog)
                        <option value="{{ $prog->id }}" {{ request('study_program_id') == $prog->id ? 'selected' : '' }}>{{ $prog->full_label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-1 flex gap-1.5">
                <button type="submit" class="flex-1 px-3 py-2 rounded-xl bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold transition-colors cursor-pointer">
                    Cari
                </button>
                @if(request()->hasAny(['search', 'period_id', 'study_program_id', 'status']))
                    <a href="{{ route('graduation.verifications.index', ['stage' => $stage]) }}"
                        class="px-2.5 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold flex items-center justify-center" title="Reset Filter">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- ── Daftar Antrean Mahasiswa ── --}}
    <div class="mac-card overflow-hidden">
        <div class="overflow-x-auto">
            @if($students->count() > 0)
                <table class="min-w-full divide-y divide-gray-100 text-xs">
                    <thead>
                        <tr class="bg-gray-50/60 border-b border-gray-100 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                            <th class="pl-5 pr-2 py-3.5 text-center w-14">No</th>
                            <th class="px-3 py-3.5">Mahasiswa</th>
                            <th class="px-4 py-3.5">Prodi &amp; Periode</th>
                            <th class="px-4 py-3.5 text-center">Status Verifikasi</th>
                            @if($isIjazah)
                                <th class="px-4 py-3.5">Kode Tanda Terima</th>
                            @endif
                            <th class="px-4 py-3.5">Pembaruan</th>
                            <th class="pl-4 pr-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($students as $st)
                            @php
                                $rowNumber = ($students->firstItem() ?? 1) + $loop->index;
                                $curStatus = $isIjazah ? $st->ijazah_status : $st->wisuda_status;
                                $initials = collect(explode(' ', trim($st->name)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                    ->implode('') ?: 'M';
                                $pill = match($curStatus) {
                                    'resubmitted' => ['bg-sky-50 text-sky-700 border-sky-200/80', 'bg-sky-500', 'Review Ulang'],
                                    'submitted' => ['bg-orange-50 text-[#FF4D00] border-orange-200/80', 'bg-[#FF4D00]', 'Menunggu Review'],
                                    'revision_needed' => ['bg-rose-50 text-rose-700 border-rose-200/80', 'bg-rose-500', 'Perlu Revisi'],
                                    'completed' => ['bg-emerald-50 text-emerald-700 border-emerald-200/80', 'bg-emerald-500', 'Selesai & Final'],
                                    'verified_done' => ['bg-emerald-50 text-emerald-700 border-emerald-200/80', 'bg-emerald-500', 'Siap Diambil'],
                                    'picked_up' => ['bg-slate-100 text-slate-600 border-slate-200', 'bg-slate-400', 'Sudah Diambil'],
                                    default => ['bg-gray-50 text-gray-500 border-gray-200/80', 'bg-gray-400', 'Belum Lengkap'],
                                };
                            @endphp
                            <tr class="{{ $isIjazah ? 'hover:bg-sky-50/25' : 'hover:bg-orange-50/25' }} transition-colors group">
                                <td class="pl-5 pr-2 py-3.5 text-center align-middle">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-gray-100/80 text-gray-600 font-bold text-[11px] tabular-nums">
                                        {{ $rowNumber }}
                                    </span>
                                </td>
                                <td class="px-3 py-3.5 align-middle">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full {{ $isIjazah ? 'bg-gradient-to-br from-sky-100 to-blue-100 border border-sky-200/70 text-sky-700' : 'bg-gradient-to-br from-orange-100 to-amber-100 border border-orange-200/70 text-orange-700' }} font-bold text-xs flex items-center justify-center flex-shrink-0">
                                            {{ $initials }}
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('graduation.verifications.show', ['student' => $st, 'stage' => $stage]) }}"
                                                class="text-xs sm:text-sm font-bold text-gray-900 {{ $isIjazah ? 'group-hover:text-sky-600' : 'group-hover:text-[#FF4D00]' }} transition-colors truncate block">
                                                {{ $st->name }}
                                            </a>
                                            <div class="text-[11px] text-gray-500 mt-0.5 font-mono">
                                                {{ $st->nim }}@if($st->phone) <span class="font-sans text-gray-400">&bull; {{ $st->phone }}</span>@endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 align-middle">
                                    <div class="font-semibold text-gray-800">{{ $st->studyProgram?->full_label ?? $st->degree_level }}</div>
                                    <div class="text-[11px] text-gray-400 mt-0.5">{{ $st->graduationPeriod?->name ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-center align-middle">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $pill[0] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $pill[1] }}"></span>
                                        {{ $pill[2] }}
                                    </span>
                                </td>
                                @if($isIjazah)
                                    <td class="px-4 py-3.5 align-middle">
                                        @if($st->ijazah_receipt_code)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-mono text-[11px] font-bold">
                                                {{ $st->ijazah_receipt_code }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                @endif
                                <td class="px-4 py-3.5 align-middle text-gray-500 whitespace-nowrap">
                                    {{ $st->updated_at?->diffForHumans() ?? '-' }}
                                </td>
                                <td class="pl-4 pr-6 py-3.5 text-right align-middle whitespace-nowrap">
                                    <a href="{{ route('graduation.verifications.show', ['student' => $st, 'stage' => $stage]) }}"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-gray-900 {{ $isIjazah ? 'hover:bg-sky-600' : 'hover:bg-[#FF4D00]' }} shadow-2xs transition-colors">
                                        <span>Periksa</span>
                                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- ── Table Footer: Per-Page & Info di Kiri, Pagination Selalu Tampil di Kanan ── --}}
                <div class="px-5 py-3.5 border-t border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-gray-500">
                    <div class="flex flex-wrap items-center gap-3">
                        <form method="GET" action="{{ route('graduation.verifications.index') }}" class="inline-flex items-center gap-2 m-0">
                            <input type="hidden" name="stage" value="{{ $stage }}">
                            @foreach(request()->except(['per_page', 'page', 'stage']) as $k => $v)
                                @if(!is_array($v) && $v !== null && $v !== '')
                                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                                @endif
                            @endforeach
                            <label for="verif_footer_per_page" class="font-medium text-gray-500">Tampilkan</label>
                            <select name="per_page" id="verif_footer_per_page" onchange="this.form.submit()"
                                class="px-2.5 py-1 text-xs font-bold text-gray-700 border border-gray-200 rounded-lg bg-white hover:border-gray-300 focus:outline-none focus:ring-2 {{ $isIjazah ? 'focus:ring-sky-500/20 focus:border-sky-600' : 'focus:ring-orange-500/20 focus:border-[#FF4D00]' }} cursor-pointer">
                                @foreach([25, 50, 100] as $opt)
                                    <option value="{{ $opt }}" {{ $perPage === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </form>

                        <span class="text-gray-300">|</span>
                        <span>
                            Menampilkan <strong class="text-gray-800">{{ $students->firstItem() }}–{{ $students->lastItem() }}</strong> dari <strong class="text-gray-800">{{ $students->total() }}</strong> mahasiswa aktif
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
                                <span class="inline-flex items-center justify-center min-w-[2rem] h-8 px-2.5 rounded-lg {{ $isIjazah ? 'bg-sky-600' : 'bg-[#FF4D00]' }} text-white font-bold text-xs shadow-2xs">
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
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-gray-100 flex items-center justify-center text-gray-400 mb-3">
                        <i data-lucide="inbox" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900">Tidak ada mahasiswa aktif ditemukan</h3>
                    <p class="mt-1 text-xs text-gray-500">Hanya akun mahasiswa aktif dengan tahap {{ $isIjazah ? 'Pengambilan Ijazah' : 'Pemberkasan Wisuda' }} aktif yang tampil di sini.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#verif_period_id').select2({ placeholder: 'Semua Periode', allowClear: true, width: '100%' })
            .on('change', function() { document.getElementById('verifFilterForm').submit(); });
        $('#verif_study_program_id').select2({ placeholder: 'Semua Program Studi', allowClear: true, width: '100%' })
            .on('change', function() { document.getElementById('verifFilterForm').submit(); });
    }
});
</script>
@endpush
@endsection
