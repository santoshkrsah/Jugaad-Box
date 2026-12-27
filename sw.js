// Jugaad Box service worker.
// 1. When a page cannot load because there is no internet, it shows offline.html.
// 2. Speedometer works without internet: its page, scripts and icon (and theme.js) are kept on
//    the device. With internet they still come from the server first, so updates arrive as usual.
// Nothing else is stored; other tools, files, speed tests and uploads go to the network as before.
// After changing offline.html or this list, raise VERSION so devices fetch new copies.
const VERSION = 'jugaad-v2';
const SCOPE = self.registration.scope;               // the site root, ending in "/"
const PAGE = new URL('offline.html', SCOPE).href;
const SPEEDO = new URL('Speedometer/', SCOPE).href;
const SPEEDO_PATH = new URL(SPEEDO).pathname;
const THEME_PATH = new URL('theme.js', SCOPE).pathname;

// InfinityFree's browser check can answer with its own HTML page: never keep that.
const isHtml = r => (r.headers.get('content-type') || '').includes('text/html');
const isSpeedoPage = url => { const p = new URL(url).pathname; return p === SPEEDO_PATH || p === SPEEDO_PATH + 'index.html'; };
const isSpeedoFile = url => { const u = new URL(url); return u.origin === location.origin && (u.pathname.startsWith(SPEEDO_PATH) || u.pathname === THEME_PATH); };

// Keep one copy per file: a new speedo.js?v=4 replaces speedo.js?v=3.
async function keep(url, response) {
  const cache = await caches.open(VERSION), path = new URL(url).pathname;
  for (const req of await cache.keys()) if (new URL(req.url).pathname === path && req.url !== url) await cache.delete(req);
  await cache.put(url, response);
}
async function keepSpeedoPage(response) {
  if (response.ok && !response.redirected && (await response.clone().text()).includes('speedo.js')) await keep(SPEEDO, response);
}
// The Speedometer page and the scripts and icon it names.
async function saveSpeedometer() {
  const page = await fetch(SPEEDO, { cache: 'reload' });
  const html = await page.clone().text();
  await keepSpeedoPage(page);
  if (!html.includes('speedo.js')) return;
  for (const m of html.matchAll(/<(?:script[^>]*\ssrc|link[^>]*rel="icon"[^>]*\shref)="([^"]+)"/g)) {
    const url = new URL(m[1], SPEEDO).href, r = await fetch(url, { cache: 'reload' });
    if (r.ok && !isHtml(r)) await keep(url, r);
  }
}

self.addEventListener('install', event => {
  event.waitUntil((async () => {
    const r = await fetch(PAGE, { cache: 'reload' });
    if (!r.ok || !(await r.clone().text()).includes('id="retry"')) throw new Error('offline page not loaded');
    await (await caches.open(VERSION)).put(PAGE, r);
    try { await saveSpeedometer(); } catch {} // the offline page alone is still useful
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
  const req = event.request;
  if (req.method !== 'GET') return;
  const cached = url => caches.match(url, { cacheName: VERSION });
  if (req.mode === 'navigate') {
    const speedo = isSpeedoPage(req.url);
    event.respondWith(fetch(req).then(r => {
      if (speedo) event.waitUntil(keepSpeedoPage(r.clone()));
      return r;
    }).catch(async () => (speedo && await cached(SPEEDO)) || (await cached(PAGE)) || Response.error()));
    return;
  }
  if (!isSpeedoFile(req.url)) return; // everything else: the browser as usual
  event.respondWith(fetch(req).then(r => {
    if (r.ok && !isHtml(r)) event.waitUntil(keep(req.url, r.clone()));
    return r;
  }).catch(async () => (await cached(req.url)) || Response.error()));
});
