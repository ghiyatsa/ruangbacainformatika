const CACHE_NAME = 'ruangbaca-cache-v4';
const OFFLINE_ASSETS = [
    '/manifest.json',
    '/favicon-32x32.png',
    '/android-chrome-192x192.png',
    '/android-chrome-512x512.png',
];

// Hanya aset statis yang boleh masuk cache. HTML hasil navigasi, JSON,
// unduhan dokumen, dan respons terautentikasi apa pun tidak pernah disimpan:
// di komputer bersama cache bisa menampilkan data milik pengguna sebelumnya.
const CACHEABLE_PREFIXES = ['/build/'];

function isCacheableAsset(request, url) {
    if (url.origin !== self.location.origin) return false;
    if (request.mode === 'navigate' || request.destination === 'document') return false;
    if (OFFLINE_ASSETS.includes(url.pathname)) return true;

    return CACHEABLE_PREFIXES.some((prefix) => url.pathname.startsWith(prefix));
}

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(OFFLINE_ASSETS);
        })
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cache) => {
                    if (cache !== CACHE_NAME) {
                        return caches.delete(cache);
                    }
                })
            );
        })
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') return;

    // Do not intercept Inertia partials, internal tooling, or API requests
    const url = new URL(event.request.url);
    if (
        event.request.headers.get('X-Inertia') ||
        url.pathname.startsWith('/api') ||
        url.pathname.startsWith('/sanctum') ||
        url.pathname.startsWith('/_boost')
    ) {
        return;
    }

    // Network-first: the app is server-rendered, so stale HTML/JS would
    // hide new deployments. Always try the network, fall back to cache
    // only when offline.
    const cacheable = isCacheableAsset(event.request, url);

    event.respondWith(
        fetch(event.request)
            .then((response) => {
                if (cacheable && response && response.status === 200 && response.type === 'basic') {
                    const responseToCache = response.clone();
                    caches.open(CACHE_NAME).then((cache) => {
                        cache.put(event.request, responseToCache);
                    });
                }
                return response;
            })
            .catch(() =>
                caches.match(event.request).then(
                    (cachedResponse) =>
                        cachedResponse ??
                        new Response('', { status: 504, statusText: 'Gateway Timeout' }),
                ),
            )
    );
});
