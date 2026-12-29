// Dark / light switch shared by the home page and every tool.
// Load it in <head>. The button goes into the element marked data-theme-slot,
// or to the top right corner when a page has none.
(() => {
  const site = new URL('.', document.currentScript.src).href; // the folder this file is in
  const root = document.documentElement;
  const device = matchMedia('(prefers-color-scheme: dark)');
  const saved = () => { try { return localStorage.getItem('theme'); } catch { return null; } };
  const apply = () => { root.dataset.theme = saved() || (device.matches ? 'dark' : 'light'); };
  apply(); // before the page paints, so it does not flash
  if (!document.querySelector('meta[name="robots"]'))
    document.head.insertAdjacentHTML('beforeend', '<meta name="robots" content="noindex, nofollow">');
  // Install as an app: the browser's own Install option, which always opens the home page.
  // use-credentials: browsers fetch the manifest without cookies, and InfinityFree's browser
  // check then sends its own page instead of the file, so Install never appears there.
  document.head.insertAdjacentHTML('beforeend', `<link rel="manifest" href="${site}manifest.json" crossorigin="use-credentials">
    <link rel="apple-touch-icon" href="${site}apple-touch-icon.png">
    <meta name="apple-mobile-web-app-capable" content="yes"><meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Jugaad Box">`);
  // Offline page: sw.js keeps offline.html on the device and shows it when a page cannot load.
  if ('serviceWorker' in navigator && isSecureContext)
    addEventListener('load', () => navigator.serviceWorker.register(site + 'sw.js').catch(() => {}));
  addEventListener('storage', apply); // other open tabs follow
  device.addEventListener('change', apply);

  document.head.insertAdjacentHTML('beforeend', `<style>
    :root { color-scheme:light; }
    :root[data-theme="dark"] { color-scheme:dark; }
    /* Without appearance:none, Safari on iPhone may draw its own button and drop the shadow. */
    #theme, #theme:hover { -webkit-appearance:none; appearance:none; flex:none; width:40px; height:40px; padding:0; display:grid; place-items:center; cursor:pointer; background:var(--card); color:var(--ink); border:1px solid var(--line); border-radius:10px; box-shadow:0 3px 8px rgba(27,31,42,.22); }
    :root[data-theme="dark"] #theme { background:#26272c; box-shadow:0 3px 8px rgba(0,0,0,.9); }
    #theme:hover, #theme:focus-visible { border-color:var(--brand); }
    #theme.floating { position:fixed; top:12px; right:12px; }
    /* The footer stays at the bottom of the screen on short pages, and after the content on long ones. */
    body.has-footer { position:relative; box-sizing:border-box; min-height:100vh; min-height:100dvh; padding-bottom:74px; }
    /* Its own blue, because some tools have a darker --brand that is hard to read as text in dark mode. */
    #site-footer { --help:#4f46e5; } :root[data-theme="dark"] #site-footer { --help:#9ea8ff; }
    #site-footer { position:absolute; left:0; right:0; bottom:0; height:74px; box-sizing:border-box; display:grid; place-items:center; padding:0 16px; border-top:1px solid var(--line); }
    #site-footer a { position:relative; display:inline-flex; align-items:center; gap:8px; padding:7px 17px 7px 12px; border:1px solid var(--line); border-radius:99px; background:var(--card); color:var(--help); font-weight:600; font-size:14.5px; line-height:22px; text-decoration:none; }
    #site-footer a:hover, #site-footer a:focus-visible, #site-footer a.seen { border-color:var(--help); }
    /* A soft ring spreads from the Help button twice, once per visit, when it comes into view. */
    #site-footer a::after { content:""; position:absolute; inset:-1px; border-radius:inherit; pointer-events:none; opacity:0; }
    #site-footer a.seen::after { animation:help-ring 1s ease-out 2; }
    @keyframes help-ring { from { opacity:.6; box-shadow:0 0 0 0 var(--help); } to { opacity:0; box-shadow:0 0 0 15px var(--help); } }
    #theme .sun, :root[data-theme="dark"] #theme .moon { display:none; }
    :root[data-theme="dark"] #theme .sun { display:block; }
    /* Computers get a sliding switch: the round knob sits on the mode in use. Phones keep the square button. */
    @media (min-width:701px) and (pointer:fine) {
      #theme, #theme:hover { position:relative; width:68px; height:34px; margin:3px 0; padding:0; grid-template-columns:32px 32px; column-gap:2px; border-radius:17px; color:var(--muted); }
      #theme.floating { position:fixed; }
      #theme::before { content:""; position:absolute; top:2px; left:2px; width:28px; height:28px; border-radius:50%; box-shadow:0 1px 3px rgba(0,0,0,.35); background:#5b63e0; transition:transform .4s cubic-bezier(.22,1,.36,1); }
      :root[data-theme="dark"] #theme::before { transform:translateX(34px); }
      #theme .sun, #theme .moon, :root[data-theme="dark"] #theme .sun, :root[data-theme="dark"] #theme .moon { display:block; position:relative; z-index:1; width:20px; height:20px; }
      #theme .sun { order:-1; }
      :root[data-theme="light"] #theme .sun, :root[data-theme="dark"] #theme .moon { color:#fff; }
    }
    /* After a click the icon of the new mode spins in. On the switch only the icon under the knob spins. */
    @keyframes theme-spin { from { transform:rotate(-150deg) scale(.3); opacity:0; } to { transform:none; opacity:1; } }
    #theme.spin svg { animation:theme-spin .5s cubic-bezier(.22,1,.36,1); }
    @media (min-width:701px) and (pointer:fine) {
      #theme.spin svg { animation:none; }
      :root[data-theme="light"] #theme.spin .sun, :root[data-theme="dark"] #theme.spin .moon { animation:theme-spin .5s cubic-bezier(.22,1,.36,1); }
    }
    /* Cards and panels on every page get the same soft shadow as the home page cards. */
    .card, .pane { box-shadow:0 3px 10px rgba(27,31,42,.14); }
    :root[data-theme="dark"] .card, :root[data-theme="dark"] .pane { box-shadow:0 4px 12px rgba(0,0,0,.8); }
    @media (prefers-reduced-motion:reduce) { #theme::before { transition:none; } #theme.spin svg, #site-footer a.seen::after { animation:none !important; } }
  </style>`);

  addEventListener('DOMContentLoaded', () => {
    const button = document.createElement('button');
    button.type = 'button';
    button.id = 'theme';
    button.title = 'Dark / light mode';
    button.setAttribute('aria-label', 'Switch between dark and light mode');
    button.innerHTML =
      '<svg class="moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M21 14.5A9 9 0 0 1 9.5 3 9 9 0 1 0 21 14.5Z"/></svg>' +
      '<svg class="sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4.5"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M4.9 19.1l1.8-1.8M17.3 6.7l1.8-1.8"/></svg>';
    button.onclick = () => {
      root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
      try { localStorage.setItem('theme', root.dataset.theme); } catch {}
      button.classList.remove('spin'); void button.offsetWidth; button.classList.add('spin'); // restarts the spin
    };
    const slot = document.querySelector('[data-theme-slot]');
    if (!slot) button.className = 'floating';
    (slot || document.body).append(button);

    // Footer with the Help button ("How to use Direct Chat"), opened at the section for the current tool.
    // Other pages and coming soon ones (data-soon on <html>) say "How to use Jugaad Box".
    if (root.hasAttribute('data-no-footer')) return;
    const tool = location.href.startsWith(site) ? location.href.slice(site.length).split(/[/?#]/)[0] : '';
    const isTool = tool && !tool.includes('.') && !document.title.includes(' · ') && !root.hasAttribute('data-soon');
    const footer = document.createElement('footer');
    footer.id = 'site-footer';
    const help = document.createElement('a');
    help.href = site + 'help.html' + (isTool ? '#' + tool : '');
    help.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M9.2 9.2a2.9 2.9 0 0 1 5.6 1c0 1.9-2.8 2.5-2.8 4.1M12 17.4v.01"/></svg>';
    help.append('How to use ' + (isTool ? document.title : 'Jugaad Box'));
    footer.append(help);
    document.body.append(footer);
    document.body.classList.add('has-footer');
    // The ring plays once, a moment after the whole button is on the screen.
    new IntersectionObserver((seen, watch) => {
      if (!seen.some(s => s.isIntersecting)) return;
      watch.disconnect();
      setTimeout(() => { help.className = 'seen'; setTimeout(() => { help.className = ''; }, 2200); }, 250);
    }, { threshold:1 }).observe(help);
  });
})();
