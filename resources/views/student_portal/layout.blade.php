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
            background-color: #FAFAFA;
        }
        /* Compact 2-layer neutral hierarchy (Linear / Attio inspired) */
        .sp-tray {
            background-color: #F4F4F5;
            border: 1px solid rgba(228, 228, 231, 0.85);
            border-radius: 1rem;
            padding: 0.625rem;
        }
        @media (min-width: 640px) {
            .sp-tray {
                padding: 0.75rem;
            }
        }
        .sp-item {
            background-color: #ffffff;
            border: 1px solid rgba(228, 228, 231, 0.92);
            border-radius: 0.75rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
            transition: border-color 0.16s ease, box-shadow 0.16s ease;
        }
        .sp-item-interactive:hover {
            border-color: rgba(212, 212, 216, 1);
            box-shadow: 0 4px 12px -4px rgba(15, 23, 42, 0.07);
        }
        .sp-divider-dashed {
            border-top: 1px dashed rgba(228, 228, 231, 0.95);
        }
        .sp-toolbar-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.375rem 0.625rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: #3f3f46;
            background-color: #ffffff;
            border: 1px solid rgba(228, 228, 231, 0.95);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.025);
            transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease;
            cursor: pointer;
            white-space: nowrap;
        }
        .sp-toolbar-btn:hover {
            background-color: #f4f4f5;
            border-color: #d4d4d8;
            color: #18181b;
        }
        .sp-toolbar-btn.is-active {
            background-color: #18181b;
            border-color: #18181b;
            color: #ffffff;
        }
        /* Retained utility classes for compatibility with profile & onboarding views */
        .sp-card {
            background: #ffffff;
            border-radius: 1rem;
            border: 1px solid rgba(228, 228, 231, 0.9);
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.035);
        }
        .sp-card-hover {
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .sp-card-hover:hover {
            border-color: rgba(212, 212, 216, 1);
            box-shadow: 0 6px 18px -8px rgba(15, 23, 42, 0.08);
        }
        .sp-hero-mesh {
            background-color: #2D160E;
            background-image:
                linear-gradient(108deg, rgba(28, 13, 8, 0.84) 0%, rgba(74, 28, 14, 0.58) 54%, rgba(255, 77, 0, 0.22) 100%),
                url('{{ asset("images/student-portal/login-graduation.jpg") }}');
            background-size: cover;
            background-position: center 34%;
        }
        .sp-btn-primary {
            background-color: #FF4D00;
            color: #ffffff;
            box-shadow: 0 1px 2px rgba(255, 77, 0, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.16);
        }
        .sp-btn-primary:hover {
            background-color: #E64400;
        }
        @keyframes spFadeUp {
            0% { opacity: 0; transform: translateY(6px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .sp-enter {
            animation: spFadeUp 0.35s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        @media (prefers-reduced-motion: reduce) {
            .sp-enter {
                animation: none !important;
            }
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
            border: 1px solid #e4e4e7;
            background-color: #ffffff;
            padding: 0.55rem 0.75rem;
            border-radius: 0.625rem;
            color: #18181b;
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
            border-color: #FF4D00;
            box-shadow: 0 0 0 3px rgba(255, 77, 0, 0.12);
        }
        input::placeholder,
        textarea::placeholder {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            font-size: 12.5px;
            font-weight: 400;
            color: #a1a1aa;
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
    </style>
</head>
<body class="min-h-full text-zinc-900 antialiased flex flex-col">
    @php $studentUser = auth('student')->user(); @endphp

    {{-- Compact Top Navbar (No Sidebar) --}}
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-zinc-200/80">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between gap-3">
            <a href="{{ route('student.dashboard') }}" class="flex items-center gap-2.5 min-w-0 group">
                <img src="{{ asset('logo-unj.png') }}" alt="Logo UNJ" class="w-7 h-7 object-contain flex-shrink-0 group-hover:scale-[1.03] transition-transform">
                <span class="w-px h-5 bg-zinc-200 flex-shrink-0" aria-hidden="true"></span>
                <div class="min-w-0 leading-tight">
                    <div class="text-[13px] font-bold text-zinc-900 tracking-tight truncate">Portal Wisuda &amp; Ijazah</div>
                    <div class="text-[10px] font-medium text-zinc-500 truncate">FEB Universitas Negeri Jakarta</div>
                </div>
            </a>

            @if($studentUser && !$studentUser->needsOnboarding())
                <nav class="hidden md:flex items-center gap-0.5 p-0.5 rounded-lg bg-zinc-100/90 border border-zinc-200/75 text-xs">
                    <a href="{{ route('student.dashboard') }}"
                        class="px-3 py-1 rounded-md transition-all {{ request()->routeIs('student.dashboard') ? 'bg-white text-zinc-900 font-semibold shadow-2xs' : 'text-zinc-500 font-medium hover:text-zinc-900' }}">
                        Beranda
                    </a>
                    @if($studentUser->canAccessWisuda())
                        <a href="{{ route('student.wisuda') }}"
                            class="px-3 py-1 rounded-md transition-all {{ request()->routeIs('student.wisuda') ? 'bg-white text-zinc-900 font-semibold shadow-2xs' : 'text-zinc-500 font-medium hover:text-zinc-900' }}">
                            Berkas Wisuda
                        </a>
                    @endif
                    @if($studentUser->canAccessIjazah())
                        <a href="{{ route('student.ijazah') }}"
                            class="px-3 py-1 rounded-md transition-all {{ request()->routeIs('student.ijazah') ? 'bg-white text-zinc-900 font-semibold shadow-2xs' : 'text-zinc-500 font-medium hover:text-zinc-900' }}">
                            Ijazah
                        </a>
                    @endif
                    <a href="{{ route('student.templates') }}"
                        class="px-3 py-1 rounded-md transition-all {{ request()->routeIs('student.templates') ? 'bg-white text-zinc-900 font-semibold shadow-2xs' : 'text-zinc-500 font-medium hover:text-zinc-900' }}">
                        Template
                    </a>
                </nav>
            @endif

            <div class="flex items-center gap-1.5 sm:gap-2">
                @if($studentUser)
                    @if(!$studentUser->needsOnboarding())
                        <a href="{{ route('student.profile') }}"
                            class="hidden sm:inline-flex items-center gap-2 pl-1.5 pr-2.5 py-1 rounded-lg bg-white hover:bg-zinc-50 border border-zinc-200/85 transition-colors">
                            <span class="w-6 h-6 rounded-md bg-zinc-900 text-white text-[10px] font-bold flex items-center justify-center flex-shrink-0">
                                {{ strtoupper(substr($studentUser->name, 0, 2)) }}
                            </span>
                            <span class="text-xs font-semibold text-zinc-800 max-w-[110px] truncate">{{ $studentUser->name }}</span>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('student.logout') }}">
                        @csrf
                        <button type="submit"
                            class="px-2.5 py-1.5 text-xs font-medium text-zinc-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 pt-5 pb-6 space-y-4">
        @if(session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200/90 px-3.5 py-2.5 text-xs font-medium text-emerald-900 flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 flex-shrink-0"></span>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="rounded-xl bg-rose-50 border border-rose-200/90 px-3.5 py-2.5 text-xs font-medium text-rose-900 flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 flex-shrink-0"></span>
                <span>{{ session('error') }}</span>
            </div>
        @endif
        @if(session('info'))
            <div class="rounded-xl bg-orange-50 border border-orange-200/90 px-3.5 py-2.5 text-xs font-medium text-orange-950 flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-[#FF4D00] flex-shrink-0"></span>
                <span>{{ session('info') }}</span>
            </div>
        @endif
        @if($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200/90 px-3.5 py-2.5 text-xs text-rose-900">
                <div class="font-semibold mb-1">Periksa kembali isian Anda:</div>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-zinc-200/75 bg-white pt-3.5 pb-20 md:pb-3.5 text-center text-[11px] text-zinc-400">
        &copy; {{ date('Y') }} Fakultas Ekonomi dan Bisnis &mdash; Universitas Negeri Jakarta
    </footer>

    {{-- Mobile Fixed Bottom App Tab Bar --}}
    @if($studentUser && !$studentUser->needsOnboarding())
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
            class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-zinc-200/80 pb-[env(safe-area-inset-bottom)]">
            <div class="flex items-stretch justify-around px-1 h-16">
                @foreach($visibleTabs as $tab)
                    @php $active = request()->routeIs($tab['route']); @endphp
                    <a href="{{ route($tab['route']) }}"
                        class="relative flex-1 flex flex-col items-center justify-center gap-0.5 text-[10px] transition-colors {{ $active ? 'text-[#FF4D00] font-semibold' : 'text-zinc-400 font-medium hover:text-zinc-700' }}">
                        <span class="px-3 py-1 rounded-lg transition-colors {{ $active ? 'bg-orange-50 text-[#FF4D00]' : '' }}">
                            @switch($tab['icon'])
                                @case('home')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $active ? '2.2' : '1.8' }}">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                    </svg>
                                    @break
                                @case('wisuda')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $active ? '2.2' : '1.8' }}">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                                    </svg>
                                    @break
                                @case('ijazah')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $active ? '2.2' : '1.8' }}">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                    </svg>
                                    @break
                                @case('template')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $active ? '2.2' : '1.8' }}">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                    </svg>
                                    @break
                                @case('profile')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $active ? '2.2' : '1.8' }}">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                    @break
                            @endswitch
                        </span>
                        <span>{{ $tab['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </nav>
    @endif
</body>
</html>
