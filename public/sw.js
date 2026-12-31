// Service Worker for Haimob Jabar PWA
const CACHE_NAME = 'haimob-v2';

self.addEventListener('install', (event) => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key))
            );
        }).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const req = event.request;

    // Jangan pernah intercept request non-GET (POST/PUT/DELETE/upload FormData) atau Livewire
    if (req.method !== 'GET') {
        return;
    }

    const url = new URL(req.url);
    if (url.origin !== self.location.origin || url.pathname.includes('/livewire/')) {
        return;
    }

    // Pass-through fetch (network first) khusus GET
    event.respondWith(
        fetch(req).catch(() => caches.match(req))
    );
});
