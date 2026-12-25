<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Wisuda & Ijazah') — FEB UNJ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('logo-unj.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #F4F5F7;
        }
        /* Subtle architectural dot-grid & warm ambient light blooms */
        .sp-backdrop-dots {
            background-image: radial-gradient(rgba(15, 23, 42, 0.045) 1px, transparent 1px);
            background-size: 24px 24px;
            -webkit-mask-image: radial-gradient(ellipse 75% 70% at 50% 25%, #000 35%, transparent 100%);
            mask-image: radial-gradient(ellipse 75% 70% at 50% 25%, #000 35%, transparent 100%);
        }
        .sp-backdrop-glow {
            background-image:
                radial-gradient(ellipse 52% 45% at 88% 4%, rgba(255, 96, 36, 0.085) 0%, transparent 65%),
                radial-gradient(ellipse 58% 48% at 10% 92%, rgba(255, 180, 130, 0.11) 0%, transparent 68%);
        }
        /* Elevated frosted white surfaces with crisp top-edge highlight */
        .sp-surface,
        .sp-card {
            background-color: rgba(255, 255, 255, 0.92);
            -webkit-backdrop-filter: blur(12px);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.85);
            border-radius: 1.25rem;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.04),
                0 10px 28px -14px rgba(15, 23, 42, 0.09),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
        }
        .sp-stage-card {
            background-image: radial-gradient(ellipse 65% 90% at 100% 0%, rgba(255, 77, 0, 0.05) 0%, transparent 62%);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }
        .sp-stage-card:hover {
            border-color: rgba(255, 106, 43, 0.35);
            box-shadow:
                0 2px 6px rgba(15, 23, 42, 0.04),
                0 18px 36px -16px rgba(15, 23, 42, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
            transform: translateY(-1px);
        }
        .sp-stage-card-slate {
            background-image: radial-gradient(ellipse 65% 90% at 100% 0%, rgba(15, 23, 42, 0.04) 0%, transparent 62%);
        }
        .sp-stage-card-slate:hover {
            border-color: rgba(148, 163, 184, 0.65);
        }
        .sp-surface-hover,
        .sp-card-hover {
            transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
        }
        .sp-surface-hover:hover,
        .sp-card-hover:hover {
            border-color: rgba(255, 106, 43, 0.35);
            box-shadow: 0 10px 26px -10px rgba(15, 23, 42, 0.09), 0 2px 6px rgba(255, 77, 0, 0.05);
            transform: translateY(-1px);
        }
        .sp-item {
            background-color: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.78);
            border-radius: 1rem;
            box-shadow: 0 2px 10px -4px rgba(15, 23, 42, 0.055), 0 1px 2px rgba(15, 23, 42, 0.025);
            transition: border-color 0.16s ease, box-shadow 0.16s ease;
        }
        .sp-item-interactive:hover {
            border-color: rgba(255, 106, 43, 0.38);
            box-shadow: 0 8px 22px -10px rgba(15, 23, 42, 0.09), 0 2px 6px rgba(255, 77, 0, 0.05);
        }
        .sp-tray {
            background-color: #EAEEF3;
            border: 1px solid rgba(203, 213, 225, 0.45);
            border-radius: 1.25rem;
            padding: 0.625rem;
        }
        @media (min-width: 640px) {
            .sp-tray {
                padding: 0.75rem;
            }
        }
        .sp-divider-dashed {
            border-top: 1px dashed rgba(226, 232, 240, 0.95);
        }
        /* Vibrant FEB Orange Brand Tile (inspired by Premium Plan icon tile) */
        .sp-brand-tile {
            background: linear-gradient(135deg, #FF6E35 0%, #E64400 100%);
            box-shadow: 0 6px 14px -5px rgba(255, 77, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }
        /* Primary FEB Orange Button */
        .sp-btn-primary {
            background: linear-gradient(180deg, #FF6529 0%, #E84600 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px -4px rgba(255, 77, 0, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }
        .sp-btn-primary:hover {
            background: linear-gradient(180deg, #F5581C 0%, #D93F00 100%);
        }
        /* Soft Orange Action Button (inspired by reference Share button) */
        .sp-btn-soft {
            background-color: #FFF3EC;
            color: #EA580C;
            border: 1px solid rgba(255, 138, 84, 0.24);
            transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease;
        }
        .sp-btn-soft:hover {
            background-color: #FFE6D6;
            border-color: rgba(255, 106, 43, 0.42);
            color: #C2410C;
        }
        /* Toolbar Filter Tabs (Active uses outlined soft orange matching reference) */
        .sp-toolbar-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.4rem 0.72rem;
            border-radius: 0.625rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            background-color: transparent;
            border: 1px solid transparent;
            transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease;
            cursor: pointer;
            white-space: nowrap;
        }
        .sp-toolbar-btn:hover {
            background-color: #F1F5F9;
            color: #1e293b;
        }
        .sp-toolbar-btn.is-active {
            background-color: #FFF3EC;
            border-color: #FF6A2B;
            color: #D93F00;
        }
        /* Subtle entrance motion */
        @keyframes spFadeUp {
            0% { opacity: 0; transform: translateY(6px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .sp-enter {
            animation: spFadeUp 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        @media (prefers-reduced-motion: reduce) {
            .sp-enter {
                animation: none !important;
            }
            .sp-surface-hover:hover,
            .sp-card-hover:hover,
            .sp-stage-card:hover {
                transform: none;
            }
        }
        .sp-hero-mesh {
            background-color: #2D160E;
            background-image:
                linear-gradient(108deg, rgba(28, 13, 8, 0.84) 0%, rgba(74, 28, 14, 0.58) 54%, rgba(255, 77, 0, 0.22) 100%),
                url('{{ asset("images/student-portal/login-graduation.jpg") }}');
            background-size: cover;
            background-position: center 34%;
        }
        /* Global form controls (skip .sp-search-input so compact toolbar keeps Tailwind padding) */
        input[type="text"]:not(.sp-search-input),
        input[type="email"]:not(.sp-search-input),
        input[type="password"]:not(.sp-search-input),
        input[type="url"]:not(.sp-search-input),
        input[type="date"]:not(.sp-search-input),
        input[type="number"]:not(.sp-search-input),
        select,
        textarea {
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
            padding: 0.6rem 0.8rem;
            border-radius: 0.75rem;
            color: #0f172a;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
            outline: none;
        }
        input[type="text"]:not(.sp-search-input):focus,
        input[type="email"]:not(.sp-search-input):focus,
        input[type="password"]:not(.sp-search-input):focus,
        input[type="url"]:not(.sp-search-input):focus,
        input[type="date"]:not(.sp-search-input):focus,
        input[type="number"]:not(.sp-search-input):focus,
        select:focus,
        textarea:focus {
            background-color: #ffffff;
            border-color: #FF6A2B;
            box-shadow: 0 0 0 3px rgba(255, 77, 0, 0.12);
        }
        input::placeholder,
        textarea::placeholder {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            font-size: 12.5px;
            font-weight: 400;
            color: #94a3b8;
        }
        @media (max-width: 640px) {
            input[type="text"]:not(.sp-search-input),
            input[type="email"]:not(.sp-search-input),
            input[type="password"]:not(.sp-search-input),
            input[type="url"]:not(.sp-search-input),
            select,
            textarea {
                font-size: 14px;
            }
        }
        .sp-revision-notch {
            --rev-bg: #BE123C;
            position: relative;
            background: var(--rev-bg);
            border-radius: 0 0 16px 16px;
            transition: background-color 160ms ease;
        }
        .sp-revision-notch:hover {
            --rev-bg: #9F1239;
        }
        .sp-revision-notch::before,
        .sp-revision-notch::after {
            content: '';
            position: absolute;
            top: 0;
            width: 12px;
            height: 12px;
            pointer-events: none;
        }
        .sp-revision-notch::before {
            left: -12px;
            background: radial-gradient(circle at 0 100%, transparent 11.75px, var(--rev-bg) 12.25px);
        }
        .sp-revision-notch::after {
            right: -12px;
            background: radial-gradient(circle at 100% 100%, transparent 11.75px, var(--rev-bg) 12.25px);
        }
        .sp-nav-shell {
            filter: drop-shadow(0 8px 20px rgba(15, 23, 42, 0.08));
        }
        .sp-nav-canopy {
            background: #ffffff;
            border-radius: 0 0 26px 26px;
        }
        .sp-nav-cradle {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            bottom: -16px;
            background: #ffffff;
            border-radius: 0;
            padding: 5px 6px 7px 6px;
        }
    </style>
</head>
<body class="min-h-full text-slate-900 antialiased flex flex-col relative">
    @php $studentUser = auth('student')->user(); @endphp

    {{-- Ambient Backdrop Layer (Dot Grid + Soft Warm FEB Light Blooms) --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="absolute inset-0 sp-backdrop-glow"></div>
        <div class="absolute inset-0 sp-backdrop-dots"></div>
    </div>

    {{-- Top-Docked Architectural Canopy Navbar with Concave Center Cradle --}}
    <header class="sticky top-0 z-30 px-4 sm:px-6 pointer-events-none">
        <div class="sp-nav-shell pointer-events-auto max-w-5xl mx-auto">
            <div class="sp-nav-canopy relative">
                {{-- Thin FEB Orange Top Accent Rule --}}
                <div class="h-[2.5px] w-full bg-gradient-to-r from-[#FF6226] via-[#EA4A0A] to-[#FF8A5B]" aria-hidden="true"></div>

                <div class="h-14 px-4 sm:px-5 flex items-center justify-between gap-3">
                    {{-- Brand (Logo & Portal Name — Unchanged) --}}
                    <a href="{{ route('student.dashboard') }}" class="flex items-center gap-2.5 min-w-0 group">
                        <img src="{{ asset('logo-unj.png') }}" alt="Logo UNJ" class="w-8 h-8 object-contain flex-shrink-0 group-hover:scale-[1.03] transition-transform">
                        <span class="w-px h-5 bg-slate-200 flex-shrink-0" aria-hidden="true"></span>
                        <div class="min-w-0 leading-tight">
                            <div class="text-[13px] font-bold text-slate-900 tracking-tight truncate">Portal Wisuda &amp; Ijazah</div>
                            <div class="text-[10px] font-medium text-slate-500 truncate">FEB Universitas Negeri Jakarta</div>
                        </div>
                    </a>

                    {{-- Right Account Dropdown Capsule --}}
                    <div class="flex items-center flex-shrink-0">
                        @if($studentUser)
                            @php
                                $isProfileActive = request()->routeIs('student.profile');
                                $initials = strtoupper(substr($studentUser->name, 0, 2));
                            @endphp
                            <div class="relative" id="spAccountMenuWrap">
                                <button type="button" id="spAccountMenuBtn" aria-expanded="false" aria-haspopup="true"
                                    class="inline-flex items-center gap-2 pl-1 pr-2.5 sm:pr-3 py-1 rounded-full border transition-all cursor-pointer {{ $isProfileActive ? 'bg-[#FFF8F4] border-[#FF6A2B]/35 text-[#D93F00]' : 'bg-slate-50/90 hover:bg-slate-100/80 border-slate-200/80 text-slate-800' }}">
                                    <span class="relative sp-brand-tile w-7 h-7 rounded-full text-[10.5px] font-bold flex items-center justify-center flex-shrink-0">
                                        {{ $initials }}
                                        <span class="absolute -bottom-0.5 -right-0.5 w-2 h-2 rounded-full bg-emerald-500 ring-2 ring-white" aria-hidden="true"></span>
                                    </span>
                                    <span class="hidden sm:inline text-xs font-semibold max-w-[120px] truncate">{{ $studentUser->name }}</span>
                                    <svg id="spAccountMenuChevron" xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-slate-400 transition-transform duration-150 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </button>

                                <div id="spAccountMenuPanel" role="menu" aria-labelledby="spAccountMenuBtn"
                                    class="hidden opacity-0 scale-95 transition-all duration-150 origin-top-right absolute right-0 mt-2.5 w-60 rounded-2xl bg-white/95 backdrop-blur-xl border border-slate-200/85 ring-1 ring-slate-900/[0.04] shadow-[0_18px_40px_-14px_rgba(15,23,42,0.18)] overflow-hidden z-50">
                                    <div class="px-3.5 py-3 bg-slate-50/85 border-b border-slate-200/70 flex items-center gap-2.5">
                                        <span class="sp-brand-tile w-8 h-8 rounded-xl text-[11px] font-bold flex items-center justify-center flex-shrink-0">
                                            {{ $initials }}
                                        </span>
                                        <div class="min-w-0 leading-tight">
                                            <div class="text-xs font-bold text-slate-900 truncate">{{ $studentUser->name }}</div>
                                            <div class="font-mono text-[11px] text-slate-500 truncate mt-0.5">{{ $studentUser->nim }}</div>
                                        </div>
                                    </div>

                                    <div class="p-1.5">
                                        @if(!$studentUser->needsOnboarding())
                                            <a href="{{ route('student.profile') }}" role="menuitem"
                                                class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ $isProfileActive ? 'bg-[#FFF3EC] text-[#D93F00]' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0 {{ $isProfileActive ? 'text-[#EA580C]' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                                </svg>
                                                <span>Profil &amp; Akun</span>
                                            </a>
                                            <div class="my-1 border-t border-slate-100" aria-hidden="true"></div>
                                        @endif

                                        <button type="button" id="spOpenLogoutModalBtn" role="menuitem"
                                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                            </svg>
                                            <span>Keluar</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Center Concave Hanging Nav Cradle (Obsidian Pill Dock + Precision SVG S-Curve Wings) --}}
                @if($studentUser && !$studentUser->needsOnboarding())
                    <nav aria-label="Navigasi Portal" class="sp-nav-cradle hidden md:flex items-center">
                        {{-- Left SVG S-Curve Wing (1px overlap eliminates hairline seam at all zoom/DPI) --}}
                        <svg class="pointer-events-none absolute bottom-0 -left-[28px] w-[29px] h-[17px]" viewBox="0 0 29 17" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M 0 0 L 29 0 L 29 17 L 28 17 C 14 17, 14 1, 0 1 Z" fill="#ffffff" />
                        </svg>
                        {{-- Right SVG S-Curve Wing --}}
                        <svg class="pointer-events-none absolute bottom-0 -right-[28px] w-[29px] h-[17px]" viewBox="0 0 29 17" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M 0 0 L 29 0 L 29 1 C 15 1, 15 17, 1 17 L 0 17 Z" fill="#ffffff" />
                        </svg>

                        <div class="relative z-10 flex items-center gap-0.5 p-1 rounded-full bg-[#111827] ring-1 ring-slate-900/10 text-xs">
                            @php
                                $navItems = [
                                    ['route' => 'student.dashboard', 'label' => 'Beranda', 'icon' => 'home', 'show' => true],
                                    ['route' => 'student.wisuda', 'label' => 'Berkas Wisuda', 'icon' => 'wisuda', 'show' => $studentUser->canAccessWisuda()],
                                    ['route' => 'student.ijazah', 'label' => 'Ijazah', 'icon' => 'ijazah', 'show' => $studentUser->canAccessIjazah()],
                                    ['route' => 'student.templates', 'label' => 'Template', 'icon' => 'template', 'show' => true],
                                ];
                            @endphp
                            @foreach($navItems as $item)
                                @if($item['show'])
                                    @php $isActive = request()->routeIs($item['route']); @endphp
                                    <a href="{{ route($item['route']) }}"
                                        class="inline-flex items-center gap-1.5 px-2.5 lg:px-3.5 py-1.5 rounded-full whitespace-nowrap transition-all {{ $isActive ? 'bg-gradient-to-r from-[#FF6226] to-[#EA4A0A] text-white font-semibold shadow-[0_3px_10px_-2px_rgba(234,74,10,0.55)]' : 'text-slate-300 font-medium hover:text-white hover:bg-white/10' }}">
                                        @switch($item['icon'])
                                            @case('home')
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 hidden lg:inline-block flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $isActive ? '2.2' : '1.9' }}" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                                </svg>
                                                @break
                                            @case('wisuda')
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 hidden lg:inline-block flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $isActive ? '2.2' : '1.9' }}" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                                                </svg>
                                                @break
                                            @case('ijazah')
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 hidden lg:inline-block flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $isActive ? '2.2' : '1.9' }}" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                                </svg>
                                                @break
                                            @case('template')
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 hidden lg:inline-block flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $isActive ? '2.2' : '1.9' }}" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                                </svg>
                                                @break
                                        @endswitch
                                        <span>{{ $item['label'] }}</span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </nav>
                @endif
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 pt-5 md:pt-8 pb-8 space-y-4">
        @if(session('success'))
            <div data-sp-alert role="status"
                class="sp-surface relative overflow-hidden px-4 py-3 sm:px-5 pl-5 sm:pl-6 flex items-start gap-3 transition-all duration-200">
                <span class="absolute left-0 top-2.5 bottom-2.5 w-1 rounded-r-full bg-emerald-500" aria-hidden="true"></span>
                <span class="w-8 h-8 rounded-xl bg-[#ECFDF5] text-[#059669] flex items-center justify-center flex-shrink-0 mt-0.5" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </span>
                <div class="min-w-0 flex-1 pt-0.5">
                    <p class="text-xs font-bold text-slate-900">Berhasil</p>
                    <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ session('success') }}</p>
                </div>
                <button type="button" data-dismiss-alert aria-label="Tutup notifikasi"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center flex-shrink-0 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div data-sp-alert role="alert"
                class="sp-surface relative overflow-hidden px-4 py-3 sm:px-5 pl-5 sm:pl-6 flex items-start gap-3 !border-rose-200/80 transition-all duration-200">
                <span class="absolute left-0 top-2.5 bottom-2.5 w-1 rounded-r-full bg-rose-500" aria-hidden="true"></span>
                <span class="w-8 h-8 rounded-xl bg-[#FFF0F3] text-[#BE123C] flex items-center justify-center flex-shrink-0 mt-0.5" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </span>
                <div class="min-w-0 flex-1 pt-0.5">
                    <p class="text-xs font-bold text-slate-900">Terjadi Kendala</p>
                    <p class="text-xs font-medium text-rose-700 mt-0.5 leading-relaxed">{{ session('error') }}</p>
                </div>
                <button type="button" data-dismiss-alert aria-label="Tutup notifikasi"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center flex-shrink-0 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif
        @if(session('info'))
            <div data-sp-alert role="status"
                class="sp-surface relative overflow-hidden px-4 py-3 sm:px-5 pl-5 sm:pl-6 flex items-start gap-3 transition-all duration-200">
                <span class="absolute left-0 top-2.5 bottom-2.5 w-1 rounded-r-full bg-[#FF4D00]" aria-hidden="true"></span>
                <span class="w-8 h-8 rounded-xl bg-[#FFF3EC] text-[#EA580C] flex items-center justify-center flex-shrink-0 mt-0.5" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                </span>
                <div class="min-w-0 flex-1 pt-0.5">
                    <p class="text-xs font-bold text-slate-900">Informasi</p>
                    <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ session('info') }}</p>
                </div>
                <button type="button" data-dismiss-alert aria-label="Tutup notifikasi"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center flex-shrink-0 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif
        @if($errors->any())
            <div data-sp-alert role="alert"
                class="sp-surface relative overflow-hidden px-4 py-3 sm:px-5 pl-5 sm:pl-6 flex items-start gap-3 !border-rose-200/80 transition-all duration-200">
                <span class="absolute left-0 top-2.5 bottom-2.5 w-1 rounded-r-full bg-rose-500" aria-hidden="true"></span>
                <span class="w-8 h-8 rounded-xl bg-[#FFF0F3] text-[#BE123C] flex items-center justify-center flex-shrink-0 mt-0.5" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </span>
                <div class="min-w-0 flex-1 pt-0.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="text-xs font-bold text-slate-900">Periksa kembali isian Anda</p>
                        @if($errors->count() > 1)
                            <span class="px-1.5 py-0.5 leading-none rounded-md bg-[#FFF0F3] text-[#BE123C] text-[10px] font-bold tabular-nums">
                                {{ $errors->count() }} pesan
                            </span>
                        @endif
                    </div>
                    @if($errors->count() === 1)
                        <p class="text-xs font-medium text-rose-700 mt-0.5 leading-relaxed">{{ $errors->first() }}</p>
                    @else
                        <ul class="mt-1.5 space-y-1 text-xs font-medium text-rose-700">
                            @foreach($errors->all() as $error)
                                <li class="flex items-start gap-2 leading-snug">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-400 mt-1.5 flex-shrink-0" aria-hidden="true"></span>
                                    <span>{{ $error }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <button type="button" data-dismiss-alert aria-label="Tutup notifikasi"
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center flex-shrink-0 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @yield('content')
    </main>

    @php $hasMobileDock = $studentUser && !$studentUser->needsOnboarding(); @endphp

    <footer class="border-t border-slate-200/60 bg-transparent {{ $hasMobileDock ? 'pt-3.5 pb-24 md:pb-4' : 'py-4' }} text-center text-[11px] text-slate-400">
        &copy; {{ date('Y') }} Fakultas Ekonomi dan Bisnis &mdash; Universitas Negeri Jakarta
    </footer>

    {{-- Mobile Floating Obsidian Expanding-Pill Capsule Dock --}}
    @if($hasMobileDock)
        @php
            $mobileTabs = [
                ['route' => 'student.dashboard', 'label' => 'Beranda', 'icon' => 'home', 'show' => true],
                ['route' => 'student.wisuda', 'label' => 'Wisuda', 'icon' => 'wisuda', 'show' => $studentUser->canAccessWisuda()],
                ['route' => 'student.ijazah', 'label' => 'Ijazah', 'icon' => 'ijazah', 'show' => $studentUser->canAccessIjazah()],
                ['route' => 'student.templates', 'label' => 'Template', 'icon' => 'template', 'show' => true],
                ['route' => 'student.profile', 'label' => 'Profil', 'icon' => 'profile', 'show' => true],
            ];
            $visibleTabs = array_filter($mobileTabs, fn ($t) => $t['show']);
        @endphp
        <nav aria-label="Navigasi Portal Mobile"
            class="md:hidden fixed bottom-[max(0.875rem,env(safe-area-inset-bottom))] inset-x-0 z-40 px-4 flex justify-center pointer-events-none">
            <div class="pointer-events-auto inline-flex items-center gap-1.5 p-1.5 rounded-full bg-[#0F172A]/95 backdrop-blur-2xl border border-white/15 ring-1 ring-black/25 shadow-[0_18px_40px_-10px_rgba(15,23,42,0.6),inset_0_1px_0_rgba(255,255,255,0.16)] max-w-full">
                @foreach($visibleTabs as $tab)
                    @php $active = request()->routeIs($tab['route']); @endphp
                    <a href="{{ route($tab['route']) }}"
                        aria-label="{{ $tab['label'] }}"
                        title="{{ $tab['label'] }}"
                        class="active:scale-95 transition-all {{ $active ? 'inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-gradient-to-r from-[#FF6A2B] via-[#FF551A] to-[#EA4A0A] text-white shadow-[0_6px_18px_-3px_rgba(234,74,10,0.65),inset_0_1px_0_rgba(255,255,255,0.28)]' : 'w-10 h-10 rounded-full inline-flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10' }}">
                        @switch($tab['icon'])
                            @case('home')
                                <svg xmlns="http://www.w3.org/2000/svg" class="{{ $active ? 'w-4 h-4' : 'w-[18px] h-[18px]' }} flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $active ? '2.2' : '1.9' }}" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                </svg>
                                @break
                            @case('wisuda')
                                <svg xmlns="http://www.w3.org/2000/svg" class="{{ $active ? 'w-4 h-4' : 'w-[18px] h-[18px]' }} flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $active ? '2.2' : '1.9' }}" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                                </svg>
                                @break
                            @case('ijazah')
                                <svg xmlns="http://www.w3.org/2000/svg" class="{{ $active ? 'w-4 h-4' : 'w-[18px] h-[18px]' }} flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $active ? '2.2' : '1.9' }}" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                </svg>
                                @break
                            @case('template')
                                <svg xmlns="http://www.w3.org/2000/svg" class="{{ $active ? 'w-4 h-4' : 'w-[18px] h-[18px]' }} flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $active ? '2.2' : '1.9' }}" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                                @break
                            @case('profile')
                                <svg xmlns="http://www.w3.org/2000/svg" class="{{ $active ? 'w-4 h-4' : 'w-[18px] h-[18px]' }} flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $active ? '2.2' : '1.9' }}" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                                @break
                        @endswitch
                        @if($active)
                            <span class="text-[11.5px] font-bold whitespace-nowrap">{{ $tab['label'] }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </nav>
    @endif

    @if($studentUser)
        {{-- Modern Logout Confirmation Modal --}}
        <div id="spLogoutModal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="spLogoutTitle">
            <div id="spLogoutBackdrop" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity duration-200 opacity-0"></div>

            <div class="fixed inset-0 p-4 flex items-center justify-center pointer-events-none">
                <div id="spLogoutPanel"
                    class="pointer-events-auto w-full max-w-sm bg-white rounded-2xl border border-slate-200/80 shadow-[0_28px_70px_-16px_rgba(15,23,42,0.35)] overflow-hidden transform transition-all duration-200 scale-95 opacity-0">

                    <div class="relative px-6 pt-6 pb-5 text-center space-y-3">
                        <button type="button" id="spLogoutCloseBtn" aria-label="Tutup dialog"
                            class="absolute top-3.5 right-3.5 w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 border border-slate-200/80 flex items-center justify-center transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>

                        <div class="w-12 h-12 mx-auto rounded-2xl bg-[#FFF0F3] text-[#BE123C] ring-1 ring-rose-200/80 flex items-center justify-center" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                            </svg>
                        </div>

                        <div class="space-y-1">
                            <h2 id="spLogoutTitle" class="text-base font-extrabold text-slate-900 tracking-tight">Keluar dari Portal?</h2>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                Sesi akun <strong class="font-semibold text-slate-700">{{ $studentUser->name }}</strong> akan diakhiri. Anda perlu masuk kembali dengan NIM dan password.
                            </p>
                        </div>
                    </div>

                    <div class="px-5 py-3.5 bg-slate-50/90 border-t border-slate-200/80 grid grid-cols-2 gap-2.5">
                        <button type="button" id="spLogoutCancelBtn"
                            class="w-full px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-xs font-semibold text-slate-700 transition-colors cursor-pointer">
                            Batal
                        </button>
                        <form id="spLogoutForm" method="POST" action="{{ route('student.logout') }}">
                            @csrf
                            <button type="submit" id="spLogoutSubmitBtn"
                                class="w-full px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-xs transition-colors cursor-pointer disabled:opacity-65 disabled:cursor-wait">
                                Ya, Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            (() => {
                const wrap = document.getElementById('spAccountMenuWrap');
                const btn = document.getElementById('spAccountMenuBtn');
                const panel = document.getElementById('spAccountMenuPanel');
                const chevron = document.getElementById('spAccountMenuChevron');

                const openLogoutBtn = document.getElementById('spOpenLogoutModalBtn');
                const logoutModal = document.getElementById('spLogoutModal');
                const logoutBackdrop = document.getElementById('spLogoutBackdrop');
                const logoutPanel = document.getElementById('spLogoutPanel');
                const logoutCloseBtn = document.getElementById('spLogoutCloseBtn');
                const logoutCancelBtn = document.getElementById('spLogoutCancelBtn');
                const logoutForm = document.getElementById('spLogoutForm');
                const logoutSubmitBtn = document.getElementById('spLogoutSubmitBtn');

                let isOpen = false;
                let closeTimer = null;
                let isLogoutOpen = false;
                let logoutTimer = null;

                function openMenu() {
                    if (!panel || !btn) return;
                    if (closeTimer) {
                        clearTimeout(closeTimer);
                        closeTimer = null;
                    }
                    isOpen = true;
                    panel.classList.remove('hidden');
                    btn.setAttribute('aria-expanded', 'true');
                    chevron?.classList.add('rotate-180');
                    requestAnimationFrame(() => {
                        panel.classList.remove('opacity-0', 'scale-95');
                        panel.classList.add('opacity-100', 'scale-100');
                    });
                }

                function closeMenu() {
                    if (!isOpen || !panel || !btn) return;
                    isOpen = false;
                    btn.setAttribute('aria-expanded', 'false');
                    chevron?.classList.remove('rotate-180');
                    panel.classList.remove('opacity-100', 'scale-100');
                    panel.classList.add('opacity-0', 'scale-95');
                    closeTimer = setTimeout(() => {
                        if (!isOpen) panel.classList.add('hidden');
                    }, 150);
                }

                function openLogoutModal() {
                    if (!logoutModal || !logoutBackdrop || !logoutPanel) return;
                    if (logoutTimer) {
                        clearTimeout(logoutTimer);
                        logoutTimer = null;
                    }
                    closeMenu();
                    isLogoutOpen = true;
                    logoutModal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                    requestAnimationFrame(() => {
                        logoutBackdrop.classList.remove('opacity-0');
                        logoutBackdrop.classList.add('opacity-100');
                        logoutPanel.classList.remove('opacity-0', 'scale-95');
                        logoutPanel.classList.add('opacity-100', 'scale-100');
                    });
                }

                function closeLogoutModal() {
                    if (!isLogoutOpen || !logoutModal || !logoutBackdrop || !logoutPanel) return;
                    isLogoutOpen = false;
                    logoutBackdrop.classList.remove('opacity-100');
                    logoutBackdrop.classList.add('opacity-0');
                    logoutPanel.classList.remove('opacity-100', 'scale-100');
                    logoutPanel.classList.add('opacity-0', 'scale-95');
                    document.body.classList.remove('overflow-hidden');
                    logoutTimer = setTimeout(() => {
                        if (!isLogoutOpen) logoutModal.classList.add('hidden');
                    }, 200);
                }

                btn?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    isOpen ? closeMenu() : openMenu();
                });

                openLogoutBtn?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    openLogoutModal();
                });

                logoutCloseBtn?.addEventListener('click', closeLogoutModal);
                logoutCancelBtn?.addEventListener('click', closeLogoutModal);
                logoutBackdrop?.addEventListener('click', closeLogoutModal);
                logoutForm?.addEventListener('submit', () => {
                    if (logoutSubmitBtn) {
                        logoutSubmitBtn.disabled = true;
                        logoutSubmitBtn.textContent = 'Keluar...';
                    }
                });

                document.addEventListener('click', (e) => {
                    if (isOpen && wrap && !wrap.contains(e.target)) {
                        closeMenu();
                    }
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key !== 'Escape') return;
                    if (isLogoutOpen) {
                        closeLogoutModal();
                    } else if (isOpen) {
                        closeMenu();
                        btn?.focus();
                    }
                });
            })();
        </script>
    @endif

    <script>
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-dismiss-alert]');
            if (!btn) return;
            const alertEl = btn.closest('[data-sp-alert]');
            if (!alertEl) return;
            alertEl.classList.add('opacity-0', '-translate-y-1');
            setTimeout(() => alertEl.remove(), 200);
        });
    </script>
</body>
</html>
