const VERSION = 'rb-v3';
const STATIC_CACHE = `static-${VERSION}`;
const API_CACHE = `api-${VERSION}`;
const OFFLINE_URL = '/offline.html';

// pola yang tidak ingin ditangani SW (biarkan jaringan langsung)
const SKIP = [
    /\/admin(\/|$)/i,
    /midtrans/i,
    /snap/i,
    /ckeditor/i
];

// -------------------- INSTALL --------------------
self.addEventListener('install', (event) => {
    event.waitUntil((async () => {
        const cache = await caches.open(STATIC_CACHE);
        await cache.addAll([
            OFFLINE_URL,
            '/pwa-icons/icon-192.png',
            '/pwa-icons/icon-512.png',
            '/pwa-icons/icon-512-maskable.png'
        ]);
        self.skipWaiting();
    })());
});

// -------------------- ACTIVATE --------------------
self.addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        const names = await caches.keys();
        await Promise.all(
            names.filter(n => n !== STATIC_CACHE && n !== API_CACHE)
                 .map(n => caches.delete(n))
        );
        await self.clients.claim();
    })());
});

// -------------------- FETCH --------------------
self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    const url = new URL(req.url);

    // skip pola tertentu
    if (SKIP.some(rx => rx.test(url.pathname) || rx.test(url.href))) return;

    // -------------------- HTML PAGES --------------------
    if (req.mode === 'navigate' || req.destination === 'document') {
        event.respondWith((async () => {
            try {
                return await fetch(req);
            } catch {
                const cache = await caches.open(STATIC_CACHE);
                return (await cache.match(req)) || (await cache.match(OFFLINE_URL));
            }
        })());
        return;
    }

    // -------------------- API REQUEST --------------------
    if (url.pathname.startsWith('/api/')) {
        event.respondWith((async () => {
            const cache = await caches.open(API_CACHE);
            try {
                const res = await fetch(req);
                if (res && res.ok) cache.put(req, res.clone()); // simpan ke cache
                return res;
            } catch {
                const cached = await cache.match(req);
                if (cached) return cached;
                return new Response(JSON.stringify({ error: 'Offline / server tidak dapat diakses' }), {
                    headers: { 'Content-Type': 'application/json' },
                    status: 503
                });
            }
        })());
        return;
    }

    // -------------------- ASSET (JS/CSS/IMG/FONT) --------------------
    if (['style', 'script', 'image', 'font'].includes(req.destination)) {
        event.respondWith((async () => {
            const cache = await caches.open(STATIC_CACHE);
            const cached = await cache.match(req, { ignoreSearch: true });
            const fetchAndPut = fetch(req).then(res => {
                if (res && res.ok) cache.put(req, res.clone());
                return res;
            }).catch(() => cached);
            return cached || fetchAndPut;
        })());
    }
});
