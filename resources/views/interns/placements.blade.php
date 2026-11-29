@extends('layouts.app')

@section('title', 'Master Penempatan PKL - FEB UNJ')
@section('breadcrumb', 'Master Penempatan')
@section('page_title', 'Master Lokasi Penempatan PKL')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Master Lokasi Penempatan PKL</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola daftar lokasi penempatan PKL/Magang di Fakultas Ekonomi dan Bisnis.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('interns.placements.template') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 text-xs font-bold shadow-2xs">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i>
                <span>Download Template</span>
            </a>
            <button type="button" onclick="document.getElementById('importPlacementModal').classList.remove('hidden')"
                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-gray-50 border border-gray-200 text-gray-800 text-xs font-bold shadow-2xs cursor-pointer">
                <i data-lucide="upload" class="w-4 h-4 text-[#FF4D00]"></i>
                <span>Import Excel</span>
            </button>
            <button type="button" onclick="openPlacementModal()"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#FF4D00] hover:bg-[#e04400] text-white text-xs font-bold shadow-sm cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Penempatan</span>
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-2xs overflow-hidden">
        @if ($placements->count() > 0)
            <table class="min-w-full divide-y divide-gray-100 text-left">
                <thead>
                    <tr class="bg-gray-50/70">
                        <th class="pl-6 pr-3 py-3 text-[11px] font-bold uppercase text-gray-500 w-12 text-center">No</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase text-gray-500">Nama Lokasi Penempatan</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase text-gray-500 text-center">Jumlah Siswa</th>
                        <th class="pl-4 pr-6 py-3 text-right text-[11px] font-bold uppercase text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($placements as $idx => $pl)
                        <tr class="hover:bg-orange-50/20 transition-colors">
                            <td class="pl-6 pr-3 py-3 text-center text-xs text-gray-400 font-semibold">{{ $idx + 1 }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold bg-orange-50 text-[#FF4D00] border border-orange-200/70">
                                    {{ $pl->name }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-xs font-mono font-bold text-gray-800">{{ $pl->interns_count }}</td>
                            <td class="pl-4 pr-6 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick='openPlacementModal(@json($pl))'
                                        class="p-1.5 rounded-xl bg-gray-100 hover:bg-amber-100 text-gray-600 hover:text-amber-700 cursor-pointer" title="Edit">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    </button>
                                    <form method="POST" action="{{ route('interns.placements.destroy', $pl) }}" onsubmit="return confirm('Hapus penempatan {{ addslashes($pl->name) }}?')" class="inline">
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
            <div class="py-12 text-center text-xs text-gray-400">Belum ada data Master Penempatan.</div>
        @endif
    </div>
</div>

{{-- Modal Tambah / Edit Penempatan --}}
<div id="placementModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl shadow-2xl border border-gray-200 w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 id="placementModalTitle" class="text-base font-extrabold text-gray-900">Tambah Master Penempatan</h3>
            <button type="button" onclick="closePlacementModal()" class="p-1.5 rounded-xl hover:bg-gray-100 text-gray-500 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form id="placementForm" method="POST" action="{{ route('interns.placements.store') }}" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="placementMethod" value="POST">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lokasi Penempatan <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="pl_name" required placeholder="Contoh: SFD Lantai 2, Kartini" class="w-full px-3.5 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closePlacementModal()" class="px-4 py-2 rounded-xl bg-gray-100 text-gray-700 text-xs font-bold cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#FF4D00] hover:bg-[#e04400] text-white text-xs font-bold cursor-pointer">Simpan</button>
            </div>
        </form>
    </div>
</div>
{{-- Modal Import Excel Penempatan --}}
<div id="importPlacementModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl shadow-2xl border border-gray-200 w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-gray-900">Import Master Penempatan (Excel)</h3>
            <button type="button" onclick="document.getElementById('importPlacementModal').classList.add('hidden')" class="p-1.5 rounded-xl hover:bg-gray-100 text-gray-500 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('interns.placements.import') }}" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <p class="text-xs text-gray-600">Gunakan template Excel yang tersedia (`nama_penempatan`). Lokasi yang sudah ada tidak akan diduplikasi.</p>
            <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="w-full text-xs file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:bg-orange-50 file:text-[#FF4D00] file:font-bold border border-gray-200 rounded-xl p-1.5">
            <div class="flex items-center justify-between pt-2">
                <a href="{{ route('interns.placements.template') }}" class="text-xs font-bold text-emerald-700 hover:underline">Unduh Template .xlsx</a>
                <div class="flex gap-2">
                    <button type="button" onclick="document.getElementById('importPlacementModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-gray-100 text-gray-700 text-xs font-bold cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#FF4D00] hover:bg-[#e04400] text-white text-xs font-bold cursor-pointer">Import</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const PL_STORE = @json(route('interns.placements.store'));
    const PL_UPDATE_TPL = @json(route('interns.placements.update', ['placement' => '__ID__']));

    function openPlacementModal(pl = null) {
        const form = document.getElementById('placementForm');
        const method = document.getElementById('placementMethod');
        const title = document.getElementById('placementModalTitle');
        if (pl) {
            title.textContent = 'Edit Master Penempatan';
            form.action = PL_UPDATE_TPL.replace('__ID__', pl.id);
            method.value = 'PUT';
            document.getElementById('pl_name').value = pl.name || '';
        } else {
            title.textContent = 'Tambah Master Penempatan';
            form.action = PL_STORE;
            method.value = 'POST';
            form.reset();
        }
        document.getElementById('placementModal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    }
    function closePlacementModal() {
        document.getElementById('placementModal').classList.add('hidden');
    }
</script>
@endpush
