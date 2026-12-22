@extends('student_portal.layout')

@section('title', 'Lengkapi Profil & Ubah Password')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
        <div class="space-y-1.5">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-orange-50 text-orange-700">Langkah Pertama</span>
            <h1 class="text-xl font-extrabold text-slate-900">Lengkapi Profil &amp; Amankan Akun Anda</h1>
            <p class="text-xs text-slate-500">Halo <strong>{{ $student->name }}</strong> ({{ $student->nim }}). Sebelum memulai pemberkasan, lengkapi data berikut dan buat password baru.</p>
        </div>

        {{-- Data Akademik (Read-Only dari Admin) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200/70 text-xs">
            <div>
                <span class="text-slate-400 block text-[11px]">Program Studi</span>
                <span class="font-bold text-slate-800">{{ $student->studyProgram?->full_label ?? $student->degree_level }}</span>
            </div>
            <div>
                <span class="text-slate-400 block text-[11px]">Periode Lulusan</span>
                <span class="font-bold text-slate-800">{{ $student->graduationPeriod?->name ?? '-' }}</span>
            </div>
            <div>
                <span class="text-slate-400 block text-[11px]">Tanggal Lulus</span>
                <span class="font-bold text-slate-800">{{ $student->graduation_date?->format('d M Y') ?? '-' }}</span>
            </div>
            <div>
                <span class="text-slate-400 block text-[11px]">NIM</span>
                <span class="font-mono font-bold text-slate-800">{{ $student->nim }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('student.onboarding.store') }}" class="space-y-4 text-xs">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">No. HP / WhatsApp Aktif *</label>
                    <input type="text" name="phone" required value="{{ old('phone', $student->phone) }}" placeholder="08xxxxxxxxxx"
                        class="w-full text-sm rounded-xl border-slate-200 focus:border-orange-500">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Jenis Kelamin *</label>
                    <select name="gender" required class="w-full text-sm rounded-xl border-slate-200 focus:border-orange-500">
                        <option value="">-- Pilih --</option>
                        <option value="L" {{ old('gender', $student->gender) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('gender', $student->gender) === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Jalur Masuk Kuliah *</label>
                    <select name="entry_type" required class="w-full text-sm rounded-xl border-slate-200 focus:border-orange-500">
                        <option value="">-- Pilih Jalur --</option>
                        <option value="reguler" {{ old('entry_type', $student->entry_type) === 'reguler' ? 'selected' : '' }}>Reguler</option>
                        <option value="rpl" {{ old('entry_type', $student->entry_type) === 'rpl' ? 'selected' : '' }}>RPL (Rekognisi Pembelajaran Lampau)</option>
                        <option value="pindahan" {{ old('entry_type', $student->entry_type) === 'pindahan' ? 'selected' : '' }}>Mahasiswa Pindahan</option>
                    </select>
                    <p class="text-[11px] text-slate-400 mt-1">Menentukan apakah syarat Ekuivalensi RPL ditampilkan.</p>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Email Aktif (Opsional)</label>
                    <input type="email" name="email" value="{{ old('email', $student->email) }}" placeholder="nama@email.com"
                        class="w-full text-sm rounded-xl border-slate-200 focus:border-orange-500">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Judul Skripsi / Tesis / Disertasi (Opsional)</label>
                <textarea name="thesis_title" rows="2" placeholder="Tuliskan judul karya akhir Anda..."
                    class="w-full text-sm rounded-xl border-slate-200 focus:border-orange-500">{{ old('thesis_title', $student->thesis_title) }}</textarea>
            </div>

            @if($student->must_change_password)
                <div class="pt-4 border-t border-slate-100 space-y-3">
                    <div class="font-bold text-slate-900 text-sm">Buat Password Baru (Wajib)</div>
                    <p class="text-[11px] text-slate-500">Minimal 8 karakter dan tidak boleh sama dengan NIM Anda.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Password Baru *</label>
                            <input type="password" name="password" required minlength="8" class="w-full text-sm rounded-xl border-slate-200 focus:border-orange-500">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Konfirmasi Password Baru *</label>
                            <input type="password" name="password_confirmation" required minlength="8" class="w-full text-sm rounded-xl border-slate-200 focus:border-orange-500">
                        </div>
                    </div>
                </div>
            @endif

            <div class="pt-3">
                <button type="submit" class="w-full py-3 px-4 text-sm font-bold text-white bg-orange-600 hover:bg-orange-700 rounded-xl shadow-xs transition-colors">
                    Simpan &amp; Masuk ke Dashboard
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
