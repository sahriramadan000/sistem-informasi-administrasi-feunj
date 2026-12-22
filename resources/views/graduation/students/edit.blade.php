@extends('layouts.app')

@section('title', 'Edit Mahasiswa - ' . $student->name)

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
            gap: 0.85rem;
            padding: 1rem 1.1rem;
            border-radius: 1rem;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.18s ease;
        }
        .stage-toggle-card:hover { border-color: #cbd5e1; background: #f8fafc; }
        .stage-toggle-card:has(input:checked) { background: #fff7ed; border-color: #FF4D00; }
        .stage-toggle-card.is-sky:has(input:checked) { background: #f0f9ff; border-color: #0284c7; }
        .stage-toggle-card.is-emerald:has(input:checked) { background: #ecfdf5; border-color: #10b981; }
        .mac-switch { position: relative; display: inline-flex; width: 42px; height: 24px; flex-shrink: 0; }
        .mac-switch input { opacity: 0; width: 0; height: 0; position: absolute; }
        .mac-switch-track { position: absolute; inset: 0; border-radius: 9999px; background: #cbd5e1; transition: background-color 0.2s ease; }
        .mac-switch-track::after { content: ''; position: absolute; top: 3px; left: 3px; width: 18px; height: 18px; border-radius: 9999px; background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.18); transition: transform 0.2s ease; }
        .mac-switch input:checked + .mac-switch-track { background: #FF4D00; }
        .mac-switch.is-sky input:checked + .mac-switch-track { background: #0284c7; }
        .mac-switch.is-emerald input:checked + .mac-switch-track { background: #10b981; }
        .mac-switch input:checked + .mac-switch-track::after { transform: translateX(18px); }
    </style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto space-y-6 pb-12">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-gray-200/80">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#FF4D00] to-amber-500 flex items-center justify-center text-white font-extrabold text-sm shadow-xs flex-shrink-0">
                {{ strtoupper(substr($student->name, 0, 2)) }}
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Edit Data Mahasiswa</h1>
                <p class="text-xs sm:text-sm text-gray-500">
                    {{ $student->name }} &bull; NIM {{ $student->nim }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-auto">
            <a href="{{ route('graduation.verifications.show', ['student' => $student, 'stage' => 'wisuda']) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-[#FF4D00] bg-orange-50 hover:bg-orange-100 border border-orange-200/80 rounded-full transition-colors">
                <i data-lucide="clipboard-check" class="w-3.5 h-3.5"></i>
                <span>Periksa Berkas</span>
            </a>
            <a href="{{ route('graduation.students.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 text-xs sm:text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 border border-gray-200 rounded-full shadow-2xs hover:shadow-xs transition-all active:scale-[0.98]">
                <i data-lucide="arrow-left" class="w-4 h-4 text-gray-500"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="mac-card overflow-hidden">
        <form method="POST" action="{{ route('graduation.students.update', $student) }}" class="std-form-wrap p-6 sm:p-8 space-y-8">
            @csrf
            @method('PUT')

            {{-- Section 1: Identitas Mahasiswa --}}
            <div class="space-y-5">
                <div class="flex items-center gap-3 pb-3 border-b border-gray-100">
                    <div class="mac-step-badge">1</div>
                    <div>
                        <h2 class="text-base font-bold text-gray-900 tracking-tight">Identitas Mahasiswa</h2>
                        <p class="text-xs text-gray-500">Perbarui data pribadi, kontak WhatsApp, atau jalur masuk mahasiswa</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <div class="space-y-1.5">
                        <label for="nim" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                            <i data-lucide="hash" class="w-3.5 h-3.5 text-gray-400"></i>
                            NIM <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="nim" name="nim" value="{{ old('nim', $student->nim) }}" required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs transition-all @error('nim') !border-rose-500 @enderror">
                        @error('nim')
                            <p class="text-[11px] text-rose-600 flex items-center gap-1 mt-1"><i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="name" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                            <i data-lucide="user" class="w-3.5 h-3.5 text-gray-400"></i>
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}" required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs transition-all @error('name') !border-rose-500 @enderror">
                        @error('name')
                            <p class="text-[11px] text-rose-600 flex items-center gap-1 mt-1"><i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="phone" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                            <i data-lucide="phone" class="w-3.5 h-3.5 text-gray-400"></i>
                            No. HP / WhatsApp
                        </label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $student->phone) }}"
                            placeholder="08xxxxxxxxxx"
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs transition-all">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label for="gender" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                                <i data-lucide="users" class="w-3.5 h-3.5 text-gray-400"></i>
                                Gender
                            </label>
                            <select id="gender" name="gender"
                                class="w-full px-3 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs cursor-pointer">
                                <option value="">-- Belum diisi --</option>
                                <option value="L" {{ old('gender', $student->gender) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('gender', $student->gender) === 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label for="entry_type" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                                <i data-lucide="compass" class="w-3.5 h-3.5 text-gray-400"></i>
                                Jalur Masuk
                            </label>
                            <select id="entry_type" name="entry_type"
                                class="w-full px-3 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs cursor-pointer">
                                <option value="">-- Belum diisi --</option>
                                <option value="reguler" {{ old('entry_type', $student->entry_type) === 'reguler' ? 'selected' : '' }}>Reguler</option>
                                <option value="rpl" {{ old('entry_type', $student->entry_type) === 'rpl' ? 'selected' : '' }}>RPL</option>
                                <option value="pindahan" {{ old('entry_type', $student->entry_type) === 'pindahan' ? 'selected' : '' }}>Pindahan / Alih Jenjang</option>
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
                        <p class="text-xs text-gray-500">Program studi, semester lulusan, dan tanggal kelulusan mahasiswa</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
                    <div class="sm:col-span-2 space-y-1.5">
                        <label for="study_program_id" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                            <i data-lucide="building-2" class="w-3.5 h-3.5 text-gray-400"></i>
                            Program Studi <span class="text-rose-500">*</span>
                        </label>
                        <select id="study_program_id" name="study_program_id" required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs cursor-pointer">
                            @foreach($programs as $prog)
                                <option value="{{ $prog->id }}" {{ old('study_program_id', $student->study_program_id) == $prog->id ? 'selected' : '' }}>{{ $prog->full_label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="graduation_date" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                            <i data-lucide="calendar-check" class="w-3.5 h-3.5 text-gray-400"></i>
                            Tanggal Lulus <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="graduation_date" name="graduation_date"
                            value="{{ old('graduation_date', $student->graduation_date?->format('Y-m-d')) }}" required
                            placeholder="Pilih tanggal lulus..."
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs cursor-pointer">
                    </div>

                    <div class="sm:col-span-3 space-y-1.5">
                        <label for="graduation_period_id" class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                            <i data-lucide="calendar-range" class="w-3.5 h-3.5 text-gray-400"></i>
                            Lulusan Semester / Periode <span class="text-rose-500">*</span>
                        </label>
                        <select id="graduation_period_id" name="graduation_period_id" required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-[#FF4D00] shadow-2xs cursor-pointer">
                            @foreach($periods as $p)
                                <option value="{{ $p->id }}" {{ old('graduation_period_id', $student->graduation_period_id) == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Section 3: Akses Tahap Portal & Status Akun --}}
            <div class="space-y-4">
                <div class="flex items-center gap-3 pb-3 border-b border-gray-100">
                    <div class="mac-step-badge">3</div>
                    <div>
                        <h2 class="text-base font-bold text-gray-900 tracking-tight">Akses Dashboard Portal &amp; Status Akun</h2>
                        <p class="text-xs text-gray-500">Kontrol tahap pemberkasan yang tampil di dashboard mahasiswa ini</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <label class="stage-toggle-card">
                        <div>
                            <div class="text-xs font-extrabold text-gray-900">Pemberkasan Wisuda</div>
                            <p class="text-[11px] text-gray-500 mt-0.5">Tampilkan menu Wisuda di portal.</p>
                        </div>
                        <span class="mac-switch">
                            <input type="checkbox" name="wisuda_enabled" value="1" {{ old('wisuda_enabled', $student->canAccessWisuda()) ? 'checked' : '' }}>
                            <span class="mac-switch-track"></span>
                        </span>
                    </label>

                    <label class="stage-toggle-card is-sky">
                        <div>
                            <div class="text-xs font-extrabold text-gray-900">Pengambilan Ijazah</div>
                            <p class="text-[11px] text-gray-500 mt-0.5">Tampilkan menu Ijazah di portal.</p>
                        </div>
                        <span class="mac-switch is-sky">
                            <input type="checkbox" name="ijazah_enabled" value="1" {{ old('ijazah_enabled', $student->canAccessIjazah()) ? 'checked' : '' }}>
                            <span class="mac-switch-track"></span>
                        </span>
                    </label>

                    <label class="stage-toggle-card is-emerald">
                        <input type="hidden" name="is_active" value="0">
                        <div>
                            <div class="text-xs font-extrabold text-gray-900">Akun Aktif</div>
                            <p class="text-[11px] text-gray-500 mt-0.5">Nonaktifkan untuk blokir login.</p>
                        </div>
                        <span class="mac-switch is-emerald">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $student->is_active) ? 'checked' : '' }}>
                            <span class="mac-switch-track"></span>
                        </span>
                    </label>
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
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Perubahan</span>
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
        $('#gender').select2({ placeholder: '-- Belum diisi --', allowClear: true, minimumResultsForSearch: Infinity, width: '100%' });
        $('#entry_type').select2({ placeholder: '-- Belum diisi --', allowClear: true, minimumResultsForSearch: Infinity, width: '100%' });
    }
});
</script>
@endpush
@endsection
