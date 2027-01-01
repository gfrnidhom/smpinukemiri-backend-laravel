<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Panel Admin & Absensi' }} — SMP Islam Nurul Ulum Kemiri</title>
    <link rel="icon" type="image/png" href="{{ asset('frontend/img/logo_smp.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
    @livewireStyles
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="h-full bg-[#F4F5F7] text-zinc-900" x-data="{ sidebarOpen: false }">
    @php
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();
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
             class="fixed inset-0 z-40 bg-slate-950/30 lg:hidden"
             style="display: none;"></div>

        {{-- Modern Neobank-Style Sidebar (Fixed/Sticky — Never Scrolls Away) --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-[264px] h-screen bg-white border-r border-zinc-200/70 flex flex-col transition-transform duration-200 lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen shrink-0"
        >
            {{-- Brand --}}
            <div class="h-16 px-5 flex items-center justify-between border-b border-zinc-100 shrink-0">
                <a href="{{ route('attendance.dashboard') }}" wire:navigate class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-2xl bg-[#18181B] text-[#BEF264] flex items-center justify-center font-extrabold text-xs tracking-tight">
                        SN
                    </div>
                    <div class="leading-tight">
                        <p class="text-[13.5px] font-bold tracking-[-0.015em] text-zinc-900">SMP NU Kemiri</p>
                        <p class="text-[11px] font-medium text-zinc-400">Portal Admin &amp; Absensi</p>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-3 py-4 space-y-4 overflow-y-auto">
                @php
                    $isWebDashboard = request()->routeIs('admin.dashboard');
                    $isAttendanceDashboard = request()->routeIs('attendance.dashboard');
                    $isAbsensiGroup = request()->routeIs('attendance.scan') || request()->routeIs('attendance.input') || request()->routeIs('attendance.check') || request()->routeIs('attendance.report');
                    $isKesiswaanGroup = request()->routeIs('attendance.students*') || request()->routeIs('attendance.id-cards') || request()->routeIs('attendance.promotion');
                @endphp

                <div class="space-y-1.5">
                    @if($isAdmin)
                        <a href="{{ route('admin.dashboard') }}" wire:navigate
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] transition-colors {{ $isWebDashboard ? 'bg-[#18181B] text-white font-semibold' : 'text-zinc-600 font-medium hover:bg-[#F4F5F7] hover:text-zinc-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ $isWebDashboard ? 'text-[#BEF264]' : 'text-zinc-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                            </svg>
                            <span>Dashboard Website</span>
                        </a>
                    @endif

                    <a href="{{ route('attendance.dashboard') }}" wire:navigate
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] transition-colors {{ $isAttendanceDashboard ? 'bg-[#18181B] text-white font-semibold' : 'text-zinc-600 font-medium hover:bg-[#F4F5F7] hover:text-zinc-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ $isAttendanceDashboard ? 'text-[#BEF264]' : 'text-zinc-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                        <span>Dashboard Absensi</span>
                    </a>
                </div>

                {{-- Group: Absensi Siswa --}}
                <div x-data="{ open: true }" class="pt-3 border-t border-slate-100">
                    <button type="button" @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-1.5 mb-1 rounded-lg text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-slate-600">
                        <span>Absensi Siswa</span>
                        <svg class="w-3 h-3 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    <div x-show="open" class="space-y-1.5">
                        <a href="{{ route('attendance.scan') }}" wire:navigate
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg text-[13px] transition-colors {{ request()->routeIs('attendance.scan') ? 'bg-emerald-50 text-[#046c38] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('attendance.scan') ? 'text-[#046c38]' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                                </svg>
                                <span>Scan QR Absensi</span>
                            </span>
                            <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-amber-100 text-amber-800">QR</span>
                        </a>
                        <a href="{{ route('attendance.input') }}" wire:navigate
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg text-[13px] transition-colors {{ request()->routeIs('attendance.input') ? 'bg-emerald-50 text-[#046c38] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('attendance.input') ? 'text-[#046c38]' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0118 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3l1.5 1.5 3-3.75" />
                                </svg>
                                <span>Input Manual Kelas</span>
                            </span>
                            @if($todayRecordedCount > 0)
                                <span class="num text-[11px] font-medium text-slate-400">{{ $todayRecordedCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('attendance.check') }}" wire:navigate
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] transition-colors {{ request()->routeIs('attendance.check') ? 'bg-emerald-50 text-[#046c38] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('attendance.check') ? 'text-[#046c38]' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                            </svg>
                            <span>Cek Per Siswa</span>
                        </a>
                        @can('view-attendance-reports')
                            <a href="{{ route('attendance.report') }}" wire:navigate
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] transition-colors {{ request()->routeIs('attendance.report') ? 'bg-emerald-50 text-[#046c38] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('attendance.report') ? 'text-[#046c38]' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                                <span>Laporan &amp; Matriks</span>
                            </a>
                        @endcan
                    </div>
                </div>

                {{-- Group: Kesiswaan --}}
                <div x-data="{ open: true }" class="pt-3 border-t border-slate-100">
                    <button type="button" @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-1.5 mb-1 rounded-lg text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-slate-600">
                        <span>Kesiswaan</span>
                        <svg class="w-3 h-3 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    <div x-show="open" class="space-y-1.5">
                        <a href="{{ route('attendance.students') }}" wire:navigate
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] transition-colors {{ request()->routeIs('attendance.students*') ? 'bg-emerald-50 text-[#046c38] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('attendance.students*') ? 'text-[#046c38]' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                            </svg>
                            <span>Data &amp; Detail Siswa</span>
                        </a>
                        @can('manage-id-cards')
                            <a href="{{ route('attendance.id-cards') }}" wire:navigate
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] transition-colors {{ request()->routeIs('attendance.id-cards') ? 'bg-emerald-50 text-[#046c38] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('attendance.id-cards') ? 'text-[#046c38]' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z" />
                                </svg>
                                <span>Kartu Pelajar QR</span>
                            </a>
                        @endcan
                        @can('manage-class-promotion')
                            <a href="{{ route('attendance.promotion') }}" wire:navigate
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] transition-colors {{ request()->routeIs('attendance.promotion') ? 'bg-emerald-50 text-[#046c38] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('attendance.promotion') ? 'text-[#046c38]' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                                </svg>
                                <span>Kenaikan Kelas</span>
                            </a>
                        @endcan
                    </div>
                </div>

                {{-- Admin Resource Groups --}}
                @if($isAdmin)
                    @php
                        $groupIcons = [
                            'Master Data' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75" />',
                            'Kepegawaian' => '<path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />',
                            'Manajemen PPDB' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />',
                            'Manajemen Website' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />',
                            'Manajemen Event' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />',
                            'Pengguna' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />',
                        ];
                    @endphp
                    <div class="pt-3 border-t border-slate-100 space-y-1.5">
                        <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Administrasi</p>
                        @foreach($resourceGroups as $groupName => $items)
                            @php
                                $groupActive = $currentResource && array_key_exists($currentResource, $items);
                                $gIcon = $groupIcons[$groupName] ?? '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />';
                            @endphp
                            <div x-data="{ open: {{ $groupActive ? 'true' : 'false' }} }">
                                <button type="button" @click="open = !open"
                                        class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-[13px] font-medium transition-colors {{ $groupActive ? 'text-[#046c38] bg-emerald-50/60 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <span class="flex items-center gap-3">
                                        <svg class="w-4 h-4 shrink-0 {{ $groupActive ? 'text-[#046c38]' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            {!! $gIcon !!}
                                        </svg>
                                        <span>{{ $groupName }}</span>
                                    </span>
                                    <svg class="w-3 h-3 text-slate-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </button>

                                <div x-show="open" class="ml-5 pl-3 border-l border-slate-200 my-1.5 space-y-1" style="{{ $groupActive ? '' : 'display: none;' }}">
                                    @foreach($items as $slug => $meta)
                                        <a href="{{ route('admin.resource', ['resource' => $slug]) }}" wire:navigate
                                           class="block px-2.5 py-1.5 rounded-md text-[12.5px] transition-colors {{ $currentResource === $slug ? 'bg-emerald-50 text-[#046c38] font-semibold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                                            {{ $meta['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        <a href="{{ route('admin.settings', ['section' => 'attendance']) }}" wire:navigate
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium transition-colors {{ $currentSetting === 'attendance' ? 'bg-emerald-50 text-[#046c38] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ $currentSetting === 'attendance' ? 'text-[#046c38]' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Pengaturan Absensi &amp; WA</span>
                        </a>

                        <a href="{{ route('admin.settings', ['section' => 'general']) }}" wire:navigate
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium transition-colors {{ $currentSetting && $currentSetting !== 'attendance' ? 'bg-emerald-50 text-[#046c38] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ $currentSetting ? 'text-[#046c38]' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Pengaturan Website</span>
                        </a>
                    </div>
                @endif
            </nav>

            {{-- Clean Minimal Footer --}}
            <div class="p-3 border-t border-slate-100 shrink-0">
                <a href="{{ route('attendance.scan') }}" wire:navigate class="shadcn-btn-accent w-full text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                    </svg>
                    <span>Scan QR Absensi</span>
                </a>
            </div>
        </aside>

        {{-- Right Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Clean Neobank Topbar --}}
            <header class="h-16 bg-[#F4F5F7]/90 backdrop-blur-md border-b border-zinc-200/60 px-5 sm:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
                <div class="flex items-center gap-3 flex-1 max-w-md">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-2xl bg-white text-zinc-700 shadow-xs">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <form action="{{ route('attendance.students') }}" method="GET" class="relative hidden sm:block w-full">
                        <svg class="w-4 h-4 text-zinc-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input type="text"
                               name="search"
                               placeholder="Cari nama atau NIS siswa..."
                               class="w-full h-10 pl-10 pr-4 rounded-full border border-transparent bg-white text-xs text-zinc-800 placeholder:text-zinc-400 shadow-[0_2px_10px_rgba(0,0,0,0.03)] focus:border-zinc-900 focus:outline-none transition" />
                    </form>
                </div>

                <div class="flex items-center gap-2.5">
                    <span class="hidden md:inline-flex items-center gap-1.5 rounded-full bg-white px-3.5 py-1.5 text-[11.5px] font-semibold text-zinc-600 shadow-[0_2px_10px_rgba(0,0,0,0.03)]">
                        {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                    </span>

                    <a href="{{ route('home-dashboard') }}" class="inline-flex items-center gap-1.5 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-zinc-700 hover:bg-zinc-900 hover:text-white shadow-[0_2px_10px_rgba(0,0,0,0.03)] transition">
                        Website
                    </a>

                    @if($user)
                        <div class="relative" x-data="{ menuOpen: false }">
                            <button type="button" @click="menuOpen = !menuOpen"
                                    class="flex items-center gap-2.5 pl-1.5 pr-3 py-1 rounded-full bg-white shadow-[0_2px_10px_rgba(0,0,0,0.03)] hover:bg-zinc-50 transition">
                                <div class="w-8 h-8 rounded-full bg-[#BEF264] text-zinc-900 flex items-center justify-center text-[11px] font-extrabold">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div class="hidden sm:block text-left leading-tight">
                                    <p class="text-xs font-bold text-zinc-900 max-w-[130px] truncate">{{ $user->name }}</p>
                                    <p class="text-[10px] text-zinc-400">{{ $user->role_label }}</p>
                                </div>
                            </button>

                            <div x-show="menuOpen" @click.outside="menuOpen = false" x-transition
                                 class="absolute right-0 mt-2 w-52 rounded-3xl border border-zinc-100 bg-white shadow-xl py-2 z-50"
                                 style="display: none;">
                                <div class="px-4 py-2.5 border-b border-zinc-100">
                                    <p class="text-xs font-bold text-zinc-900 truncate">{{ $user->name }}</p>
                                    <p class="text-[11px] text-zinc-400 truncate">{{ $user->email }}</p>
                                </div>
                                <form method="POST" action="{{ route('attendance.logout') }}" class="p-1.5">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 rounded-2xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                                        Keluar dari Panel
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </header>

            <main class="flex-1 p-5 sm:p-8 max-w-[1360px] w-full mx-auto">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
