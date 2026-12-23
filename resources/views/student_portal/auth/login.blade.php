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
            background-color: #F6F1EC;
        }
        .sp-ambient-glow {
            background-image:
                radial-gradient(ellipse 58% 55% at 86% 14%, rgba(255, 77, 0, 0.14) 0%, transparent 65%),
                radial-gradient(ellipse 62% 58% at 12% 88%, rgba(255, 176, 124, 0.28) 0%, transparent 68%);
        }
        .sp-art-panel {
            background-color: #6B4D43;
        }
        .sp-notch-dock {
            position: absolute;
            bottom: 0;
            right: 0;
            z-index: 20;
            background: #ffffff;
            padding: 12px 0 0 12px;
            border-top-left-radius: 22px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .sp-notch-dock::before {
            content: '';
            position: absolute;
            top: -22px;
            right: 0;
            width: 22px;
            height: 22px;
            background: transparent;
            border-bottom-right-radius: 22px;
            box-shadow: 8px 8px 0 8px #ffffff;
            pointer-events: none;
        }
        .sp-notch-dock::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: -22px;
            width: 22px;
            height: 22px;
            background: transparent;
            border-bottom-right-radius: 22px;
            box-shadow: 8px 8px 0 8px #ffffff;
            pointer-events: none;
        }
        .sp-btn-orange {
            background: linear-gradient(180deg, #FF6933 0%, #FF4D00 100%);
            box-shadow: 0 8px 20px -6px rgba(255, 77, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.25);
        }
        .sp-btn-orange:hover {
            background: linear-gradient(180deg, #F55B22 0%, #E64400 100%);
        }
        .sp-slide-fade {
            transition: opacity 0.22s ease, transform 0.22s ease;
        }
        .sp-slide-fade.is-switching {
            opacity: 0;
            transform: translateY(6px);
        }
        /* Mobile Top-Center Architectural Concave Notch (paired with .sp-mobile-tab & desktop .sp-notch-dock) */
        .sp-mobile-top-notch {
            display: none;
        }
        /* Mobile Asymmetric Concave Tab (mirrors desktop .sp-notch-dock language) */
        .sp-mobile-tab {
            display: none;
        }
        @media (max-width: 767px) {
            .sp-mobile-top-notch {
                position: relative;
                top: -1px;
                height: 44px;
                background: #ffffff;
                padding: 0 18px 2px 18px;
                border-bottom-left-radius: 22px;
                border-bottom-right-radius: 22px;
                display: inline-flex;
                align-items: center;
                gap: 9px;
                filter: drop-shadow(0 6px 14px rgba(31, 14, 8, 0.14));
            }
            .sp-mobile-top-notch::before {
                content: '';
                position: absolute;
                top: 0;
                left: -22px;
                width: 22px;
                height: 22px;
                background: radial-gradient(circle at 0 100%, transparent 21.5px, #ffffff 22px);
                pointer-events: none;
            }
            .sp-mobile-top-notch::after {
                content: '';
                position: absolute;
                top: 0;
                right: -22px;
                width: 22px;
                height: 22px;
                background: radial-gradient(circle at 100% 100%, transparent 21.5px, #ffffff 22px);
                pointer-events: none;
            }
            .sp-mobile-tab {
                position: absolute;
                bottom: calc(100% - 1px);
                left: 0;
                z-index: 20;
                height: 36px;
                background: #ffffff;
                padding: 0 18px 0 20px;
                border-top-right-radius: 18px;
                display: inline-flex;
                align-items: center;
                gap: 7px;
            }
            .sp-mobile-tab::after {
                content: '';
                position: absolute;
                bottom: 0;
                right: -18px;
                width: 18px;
                height: 18px;
                background: radial-gradient(circle at 100% 0, transparent 17.5px, #ffffff 18px);
                pointer-events: none;
            }
        }
        /* Ukuran placeholder proporsional agar tetap rapi di mobile maupun desktop */
        input[type="text"]::placeholder,
        input[type="password"]::placeholder {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            font-size: 12.5px;
            font-weight: 400;
            color: #94a3b8;
        }
        @media (max-width: 640px) {
            input[type="text"], input[type="password"] { font-size: 14px; }
        }
        /* Subtle ambient motion & entrance polish */
        @keyframes spHeroZoom {
            0% { transform: scale(1); }
            100% { transform: scale(1.06); }
        }
        @keyframes spFadeUp {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .sp-hero-kenburns {
            animation: spHeroZoom 18s ease-in-out infinite alternate;
            will-change: transform;
        }
        .sp-enter {
            animation: spFadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .sp-enter-delay {
            animation: spFadeUp 0.52s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
        }
        @media (prefers-reduced-motion: reduce) {
            .sp-hero-kenburns, .sp-enter, .sp-enter-delay {
                animation: none !important;
            }
        }
    </style>
</head>
<body class="min-h-[100dvh] text-slate-900 antialiased flex flex-col justify-start md:justify-center items-stretch md:items-center p-0 md:p-6 lg:p-10 relative">
    {{-- Soft Frosted Ambient Blur Backdrop (harmonized with right-panel artwork; login-art.jpg kept intact for easy rollback) --}}
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none" aria-hidden="true">
        <img src="{{ asset('images/student-portal/login-graduation.jpg') }}" alt=""
            class="w-full h-full object-cover object-center opacity-35 scale-125 blur-[72px] saturate-125">
        <div class="absolute inset-0 sp-ambient-glow"></div>
        <div class="absolute inset-0 bg-[#FAF6F2]/55 backdrop-blur-2xl"></div>
    </div>

    <div class="w-full md:max-w-[760px] lg:max-w-[1020px] mx-auto flex-1 md:flex-none flex flex-col">
        {{-- Main Card (Mobile: Elastic Hero + Concave Sheet | Tablet & Desktop: Floating Split Card) --}}
        <div class="flex-1 md:flex-none bg-white md:bg-white/95 md:backdrop-blur-md rounded-none md:rounded-[28px] lg:rounded-[32px] p-0 md:p-3.5 lg:p-5 border-0 md:border md:border-white md:ring-1 md:ring-slate-900/[0.05] md:shadow-[0_30px_75px_-22px_rgba(124,45,18,0.18),0_10px_28px_-12px_rgba(15,23,42,0.06)] flex flex-col md:grid md:grid-cols-12 md:gap-3.5 lg:gap-5 md:items-stretch">

            {{-- Mobile Elastic Full-Bleed Graduation Hero (Fills Remaining Screen Height) --}}
            <div class="md:hidden relative flex-1 min-h-[268px] w-full overflow-hidden text-white flex flex-col justify-between px-0 pt-0 pb-10 border-t-[5px] border-white">
                <img src="{{ asset('images/student-portal/login-graduation.jpg') }}" alt="Wisudawan FEB Universitas Negeri Jakarta"
                    class="sp-hero-kenburns absolute inset-0 w-full h-full object-cover object-[center_36%] pointer-events-none select-none">
                <div class="absolute inset-0 bg-gradient-to-tr from-[#28130C]/28 via-transparent to-[#FF4D00]/10 pointer-events-none"></div>
                <div class="absolute inset-x-0 top-0 h-16 bg-gradient-to-b from-[#1F0E08]/25 to-transparent pointer-events-none"></div>
                <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#1F0E08]/45 to-transparent pointer-events-none"></div>

                <div class="relative z-10 flex justify-center w-full">
                    <div class="sp-mobile-top-notch">
                        <img src="{{ asset('logo-unj.png') }}" alt="Logo Resmi UNJ" class="w-7 h-7 object-contain flex-shrink-0">
                        <span class="w-px h-5 bg-slate-200 flex-shrink-0" aria-hidden="true"></span>
                        <div class="leading-tight text-left">
                            <span class="block text-[10.5px] font-extrabold text-slate-900 tracking-tight whitespace-nowrap">Fakultas Ekonomi dan Bisnis</span>
                            <span class="block text-[9px] font-medium text-slate-500 mt-0.5 whitespace-nowrap">Universitas Negeri Jakarta</span>
                        </div>
                    </div>
                </div>

                {{-- Bottom-Right Interactive Live Highlight Pill (Opposite Concave Tab) --}}
                <div class="relative z-10 flex justify-end px-3.5">
                    <button type="button" id="spMobileTickerBtn" aria-label="Ganti sorotan layanan"
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-950/40 border border-white/20 backdrop-blur-md text-[10.5px] font-semibold text-white shadow-sm active:scale-95 transition-all cursor-pointer">
                        <span id="spMobileTickerText" class="sp-slide-fade whitespace-nowrap">1&times; Unggah &bull; Auto-Reuse</span>
                        <span id="spMobileTickerDots" class="inline-flex items-center gap-1 flex-shrink-0" aria-hidden="true">
                            <span class="h-1 w-2.5 rounded-full bg-white transition-all duration-300"></span>
                            <span class="h-1 w-1 rounded-full bg-white/45 transition-all duration-300"></span>
                            <span class="h-1 w-1 rounded-full bg-white/45 transition-all duration-300"></span>
                        </span>
                    </button>
                </div>
            </div>

            {{-- Left Column (Mobile: Asymmetric Concave Sheet Fit to Content | Tablet & Desktop: Editorial Form Panel) --}}
            <div class="relative z-10 -mt-7 md:mt-0 md:col-span-6 bg-white rounded-tr-[30px] md:rounded-[20px] lg:rounded-[24px] px-5 pt-5 pb-[max(1.25rem,env(safe-area-inset-bottom))] sm:px-8 md:px-6 md:py-5 lg:px-11 lg:py-8 shadow-[0_-18px_40px_-14px_rgba(31,14,8,0.22)] md:shadow-none flex flex-col justify-start md:justify-between gap-4 md:gap-5 lg:gap-8">
                {{-- Mobile Signature Concave Inverted-Corner Tab --}}
                <div class="sp-mobile-tab">
                    <span class="relative flex h-2 w-2 flex-shrink-0">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#FF4D00] opacity-55"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-[#FF4D00]"></span>
                    </span>
                    <span class="text-[11px] font-bold text-slate-900 tracking-tight whitespace-nowrap">Wisuda &amp; Ijazah</span>
                </div>

                {{-- Institutional Logo Lockup (Tablet & Desktop; Mobile Shown at Hero Top-Left) --}}
                <div class="hidden md:flex items-center gap-2.5 lg:gap-3.5">
                    <img src="{{ asset('logo-unj.png') }}" alt="Logo Resmi UNJ" class="w-9 h-9 md:w-8 md:h-8 lg:w-10 lg:h-10 object-contain flex-shrink-0">
                    <span class="w-px h-6 lg:h-7 bg-slate-200 flex-shrink-0" aria-hidden="true"></span>
                    <div class="leading-tight text-left">
                        <span class="block text-[12.5px] md:text-[12px] lg:text-[13px] font-extrabold text-slate-900 tracking-tight">Fakultas Ekonomi dan Bisnis</span>
                        <span class="block text-[10.5px] md:text-[10px] lg:text-[11px] font-medium text-slate-500 mt-0.5">Universitas Negeri Jakarta</span>
                    </div>
                </div>

                {{-- Middle Core Form Area --}}
                <div class="max-w-[380px] w-full mx-auto md:mx-0 space-y-4 lg:space-y-6">
                    <div class="sp-enter space-y-1 lg:space-y-1.5 text-left">
                        <h1 class="text-[22px] sm:text-[26px] md:text-[24px] lg:text-[32px] font-extrabold tracking-[-0.03em] text-slate-950 leading-[1.15]">
                            Selamat Datang
                        </h1>
                        <p class="text-[12px] lg:text-[13px] text-slate-500 leading-relaxed">
                            Masuk dengan NIM Anda untuk mengelola pemberkasan wisuda dan pengambilan ijazah.
                        </p>
                    </div>

                    {{-- Alerts --}}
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

                    {{-- Login Form --}}
                    <form id="studentLoginForm" method="POST" action="{{ route('student.login.submit') }}" class="sp-enter-delay space-y-3 lg:space-y-4">
                        @csrf

                        <div>
                            <label for="nim" class="block text-[11.5px] lg:text-xs font-semibold text-slate-700 mb-1.5">Nomor Induk Mahasiswa (NIM)</label>
                            <div class="relative group">
                                <span class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-[#FF4D00] transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z" />
                                    </svg>
                                </span>
                                <input id="nim" type="text" name="nim" value="{{ old('nim') }}" required autofocus
                                    inputmode="numeric" autocomplete="username"
                                    placeholder="Contoh: 1701621001"
                                    class="w-full h-11 md:h-10 lg:h-11 pl-10 pr-3.5 text-[13.5px] md:text-[13px] lg:text-sm font-mono font-medium rounded-xl border border-stone-200/90 bg-[#FAF9F8] hover:bg-white focus:bg-white hover:border-stone-300 md:border-slate-200 md:bg-white md:hover:border-slate-300 placeholder-slate-400 focus:outline-none focus:border-[#FF4D00] focus:ring-4 focus:ring-[#FF4D00]/10 transition-all">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-[11.5px] lg:text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                            <div class="relative group">
                                <span class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-[#FF4D00] transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </span>
                                <input id="password" type="password" name="password" required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password akun Anda"
                                    class="w-full h-11 md:h-10 lg:h-11 pl-10 pr-11 text-[13.5px] md:text-[13px] lg:text-sm rounded-xl border border-stone-200/90 bg-[#FAF9F8] hover:bg-white focus:bg-white hover:border-stone-300 md:border-slate-200 md:bg-white md:hover:border-slate-300 placeholder-slate-400 focus:outline-none focus:border-[#FF4D00] focus:ring-4 focus:ring-[#FF4D00]/10 transition-all">
                                <button type="button" id="togglePasswordBtn" aria-label="Tampilkan atau sembunyikan password"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-700 focus:outline-none transition-colors cursor-pointer">
                                    <svg id="eyeOpenIcon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <svg id="eyeClosedIcon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-0.5">
                            <label class="inline-flex items-center gap-2 text-[11.5px] lg:text-xs font-medium text-slate-600 cursor-pointer select-none">
                                <input type="checkbox" name="remember" class="w-3.5 h-3.5 lg:w-4 lg:h-4 rounded border-slate-300 text-[#FF4D00] focus:ring-[#FF4D00]/20">
                                <span>Ingat saya di perangkat ini</span>
                            </label>
                        </div>

                        <button type="submit" id="loginSubmitBtn"
                            class="sp-btn-orange group w-full h-11 md:h-10 lg:h-12 px-6 text-[13.5px] md:text-[13px] lg:text-sm font-bold text-white active:scale-[0.99] rounded-xl transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <span id="loginBtnText">Masuk ke Portal</span>
                            <svg id="loginArrowIcon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </form>
                </div>

                {{-- Bottom-Anchored Minimal Support Bar (Aligned with Right Panel Arrow Dock) --}}
                <div class="max-w-[380px] w-full mx-auto md:max-w-none md:mx-0 pt-3.5 lg:pt-5 border-t border-stone-100">
                    <div class="flex items-center md:flex-col lg:flex-row justify-between md:items-start lg:items-center gap-2 md:gap-0.5 lg:gap-1 text-[11px] lg:text-[11.5px]">
                        <span class="text-slate-400">Kendala akses akun?</span>
                        <span class="font-semibold text-[#FF4D00]">Layanan Akademik FEB</span>
                    </div>
                </div>
            </div>

            {{-- Right Column: Generated Sculptural FEB Artwork + Concave Cutout Controls --}}
            <div class="hidden md:flex md:col-span-6 sp-art-panel rounded-[22px] lg:rounded-[26px] relative overflow-hidden min-h-[460px] lg:min-h-[540px] flex-col justify-between p-4 lg:p-6 text-white">
                {{-- Editorial Golden-Hour Graduation Photo (previous abstract wave kept at login-art.jpg) --}}
                <img src="{{ asset('images/student-portal/login-graduation.jpg') }}" alt="Wisudawan FEB Universitas Negeri Jakarta"
                    class="absolute inset-0 w-full h-full object-cover object-top pointer-events-none select-none">
                <div class="absolute inset-0 bg-gradient-to-tr from-[#28130C]/55 via-transparent to-[#FF4D00]/15 pointer-events-none"></div>
                <div class="absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-[#2B1710]/45 via-[#2B1710]/12 to-transparent pointer-events-none"></div>
                <div class="absolute inset-x-0 bottom-0 h-3/4 bg-gradient-to-t from-[#1F0E08]/78 via-[#28130C]/28 to-transparent pointer-events-none"></div>

                {{-- Top Bar (Warm Translucent Glass over Warm Scrim) --}}
                <div class="relative z-10 flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-2 px-2.5 py-1 lg:px-3 lg:py-1.5 rounded-full bg-white/15 border border-white/25 backdrop-blur-md text-[10px] lg:text-[11px] font-semibold text-white">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#FFE2C6]"></span>
                        Wisuda &amp; Ijazah
                    </span>
                    <div class="inline-flex items-center gap-2 lg:gap-2.5 text-[10px] lg:text-[11px] font-medium text-white/95">
                        <div id="spSlideDots" class="flex items-center gap-1.5" aria-hidden="true">
                            <span class="h-1.5 w-5 rounded-full bg-white transition-all duration-300"></span>
                            <span class="h-1.5 w-1.5 rounded-full bg-white/45 transition-all duration-300"></span>
                            <span class="h-1.5 w-1.5 rounded-full bg-white/45 transition-all duration-300"></span>
                        </div>
                        <span class="h-3 w-px bg-white/30"></span>
                        <span class="tracking-wide">&copy; {{ date('Y') }} FEB UNJ</span>
                    </div>
                </div>

                {{-- Bottom Showcase Stack (Warm Glass Card Cleanly Above Corner Cutout) --}}
                <div class="relative z-10 flex flex-col gap-2.5 lg:gap-3">
                    {{-- Warm Glass Pill Tags --}}
                    <div id="spSlideTags" class="sp-slide-fade flex flex-wrap items-center gap-1.5 lg:gap-2">
                        <span class="px-2.5 py-0.5 lg:px-3 lg:py-1 rounded-full bg-white/15 border border-white/25 backdrop-blur-md text-[10px] lg:text-[11px] font-semibold text-white">
                            Auto-Reuse Dokumen
                        </span>
                        <span class="px-2.5 py-0.5 lg:px-3 lg:py-1 rounded-full bg-white/15 border border-white/25 backdrop-blur-md text-[10px] lg:text-[11px] font-semibold text-white">
                            Efisiensi Pemberkasan
                        </span>
                    </div>

                    {{-- Compact Warm Frosted Glass Card --}}
                    <div id="spSlideCard" class="sp-slide-fade rounded-[16px] lg:rounded-[20px] bg-white/14 border border-white/28 backdrop-blur-xl px-4 py-3 lg:px-5 lg:py-4 space-y-1.5 lg:space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span id="spSlideStep" class="text-[10px] lg:text-[10.5px] font-mono font-bold text-white/80 tracking-wider">
                                01 / 03
                            </span>
                            <span id="spSlideMetric" class="text-[10px] lg:text-[10.5px] font-semibold text-[#FFE0C8]">
                                1&times; Unggah &bull; 2 Tahap
                            </span>
                        </div>

                        <div class="space-y-1">
                            <h3 id="spSlideHeadline" class="text-[14px] lg:text-[15.5px] font-bold leading-snug tracking-tight text-white">
                                Berkas Valid Langsung Terbawa
                            </h3>
                            <p id="spSlideQuote" class="text-[11px] lg:text-xs text-white/88 leading-relaxed">
                                Dokumen wisuda yang sudah disetujui petugas otomatis aktif pada tahap pengambilan ijazah tanpa perlu unggah ulang.
                            </p>
                        </div>
                    </div>

                    {{-- Bottom-Left Title Row (Clean Clearance Beside White Arrow Cutout) --}}
                    <div id="spSlideMeta" class="sp-slide-fade pr-28 lg:pr-36 min-h-[42px] lg:min-h-[48px] flex flex-col justify-center pb-0.5">
                        <p id="spSlideTitle" class="text-[11.5px] lg:text-xs font-bold text-white leading-tight">Tanpa Unggah Berulang</p>
                        <p id="spSlideSub" class="text-[10px] lg:text-[11px] text-white/80 mt-0.5 leading-tight">Portal Resmi Lulusan FEB UNJ</p>
                    </div>
                </div>

                {{-- Signature Smooth Concave Inverted White Corner Cutout --}}
                <div class="sp-notch-dock">
                    <button type="button" id="spPrevSlide" aria-label="Slide sebelumnya"
                        class="w-10 h-9 lg:w-12 lg:h-11 rounded-[12px] lg:rounded-[14px] border border-slate-200/90 bg-white hover:bg-orange-50 hover:border-[#FF4D00]/45 text-slate-700 hover:text-[#FF4D00] flex items-center justify-center transition-all shadow-2xs cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                        </svg>
                    </button>
                    <button type="button" id="spNextSlide" aria-label="Slide berikutnya"
                        class="w-10 h-9 lg:w-12 lg:h-11 rounded-[12px] lg:rounded-[14px] border border-slate-200/90 bg-white hover:bg-orange-50 hover:border-[#FF4D00]/45 text-slate-700 hover:text-[#FF4D00] flex items-center justify-center transition-all shadow-2xs cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (() => {
            // Toggle password visibility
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

            // Loading state on submit
            const form = document.getElementById('studentLoginForm');
            const submitBtn = document.getElementById('loginSubmitBtn');
            const btnText = document.getElementById('loginBtnText');
            form?.addEventListener('submit', () => {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-75', 'cursor-wait');
                btnText.textContent = 'Memverifikasi...';
            });

            // Interactive Showcase Carousel
            const slides = [
                {
                    step: '01 / 03',
                    metric: '1× Unggah • 2 Tahap',
                    icon: `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`,
                    tags: ['Auto-Reuse Dokumen', 'Efisiensi Pemberkasan'],
                    headline: 'Berkas Valid Langsung Terbawa',
                    quote: 'Dokumen wisuda yang sudah disetujui petugas otomatis aktif pada tahap pengambilan ijazah tanpa perlu unggah ulang.',
                    title: 'Tanpa Unggah Berulang',
                    sub: 'Portal Resmi Lulusan FEB UNJ',
                },
                {
                    step: '02 / 03',
                    metric: 'Pantau 24/7',
                    icon: `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`,
                    tags: ['Transparan & Cepat', 'Status Real-Time'],
                    headline: 'Progres Verifikasi Jelas & Langsung',
                    quote: 'Cek status persetujuan softcopy maupun hardcopy serta catatan revisi akademik langsung dari HP Anda.',
                    title: 'Verifikasi Real-Time',
                    sub: 'Layanan Administrasi Akademik',
                },
                {
                    step: '03 / 03',
                    metric: 'Bukti Resmi PDF',
                    icon: `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>`,
                    tags: ['Tanda Terima PDF', 'Loket Akademik FEB'],
                    headline: 'Tanda Terima Digital Siap Cetak',
                    quote: 'Unduh bukti verifikasi resmi berkode unik untuk ditunjukkan saat pengambilan fisik ijazah dan transkrip nilai.',
                    title: 'Tanda Terima Digital',
                    sub: 'Fakultas Ekonomi dan Bisnis UNJ',
                },
            ];

            let currentIdx = 0;
            const tagsEl = document.getElementById('spSlideTags');
            const cardEl = document.getElementById('spSlideCard');
            const metaEl = document.getElementById('spSlideMeta');
            const stepEl = document.getElementById('spSlideStep');
            const metricEl = document.getElementById('spSlideMetric');
            const headlineEl = document.getElementById('spSlideHeadline');
            const quoteEl = document.getElementById('spSlideQuote');
            const titleEl = document.getElementById('spSlideTitle');
            const subEl = document.getElementById('spSlideSub');
            const dotsEl = document.getElementById('spSlideDots');

            function renderSlide(idx) {
                if (!tagsEl || !cardEl) return;
                tagsEl.classList.add('is-switching');
                cardEl.classList.add('is-switching');
                metaEl?.classList.add('is-switching');

                if (dotsEl) {
                    Array.from(dotsEl.children).forEach((dot, i) => {
                        dot.className = i === idx
                            ? 'h-1.5 w-5 rounded-full bg-white transition-all duration-300'
                            : 'h-1.5 w-1.5 rounded-full bg-white/45 transition-all duration-300';
                    });
                }

                setTimeout(() => {
                    const s = slides[idx];
                    tagsEl.innerHTML = s.tags.map(t =>
                        `<span class="px-2.5 py-0.5 lg:px-3 lg:py-1 rounded-full bg-white/15 border border-white/25 backdrop-blur-md text-[10px] lg:text-[11px] font-semibold text-white">${t}</span>`
                    ).join('');
                    if (stepEl) stepEl.textContent = s.step;
                    if (metricEl) metricEl.textContent = s.metric;
                    if (headlineEl) headlineEl.textContent = s.headline;
                    quoteEl.textContent = s.quote;
                    titleEl.textContent = s.title;
                    subEl.textContent = s.sub;
                    tagsEl.classList.remove('is-switching');
                    cardEl.classList.remove('is-switching');
                    metaEl?.classList.remove('is-switching');
                }, 180);
            }

            document.getElementById('spPrevSlide')?.addEventListener('click', () => {
                currentIdx = (currentIdx - 1 + slides.length) % slides.length;
                renderSlide(currentIdx);
            });

            document.getElementById('spNextSlide')?.addEventListener('click', () => {
                currentIdx = (currentIdx + 1) % slides.length;
                renderSlide(currentIdx);
            });

            // Mobile Hero Live Highlight Ticker (Auto-Rotate + Tap to Advance)
            const mobileHighlights = [
                '1× Unggah • Auto-Reuse',
                'Pantau Verifikasi 24/7',
                'Tanda Terima PDF',
            ];
            let tickerIdx = 0;
            let tickerTimer = null;
            const tickerBtn = document.getElementById('spMobileTickerBtn');
            const tickerText = document.getElementById('spMobileTickerText');
            const tickerDots = document.getElementById('spMobileTickerDots');

            function showMobileTicker(idx) {
                if (!tickerText) return;
                tickerText.classList.add('is-switching');
                if (tickerDots) {
                    Array.from(tickerDots.children).forEach((dot, i) => {
                        dot.className = i === idx
                            ? 'h-1 w-2.5 rounded-full bg-white transition-all duration-300'
                            : 'h-1 w-1 rounded-full bg-white/45 transition-all duration-300';
                    });
                }
                setTimeout(() => {
                    tickerText.textContent = mobileHighlights[idx];
                    tickerText.classList.remove('is-switching');
                }, 180);
            }

            function startTickerTimer() {
                if (tickerTimer) clearInterval(tickerTimer);
                tickerTimer = setInterval(() => {
                    tickerIdx = (tickerIdx + 1) % mobileHighlights.length;
                    showMobileTicker(tickerIdx);
                }, 4200);
            }

            if (tickerBtn && tickerText) {
                tickerBtn.addEventListener('click', () => {
                    tickerIdx = (tickerIdx + 1) % mobileHighlights.length;
                    showMobileTicker(tickerIdx);
                    startTickerTimer();
                });
                startTickerTimer();
            }
        })();
    </script>
</body>
</html>
