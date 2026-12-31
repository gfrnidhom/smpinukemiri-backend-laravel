const CACHE_NAME = 'smpnu-absensi-pwa-v1';
const STATIC_ASSETS = [
    '/manifest.webmanifest',
    '/frontend/img/logo_smp.png'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS)).catch(() => {})
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
        )
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    // Only handle GET requests; never intercept Livewire POST/CSRF mutations
    if (event.request.method !== 'GET') {
        return;
    }

    const url = new URL(event.request.url);
    if (url.origin !== self.location.origin) {
        return;
    }

    // Cache-first for static logo & manifest
    if (STATIC_ASSETS.includes(url.pathname)) {
        event.respondWith(
            caches.match(event.request).then((cached) => cached || fetch(event.request))
        );
        return;
    }

    // Network-first for HTML navigations with clean offline fallback
    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request).catch(() =>
                new Response(
                    '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Offline - Absensi NU</title><style>body{font-family:system-ui,sans-serif;background:#f5f8f6;color:#111827;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:24px;text-align:center}.card{background:#fff;border:1px solid #dce4e0;border-radius:16px;padding:32px;max-width:380px}button{margin-top:16px;background:#046c38;color:#fff;border:0;padding:10px 20px;border-radius:10px;font-weight:600;cursor:pointer}</style></head><body><div class="card"><h2>Koneksi Internet Terputus</h2><p>Pastikan HP terhubung ke Wi-Fi sekolah atau paket data untuk mencatat absensi QR secara real-time.</p><button onclick="location.reload()">Coba Lagi</button></div></body></html>',
                    { headers: { 'Content-Type': 'text/html; charset=utf-8' } }
                )
            )
        );
    }
});
