@extends('layouts.app')

@section('title', 'Master Asal Sekolah / Kampus - FEB UNJ')
@section('breadcrumb', 'Master Sekolah')
@section('page_title', 'Master Asal Sekolah / Kampus')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Master Asal Sekolah / Kampus</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola daftar resmi sekolah/kampus mitra agar penulisan nama instansi seragam di laporan &amp; rekap.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('interns.schools.template') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 text-xs font-bold shadow-2xs">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i>
                <span>Download Template</span>
            </a>
            <button type="button" onclick="document.getElementById('importSchoolModal').classList.remove('hidden')"
                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-gray-50 border border-gray-200 text-gray-800 text-xs font-bold shadow-2xs cursor-pointer">
                <i data-lucide="upload" class="w-4 h-4 text-[#FF4D00]"></i>
                <span>Import Excel</span>
            </button>
            <button type="button" onclick="openSchoolModal()"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#FF4D00] hover:bg-[#e04400] text-white text-xs font-bold shadow-sm cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Sekolah</span>
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-2xs overflow-hidden">
        @if ($schools->count() > 0)
            <table class="min-w-full divide-y divide-gray-100 text-left">
                <thead>
                    <tr class="bg-gray-50/70">
                        <th class="pl-6 pr-3 py-3 text-[11px] font-bold uppercase text-gray-500 w-12 text-center">No</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase text-gray-500">Nama Sekolah / Kampus</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase text-gray-500">Jenjang</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase text-gray-500 text-center">Jumlah Siswa</th>
                        <th class="pl-4 pr-6 py-3 text-right text-[11px] font-bold uppercase text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($schools as $idx => $sc)
                        <tr class="hover:bg-orange-50/20 transition-colors">
                            <td class="pl-6 pr-3 py-3 text-center text-xs text-gray-400 font-semibold">{{ $idx + 1 }}</td>
                            <td class="px-4 py-3 text-xs font-bold text-gray-900">{{ $sc->name }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600">
                                <span class="px-2 py-0.5 rounded-md bg-sky-50 text-sky-700 text-[11px] font-bold border border-sky-200/70">
                                    {{ $sc->type ?: 'SMK/Umum' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-xs font-mono font-bold text-gray-800">{{ $sc->interns_count }}</td>
                            <td class="pl-4 pr-6 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick='openSchoolModal(@json($sc))'
                                        class="p-1.5 rounded-xl bg-gray-100 hover:bg-amber-100 text-gray-600 hover:text-amber-700 cursor-pointer" title="Edit">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    </button>
                                    <form method="POST" action="{{ route('interns.schools.destroy', $sc) }}" onsubmit="return confirm('Hapus sekolah {{ addslashes($sc->name) }}?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-xl bg-gray-100 hover:bg-rose-100 text-gray-600 hover:text-rose-700 cursor-pointer" title="Hapus">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="py-12 text-center text-xs text-gray-400">Belum ada data Master Sekolah.</div>
        @endif
    </div>
</div>

{{-- Modal Tambah / Edit Sekolah --}}
<div id="schoolModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl shadow-2xl border border-gray-200 w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 id="schoolModalTitle" class="text-base font-extrabold text-gray-900">Tambah Master Sekolah</h3>
            <button type="button" onclick="closeSchoolModal()" class="p-1.5 rounded-xl hover:bg-gray-100 text-gray-500 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form id="schoolForm" method="POST" action="{{ route('interns.schools.store') }}" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="schoolMethod" value="POST">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Sekolah / Kampus <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="sc_name" required placeholder="Contoh: SMKN 40 Jakarta" class="w-full px-3.5 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Jenjang / Tipe</label>
                <select name="type" id="sc_type" class="w-full px-3.5 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-medium">
                    <option value="SMK">SMK</option>
                    <option value="SMA">SMA</option>
                    <option value="Universitas">Universitas</option>
                    <option value="Politeknik">Politeknik</option>
                </select>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeSchoolModal()" class="px-4 py-2 rounded-xl bg-gray-100 text-gray-700 text-xs font-bold cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#FF4D00] hover:bg-[#e04400] text-white text-xs font-bold cursor-pointer">Simpan</button>
            </div>
        </form>
    </div>
</div>
{{-- Modal Import Excel Sekolah --}}
<div id="importSchoolModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl shadow-2xl border border-gray-200 w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-gray-900">Import Master Sekolah (Excel)</h3>
            <button type="button" onclick="document.getElementById('importSchoolModal').classList.add('hidden')" class="p-1.5 rounded-xl hover:bg-gray-100 text-gray-500 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('interns.schools.import') }}" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <p class="text-xs text-gray-600">Gunakan template Excel yang tersedia (`nama_sekolah`, `jenjang`). Data yang sudah ada otomatis dilewati/tidak duplikat.</p>
            <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="w-full text-xs file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:bg-orange-50 file:text-[#FF4D00] file:font-bold border border-gray-200 rounded-xl p-1.5">
            <div class="flex items-center justify-between pt-2">
                <a href="{{ route('interns.schools.template') }}" class="text-xs font-bold text-emerald-700 hover:underline">Unduh Template .xlsx</a>
                <div class="flex gap-2">
                    <button type="button" onclick="document.getElementById('importSchoolModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-gray-100 text-gray-700 text-xs font-bold cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#FF4D00] hover:bg-[#e04400] text-white text-xs font-bold cursor-pointer">Import</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const SC_STORE = @json(route('interns.schools.store'));
    const SC_UPDATE_TPL = @json(route('interns.schools.update', ['school' => '__ID__']));

    function openSchoolModal(sc = null) {
        const form = document.getElementById('schoolForm');
        const method = document.getElementById('schoolMethod');
        const title = document.getElementById('schoolModalTitle');
        if (sc) {
            title.textContent = 'Edit Master Sekolah';
            form.action = SC_UPDATE_TPL.replace('__ID__', sc.id);
            method.value = 'PUT';
            document.getElementById('sc_name').value = sc.name || '';
            document.getElementById('sc_type').value = sc.type || 'SMK';
        } else {
            title.textContent = 'Tambah Master Sekolah';
            form.action = SC_STORE;
            method.value = 'POST';
            form.reset();
        }
        document.getElementById('schoolModal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    }
    function closeSchoolModal() {
        document.getElementById('schoolModal').classList.add('hidden');
    }
</script>
@endpush
