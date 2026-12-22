@extends('student_portal.layout')

@section('title', 'Profil & Keamanan Akun')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4 text-xs">
        <h1 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">Profil Mahasiswa</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
            <div><span class="text-slate-400 block text-[11px]">NIM</span><span class="font-mono font-bold text-slate-900">{{ $student->nim }}</span></div>
            <div><span class="text-slate-400 block text-[11px]">Nama Lengkap</span><span class="font-bold text-slate-900">{{ $student->name }}</span></div>
            <div><span class="text-slate-400 block text-[11px]">Program Studi</span><span class="font-bold text-slate-900">{{ $student->studyProgram?->full_label ?? $student->degree_level }}</span></div>
            <div><span class="text-slate-400 block text-[11px]">Periode Lulusan</span><span class="font-bold text-slate-900">{{ $student->graduationPeriod?->name ?? '-' }}</span></div>
        </div>

        <form method="POST" action="{{ route('student.profile.update') }}" class="space-y-4 pt-1">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">No. HP / WhatsApp *</label>
                    <input type="text" name="phone" required value="{{ old('phone', $student->phone) }}" class="w-full text-xs rounded-xl border-slate-200">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Jenis Kelamin *</label>
                    <select name="gender" required class="w-full text-xs rounded-xl border-slate-200">
                        <option value="L" {{ old('gender', $student->gender) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('gender', $student->gender) === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Jalur Masuk Kuliah *</label>
                    <select name="entry_type" required class="w-full text-xs rounded-xl border-slate-200">
                        <option value="reguler" {{ old('entry_type', $student->entry_type) === 'reguler' ? 'selected' : '' }}>Reguler</option>
                        <option value="rpl" {{ old('entry_type', $student->entry_type) === 'rpl' ? 'selected' : '' }}>RPL</option>
                        <option value="pindahan" {{ old('entry_type', $student->entry_type) === 'pindahan' ? 'selected' : '' }}>Pindahan</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $student->email) }}" class="w-full text-xs rounded-xl border-slate-200">
                </div>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Judul Skripsi / Tesis / Disertasi</label>
                <textarea name="thesis_title" rows="2" class="w-full text-xs rounded-xl border-slate-200">{{ old('thesis_title', $student->thesis_title) }}</textarea>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 font-bold text-white bg-orange-600 hover:bg-orange-700 rounded-xl">Simpan Profil</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4 text-xs">
        <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">Ubah Password</h2>
        <form method="POST" action="{{ route('student.profile.password') }}" class="space-y-3.5">
            @csrf @method('PUT')
            <div>
                <label class="block font-bold text-slate-700 mb-1">Password Saat Ini *</label>
                <input type="password" name="current_password" required class="w-full text-xs rounded-xl border-slate-200">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Password Baru (min. 8 karakter) *</label>
                    <input type="password" name="password" required minlength="8" class="w-full text-xs rounded-xl border-slate-200">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Konfirmasi Password Baru *</label>
                    <input type="password" name="password_confirmation" required minlength="8" class="w-full text-xs rounded-xl border-slate-200">
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 font-bold text-white bg-slate-900 hover:bg-slate-800 rounded-xl">Perbarui Password</button>
            </div>
        </form>
    </div>
</div>
@endsection
