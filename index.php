<?php
// Home page: one card for every folder that has a tool.json.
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
<title>Tools</title>
<link rel="icon" type="image/svg+xml" href="favicon.svg">
<script>
  // Set before the page paints: the saved choice, else the device setting.
  let saved = null;
  try { saved = localStorage.getItem('theme'); } catch {}
  document.documentElement.dataset.theme = saved || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
</script>
<style>
  :root { color-scheme:light; --bg:#f6f7fb; --card:#fff; --ink:#1b1f2a; --muted:#6b7280; --line:#e5e7eb; --brand:#4f46e5; }
  :root[data-theme="dark"] { color-scheme:dark; --bg:#0f1117; --card:#181b24; --ink:#e8eaf0; --muted:#9097a5; --line:#2a2e3a; --brand:#818cf8; }
  .top { display:flex; justify-content:space-between; align-items:center; gap:12px; }
  #theme { flex:none; width:42px; height:42px; display:grid; place-items:center; cursor:pointer; background:var(--card); color:var(--ink); border:1px solid var(--line); border-radius:10px; }
  #theme:hover, #theme:focus-visible { border-color:var(--brand); }
  #theme .sun, :root[data-theme="dark"] #theme .moon { display:none; }
  :root[data-theme="dark"] #theme .sun { display:block; }
  * { box-sizing: border-box; }
  body { margin:0; font:16px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif; background:var(--bg); color:var(--ink); }
  main { max-width:900px; margin:0 auto; padding:48px 20px 60px; }
  h1 { font-size:34px; line-height:1.2; margin:0 0 8px; }
  p.sub { color:var(--muted); margin:0 0 28px; }
  .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:16px; }
  .card { display:block; background:var(--card); border:1px solid var(--line); border-radius:14px; padding:22px; color:inherit; text-decoration:none; }
  .card:hover, .card:focus-visible { border-color:var(--brand); }
  .card { min-width:0; overflow-wrap:break-word; }
  .icon { font-size:32px; height:48px; display:flex; align-items:center; }
  .card h2 { font-size:18px; margin:10px 0 4px; }
  .card p { color:var(--muted); font-size:14px; margin:0; }
  @media (max-width:560px) {
    main { padding:28px 12px 40px; }
    h1 { font-size:28px; }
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
    <h1>🧰 Tools</h1>
    <button type="button" id="theme" aria-label="Switch between dark and light mode" title="Dark / light mode">
      <svg class="moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M21 14.5A9 9 0 0 1 9.500 3 9 9 0 1 0 21 14.500Z"/></svg>
      <svg class="sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4.500"/><path d="M12 2v2.500M12 19.500V22M2 12h2.500M19.500 12H22M4.900 4.900l1.800 1.800M17.300 17.300l1.800 1.800M4.900 19.100l1.800-1.800M17.300 6.700l1.800-1.800"/></svg>
    </button>
  </div>
  <p class="sub">Small, handy tools. Pick one to get started.</p>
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
</main>
<script>
  document.getElementById('theme').onclick = () => {
    const root = document.documentElement;
    root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
    try { localStorage.setItem('theme', root.dataset.theme); } catch {}
  };
</script>
</body>
</html>
