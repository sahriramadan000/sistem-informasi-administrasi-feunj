@extends('layouts.app')

@section('title', 'Data Anak Magang - FEB UNJ')
@section('breadcrumb', 'Data Anak Magang')
@section('page_title', 'Data Peserta Magang / PKL')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Data Anak Magang / PKL</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola daftar peserta magang/PKL beserta periode pelaksanaan dan penempatannya.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('interns.template') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 text-xs font-bold shadow-2xs">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i>
                <span>Download Template</span>
            </a>
            <button type="button" onclick="document.getElementById('importInternModal').classList.remove('hidden')"
                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-gray-50 border border-gray-200 text-gray-800 text-xs font-bold shadow-2xs cursor-pointer">
                <i data-lucide="upload" class="w-4 h-4 text-[#FF4D00]"></i>
                <span>Import Excel</span>
            </button>
            <a href="{{ route('interns.attendance-preview') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-gray-50 border border-gray-200 text-gray-800 text-xs font-bold shadow-2xs">
                <i data-lucide="printer" class="w-4 h-4 text-[#FF4D00]"></i>
                <span>Export Absensi PDF</span>
            </a>
            <button type="button" onclick="openInternModal()"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#FF4D00] hover:bg-[#e04400] text-white text-xs font-bold shadow-sm cursor-pointer">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Tambah Siswa</span>
            </button>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white rounded-2xl border border-gray-200/80 p-4 shadow-2xs">
        <form method="GET" action="{{ route('interns.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama siswa, sekolah, atau penempatan..."
                    class="w-full px-3.5 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00]">
            </div>
            <div>
                <select name="school_name" class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-medium">
                    <option value="">Semua Sekolah</option>
                    @foreach ($masterSchools as $sc)
                        <option value="{{ $sc->name }}" {{ request('school_name') === $sc->name ? 'selected' : '' }}>{{ $sc->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="placement_unit" class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-medium">
                    <option value="">Semua Penempatan</option>
                    @foreach ($masterPlacements as $pl)
                        <option value="{{ $pl->name }}" {{ request('placement_unit') === $pl->name ? 'selected' : '' }}>{{ $pl->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <select name="status" class="flex-1 px-2.5 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-medium">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="upcoming" {{ request('status') === 'upcoming' ? 'selected' : '' }}>Akan Datang</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-gray-900 hover:bg-black text-white text-xs font-bold cursor-pointer">Filter</button>
                @if (request()->hasAny(['search', 'status', 'placement_unit', 'school_name']))
                    <a href="{{ route('interns.index') }}" class="px-2.5 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold">Reset</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-2xs overflow-hidden">
        @if ($interns->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 text-left">
                    <thead>
                        <tr class="bg-gray-50/70">
                            <th class="pl-6 pr-3 py-3 text-[11px] font-bold uppercase tracking-wider text-gray-500">Nama Siswa</th>
                            <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-gray-500">Asal Sekolah</th>
                            <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-gray-500">Penempatan PKL</th>
                            <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-gray-500">Pelaksanaan</th>
                            <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-gray-500">Status</th>
                            <th class="pl-4 pr-6 py-3 text-right text-[11px] font-bold uppercase tracking-wider text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($interns as $intern)
                            @php
                                $st = $intern->computed_status;
                                $badge = match($st) {
                                    'active'    => ['label' => 'Aktif', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                    'upcoming'  => ['label' => 'Akan Datang', 'class' => 'bg-sky-50 text-sky-700 border-sky-200'],
                                    'completed' => ['label' => 'Selesai', 'class' => 'bg-gray-100 text-gray-600 border-gray-200'],
                                    'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
                                };
                            @endphp
                            <tr class="hover:bg-orange-50/20 transition-colors">
                                <td class="pl-6 pr-3 py-3">
                                    <div class="font-bold text-xs text-gray-900">{{ $intern->name }}</div>
                                    @if ($intern->student_id_number || $intern->major)
                                        <div class="text-[11px] text-gray-500">{{ $intern->student_id_number }} {{ $intern->major ? '• ' . $intern->major : '' }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs font-semibold text-gray-800">{{ $intern->school_name }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-orange-50 text-[#FF4D00] border border-orange-200/70">
                                        {{ $intern->placement_unit }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="text-xs font-semibold text-gray-800">
                                        {{ $intern->start_date->format('M Y') }} – {{ $intern->end_date->format('M Y') }}
                                    </div>
                                    <div class="text-[10.5px] text-gray-500">{{ $intern->duration_label }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $badge['class'] }}">
                                        {{ $badge['label'] }}
                                    </span>
                                </td>
                                <td class="pl-4 pr-6 py-3 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick='openInternModal(@json($intern))'
                                            class="p-1.5 rounded-xl bg-gray-100 hover:bg-amber-100 text-gray-600 hover:text-amber-700 cursor-pointer transition-colors"
                                            title="Edit">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <form method="POST" action="{{ route('interns.destroy', $intern) }}" onsubmit="return confirm('Hapus data {{ addslashes($intern->name) }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-1.5 rounded-xl bg-gray-100 hover:bg-rose-100 text-gray-600 hover:text-rose-700 cursor-pointer transition-colors"
                                                title="Hapus">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $interns->links() }}
            </div>
        @else
            <div class="text-center py-14 px-6">
                <h3 class="text-sm font-bold text-gray-900">Belum ada data anak magang</h3>
                <p class="text-xs text-gray-500 mt-1">Tambahkan siswa PKL/Magang melalui tombol <strong>Tambah Siswa</strong> di atas.</p>
            </div>
        @endif
    </div>
</div>

{{-- Modal Tambah / Edit Siswa (dengan Quick-Add Sekolah & Penempatan) --}}
<div id="internModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl shadow-2xl border border-gray-200 w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 id="internModalTitle" class="text-base font-extrabold text-gray-900">Tambah Siswa PKL / Magang</h3>
            <button type="button" onclick="closeInternModal()" class="p-1.5 rounded-xl hover:bg-gray-100 text-gray-500 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="internForm" method="POST" action="{{ route('interns.store') }}" class="p-6 space-y-4 max-h-[82vh] overflow-y-auto">
            @csrf
            <input type="hidden" name="_method" id="internMethodField" value="POST">

            <div class="space-y-3.5">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Siswa <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="f_name" required class="w-full px-3.5 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00]">
                </div>

                {{-- Asal Sekolah + Quick Add --}}
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-xs font-bold text-gray-700">Asal Sekolah <span class="text-rose-500">*</span></label>
                        <button type="button" onclick="toggleQuickAdd('quickSchoolBox')" class="text-[11px] font-bold text-[#FF4D00] hover:underline cursor-pointer">+ Tambah Sekolah Baru</button>
                    </div>
                    <select name="intern_school_id" id="f_school_id" required class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-medium">
                        <option value="">-- Pilih Sekolah --</option>
                        @foreach ($masterSchools as $sc)
                            <option value="{{ $sc->id }}">{{ $sc->name }}</option>
                        @endforeach
                    </select>
                    <div id="quickSchoolBox" class="hidden mt-2 flex gap-2 p-2.5 rounded-xl bg-orange-50/70 border border-orange-200">
                        <input type="text" id="qs_name" placeholder="Nama sekolah baru..." class="flex-1 px-3 py-1.5 text-xs bg-white border border-gray-200 rounded-lg">
                        <button type="button" onclick="submitQuickSchool()" class="px-3 py-1.5 rounded-lg bg-[#FF4D00] text-white text-xs font-bold cursor-pointer">Simpan</button>
                    </div>
                </div>

                {{-- Penempatan PKL + Quick Add --}}
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-xs font-bold text-gray-700">Penempatan PKL <span class="text-rose-500">*</span></label>
                        <button type="button" onclick="toggleQuickAdd('quickPlacementBox')" class="text-[11px] font-bold text-[#FF4D00] hover:underline cursor-pointer">+ Tambah Penempatan Baru</button>
                    </div>
                    <select name="intern_placement_id" id="f_placement_id" required
                        class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-medium">
                        <option value="">-- Pilih Penempatan --</option>
                        @foreach ($masterPlacements as $pl)
                            <option value="{{ $pl->id }}">{{ $pl->name }}</option>
                        @endforeach
                    </select>
                    <div id="quickPlacementBox" class="hidden mt-2 flex gap-2 p-2.5 rounded-xl bg-orange-50/70 border border-orange-200">
                        <input type="text" id="qp_name" placeholder="Nama penempatan baru..." class="flex-1 px-3 py-1.5 text-xs bg-white border border-gray-200 rounded-lg">
                        <button type="button" onclick="submitQuickPlacement()" class="px-3 py-1.5 rounded-lg bg-[#FF4D00] text-white text-xs font-bold cursor-pointer">Simpan</button>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Mulai <span class="text-rose-500">*</span></label>
                        <input type="date" name="start_date" id="f_start" required class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Selesai <span class="text-rose-500">*</span></label>
                        <input type="date" name="end_date" id="f_end" required class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl">
                    </div>
                </div>


                {{-- Info Tambahan (Opsional - Terlipat) --}}
                <details class="rounded-xl border border-gray-200/80 bg-gray-50/50 p-3">
                    <summary class="text-xs font-bold text-gray-600 cursor-pointer select-none">Info Tambahan (Opsional: NIS/NIM, Jurusan, No. HP)</summary>
                    <div class="grid grid-cols-2 gap-3 mt-3">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 mb-1">NIS / NIM</label>
                            <input type="text" name="student_id_number" id="f_nis" class="w-full px-3 py-1.5 text-xs bg-white border border-gray-200 rounded-xl">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 mb-1">No. HP / WA</label>
                            <input type="text" name="phone" id="f_phone" class="w-full px-3 py-1.5 text-xs bg-white border border-gray-200 rounded-xl">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-[11px] font-bold text-gray-600 mb-1">Jurusan / Program Studi</label>
                            <input type="text" name="major" id="f_major" class="w-full px-3 py-1.5 text-xs bg-white border border-gray-200 rounded-xl">
                        </div>
                    </div>
                </details>

                <div id="f_cancelled_wrap" class="hidden flex items-center gap-2">
                    <input type="checkbox" name="is_cancelled" id="f_cancelled" value="1" class="rounded border-gray-300 text-[#FF4D00]">
                    <label for="f_cancelled" class="text-xs font-semibold text-gray-700">Nonaktifkan / Batalkan masa magang</label>
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeInternModal()" class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#FF4D00] hover:bg-[#e04400] text-white text-xs font-bold cursor-pointer shadow-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>
{{-- Modal Import Excel Anak Magang --}}
<div id="importInternModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl shadow-2xl border border-gray-200 w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-gray-900">Import Data Anak Magang (Excel)</h3>
            <button type="button" onclick="document.getElementById('importInternModal').classList.add('hidden')" class="p-1.5 rounded-xl hover:bg-gray-100 text-gray-500 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('interns.import') }}" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <p class="text-xs text-gray-600 leading-relaxed">
                Kolom wajib: <strong>nama_siswa, asal_sekolah, penempatan_pkl, tanggal_mulai, tanggal_selesai</strong> (format <code>YYYY-MM-DD</code>). Sekolah/penempatan baru akan otomatis ditambahkan ke Master Data.
            </p>
            <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="w-full text-xs file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:bg-orange-50 file:text-[#FF4D00] file:font-bold border border-gray-200 rounded-xl p-1.5">
            <div class="flex items-center justify-between pt-2">
                <a href="{{ route('interns.template') }}" class="text-xs font-bold text-emerald-700 hover:underline">Unduh Template .xlsx</a>
                <div class="flex gap-2">
                    <button type="button" onclick="document.getElementById('importInternModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-gray-100 text-gray-700 text-xs font-bold cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#FF4D00] hover:bg-[#e04400] text-white text-xs font-bold cursor-pointer">Import</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const STORE_URL = @json(route('interns.store'));
    const UPDATE_URL_TPL = @json(route('interns.update', ['intern' => '__ID__']));
    const QUICK_SCHOOL_URL = @json(route('interns.schools.store'));
    const QUICK_PLACEMENT_URL = @json(route('interns.placements.store'));

    function toggleQuickAdd(id) {
        document.getElementById(id).classList.toggle('hidden');
    }

    async function submitQuickSchool() {
        const input = document.getElementById('qs_name');
        const name = (input.value || '').trim();
        if (!name) return;
        const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const res = await fetch(QUICK_SCHOOL_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
            body: JSON.stringify({ name, type: 'SMK' })
        });
        const data = await res.json();
        if (data?.success && data.school) {
            const sel = document.getElementById('f_school_id');
            const opt = new Option(data.school.name, data.school.id, true, true);
            sel.add(opt);
            input.value = '';
            document.getElementById('quickSchoolBox').classList.add('hidden');
        } else {
            alert(data?.message || 'Gagal menambah sekolah.');
        }
    }

    async function submitQuickPlacement() {
        const input = document.getElementById('qp_name');
        const name = (input.value || '').trim();
        if (!name) return;
        const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const res = await fetch(QUICK_PLACEMENT_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
            body: JSON.stringify({ name })
        });
        const data = await res.json();
        if (data?.success && data.placement) {
            const sel = document.getElementById('f_placement_id');
            const opt = new Option(data.placement.name, data.placement.id, true, true);
            sel.add(opt);
            input.value = '';
            document.getElementById('quickPlacementBox').classList.add('hidden');
        } else {
            alert(data?.message || 'Gagal menambah penempatan.');
        }
    }

    function openInternModal(intern = null) {
        const form = document.getElementById('internForm');
        const methodField = document.getElementById('internMethodField');
        const title = document.getElementById('internModalTitle');
        const cancelWrap = document.getElementById('f_cancelled_wrap');

        if (intern) {
            title.textContent = 'Edit Data Siswa PKL / Magang';
            form.action = UPDATE_URL_TPL.replace('__ID__', intern.id);
            methodField.value = 'PUT';
            document.getElementById('f_name').value = intern.name || '';
            document.getElementById('f_school_id').value = intern.intern_school_id || '';
            document.getElementById('f_placement_id').value = intern.intern_placement_id || '';
            document.getElementById('f_nis').value = intern.student_id_number || '';
            document.getElementById('f_phone').value = intern.phone || '';
            document.getElementById('f_major').value = intern.major || '';
            document.getElementById('f_start').value = (intern.start_date || '').slice(0, 10);
            document.getElementById('f_end').value = (intern.end_date || '').slice(0, 10);
            document.getElementById('f_cancelled').checked = !!intern.is_cancelled;
            cancelWrap.classList.remove('hidden');
        } else {
            title.textContent = 'Tambah Siswa PKL / Magang';
            form.action = STORE_URL;
            methodField.value = 'POST';
            form.reset();
            cancelWrap.classList.add('hidden');
        }

        document.getElementById('internModal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    }

    function closeInternModal() {
        document.getElementById('internModal').classList.add('hidden');
    }
</script>
@endpush
