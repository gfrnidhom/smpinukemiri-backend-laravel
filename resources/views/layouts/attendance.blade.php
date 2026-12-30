<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Panel Admin & Absensi' }} — SMP Islam Nurul Ulum Kemiri</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
    @livewireStyles
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="h-full bg-[#F7F8FA] text-slate-900" x-data="{ sidebarOpen: false }">
    @php
        $user = auth()->user();
        $isAdmin = $user && $user->role === 'admin';
        $currentResource = request()->route('resource');
        $currentSetting = request()->route('section');
        $resourceGroups = $isAdmin ? \App\Support\AdminResourceRegistry::groupedForNavigation() : [];

        $todayRecordedCount = \App\Models\StudentAttendance::whereDate('attendance_date', today())->count();
    @endphp

    <div class="min-h-full flex">
        {{-- Mobile Overlay --}}
        <div x-show="sidebarOpen"
             x-transition.opacity
             @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-slate-950/40 backdrop-blur-xs lg:hidden"
             style="display: none;"></div>

        {{-- Modern White Sidebar (Shopeers aesthetic) --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-[252px] bg-white border-r border-slate-200/80 flex flex-col transition-transform duration-200 lg:translate-x-0 lg:static lg:inset-auto shrink-0"
        >
            {{-- Brand Header --}}
            <div class="h-16 px-5 flex items-center justify-between shrink-0">
                <a href="{{ route('attendance.dashboard') }}" wire:navigate class="flex items-center gap-2.5 group">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 text-white flex items-center justify-center shadow-sm shadow-blue-500/30">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                        </svg>
                    </div>
                    <span class="text-[15px] font-bold tracking-tight text-slate-900">SMP NU Kemiri</span>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Navigation (Clean & Organized for Large Data) --}}
            <nav class="flex-1 px-3 py-2 space-y-1 overflow-y-auto">
                {{-- Top-Level Dashboard --}}
                @php
                    $isDashboard = request()->routeIs('attendance.dashboard') || request()->routeIs('admin.dashboard');
                    $isAbsensiGroup = request()->routeIs('attendance.scan') || request()->routeIs('attendance.input') || request()->routeIs('attendance.check') || request()->routeIs('attendance.report');
                    $isKesiswaanGroup = request()->routeIs('attendance.students*') || request()->routeIs('attendance.id-cards');
                @endphp

                <a href="{{ route('attendance.dashboard') }}" wire:navigate
                   class="relative flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[13.5px] transition-all {{ $isDashboard ? 'bg-blue-50/90 text-blue-600 font-semibold' : 'text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' }}">
                    @if($isDashboard)
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-blue-600"></span>
                    @endif
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isDashboard ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                {{-- Collapsible Group 1: Absensi Siswa --}}
                <div x-data="{ open: true }" class="pt-1">
                    <button type="button" @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-[13px] font-semibold transition-colors {{ $isAbsensiGroup ? 'text-blue-600 bg-blue-50/50' : 'text-slate-700 hover:bg-slate-50' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 {{ $isAbsensiGroup ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                            </svg>
                            <span>Absensi Siswa</span>
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    <div x-show="open" class="ml-5 pl-3 border-l border-slate-200/80 my-1 space-y-0.5">
                        <a href="{{ route('attendance.scan') }}" wire:navigate
                           class="flex items-center justify-between px-2.5 py-1.5 rounded-lg text-[13px] transition-colors {{ request()->routeIs('attendance.scan') ? 'text-blue-600 font-semibold bg-blue-50/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            <span>Scan QR Absensi</span>
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-600">QR</span>
                        </a>
                        <a href="{{ route('attendance.input') }}" wire:navigate
                           class="flex items-center justify-between px-2.5 py-1.5 rounded-lg text-[13px] transition-colors {{ request()->routeIs('attendance.input') ? 'text-blue-600 font-semibold bg-blue-50/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            <span>Input Manual Kelas</span>
                            @if($todayRecordedCount > 0)
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600">{{ $todayRecordedCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('attendance.check') }}" wire:navigate
                           class="block px-2.5 py-1.5 rounded-lg text-[13px] transition-colors {{ request()->routeIs('attendance.check') ? 'text-blue-600 font-semibold bg-blue-50/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Cek Per Siswa
                        </a>
                        <a href="{{ route('attendance.report') }}" wire:navigate
                           class="block px-2.5 py-1.5 rounded-lg text-[13px] transition-colors {{ request()->routeIs('attendance.report') ? 'text-blue-600 font-semibold bg-blue-50/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Laporan &amp; Matriks
                        </a>
                    </div>
                </div>

                {{-- Collapsible Group 2: Kesiswaan & Kartu QR --}}
                <div x-data="{ open: true }" class="pt-0.5">
                    <button type="button" @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-[13px] font-semibold transition-colors {{ $isKesiswaanGroup ? 'text-blue-600 bg-blue-50/50' : 'text-slate-700 hover:bg-slate-50' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 {{ $isKesiswaanGroup ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                            <span>Kesiswaan</span>
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    <div x-show="open" class="ml-5 pl-3 border-l border-slate-200/80 my-1 space-y-0.5">
                        <a href="{{ route('attendance.students') }}" wire:navigate
                           class="block px-2.5 py-1.5 rounded-lg text-[13px] transition-colors {{ request()->routeIs('attendance.students*') ? 'text-blue-600 font-semibold bg-blue-50/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Data &amp; Detail Siswa
                        </a>
                        <a href="{{ route('attendance.id-cards') }}" wire:navigate
                           class="block px-2.5 py-1.5 rounded-lg text-[13px] transition-colors {{ request()->routeIs('attendance.id-cards') ? 'text-blue-600 font-semibold bg-blue-50/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Kartu Pelajar QR
                        </a>
                    </div>
                </div>

                {{-- Admin Collapsible Groups (like Finances ^ in reference) --}}
                @if($isAdmin)
                    <div class="pt-3 mt-3 border-t border-slate-100 space-y-1">
                        @foreach($resourceGroups as $groupName => $items)
                            @php
                                $groupActive = $currentResource && array_key_exists($currentResource, $items);
                            @endphp
                            <div x-data="{ open: {{ $groupActive ? 'true' : 'false' }} }">
                                <button type="button" @click="open = !open"
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-[13px] font-medium transition-colors {{ $groupActive ? 'text-blue-600 bg-blue-50/50' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 {{ $groupActive ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                                        </svg>
                                        <span>{{ $groupName }}</span>
                                    </span>
                                    <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </button>

                                <div x-show="open" x-collapse class="ml-5 pl-3 border-l border-slate-200/80 my-1 space-y-0.5" style="{{ $groupActive ? '' : 'display: none;' }}">
                                    @foreach($items as $slug => $meta)
                                        <a href="{{ route('admin.resource', ['resource' => $slug]) }}" wire:navigate
                                           class="block px-2.5 py-1.5 rounded-lg text-[13px] transition-colors {{ $currentResource === $slug ? 'text-blue-600 font-semibold bg-blue-50/70' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                                            {{ $meta['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        {{-- Settings Link --}}
                        <a href="{{ route('admin.settings', ['section' => 'general']) }}" wire:navigate
                           class="relative flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] font-medium transition-colors {{ $currentSetting ? 'bg-blue-50/90 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            @if($currentSetting)
                                <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-blue-600"></span>
                            @endif
                            <svg class="w-4 h-4 {{ $currentSetting ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Pengaturan</span>
                        </a>
                    </div>
                @endif
            </nav>

            {{-- Bottom Feature Card (matching reference blue gradient promo card) --}}
            <div class="p-3.5 shrink-0">
                <div class="rounded-2xl p-4 bg-gradient-to-br from-blue-600 via-blue-700 to-slate-950 text-white shadow-md shadow-blue-900/15">
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center mb-2.5">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <p class="text-sm font-semibold leading-snug">Scan QR Absensi</p>
                    <p class="text-[11px] text-blue-100/80 mt-1 leading-relaxed">Scan kartu pelajar QR siswa langsung via kamera atau USB.</p>
                    <a href="{{ route('attendance.scan') }}" wire:navigate
                       class="mt-3 block w-full text-center py-2 rounded-xl bg-blue-500 hover:bg-blue-400 text-white text-xs font-semibold transition shadow-sm">
                        Buka QR Scanner
                    </a>
                </div>
            </div>
        </aside>

        {{-- Right Area: Topbar + Main Canvas --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Crisp White Topbar --}}
            <header class="h-16 bg-white/95 backdrop-blur border-b border-slate-200/80 px-4 sm:px-7 flex items-center justify-between gap-4 sticky top-0 z-30">
                <div class="flex items-center gap-3 flex-1 max-w-md">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    {{-- Pill Search Bar with ⌘K badge --}}
                    <form action="{{ route('attendance.students') }}" method="GET" class="relative hidden sm:block w-full">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input type="text"
                               name="search"
                               placeholder="Cari siswa, NIS, atau data..."
                               class="w-full h-9 pl-9 pr-12 rounded-full border border-slate-200/90 bg-slate-50/80 text-xs text-slate-700 placeholder:text-slate-400 focus:bg-white focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/15 transition" />
                        <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[10px] font-medium text-slate-400 bg-white border border-slate-200 rounded px-1.5 py-0.5">⌘K</span>
                    </form>
                </div>

                {{-- Right Utility Icons + User Menu --}}
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('home-dashboard') }}" title="Lihat Website Sekolah"
                       class="w-9 h-9 rounded-full border border-slate-200/80 bg-white flex items-center justify-center text-slate-500 hover:text-blue-600 hover:border-blue-200 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                        </svg>
                    </a>

                    @if($user)
                        <div class="relative" x-data="{ menuOpen: false }">
                            <button type="button" @click="menuOpen = !menuOpen"
                                    class="flex items-center gap-2.5 pl-1 pr-2.5 py-1 rounded-full border border-slate-200/80 bg-white hover:border-slate-300 transition">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center text-xs font-bold">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div class="hidden md:block text-left leading-tight">
                                    <p class="text-xs font-semibold text-slate-800 max-w-[120px] truncate">{{ $user->name }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $user->role === 'teacher' ? 'Guru' : 'Admin' }}</p>
                                </div>
                            </button>

                            <div x-show="menuOpen" @click.outside="menuOpen = false" x-transition
                                 class="absolute right-0 mt-2 w-48 rounded-xl border border-slate-200 bg-white shadow-lg py-1.5 z-50"
                                 style="display: none;">
                                <div class="px-3.5 py-2 border-b border-slate-100">
                                    <p class="text-xs font-semibold text-slate-900 truncate">{{ $user->name }}</p>
                                    <p class="text-[11px] text-slate-400 truncate">{{ $user->email }}</p>
                                </div>
                                <form method="POST" action="{{ route('attendance.logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3.5 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50 transition">
                                        Keluar dari Akun
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </header>

            {{-- Main Content Canvas --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-7 max-w-[1380px] w-full mx-auto">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
