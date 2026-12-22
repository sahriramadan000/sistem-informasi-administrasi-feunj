@extends('layouts.app')

@section('title', 'Tambah Akun Mahasiswa')

@push('styles')
    <style>
        .mac-card {
            background: #ffffff;
            border-radius: 1.5rem;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.03), 0 2px 6px -1px rgba(0, 0, 0, 0.02);
        }
        .mac-step-badge {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
            border: 1px solid #fed7aa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ea580c;
            font-weight: 700;
            font-size: 0.925rem;
            box-shadow: 0 2px 6px rgba(255, 77, 0, 0.08);
            flex-shrink: 0;
        }
        .std-form-wrap .select2-container--default .select2-selection--single {
            height: 42px !important;
            border-radius: 0.75rem !important;
            border: 1px solid #e2e8f0 !important;
            background-color: #ffffff !important;
            display: flex !important;
            align-items: center !important;
        }
        .std-form-wrap .select2-container--default .select2-selection--single .select2-selection__rendered {
            font-size: 0.8125rem !important;
            line-height: 40px !important;
            padding-left: 0.85rem !important;
            padding-right: 1.9rem !important;
            color: #0f172a !important;
        }
        .std-form-wrap .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px !important;
        }
        .stage-toggle-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.15rem;
            border-radius: 1rem;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.18s ease;
        }
        .stage-toggle-card:hover { border-color: #cbd5e1; background: #f8fafc; }
        .stage-toggle-card:has(input:checked) { background: #fff7ed; border-color: #FF4D00; }
        .stage-toggle-card.is-sky:has(input:checked) { background: #f0f9ff; border-color: #0284c7; }
        .mac-switch { position: relative; display: inline-flex; width: 42px; height: 24px; flex-shrink: 0; }
        .mac-switch input { opacity: 0; width: 0; height: 0; position: absolute; }
        .mac-switch-track { position: absolute; inset: 0; border-radius: 9999px; background: #cbd5e1; transition: background-color 0.2s ease; }
        .mac-switch-track::after { content: ''; position: absolute; top: 3px; left: 3px; width: 18px; height: 18px; border-radius: 9999px; background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.18); transition: transform 0.2s ease; }
        .mac-switch input:checked + .mac-switch-track { background: #FF4D00; }
        .mac-switch.is-sky input:checked + .mac-switch-track { background: #0284c7; }
        .mac-switch input:checked + .mac-switch-track::after { transform: translateX(18px); }
    </style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto space-y-6 pb-12">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-gray-200/80">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#FF4D00] to-amber-500 flex items-center justify-center text-white shadow-xs flex-shrink-0">
                <i data-lucide="user-plus" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Tambah Mahasiswa</h1>
                <p class="text-xs sm:text-sm text-gray-500">Buat akun portal pemberkasan wisuda &amp; ijazah baru untuk mahasiswa FEB UNJ</p>
            </div>
        </div>

        <a href="{{ route('graduation.students.index') }}"
            class="inline-flex items-center gap-2 px-4 py-2 text-xs sm:text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 border border-gray-200 rounded-full shadow-2xs hover:shadow-xs transition-all active:scale-[0.98] self-start sm:self-auto">
            <i data-lucide="arrow-left" class="w-4 h-4 text-gray-500"></i>
            <span>Kembali</span>
        </a>
    </div>

    {{-- Form Card --}}
    <div class="mac-card overflow-hidden">
        <form method="POST" action="{{ route('graduation.students.store') }}" class="std-form-wrap p-6 sm:p-8 space-y-8">
            @csrf

            {{-- Section 1: Identitas Mahasiswa --}}
            <div class="space-y-5">
                <div class="flex items-center gap-3 pb-3 border-b border-gray-100">
                    <div class="mac-step-badge">1</div>
                    <div>
                        <h2 class="text-base font-bold text-gray-900 tracking-tight">Identitas Mahasiswa</h2>
                        <p class="text-xs text-gray-500">NIM akan digunakan sebagai username login sekaligus password awal</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    {{-- NIM --}}
                    <div class="space-y-1.5">
                        <label for="nim" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                            <i data-lucide="hash" class="w-3.5 h-3.5 text-gray-400"></i>
                            NIM <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="nim" name="nim" value="{{ old('nim') }}" required
                            placeholder="Contoh: 1705621001"
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs transition-all placeholder:text-gray-400 @error('nim') !border-rose-500 @enderror">
                        @error('nim')
                            <p class="text-[11px] text-rose-600 flex items-center gap-1 mt-1"><i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama Lengkap --}}
                    <div class="space-y-1.5">
                        <label for="name" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                            <i data-lucide="user" class="w-3.5 h-3.5 text-gray-400"></i>
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            placeholder="Contoh: Budi Santoso"
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs transition-all placeholder:text-gray-400 @error('name') !border-rose-500 @enderror">
                        @error('name')
                            <p class="text-[11px] text-rose-600 flex items-center gap-1 mt-1"><i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    {{-- No. HP --}}
                    <div class="space-y-1.5">
                        <label for="phone" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                            <i data-lucide="phone" class="w-3.5 h-3.5 text-gray-400"></i>
                            No. HP / WhatsApp <span class="text-gray-400 font-normal">(opsional)</span>
                        </label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                            placeholder="08xxxxxxxxxx (dapat dilengkapi mahasiswa)"
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs transition-all placeholder:text-gray-400">
                    </div>

                    {{-- Jenis Kelamin & Jalur Masuk --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label for="gender" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                                <i data-lucide="users" class="w-3.5 h-3.5 text-gray-400"></i>
                                Gender
                            </label>
                            <select id="gender" name="gender"
                                class="w-full px-3 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs cursor-pointer">
                                <option value="">-- Opsional --</option>
                                <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label for="entry_type" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                                <i data-lucide="compass" class="w-3.5 h-3.5 text-gray-400"></i>
                                Jalur Masuk
                            </label>
                            <select id="entry_type" name="entry_type"
                                class="w-full px-3 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs cursor-pointer">
                                <option value="">-- Opsional --</option>
                                <option value="reguler" {{ old('entry_type') === 'reguler' ? 'selected' : '' }}>Reguler</option>
                                <option value="rpl" {{ old('entry_type') === 'rpl' ? 'selected' : '' }}>RPL</option>
                                <option value="pindahan" {{ old('entry_type') === 'pindahan' ? 'selected' : '' }}>Pindahan / Alih Jenjang</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section 2: Data Akademik & Kelulusan --}}
            <div class="space-y-5">
                <div class="flex items-center gap-3 pb-3 border-b border-gray-100">
                    <div class="mac-step-badge">2</div>
                    <div>
                        <h2 class="text-base font-bold text-gray-900 tracking-tight">Data Akademik &amp; Kelulusan</h2>
                        <p class="text-xs text-gray-500">Menentukan daftar dokumen syarat wisuda/ijazah serta struktur folder Google Drive</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
                    <div class="sm:col-span-2 space-y-1.5">
                        <label for="study_program_id" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                            <i data-lucide="building-2" class="w-3.5 h-3.5 text-gray-400"></i>
                            Program Studi <span class="text-rose-500">*</span>
                        </label>
                        <select id="study_program_id" name="study_program_id" required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs cursor-pointer @error('study_program_id') !border-rose-500 @enderror">
                            <option value="">-- Pilih Program Studi --</option>
                            @foreach($programs as $prog)
                                <option value="{{ $prog->id }}" {{ old('study_program_id') == $prog->id ? 'selected' : '' }}>{{ $prog->full_label }}</option>
                            @endforeach
                        </select>
                        @error('study_program_id')
                            <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="graduation_date" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                            <i data-lucide="calendar-check" class="w-3.5 h-3.5 text-gray-400"></i>
                            Tanggal Lulus <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="graduation_date" name="graduation_date" value="{{ old('graduation_date') }}" required
                            placeholder="Pilih tanggal lulus..."
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs cursor-pointer @error('graduation_date') !border-rose-500 @enderror">
                        @error('graduation_date')
                            <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3 space-y-1.5">
                        <label for="graduation_period_id" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                            <i data-lucide="calendar-range" class="w-3.5 h-3.5 text-gray-400"></i>
                            Lulusan Semester / Periode <span class="text-rose-500">*</span>
                        </label>
                        <select id="graduation_period_id" name="graduation_period_id" required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs cursor-pointer @error('graduation_period_id') !border-rose-500 @enderror">
                            @foreach($periods as $p)
                                <option value="{{ $p->id }}" {{ old('graduation_period_id', $periods->firstWhere('is_active', true)?->id) == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('graduation_period_id')
                            <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Section 3: Pengaturan Akses Tahap Portal Mahasiswa --}}
            <div class="space-y-4">
                <div class="flex items-center gap-3 pb-3 border-b border-gray-100">
                    <div class="mac-step-badge">3</div>
                    <div>
                        <h2 class="text-base font-bold text-gray-900 tracking-tight">Akses Dashboard Portal Mahasiswa</h2>
                        <p class="text-xs text-gray-500">Pilih tahap pemberkasan yang langsung ditampilkan saat mahasiswa login</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="stage-toggle-card">
                        <div>
                            <div class="text-xs font-extrabold text-gray-900">Tahap 1 &middot; Pemberkasan Wisuda</div>
                            <p class="text-[11px] text-gray-500 mt-0.5 leading-relaxed">
                                Tampilkan menu &amp; unggahan Wisuda di dashboard mahasiswa.
                            </p>
                        </div>
                        <span class="mac-switch">
                            <input type="checkbox" name="wisuda_enabled" value="1" {{ old('wisuda_enabled', '1') ? 'checked' : '' }}>
                            <span class="mac-switch-track"></span>
                        </span>
                    </label>

                    <label class="stage-toggle-card is-sky">
                        <div>
                            <div class="text-xs font-extrabold text-gray-900">Tahap 2 &middot; Pengambilan Ijazah</div>
                            <p class="text-[11px] text-gray-500 mt-0.5 leading-relaxed">
                                Biarkan nonaktif jika mahasiswa masih fokus di tahap wisuda.
                            </p>
                        </div>
                        <span class="mac-switch is-sky">
                            <input type="checkbox" name="ijazah_enabled" value="1" {{ old('ijazah_enabled') ? 'checked' : '' }}>
                            <span class="mac-switch-track"></span>
                        </span>
                    </label>
                </div>

                <div class="rounded-xl bg-amber-50/80 border border-amber-200/80 px-4 py-3 text-xs text-amber-900 flex items-start gap-2.5">
                    <i data-lucide="info" class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5"></i>
                    <span>
                        Password awal akun mahasiswa otomatis disetel sama dengan <strong>NIM</strong>, dan mahasiswa wajib mengganti password serta melengkapi profil saat pertama kali login.
                    </span>
                </div>
            </div>

            {{-- Footer Actions --}}
            <div class="flex items-center justify-end gap-3 pt-5 border-t border-gray-100">
                <a href="{{ route('graduation.students.index') }}"
                    class="px-5 py-2.5 text-xs sm:text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-2.5 text-xs sm:text-sm font-bold text-white bg-[#FF4D00] hover:bg-[#e64500] rounded-xl shadow-xs transition-all active:scale-[0.98] cursor-pointer">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan Akun Mahasiswa</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof flatpickr !== 'undefined') {
        flatpickr('#graduation_date', {
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'd M Y',
            altInputClass: 'w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs cursor-pointer',
            locale: 'id'
        });
    }
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#study_program_id').select2({ placeholder: '-- Pilih Program Studi --', width: '100%' });
        $('#graduation_period_id').select2({ placeholder: '-- Pilih Semester / Periode --', width: '100%' });
        $('#gender').select2({ placeholder: '-- Opsional --', allowClear: true, minimumResultsForSearch: Infinity, width: '100%' });
        $('#entry_type').select2({ placeholder: '-- Opsional --', allowClear: true, minimumResultsForSearch: Infinity, width: '100%' });
    }
});
</script>
@endpush
@endsection
