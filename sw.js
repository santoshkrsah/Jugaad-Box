// Jugaad Box service worker. It does one thing: when a page cannot load because there is no
// internet, it shows offline.html, which it keeps on the device. Everything else (tools, files,
// speed tests, uploads) goes to the network as before, and nothing else is stored.
// After changing offline.html, raise VERSION so devices fetch the new copy.
const VERSION = 'offline-v1';
const PAGE = new URL('offline.html', self.registration.scope).href;

self.addEventListener('install', event => {
  event.waitUntil((async () => {
    const response = await fetch(PAGE, { cache: 'reload' });
    // InfinityFree's browser check can answer with its own page: keep only the real one.
    if (!response.ok || !(await response.clone().text()).includes('id="retry"')) throw new Error('offline page not loaded');
    await (await caches.open(VERSION)).put(PAGE, response);
    self.skipWaiting();
  })());
});

self.addEventListener('activate', event => {
  event.waitUntil((async () => {
    for (const key of await caches.keys()) if (key !== VERSION) await caches.delete(key);
    await self.clients.claim();
  })());
});

self.addEventListener('fetch', event => {
  if (event.request.mode !== 'navigate') return; // only whole pages
  event.respondWith(fetch(event.request).catch(async () =>
    (await caches.match(PAGE, { cacheName: VERSION })) || Response.error()));
});
