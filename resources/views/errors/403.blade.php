<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak | SMP Islam Nurul Ulum Kemiri</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-full bg-[#F5F8F6] text-slate-900 flex items-center justify-center p-6">
    @php
        $user = auth()->user();
        $backUrl = $user && $user->canAccessAdminPortal()
            ? route('attendance.dashboard')
            : route('home-dashboard');
        $backLabel = $user && $user->canAccessAdminPortal()
            ? 'Kembali ke Dashboard Absensi'
            : 'Kembali ke Beranda';
    @endphp

    <div class="shadcn-card max-w-md w-full p-8 text-center space-y-5">
        <div class="w-14 h-14 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center mx-auto">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
            </svg>
        </div>

        <div class="space-y-2">
            <span class="shadcn-badge border-rose-200 bg-rose-50 text-rose-700">Error 403 &middot; Akses Ditolak</span>
            <h1 class="text-xl font-bold text-slate-900">Anda Tidak Memiliki Hak Akses</h1>
            <p class="text-sm text-slate-500 leading-relaxed">
                {{ $exception->getMessage() ?: 'Halaman ini dibatasi khusus untuk peran (role) tertentu.' }}
            </p>
        </div>

        @if($user)
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 px-4 py-3 text-xs text-slate-600">
                Masuk sebagai <strong class="text-slate-900">{{ $user->name }}</strong>
                <span class="mx-1">&middot;</span>
                Peran: <strong class="text-[#046c38]">{{ $user->role_label }}</strong>
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-center gap-2.5 pt-1">
            <a href="{{ $backUrl }}" class="shadcn-btn-primary">
                {{ $backLabel }}
            </a>
            <a href="{{ route('home-dashboard') }}" class="shadcn-btn-outline">
                Ke Website Utama
            </a>
        </div>
    </div>
</body>
</html>
