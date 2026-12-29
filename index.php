<?php
// Jugaad Box home page: one card for every folder that has a tool.json.
$tools = [];
foreach (glob(__DIR__ . '/*/tool.json') ?: [] as $file) {
    $info = json_decode((string)file_get_contents($file), true);
    if (!is_array($info) || empty($info['name'])) continue;
    $tools[] = [
        'path'        => rawurlencode(basename(dirname($file))) . '/',
        'name'        => (string)$info['name'],
        'description' => (string)($info['description'] ?? ''),
        'icon'        => (string)($info['icon'] ?? '🧰'),
        'soon'        => !empty($info['soon']), // announced, not built yet: no link
        'cats'        => array_values(array_filter(array_map('strval', (array)($info['category'] ?? [])))), // filter buttons
    ];
}
// Order for a new visitor: these first, then by name, coming soon last. The script below then
// moves the tools this visitor uses most to the front.
$first = ['QR-Code-Generator/', 'Direct-Chat/', 'Paisa-Calculator/', 'Share-Karo/'];
$rank = fn($t) => [$t['soon'], ($i = array_search($t['path'], $first, true)) === false ? count($first) : $i, strtolower($t['name'])];
usort($tools, fn($a, $b) => $rank($a) <=> $rank($b));
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Jugaad Box</title>
<!-- Link preview in chats (WhatsApp, Telegram, Teams...). The address is the live site: change it with the domain. -->
<meta name="description" content="Small tools for everyday work. Aap chai piyo, kaam hum kar denge. Tension mat lo, bas click karo.">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Jugaad Box">
<meta property="og:title" content="Jugaad Box">
<meta property="og:description" content="Small tools for everyday work. Aap chai piyo, kaam hum kar denge. Tension mat lo, bas click karo.">
<meta property="og:image" content="https://plush-chocolate-owl-35.hostingersite.com/og.png">
<meta property="og:image:width" content="256">
<meta property="og:image:height" content="256">
<meta name="twitter:card" content="summary">
<link rel="icon" type="image/svg+xml" href="favicon.svg">
<script src="theme.js?v=6"></script>
<style>
  :root { color-scheme:light; --bg:#f6f7fb; --card:#fff; --ink:#1b1f2a; --muted:#6b7280; --line:#e5e7eb; --brand:#4f46e5; }
  :root[data-theme="dark"] { color-scheme:dark; --bg:#111113; --card:#1a1b1e; --ink:#ededf0; --muted:#a3a6ae; --line:#2e3035; --brand:#9ea8ff; }
  .top { display:flex; justify-content:space-between; align-items:center; gap:12px; }
  * { box-sizing: border-box; }
  body { margin:0; font:16px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif; background:var(--bg); color:var(--ink); }
  main { max-width:1280px; margin:0 auto; padding:12px 16px 40px; }
  h1 { font-size:26px; line-height:1.2; margin:0; }
  p.sub { color:var(--muted); margin:8px 0 16px; }
  h1 { display:flex; align-items:center; gap:10px; }
  h1 img { flex:none; }
  .search { display:block; width:100%; max-width:480px; margin:0 0 20px; padding:11px 14px; font:inherit; color:var(--ink); background:var(--card); border:1px solid var(--line); border-radius:10px; }
  .search:focus { outline:none; border-color:var(--brand); }
  /* Category buttons above the cards. They wrap on narrow screens. */
  .chips { display:flex; flex-wrap:wrap; gap:8px; margin:-8px 0 20px; }
  .chips[hidden] { display:none; }
  .chip { padding:7px 14px; font:inherit; font-size:14px; font-weight:500; line-height:1.2; color:var(--ink); background:var(--card); border:1px solid var(--line); border-radius:99px; cursor:pointer; transition:background-color .15s ease, border-color .15s ease, color .15s ease; }
  .chip:hover { border-color:var(--brand); }
  .chip:focus-visible { outline:2px solid var(--brand); outline-offset:2px; }
  .chip[aria-pressed="true"] { background:#4f46e5; border-color:#4f46e5; color:#fff; }
  :root[data-theme="dark"] .chip[aria-pressed="true"] { background:#5b63e0; border-color:#5b63e0; }
  .chip .fav { color:#f59e0b; }
  .item { position:relative; min-width:0; }
  .item[hidden] { display:none; }
  .item .card { height:100%; }
  .star { position:absolute; top:8px; right:8px; width:40px; height:40px; padding:0; border:0; border-radius:10px; background:none; color:var(--muted); font-size:24px; line-height:1; cursor:pointer; }
  .star:hover, .star:focus-visible { background:var(--bg); }
  .star[aria-pressed="true"] { color:#f59e0b; }
  .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:16px; }
  .card { display:block; background:var(--card); border:1px solid var(--line); border-radius:14px; padding:22px; color:inherit; text-decoration:none; }
  .card:hover, .card:focus-visible { border-color:var(--brand); }
  .card { min-width:0; overflow-wrap:break-word; }
  /* A soft shadow lifts the cards that open a tool. Coming soon cards stay flat. */
  a.card { box-shadow:0 3px 10px rgba(27,31,42,.14); transition:transform .15s ease, box-shadow .15s ease; }
  a.card:hover, a.card:focus-visible { transform:translateY(-2px); box-shadow:0 8px 20px rgba(27,31,42,.2); }
  :root[data-theme="dark"] a.card { background:#1f2024; box-shadow:0 4px 12px rgba(0,0,0,.8); }
  :root[data-theme="dark"] a.card:hover, :root[data-theme="dark"] a.card:focus-visible { box-shadow:0 8px 22px rgba(0,0,0,.95); }
  @media (prefers-reduced-motion:reduce) { a.card { transition:none; } a.card:hover, a.card:focus-visible { transform:none; } }
  .soon .card, :root[data-theme="dark"] .soon .card { border-style:dashed; cursor:default; box-shadow:none; }
  .soon .card:hover { border-color:var(--line); }
  .soon .icon { opacity:.6; }
  .badge { display:inline-block; margin-top:10px; padding:2px 10px; border:1px solid var(--line); border-radius:99px; color:var(--brand); font-size:12px; font-weight:600; }
  .icon { font-size:32px; height:48px; display:flex; align-items:center; }
  .card h2 { font-size:18px; margin:10px 0 4px; }
  .card p { color:var(--muted); font-size:14px; margin:0; }
  @media (max-width:560px) {
    main { padding:12px 12px 40px; }
    .chips { gap:6px; margin:-10px 0 14px; }
    .chip { padding:6px 12px; font-size:13px; }
    h1 { font-size:24px; }
    .grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
    .card { padding:14px; }
    .card h2 { font-size:15px; line-height:1.3; }
    .card p { font-size:13px; }
    .icon { font-size:28px; height:40px; }
    .icon img { width:36px; height:36px; }
  }
</style>
</head>
<body>
<main>
  <div class="top">
    <h1><img src="favicon.svg" alt="" width="40" height="40">Jugaad Box</h1>
    <span data-theme-slot></span>
  </div>
  <p class="sub">Aap chai piyo, kaam hum kar denge. Tension mat lo, bas click karo.</p>
  <input type="search" id="search" class="search" placeholder="🔍 Search tools…" aria-label="Search tools" autocomplete="off">
  <div class="chips" id="chips" role="group" aria-label="Categories" hidden></div>
  <div class="grid">
<?php foreach ($tools as $t): ?>
    <div class="item<?= $t['soon'] ? ' soon' : '' ?>" data-path="<?= e($t['path']) ?>" data-cats="<?= e(implode('|', $t['cats'])) ?>">
    <<?= $t['soon'] ? 'div' : 'a href="' . e($t['path']) . '"' ?> class="card">
      <div class="icon"><?php if (preg_match('/^[\w-]+\.(svg|png)$/', $t['icon'])): ?><img src="<?= e($t['path'] . $t['icon']) ?>" alt="" width="44" height="44"><?php else: ?><?= e($t['icon']) ?><?php endif; ?></div>
      <h2><?= e($t['name']) ?></h2>
      <p><?= e($t['description']) ?></p>
<?php if ($t['soon']): ?>
      <span class="badge">Coming soon</span>
    </div>
<?php else: ?>
    </a>
    <button type="button" class="star" aria-pressed="false" aria-label="Favourite <?= e($t['name']) ?>" title="Favourite">☆</button>
<?php endif; ?>
    </div>
<?php endforeach; ?>
  </div>
<?php if (!$tools): ?>
  <p class="sub">No tools yet.</p>
<?php endif; ?>
  <p class="sub" id="nomatch" role="status" hidden>No matching tool found.</p>
</main>
<script>
  const search = document.getElementById('search');
  const grid = document.querySelector('.grid');
  const items = [...grid.children]; // in the order for a new visitor

  // Favourite tools have their own button. The choice is remembered in this browser.
  const favourites = () => { try { return JSON.parse(localStorage.getItem('favourites')) || []; } catch { return []; } };
  const showStars = (list = favourites()) => {
    const isFavourite = item => list.includes(item.dataset.path);
    for (const item of items) {
      const star = item.querySelector('.star');
      if (!star) continue; // coming soon cards
      star.setAttribute('aria-pressed', isFavourite(item));
      star.textContent = isFavourite(item) ? '★' : '☆';
    }
  };

  // The tools this visitor uses most come first: the number of days a tool was opened from here
  // in the last 30 days, then the number of times. Unused ones keep the order for a new visitor.
  // Kept only in this browser: { "Speed-Check/": { "2026-12-30": 2 } }
  const dayName = (ago = 0) => { const d = new Date(); d.setDate(d.getDate() - ago); return d.toLocaleDateString('en-CA'); }; // 2026-12-30
  const uses = () => {
    let saved = {};
    try { saved = JSON.parse(localStorage.getItem('uses')) || {}; } catch {}
    const since = dayName(29), recent = {};
    for (const path in saved) {
      const days = Object.entries(saved[path] || {}).filter(([day]) => day >= since);
      if (days.length) recent[path] = Object.fromEntries(days);
    }
    return recent;
  };
  const countUse = path => {
    const all = uses(), today = dayName(), days = all[path] ??= {};
    days[today] = (days[today] || 0) + 1;
    try { localStorage.setItem('uses', JSON.stringify(all)); } catch {}
  };
  const arrange = () => {
    const all = uses();
    const score = item => { const n = Object.values(all[item.dataset.path] || {}); return [n.length, n.reduce((a, b) => a + b, 0)]; };
    const scores = new Map(items.map(i => [i, i.classList.contains('soon') ? [0, 0] : score(i)]));
    grid.append(...[...items].sort((a, b) => scores.get(b)[0] - scores.get(a)[0] || scores.get(b)[1] - scores.get(a)[1]));
  };
  // A click, Enter, or the middle button (new tab).
  for (const type of ['click', 'auxclick']) grid.addEventListener(type, e => {
    const card = e.target.closest('a.card');
    if (card && e.button !== 2) countUse(card.parentElement.dataset.path);
  });

  grid.addEventListener('click', e => {
    const star = e.target.closest('.star');
    if (!star) return;
    const path = star.parentElement.dataset.path;
    const list = favourites();
    const next = list.includes(path) ? list.filter(p => p !== path) : [...list, path];
    try { localStorage.setItem('favourites', JSON.stringify(next)); } catch {}
    showStars(next);
    if (cat === FAV) filter(); // a card taken out of Favourites leaves that view
  });

  // Category buttons: All, Favourites (the starred tools), then the "category" lists of the
  // tool.json files. Known ones keep this order, others follow by name. Picking one clears the
  // search; typing a search goes back to All.
  const ORDER = ['Money', 'PDF & Files', 'Photos', 'Text', 'Internet', 'Daily use'];
  const FAV = '*favourites'; // not a category name
  const chips = document.getElementById('chips');
  const catsOf = item => (item.dataset.cats || '').split('|').filter(Boolean);
  const found = [...new Set(items.flatMap(catsOf))];
  const cats = [...ORDER.filter(c => found.includes(c)), ...found.filter(c => !ORDER.includes(c)).sort()];
  let cat = '';
  if (items.length) {
    for (const c of ['', FAV, ...cats]) {
      const b = document.createElement('button');
      b.type = 'button'; b.className = 'chip'; b.dataset.cat = c;
      if (c === FAV) b.innerHTML = '<span class="fav" aria-hidden="true">★</span> Favourites';
      else b.textContent = c || 'All';
      chips.append(b);
    }
    chips.hidden = false;
  }
  const showCat = () => { for (const b of chips.children) b.setAttribute('aria-pressed', b.dataset.cat === cat); };
  chips.addEventListener('click', e => {
    const b = e.target.closest('.chip');
    if (!b) return;
    cat = b.dataset.cat; search.value = ''; showCat(); filter();
  });

  // Show only the cards in the picked category whose name or description has every typed word.
  // Enter opens the first one.
  const filter = () => {
    const words = search.value.toLowerCase().split(/\s+/).filter(Boolean);
    const favs = favourites();
    const inCat = item => cat === '' || (cat === FAV ? favs.includes(item.dataset.path) : catsOf(item).includes(cat));
    for (const item of items) {
      const text = item.querySelector('.card').textContent.toLowerCase();
      item.hidden = !words.every(w => text.includes(w)) || !inCat(item);
    }
    const none = document.getElementById('nomatch');
    none.textContent = cat === FAV ? 'No favourites yet. Tap ☆ on a tool to add it here.' : 'No matching tool found.';
    none.hidden = !items.length || items.some(i => !i.hidden);
  };
  search.addEventListener('input', () => { if (cat) { cat = ''; showCat(); } filter(); });
  search.addEventListener('keydown', e => {
    const first = [...grid.children].find(i => !i.hidden && !i.classList.contains('soon'));
    if (e.key === 'Enter' && search.value.trim() && first) first.querySelector('.card').click();
  });

  // "/" jumps to the search box.
  document.addEventListener('keydown', e => {
    if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey || document.activeElement === search) return;
    e.preventDefault();
    search.focus();
  });

  // Also on "back", when the browser may restore the typed text. Cards change places only here,
  // never while someone looks at them.
  const refresh = () => { showStars(); arrange(); showCat(); filter(); };
  refresh();
  addEventListener('pageshow', refresh);
</script>
</body>
</html>
