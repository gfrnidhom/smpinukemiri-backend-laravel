<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>{{ $title ?? 'Scanner Absensi' }} — SMP Islam Nurul Ulum Kemiri</title>
    <meta name="theme-color" content="#046c38">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Absensi NU">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('frontend/img/logo_smp.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('frontend/img/logo_smp.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
    @livewireStyles
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
            -webkit-tap-highlight-color: transparent;
        }
        .safe-bottom {
            padding-bottom: max(0.75rem, env(safe-area-inset-bottom));
        }
        .safe-top {
            padding-top: max(0.75rem, env(safe-area-inset-top));
        }
        #pwa-qr-reader video {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            border-radius: 1.25rem;
        }
        #pwa-qr-reader {
            border: none !important;
        }
    </style>
</head>
<body class="min-h-dvh bg-[#F3F7F5] text-slate-900 antialiased">
    {{ $slot }}

    @livewireScripts
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }

        let deferredPwaPrompt = null;
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPwaPrompt = e;
            document.querySelectorAll('[data-pwa-install]').forEach((el) => {
                el.style.display = 'inline-flex';
            });
        });

        document.addEventListener('click', async (e) => {
            const btn = e.target.closest('[data-pwa-install]');
            if (!btn || !deferredPwaPrompt) return;
            deferredPwaPrompt.prompt();
            await deferredPwaPrompt.userChoice;
            deferredPwaPrompt = null;
            document.querySelectorAll('[data-pwa-install]').forEach((el) => {
                el.style.display = 'none';
            });
        });
    </script>
</body>
</html>
