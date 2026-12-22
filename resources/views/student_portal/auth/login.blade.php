<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Masuk Portal Wisuda &amp; Ijazah — FEB UNJ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('logo-unj.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            background-image:
                radial-gradient(at 15% 10%, rgba(234, 88, 12, 0.10) 0px, transparent 48%),
                radial-gradient(at 88% 85%, rgba(14, 165, 233, 0.08) 0px, transparent 48%);
        }
        /* Mencegah auto-zoom di iOS Safari saat tap input */
        @media (max-width: 640px) {
            input[type="text"], input[type="password"] { font-size: 16px; }
        }
    </style>
</head>
<body class="min-h-full text-slate-900 antialiased flex flex-col justify-center p-4 sm:p-6 lg:p-8">
    <div class="w-full max-w-5xl mx-auto">
        <div class="bg-white/95 backdrop-blur-md rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-900/5 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            {{-- Left Brand & Value Panel (Compact on Mobile, Rich on Desktop) --}}
            <div class="lg:col-span-5 bg-gradient-to-br from-slate-900 via-slate-900 to-orange-950 text-white p-6 sm:p-8 lg:p-10 flex flex-col justify-between relative overflow-hidden">
                <div class="absolute -top-20 -right-20 w-56 h-56 rounded-full bg-orange-500/20 blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -left-16 w-60 h-60 rounded-full bg-amber-400/15 blur-3xl pointer-events-none"></div>

                <div class="relative z-10 space-y-5">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-white p-2 shadow-md flex items-center justify-center flex-shrink-0">
                            <img src="{{ asset('logo-unj.png') }}" alt="Logo Resmi UNJ" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-orange-500/20 text-orange-200 border border-orange-400/30">
                                Portal Resmi Lulusan
                            </span>
                            <h2 class="text-base sm:text-lg font-extrabold tracking-tight mt-1 leading-snug">FEB Universitas Negeri Jakarta</h2>
                        </div>
                    </div>

                    <div class="space-y-2 pt-1">
                        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight leading-tight">
                            Pemberkasan Wisuda &amp; Pengambilan Ijazah
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                            Satu portal terpadu untuk melengkapi berkas wisuda, memantau verifikasi secara transparan, hingga pengambilan ijazah &amp; transkrip nilai.
                        </p>
                    </div>

                    {{-- Feature Highlights (Hidden on very small screens to keep form immediately reachable) --}}
                    <div class="hidden sm:grid grid-cols-1 gap-3 pt-2 text-xs">
                        <div class="flex items-start gap-3 p-3 rounded-2xl bg-white/5 border border-white/10">
                            <span class="w-8 h-8 rounded-xl bg-orange-500/20 text-orange-300 flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <div>
                                <div class="font-bold text-white">Tanpa Unggah Berulang</div>
                                <div class="text-slate-300 text-[11px] mt-0.5">Berkas wisuda yang valid otomatis terbawa ke tahap pengambilan ijazah.</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-3 rounded-2xl bg-white/5 border border-white/10">
                            <span class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <div>
                                <div class="font-bold text-white">Status Verifikasi Real-Time</div>
                                <div class="text-slate-300 text-[11px] mt-0.5">Pantau catatan revisi dan persetujuan berkas langsung dari HP Anda.</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-3 rounded-2xl bg-white/5 border border-white/10">
                            <span class="w-8 h-8 rounded-xl bg-sky-500/20 text-sky-300 flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                            </span>
                            <div>
                                <div class="font-bold text-white">Tanda Terima Digital</div>
                                <div class="text-slate-300 text-[11px] mt-0.5">Unduh bukti verifikasi resmi untuk pengambilan fisik ijazah di loket.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 hidden lg:flex items-center justify-between pt-8 mt-8 border-t border-white/10 text-[11px] text-slate-400">
                    <span>Layanan Administrasi Akademik</span>
                    <span>&copy; {{ date('Y') }} FEB UNJ</span>
                </div>
            </div>

            {{-- Right Login Form Panel --}}
            <div class="lg:col-span-7 p-6 sm:p-8 lg:p-12 flex flex-col justify-center">
                <div class="max-w-md w-full mx-auto space-y-6">
                    <div class="space-y-1">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Masuk ke Akun Mahasiswa</h2>
                        <p class="text-xs sm:text-sm text-slate-500">Gunakan kredensial akun yang telah didaftarkan oleh Layanan Akademik FEB UNJ.</p>
                    </div>

                    @if(session('success'))
                        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-medium text-emerald-800 flex items-start gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-medium text-rose-800 flex items-start gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                            <div class="space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <form id="studentLoginForm" method="POST" action="{{ route('student.login.submit') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="nim" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Induk Mahasiswa (NIM)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                </span>
                                <input id="nim" type="text" name="nim" value="{{ old('nim') }}" required autofocus
                                    inputmode="numeric" autocomplete="username"
                                    placeholder="Masukkan NIM Anda"
                                    class="w-full min-h-[48px] pl-10 pr-4 text-sm font-mono font-medium rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </span>
                                <input id="password" type="password" name="password" required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password Anda"
                                    class="w-full min-h-[48px] pl-10 pr-12 text-sm rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all">
                                <button type="button" id="togglePasswordBtn" aria-label="Tampilkan atau sembunyikan password"
                                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                    <svg id="eyeOpenIcon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <svg id="eyeClosedIcon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-0.5">
                            <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer select-none">
                                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-orange-600 focus:ring-orange-500/20">
                                <span>Tetap masuk di perangkat ini</span>
                            </label>
                        </div>

                        <button type="submit" id="loginSubmitBtn"
                            class="w-full min-h-[48px] py-3 px-5 text-sm font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-700 hover:to-amber-700 active:scale-[0.99] rounded-xl shadow-md shadow-orange-600/20 transition-all flex items-center justify-center gap-2">
                            <span id="loginBtnText">Masuk ke Portal</span>
                            <svg id="loginArrowIcon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </form>

                    {{-- Secure Help Footer (Zero Password Format Leakage) --}}
                    <div class="pt-5 border-t border-slate-100 flex items-start gap-2.5 text-[11px] sm:text-xs text-slate-500 leading-relaxed">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                        <span>
                            Belum menerima akun atau lupa password? Silakan hubungi petugas <strong>Layanan Akademik FEB UNJ</strong> untuk bantuan akses akun Anda.
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const pwInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const eyeOpen = document.getElementById('eyeOpenIcon');
            const eyeClosed = document.getElementById('eyeClosedIcon');

            toggleBtn?.addEventListener('click', () => {
                const isHidden = pwInput.type === 'password';
                pwInput.type = isHidden ? 'text' : 'password';
                eyeOpen.classList.toggle('hidden', isHidden);
                eyeClosed.classList.toggle('hidden', !isHidden);
            });

            const form = document.getElementById('studentLoginForm');
            const submitBtn = document.getElementById('loginSubmitBtn');
            const btnText = document.getElementById('loginBtnText');
            form?.addEventListener('submit', () => {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-75', 'cursor-wait');
                btnText.textContent = 'Memverifikasi...';
            });
        })();
    </script>
</body>
</html>
