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
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; background-color: #f8fafc; }
        /* Pastikan semua input, select, dan textarea tampil rapi dengan border & padding konsisten */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="url"],
        input[type="date"],
        input[type="number"],
        select,
        textarea {
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            padding: 0.625rem 0.875rem;
            border-radius: 0.75rem;
            color: #0f172a;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
            outline: none;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="url"]:focus,
        input[type="date"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            background-color: #ffffff;
            border-color: #ea580c;
            box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
        }
        @media (max-width: 640px) {
            input[type="text"], input[type="email"], input[type="password"], input[type="url"], select, textarea {
                font-size: 16px;
            }
        }
    </style>
</head>
<body class="min-h-full text-slate-900 antialiased flex flex-col">
    @php $studentUser = auth('student')->user(); @endphp

    {{-- Top Navbar --}}
    <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-white border border-slate-200 p-1 flex items-center justify-center shadow-xs flex-shrink-0">
                    <img src="{{ asset('logo-unj.png') }}" alt="Logo UNJ" class="w-7 h-7 object-contain">
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-extrabold text-slate-900 tracking-tight truncate">Portal Wisuda &amp; Ijazah</div>
                    <div class="text-[11px] font-medium text-slate-500 truncate">FEB Universitas Negeri Jakarta</div>
                </div>
            </a>

            @if($studentUser && !$studentUser->needsOnboarding())
                <nav class="hidden md:flex items-center gap-1 text-xs font-semibold">
                    <a href="{{ route('student.dashboard') }}" class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('student.dashboard') ? 'bg-orange-50 text-orange-700 font-bold' : 'text-slate-600 hover:bg-slate-100' }}">Beranda</a>
                    @if($studentUser->canAccessWisuda())
                        <a href="{{ route('student.wisuda') }}" class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('student.wisuda') ? 'bg-orange-50 text-orange-700 font-bold' : 'text-slate-600 hover:bg-slate-100' }}">Berkas Wisuda</a>
                    @endif
                    @if($studentUser->canAccessIjazah())
                        <a href="{{ route('student.ijazah') }}" class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('student.ijazah') ? 'bg-orange-50 text-orange-700 font-bold' : 'text-slate-600 hover:bg-slate-100' }}">Pengambilan Ijazah</a>
                    @endif
                    <a href="{{ route('student.templates') }}" class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('student.templates') ? 'bg-orange-50 text-orange-700 font-bold' : 'text-slate-600 hover:bg-slate-100' }}">Template</a>
                </nav>
            @endif

            <div class="flex items-center gap-2">
                @if($studentUser)
                    @if(!$studentUser->needsOnboarding())
                        <a href="{{ route('student.profile') }}" class="hidden sm:flex items-center gap-2 px-2.5 py-1.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 transition-colors">
                            <span class="w-7 h-7 rounded-lg bg-orange-600 text-white text-[11px] font-bold flex items-center justify-center">
                                {{ strtoupper(substr($studentUser->name, 0, 2)) }}
                            </span>
                            <div class="text-left leading-tight">
                                <div class="text-xs font-bold text-slate-900 max-w-[130px] truncate">{{ $studentUser->name }}</div>
                                <div class="text-[10px] font-mono text-slate-500">{{ $studentUser->nim }}</div>
                            </div>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('student.logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-2 text-xs font-semibold text-slate-600 hover:text-red-600 hover:bg-red-50 rounded-xl transition-colors">
                            Keluar
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Mobile Nav Bar --}}
        @if($studentUser && !$studentUser->needsOnboarding())
            <div class="md:hidden border-t border-slate-100 px-3 py-1.5 flex items-center gap-1 overflow-x-auto text-xs font-semibold">
                <a href="{{ route('student.dashboard') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('student.dashboard') ? 'bg-orange-600 text-white' : 'text-slate-600' }}">Beranda</a>
                @if($studentUser->canAccessWisuda())
                    <a href="{{ route('student.wisuda') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('student.wisuda') ? 'bg-orange-600 text-white' : 'text-slate-600' }}">Berkas Wisuda</a>
                @endif
                @if($studentUser->canAccessIjazah())
                    <a href="{{ route('student.ijazah') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('student.ijazah') ? 'bg-orange-600 text-white' : 'text-slate-600' }}">Pengambilan Ijazah</a>
                @endif
                <a href="{{ route('student.templates') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('student.templates') ? 'bg-orange-600 text-white' : 'text-slate-600' }}">Template</a>
                <a href="{{ route('student.profile') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('student.profile') ? 'bg-orange-600 text-white' : 'text-slate-600' }}">Profil</a>
            </div>
        @endif
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 py-6 space-y-5">
        @if(session('success'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-medium text-emerald-900">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-medium text-rose-900">
                {{ session('error') }}
            </div>
        @endif
        @if(session('info'))
            <div class="rounded-2xl bg-blue-50 border border-blue-200 px-4 py-3 text-xs font-medium text-blue-900">
                {{ session('info') }}
            </div>
        @endif
        @if($errors->any())
            <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-900">
                <div class="font-bold mb-1">Periksa kembali isian Anda:</div>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200/70 bg-white py-4 text-center text-[11px] text-slate-400">
        &copy; {{ date('Y') }} Fakultas Ekonomi dan Bisnis — Universitas Negeri Jakarta
    </footer>
</body>
</html>
