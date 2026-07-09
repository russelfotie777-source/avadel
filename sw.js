
const CACHE_NAME = 'avadel-cache-v1';
const SCOPE = self.registration.scope;

const STATIC_ASSETS = [
  SCOPE + 'assets/css/style.css',
  SCOPE + 'assets/js/main.js',
  SCOPE + 'assets/js/certification.js',
  SCOPE + 'assets/img/logo.jpg',
  SCOPE + 'offline.html',
];

self.addEventListener('install', (event) => {
  self.skipWaiting();
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS).catch(() => {}))
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((names) => Promise.all(
      names.filter((n) => n !== CACHE_NAME).map((n) => caches.delete(n))
    ))
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET') return;

  const url = new URL(req.url);
  const isStatic = STATIC_ASSETS.some((asset) => req.url.endsWith(asset.replace(SCOPE, '')));

  if (isStatic) {
    event.respondWith(
      caches.match(req).then((cached) => cached || fetch(req).then((res) => {
        const clone = res.clone();
        caches.open(CACHE_NAME).then((cache) => cache.put(req, clone));
        return res;
      }))
    );
    return;
  }

  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req).catch(() => caches.match(SCOPE + 'offline.html'))
    );
    return;
  }

  event.respondWith(fetch(req).catch(() => caches.match(req)));
});
