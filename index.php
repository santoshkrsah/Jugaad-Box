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
    ];
}
usort($tools, fn($a, $b) => strcasecmp($a['name'], $b['name']));
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Jugaad Box</title>
<link rel="icon" type="image/svg+xml" href="favicon.svg">
<script src="theme.js"></script>
<style>
  :root { color-scheme:light; --bg:#f6f7fb; --card:#fff; --ink:#1b1f2a; --muted:#6b7280; --line:#e5e7eb; --brand:#4f46e5; }
  :root[data-theme="dark"] { color-scheme:dark; --bg:#0f1117; --card:#181b24; --ink:#e8eaf0; --muted:#9097a5; --line:#2a2e3a; --brand:#818cf8; }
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
  .card[hidden] { display:none; }
  .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:16px; }
  .card { display:block; background:var(--card); border:1px solid var(--line); border-radius:14px; padding:22px; color:inherit; text-decoration:none; }
  .card:hover, .card:focus-visible { border-color:var(--brand); }
  .card { min-width:0; overflow-wrap:break-word; }
  .icon { font-size:32px; height:48px; display:flex; align-items:center; }
  .card h2 { font-size:18px; margin:10px 0 4px; }
  .card p { color:var(--muted); font-size:14px; margin:0; }
  @media (max-width:560px) {
    main { padding:12px 12px 40px; }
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
  <input type="search" id="search" class="search" placeholder="🔍 Tool dhundo…" aria-label="Search tools" autocomplete="off">
  <div class="grid">
<?php foreach ($tools as $t): ?>
    <a class="card" href="<?= e($t['path']) ?>">
      <div class="icon"><?php if (preg_match('/^[\w-]+\.(svg|png)$/', $t['icon'])): ?><img src="<?= e($t['path'] . $t['icon']) ?>" alt="" width="44" height="44"><?php else: ?><?= e($t['icon']) ?><?php endif; ?></div>
      <h2><?= e($t['name']) ?></h2>
      <p><?= e($t['description']) ?></p>
    </a>
<?php endforeach; ?>
  </div>
<?php if (!$tools): ?>
  <p class="sub">No tools yet.</p>
<?php endif; ?>
  <p class="sub" id="nomatch" role="status" hidden>Aisa koi tool abhi nahi hai.</p>
</main>
<script>
  // Show only the cards whose name or description has every typed word. Enter opens the first one.
  const search = document.getElementById('search');
  const cards = [...document.querySelectorAll('.card')];
  const filter = () => {
    const words = search.value.toLowerCase().split(/\s+/).filter(Boolean);
    for (const card of cards) {
      const text = card.textContent.toLowerCase();
      card.hidden = !words.every(w => text.includes(w));
    }
    document.getElementById('nomatch').hidden = !cards.length || cards.some(c => !c.hidden);
  };
  search.addEventListener('input', filter);
  search.addEventListener('keydown', e => {
    const first = cards.find(c => !c.hidden);
    if (e.key === 'Enter' && search.value.trim() && first) location.href = first.href;
  });
  filter(); // the browser may restore the typed text after "back"
  addEventListener('pageshow', filter);
</script>
</body>
</html>
