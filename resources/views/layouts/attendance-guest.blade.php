<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Login Portal Absensi' }} — SMP Islam Nurul Ulum Kemiri</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
    @livewireStyles
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="h-full bg-[#F7F8FA] text-slate-900 relative overflow-x-hidden flex items-center justify-center p-4">
    {{-- Soft Blue Ambient Glow --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[560px] h-[320px] rounded-full bg-blue-500/10 blur-3xl"></div>
    </div>

    <div class="relative z-10 w-full flex justify-center">
        {{ $slot }}
    </div>
    @livewireScripts
</body>
</html>
