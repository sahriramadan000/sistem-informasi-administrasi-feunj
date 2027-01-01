@extends('layouts.app')

@section('title', 'Master Template Kop Surat - FEB UNJ')

@push('styles')
    <style>
        .mac-card {
            background: #ffffff;
            border-radius: 1.5rem;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.03), 0 2px 6px -1px rgba(0, 0, 0, 0.02);
        }
        .checkerboard-bg {
            background-color: #f8fafc;
            background-image:
                linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
                linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
                linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
            background-size: 16px 16px;
            background-position: 0 0, 0 8px, 8px -8px, -8px 0px;
        }
    </style>
@endpush

@section('content')
<div class="space-y-6 pb-12">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-gray-200/80">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-600 flex items-center justify-center text-white shadow-xs flex-shrink-0">
                <i data-lucide="layout-template" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Master Template Kop Surat</h1>
                <p class="text-xs sm:text-sm text-gray-500">Kelola template kop untuk Studio Surat serta pilih 1 kop resmi untuk Tanda Terima Pengambilan Ijazah</p>
            </div>
        </div>

        <button type="button" onclick="openLetterheadModal()"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] rounded-full shadow-xs hover:shadow-md transition-all active:scale-[0.98] cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Template Kop</span>
        </button>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200/80 px-5 py-3.5 flex items-center gap-3 text-emerald-800 text-sm font-medium">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200/80 px-5 py-3.5 text-rose-800 text-sm space-y-1">
            @foreach ($errors->all() as $err)
                <p class="font-medium">{{ $err }}</p>
            @endforeach
        </div>
    @endif

    {{-- KPI & Filter Bar --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="mac-card p-5 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Total Template Kop</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $totalLetterheads }}</p>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center">
                <i data-lucide="layers" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="mac-card p-5 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Aktif di Studio</p>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $activeLetterheads }}</p>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="mac-card p-5 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Kop Tanda Terima Ijazah</p>
                @if ($receiptLetterhead)
                    <p class="text-sm font-extrabold text-orange-600 mt-1 truncate" title="{{ $receiptLetterhead->name }}">{{ $receiptLetterhead->name }}</p>
                @else
                    <p class="text-sm font-bold text-gray-500 mt-1 truncate">Kop Bawaan UNJ</p>
                @endif
            </div>
            <div class="w-10 h-10 rounded-2xl {{ $receiptLetterhead ? 'bg-orange-50 text-[#FF4D00]' : 'bg-gray-100 text-gray-400' }} flex items-center justify-center flex-shrink-0">
                <i data-lucide="file-check-2" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="mac-card p-5 flex items-center">
            <form method="GET" action="{{ route('master.studio-letterheads.index') }}" class="flex items-center gap-2 w-full">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kop..."
                        class="w-full pl-9 pr-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00]">
                </div>
                <button type="submit" class="px-3.5 py-2 bg-gray-900 text-white text-xs font-bold rounded-xl hover:bg-gray-800 cursor-pointer">
                    Cari
                </button>
            </form>
        </div>
    </div>

    {{-- Grid Template Kop --}}
    @if ($letterheads->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($letterheads as $lh)
                @php $isReceiptActive = $lh->use_for_ijazah_receipt && $lh->is_active; @endphp
                <div class="mac-card overflow-hidden flex flex-col justify-between group transition-all {{ $isReceiptActive ? 'ring-2 ring-orange-400/70 border-orange-300' : 'hover:border-emerald-200' }}">
                    <div>
                        <div class="checkerboard-bg h-48 flex items-center justify-center p-4 border-b border-gray-100 relative">
                            <img src="{{ $lh->file_url }}" alt="{{ $lh->name }}"
                                class="max-h-40 max-w-full object-contain rounded-lg shadow-2xs bg-white transition-transform group-hover:scale-[1.03]">

                            <div class="absolute top-3 right-3 flex items-center gap-1.5">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $lh->is_active ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-gray-200 text-gray-600' }}">
                                    {{ $lh->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>

                            @if ($isReceiptActive)
                                <span class="absolute bottom-2.5 left-3 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-[#FF4D00] text-white shadow-sm">
                                    <i data-lucide="file-check-2" class="w-3 h-3"></i>
                                    <span>Aktif untuk Tanda Terima</span>
                                </span>
                            @endif
                        </div>

                        <div class="p-4 space-y-2.5">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900 truncate">{{ $lh->name }}</h3>
                                <p class="text-[11px] text-gray-400">
                                    Mode cetak tanda terima:
                                    <strong class="text-gray-600">{{ $lh->getReceiptLayoutMode() === 'full_page' ? 'Kertas A4 Penuh' : 'Header Kop' }}</strong>
                                </p>
                            </div>

                            {{-- Toggle Single-Active Kop Tanda Terima Ijazah --}}
                            <form method="POST" action="{{ route('master.studio-letterheads.toggle-receipt-default', $lh) }}">
                                @csrf
                                <button type="submit"
                                    class="w-full inline-flex items-center justify-between gap-2 px-3 py-2 rounded-xl border text-[11px] font-bold transition-colors cursor-pointer {{ $isReceiptActive ? 'bg-orange-50 border-orange-200 text-orange-800 hover:bg-orange-100' : 'bg-gray-50 border-gray-200 text-gray-600 hover:bg-emerald-50 hover:border-emerald-200 hover:text-emerald-800' }}"
                                    title="Hanya 1 template kop yang boleh aktif untuk Tanda Terima Pengambilan Ijazah">
                                    <span class="flex items-center gap-1.5 truncate">
                                        <i data-lucide="{{ $isReceiptActive ? 'check-circle-2' : 'circle' }}" class="w-3.5 h-3.5 flex-shrink-0"></i>
                                        <span class="truncate">{{ $isReceiptActive ? 'Dipakai di Tanda Terima' : 'Pakai di Tanda Terima' }}</span>
                                    </span>
                                    <span class="relative inline-flex h-4 w-7 items-center rounded-full transition-colors flex-shrink-0 {{ $isReceiptActive ? 'bg-[#FF4D00]' : 'bg-gray-300' }}">
                                        <span class="inline-block h-3 w-3 transform rounded-full bg-white transition-transform {{ $isReceiptActive ? 'translate-x-3.5' : 'translate-x-0.5' }}"></span>
                                    </span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="px-4 py-3 bg-gray-50/70 border-t border-gray-100 flex items-center justify-between gap-2">
                        <button type="button"
                            data-id="{{ $lh->id }}"
                            data-name="{{ $lh->name }}"
                            data-active="{{ $lh->is_active ? '1' : '0' }}"
                            data-receipt="{{ $lh->use_for_ijazah_receipt ? '1' : '0' }}"
                            data-url="{{ $lh->file_url }}"
                            onclick="openLetterheadModalFromBtn(this)"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-bold text-gray-700 bg-white hover:bg-gray-100 border border-gray-200 rounded-xl transition-colors cursor-pointer">
                            <i data-lucide="edit-3" class="w-3.5 h-3.5 text-[#FF4D00]"></i>
                            <span>Edit</span>
                        </button>

                        <form method="POST" action="{{ route('master.studio-letterheads.destroy', $lh) }}"
                            data-name="{{ $lh->name }}"
                            onsubmit="return confirm('Hapus template kop ' + this.dataset.name + '?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="inline-flex items-center justify-center p-2 text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/70 rounded-xl transition-colors cursor-pointer"
                                title="Hapus Template Kop">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="mac-card p-12 text-center space-y-3">
            <div class="w-16 h-16 rounded-3xl bg-emerald-50 border border-emerald-200/70 text-emerald-600 flex items-center justify-center mx-auto">
                <i data-lucide="layout-template" class="w-8 h-8"></i>
            </div>
            <h3 class="text-base font-bold text-gray-900">Belum Ada Template Kop Surat</h3>
            <p class="text-xs sm:text-sm text-gray-500 max-w-md mx-auto">
                Unggah gambar kop surat (header saja atau kertas A4 penuh) untuk dipakai di Studio Surat dan Tanda Terima Pengambilan Ijazah.
            </p>
            <button type="button" onclick="openLetterheadModal()"
                class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold text-white bg-gradient-to-r from-[#FF4D00] to-amber-500 rounded-full shadow-xs cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Upload Template Kop Pertama</span>
            </button>
        </div>
    @endif
</div>

{{-- Modal Tambah / Edit Template Kop --}}
<div id="letterheadModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/45 backdrop-blur-sm">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full border border-slate-200 overflow-hidden">
        <form id="letterheadForm" method="POST" action="{{ route('master.studio-letterheads.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="lhFormMethod" name="_method" value="POST">
            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <h3 id="lhModalTitle" class="text-base font-bold text-gray-900">Tambah Template Kop Baru</h3>
                    <button type="button" onclick="closeLetterheadModal()" class="p-1.5 text-gray-400 hover:text-gray-600 rounded-xl hover:bg-gray-100 cursor-pointer">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <div class="space-y-3">
                    <div>
                        <label for="lh_name" class="block text-xs font-bold text-gray-700 mb-1">Nama Template Kop <span class="text-rose-500">*</span></label>
                        <input type="text" id="lh_name" name="name" required placeholder="Contoh: Kop Resmi FEB UNJ 2026"
                            class="w-full px-3.5 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00]">
                    </div>

                    <div>
                        <label for="lh_file" class="block text-xs font-bold text-gray-700 mb-1">Gambar Kop Surat (PNG/JPG/WEBP, maks. 15 MB) <span id="lhFileReq" class="text-rose-500">*</span></label>
                        <div class="space-y-2 p-3 rounded-2xl checkerboard-bg border border-dashed border-gray-300">
                            <img id="lhModalPreview" src="" alt="" class="hidden max-h-36 mx-auto object-contain bg-white rounded-lg p-1 shadow-2xs">
                            <input type="file" id="lh_file" name="letterhead_file" accept=".png,.webp,.jpg,.jpeg" required
                                onchange="previewLetterheadFile(this)"
                                class="block w-full text-xs text-gray-700 file:mr-2 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white cursor-pointer">
                        </div>
                        <p class="text-[11px] text-gray-400 mt-1">Sistem otomatis mendeteksi apakah gambar berupa strip header atau kertas A4 penuh saat mencetak tanda terima ijazah.</p>
                    </div>

                    <div class="space-y-2 pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" id="lh_is_active" name="is_active" value="1" checked class="rounded border-gray-300 text-emerald-600">
                            <span class="text-xs font-semibold text-gray-700">Aktif &amp; Tampilkan di Studio Surat</span>
                        </label>

                        <label class="flex items-start gap-2 cursor-pointer p-2.5 rounded-xl bg-orange-50/70 border border-orange-200/80">
                            <input type="hidden" name="use_for_ijazah_receipt" value="0">
                            <input type="checkbox" id="lh_use_receipt" name="use_for_ijazah_receipt" value="1" class="mt-0.5 rounded border-orange-300 text-[#FF4D00]">
                            <span class="text-xs text-orange-900">
                                <strong>Pakai untuk Tanda Terima Ijazah</strong>
                                <span class="block text-[10.5px] text-orange-700/90 font-normal">Hanya 1 kop yang boleh aktif; mengaktifkan ini otomatis menonaktifkan kop tanda terima sebelumnya.</span>
                            </span>
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-100">
                    <button type="button" onclick="closeLetterheadModal()" class="px-4 py-2 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] rounded-xl shadow-xs cursor-pointer">Simpan Template</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openLetterheadModalFromBtn(btn) {
        openLetterheadModal(
            btn.dataset.id,
            btn.dataset.name,
            btn.dataset.active === '1',
            btn.dataset.receipt === '1',
            btn.dataset.url
        );
    }

    function openLetterheadModal(id = null, name = '', isActive = true, useForReceipt = false, previewUrl = '') {
        const modal = document.getElementById('letterheadModal');
        const form = document.getElementById('letterheadForm');
        const methodInput = document.getElementById('lhFormMethod');
        const title = document.getElementById('lhModalTitle');
        const fileInput = document.getElementById('lh_file');
        const fileReq = document.getElementById('lhFileReq');
        const previewImg = document.getElementById('lhModalPreview');

        if (id) {
            form.action = `/master/studio-letterheads/${id}`;
            methodInput.value = 'PUT';
            title.textContent = 'Edit Template Kop Surat';
            fileInput.required = false;
            fileReq.classList.add('hidden');
        } else {
            form.action = '{{ route('master.studio-letterheads.store') }}';
            methodInput.value = 'POST';
            title.textContent = 'Tambah Template Kop Baru';
            fileInput.required = true;
            fileReq.classList.remove('hidden');
        }

        document.getElementById('lh_name').value = name;
        document.getElementById('lh_is_active').checked = isActive;
        document.getElementById('lh_use_receipt').checked = useForReceipt;
        fileInput.value = '';

        if (previewUrl) {
            previewImg.src = previewUrl;
            previewImg.classList.remove('hidden');
        } else {
            previewImg.classList.add('hidden');
            previewImg.src = '';
        }

        modal.classList.remove('hidden');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function closeLetterheadModal() {
        document.getElementById('letterheadModal').classList.add('hidden');
    }

    function previewLetterheadFile(input) {
        const previewImg = document.getElementById('lhModalPreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof lucide !== 'undefined') lucide.createIcons();
    });
</script>
@endpush
