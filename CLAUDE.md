# Jugaad Box: project blueprint

Read this first. It is meant to be enough to work on the project on a new PC with
no chat history. This repo is public: never write passwords, user names, keys or
other secrets in it.

## What this is

Small web tools at https://tools.infy.click (InfinityFree shared hosting, PHP 8 +
MySQL, Apache). This folder maps to `htdocs/` on the server.

Two servers (December 2026): **Hostinger** is production, for now at
https://plush-chocolate-owl-35.hostingersite.com (the owner will buy a domain later).
**InfinityFree** (tools.infy.click) is the test server. Each has its own database and
its own `config.php`.

Site name: **Jugaad Box**. Tagline: "Aap chai piyo, kaam hum kar denge. Tension
mat lo, bas click karo."

## Working with the owner

- Talks in Hinglish (Roman or Devanagari). Reply the same way, casually ("bhai").
  Text inside the tools' interface is English.
- Do not build a new tool until asked. Suggesting ideas when asked is fine.
- For other small details, use your own judgement.
- Build locally first, show screenshots (phone and desktop, dark and light), and
  upload only after the owner says yes. After the upload, commit and push.
- Before every upload, ask: InfinityFree (test), Hostinger (production) or both? Skip
  the question only when the owner has already named the server. After a Hostinger
  upload, check the change on the Hostinger site too.
- Put screenshots for the owner in `previews/` (ignored by git, never uploaded) and
  give them as clickable relative links, such as `[Phone](previews/phone.png)`.
- The owner often asks how a change looks to you: give a short, honest opinion.
- Many visitors are not technical. Keep wording simple and avoid showing the same
  kind of number twice without saying how they differ.
- A new visitor gets their device's dark or light setting. The owner chose this.
- Every design must work on mobile and desktop. The home page shows at least 2
  cards per row on phones. All pages use the same wide layout (max 1280px).
- The site stays hidden from search engines. No password on the site for now.

## Keep Help up to date

Whenever a tool or feature is added, changed or removed, update `help.html` in the
same change. Each tool has a section whose `id` is its folder name.

## Parking lot

Ideas put off for later. When the owner asks "parking lot?", list these. Add or
remove items only when the owner says so. Do not build them unasked.

1. Build Screenshot to Text (`Screenshot-to-Text/`): e.g. a screenshot with a few
   lines of text becomes text that can be copied.
2. Build Quick Prompt Generator (`Quick-Prompt-Generator/`): the user describes
   the image edit they want (mostly social media photos and posts) and gets a
   well defined prompt.
3. Share Karo like the LocalSend app: finds devices by itself, sends locally, works
   without internet. A browser cannot do this, so it needs an app. Easiest form: the app on
   one device (the laptop), the others open its address in their browser on the same
   Wi-Fi. Look at speed at the same time: over an iPhone hotspot (laptop to Android,
   December 2026) the website sent locally, "host to host", but only at 3.8 MB/s.
4. Link preview picture: now the small square icon with straight corners (`og.png`). To look at
   again: rounded corners (WhatsApp paints see-through corners white, tested December 2026, so it
   needs another way, such as a white margin around the icon), and a wide card (icon, name and one
   line, with the Jugaad Box name) instead of the small icon. Samples: `previews/og-samples.png`
   and `previews/og-round-samples.png`.
5. Build the other coming-soon tools (the owner said yes to all, December 2026; folders and
   cards are made). Office: PDF Toolkit (`PDF-Toolkit/`: join, split, rotate, shrink, photos to
   PDF, all in the browser; text-only PDFs hardly shrink), Time Zone Planner
   (`Time-Zone-Planner/`), Date Calculator (`Date-Calculator/`: days between dates, age, notice
   period end, working days), Text Tools (`Text-Tools/`: word count, case, clean up). Everyone:
   Photo Resizer (`Photo-Resizer/`: under a form's KB limit, such as a 50 KB photo or a 20 KB
   signature), Signature Maker (`Signature-Maker/`: PNG with no background), Number to
   Words (`Number-to-Words/`: lakh and crore, for cheques), Bill Splitter (`Bill-Splitter/`),
   GST Calculator (`GST-Calculator/`: GST, discount, percentage), Unit Converter
   (`Unit-Converter/`: with bigha, gaj, kattha, acre; bigha differs by state), Fuel Cost
   (`Fuel-Cost/`: mileage and trip cost).
6. Speedometer: a moving floor for the video wala aadmi. Today he walks in place before a plain
   backdrop, while the code wala aadmi has dots that slide back under his feet. Plan: a floor of
   soft dots in the Blender scene that moves with the walk and loops without a jump; then render
   all 264 files again (the photos and the standing videos need the floor too). About 3.5 to 4
   hours, most of it rendering; first a short test of one or two angles. Walk and jog videos may
   grow from about 100 KB to 150-200 KB; playing them costs the phone no more.

Items 1, 2 and 5 already have their folders, with a placeholder `index.html`, an `og.png` and
`"soon": true` in `tool.json`. They have **no repo yet**, so they exist only on the
owner's PC and the servers. The owner sends the repo links when development
starts; then run `git init` in the folder, replace the placeholder, remove
`"soon"`, and add the tool to `help.html`.

## Repos

Each folder is its own git repo. Commit and push a change in the repo that owns it.

| Folder | Repo (github.com/santoshkrsah/...) |
| --- | --- |
| this folder (home page, `theme.js`, root `.htaccess`, favicon, docs) | `Jugaad-Box` |
| `link-shortener/` | `link-shortener` |
| `QR-Code-Generator/` | `QR-Code-Generator` |
| `Diff-Checker/` | `Diff-Checker` |
| `Speed-Check/` | `Speed-Check` |
| `Paisa-Calculator/` | `Paisa-Calculator` |
| `Share-Karo/` | `Share-Karo` |
| `Speedometer/` | `Speedometer` |
| `Direct-Chat/` | `Direct-Chat` |
| `Salary-Calculator/` | `Salary-Calculator` |
| `Fuel-Cost/` | `Fuel-Cost` |

For a new tool, the owner creates the empty repo and sends the link. The root
`.gitignore` ignores all folders (`*/`), so tools never enter the home repo.
Every repo shows its test site address in two places: the `Live (test site)` line at the top of its
README, and the Website field on GitHub (`gh repo edit <owner>/<repo> --homepage <address>`).
Each repo also has 6 or 7 fitting topics (`--add-topic`; the owner asked for them, December 2026).

## Set up on a new PC

```bash
git clone https://github.com/santoshkrsah/Jugaad-Box.git project
cd project
git clone https://github.com/santoshkrsah/link-shortener.git
git clone https://github.com/santoshkrsah/QR-Code-Generator.git
git clone https://github.com/santoshkrsah/Diff-Checker.git
git clone https://github.com/santoshkrsah/Speed-Check.git
git clone https://github.com/santoshkrsah/Paisa-Calculator.git
git clone https://github.com/santoshkrsah/Share-Karo.git
git clone https://github.com/santoshkrsah/Speedometer.git
git clone https://github.com/santoshkrsah/Direct-Chat.git
git clone https://github.com/santoshkrsah/Salary-Calculator.git
git clone https://github.com/santoshkrsah/Fuel-Cost.git
```

Open the `project` folder itself in Claude Code, not one tool's folder, so that this
file is loaded. The notes Claude saves on one PC do not travel; anything worth
keeping goes in this file.

Then restore `link-shortener/config.php`, which is **not in git**. Copy it from
the old PC, or download `htdocs/link-shortener/config.php` with the hosting
control panel's file manager (`config.sample.php` shows the fields). The server
copy has its own `ADMIN_PASSWORD`, so never upload a local `config.php` over it.

For Hostinger, the owner fills `hostinger/config.php` (uploaded as
`link-shortener/config.php`, with `DB_HOST` `localhost`) and `hostinger/ftp.php`
(`FTP_HOST`, `FTP_USER`, `FTP_PASS`). The root `.gitignore` ignores the `hostinger/`
folder, so it never enters git; copy it from the old PC or fill it in again. Never
upload one server's `config.php` to the other. Check these files only with lengths
and yes/no tests: never print any part of a value.

Last, get the "coming soon" folders, which have no repo, from Hostinger (after
`hostinger/ftp.php` is back, with `hrun` and `N` from Deploy below). Drop a name from the
list once that tool has its own repo:

```bash
for d in Screenshot-to-Text Quick-Prompt-Generator PDF-Toolkit \
  Time-Zone-Planner Date-Calculator Text-Tools Photo-Resizer Signature-Maker \
  Number-to-Words Bill-Splitter GST-Calculator Unit-Converter; do mkdir -p $d
  for f in .htaccess favicon.svg index.html tool.json og.png; do hrun -o $d/$f "ftp://$N/$d/$f"; done; done
```

## How it fits together

- `index.php`: home page. Shows one card for every `*/tool.json` (`name`,
  `description`, `icon` = emoji or an image file in the tool folder, `"soon": true`
  for a "Coming soon" card with no link, shown last), with a search box
  ("/" focuses it). A new tool appears without editing this file.
  Order (the owner chose this, December 2026): the tools this visitor uses most come first, by the number
  of days a tool was opened from the home page in the last 30 days, then the number of times (`uses`
  in `localStorage`, never sent to the server). Unused ones follow in the order for a new visitor:
  `$first` in `index.php` (repeated in `screenshots/make.sh`), then by name. Cards change places only when
  the page opens. A star does not change the order; it only adds the tool to the ★ Favourites button.
  Category buttons: All, ★ Favourites (the starred tools; a short tip when there are none), then
  Money, PDF & Files, Photos, Text, Internet, Daily use. These come from the
  `category` list in each `tool.json` (one or more per tool; `ORDER` in the page's script sets their
  order, unknown names follow). One filter at a time: a button clears the search, typing goes back to All.
  Cards that open a tool have a soft shadow and lift on hover; "Coming soon" cards stay
  flat. Cards inside the tools (`.card`, `.pane`) and Help sections have the same shadow,
  set in `theme.js` (the owner asked for this in December 2026).
- `help.html`: how to use each tool. `theme.js` adds a footer with a Help button to
  every page (not to pages with `data-no-footer` on `<html>`): "How to use" and the page title, or "Jugaad Box" on
  other pages and on placeholders (`data-soon` on `<html>`). A ring spreads from it twice when it comes into view
  (name and animation chosen by the owner from samples, December 2026). Once the list at its top has scrolled away,
  jump buttons show (the owner asked for this, December 2026): from 1490px a column with every tool's icon and name
  beside the text and an arrow to the top; on smaller screens two round buttons in the corner (tool list, top).
  The script makes them from the links in `<nav>` and each folder's `favicon.svg`, so a new tool needs only its link there.
- Install as an app: `manifest.json` (start page `/`, so the installed app always opens the home page)
  and the icons `app-icon-192.png`, `app-icon-512.png`, `app-icon-maskable.png` and
  `apple-touch-icon.png`, all in the root. `theme.js` links them on every page, the manifest with
  `crossorigin="use-credentials"`: browsers fetch it without cookies, and InfinityFree's browser check
  then answers with its own page, so Install never appeared there (fixed December 2026). Only the browser's own
  Install option. Apart from Speedometer the app needs the internet (see the next point).
- Offline page and offline Speedometer: `sw.js` (service worker, registered by `theme.js`) keeps
  `offline.html` and the Speedometer files (its page, the scripts and icon that page names, and
  `theme.js`) on the device, saved on the first visit to any page. With internet everything comes from
  the server first (Speedometer copies are refreshed then); without it Speedometer opens from the copy
  and other pages show `offline.html`, which has an Open button for Speedometer when it is kept.
  Nothing else is stored. It never keeps an HTML answer where a script belongs, nor a page without its
  marker (InfinityFree's browser check could answer instead). Raise `VERSION` in `sw.js` after changing
  `offline.html` or the list. The owner chose this, December 2026. A computer's browser finds no position
  without internet (no GPS chip), so test GPS without internet on a phone in airplane mode.
- Link previews in chats: every page has an `og:` block below `<title>` (name, description, picture)
  and each folder an `og.png` (the icon, 256 x 256, square with straight corners: WhatsApp paints
  see-through corners white), shown small (parking lot item 4). The picture addresses are absolute and use the Hostinger address: when the domain
  changes, replace it in every page (`grep -rl hostingersite.com`). InfinityFree's browser check stops
  the chat apps, so previews work only on Hostinger.
- `404.html`: the error page, used by `.htaccess` and by unknown short links in
  `link-shortener/r.php`. Its paths start with "/".
- `theme.js`: shared dark/light button and noindex meta. Tools load it as
  `../theme.js`, put the button in `[data-theme-slot]`, and define dark colours
  under `:root[data-theme="dark"]`. Dark colours ("Graphite"): `--bg:#111113;
  --card:#1a1b1e; --ink:#ededf0; --muted:#a3a6ae; --line:#2e3035;`, accent text
  `#9ea8ff`, filled buttons `#5b63e0` (or `#6366f1`) with white text.
  On computers the button is a sliding sun and moon switch; phones and touch screens
  keep a square button (the owner asked for this). After a click the new mode's icon spins
  in (`theme-spin`; the owner chose it from samples).
- `.htaccess`: sends `/shortcode` to `link-shortener/r.php`, and sets the
  `X-Robots-Tag: noindex` header. Do not add a `robots.txt` block: crawlers must
  fetch a page to see noindex.
- `README.md`: steps to add a new tool.
- `screenshots/make.sh`: makes the light and dark README pictures of the home page and
  every tool, with sample data only (no real links, IP or provider). Run
  `bash screenshots/make.sh` after a visible design change and commit the new pictures
  in each repo. Do not upload `screenshots/` to the server.

### link-shortener (PHP + MySQL)

`index.php` (login and link list), `api.php` (create/delete), `r.php`
(redirect and click count), `auth.php`, `db.php` (creates the table on first
use), `config.php` (secret). Short links live at the site root, so aliases may
not match a root file or folder name.

### QR-Code-Generator (static)

`index.html` holds the whole app: Link/Wi-Fi/UPI/Phone content, and frame,
shape, colour, logo and error-level design. Draws SVG. `qrcode.js` is
qrcode-generator (MIT). Frame art is original; do not copy other sites' artwork.
After changing shapes or frames, check that the codes still decode.

### Diff-Checker (static, runs fully in the browser)

`core.js` (diff algorithm, rendering, file reading), `tools.js` (Text, Images,
Documents, Excel, Folders), `style.css`, `lib/` (pdf.js). PDF features need a
web server; they hang when the page is opened as a `file://` page.

## Deploy

FTPS to `ftpupload.net`, path `tools.infy.click/htdocs/`. The FTP user name and
password are `DB_USER` and `DB_PASS` in `link-shortener/config.php`; pass them
to curl on stdin and never print them. Upload only the changed files, then
download each one and compare (Git Bash):

```bash
get() { sed -n "s/^const $1 = '\(.*\)';.*/\1/p" link-shortener/config.php; }
run() { printf 'user = "%s:%s"\n' "$(get DB_USER)" "$(get DB_PASS)" | curl -sS -K - --ssl-reqd --tls-max 1.2 --connect-timeout 30 "$@"; }
R=ftp://ftpupload.net/tools.infy.click/htdocs
run -T index.php "$R/index.php" && run -o /tmp/check "$R/index.php" && cmp index.php /tmp/check && echo VERIFIED
```

If FTP fails with "Failed EPSV attempt", add `-4` to force IPv4. If the host name
does not resolve, also add `--resolve ftpupload.net:21:185.27.134.11` (the address
that worked in December 2026).

InfinityFree re-encodes every uploaded PNG (and WEBP: lossy, pixels off by up to about 20 of 255,
December 2026), so the downloaded copy never matches byte for byte. MP4 files match. Compare its pixels instead (December 2026: identical, or off by 1 at see-through
edges). The Hostinger CDN also re-encodes PNGs on the website, but its FTP copy matches.

InfinityFree refuses some file names on the website though FTP accepts them: `chat.js` gave 403 and the
page did nothing (December 2026; the same code as `direct.js` works). So after uploading a new file, also
open the live page in headless Edge (a real browser passes the browser check) and use it.

### Hostinger (production)

FTPS with the values in `hostinger/ftp.php`. `FTP_HOST` is an IP address (the panel may
show it with `ftp://` in front). Its certificate is for `*.hstgr.io`, so connect to a
name under that domain and send the connection to the IP. The FTP login starts in the
site folder (`public_html`), so paths start at the site root. Hostinger's own
`default.php` placeholder is left there.

```bash
hval() { sed -nE "s/^const $1 = '([^']*)'.*/\1/p" hostinger/ftp.php; }
H=$(hval FTP_HOST); H=${H#ftp://}; H=${H%/}; N=ftp.hstgr.io
hrun() { printf 'user = "%s:%s"\n' "$(hval FTP_USER)" "$(hval FTP_PASS)" | curl -sS -K - -4 --connect-to "$N:21:$H:21" --ssl-reqd --connect-timeout 20 "$@"; }
hrun --ftp-create-dirs -T index.php "ftp://$N/index.php" && hrun -o /tmp/check "ftp://$N/index.php" && cmp index.php /tmp/check && echo VERIFIED
```

Hostinger has no browser check, so scripted checks of the live site work there.

### Deploy record

`deploys/` (ignored by git, never uploaded, never holds `config.php`) keeps one list per server, `deploys/qa.txt` and `deploys/prod.txt`, in `sha256sum` format: the hash of every file as it was last uploaded and verified. `deploys/log.txt` has one dated line per upload (server and files). After each verified upload, replace that file's line in the server's list with `sha256sum <file> | sed 's/ \*/  /'` (Git Bash marks binary mode with `*`; keep two spaces, so a line can be found by `grep -vF "  <file>"`) and add the log line. To see what a server lacks, run `sha256sum -c --quiet deploys/prod.txt` (or `qa.txt`): it names the local files that differ from the last upload, so no download is needed. New files are not in a list yet: `diff <(cut -c67- deploys/qa.txt | sort) <(cut -c67- deploys/prod.txt | sort)` shows files one server has and the other lacks. Files changed directly on the server are not seen, so compare with real downloads now and then. On a new PC the lists are gone: rebuild them with one full download comparison.

### Versions for rolling back

Every deploy is a tagged version in git, so an older one can be put back (the owner asked for this, January 2027):

1. Before the upload, commit the changed files in each repo they belong to.
2. After every file is verified, tag that commit in each repo touched: `qa-YYYY-MM-DD` or `prod-YYYY-MM-DD`
   (`-2`, `-3` for a later upload the same day), then push the commits and the tags (`git push && git push origin <tag>`).
3. The `deploys/log.txt` line names each repo with its commit, such as `Share-Karo@a018f51`.

The newest `qa-*` or `prod-*` tag of a repo is what that server has: `git tag -l 'prod-*' --sort=-creatordate | head -1`.
The first tags, `qa-2026-12-31` and `prod-2026-12-31`, mark in every repo what both servers had before this started.
To roll back: take the files from the tag (`git checkout <tag> -- <files>`), upload them as a normal deploy (record and tag
it), then bring the files back to the newest commit (`git checkout HEAD -- <files>`) or fix forward. Files outside git
(`config.php`, `hostinger/`, the coming-soon folders) have no versions.

## Checking and known behaviour

- The first PC had no PHP, Node or Python. Static pages were tested with headless
  Edge; PHP pages with a static HTML preview.
- Headless Edge can write a screenshot after the command returns. Delete the old
  picture and wait for the new one before looking at it.
- After an update, a browser can pair a saved old page with a new script (this broke
  Speed Check on a phone in December 2026, but not in incognito). The host
  lets browsers keep files for 30 days; the root `.htaccess` overrides that with
  `Cache-Control: no-cache`, so they check for new files. When a page and its script
  change together, also raise the number in the script link (`speed.js?v=2`).
  `theme.js` is loaded with a number too (`../theme.js?v=7`): after changing it, raise the
  number on every page that loads it, or phones keep the old copy (an iPhone in December 2026).
- InfinityFree shows a browser check that adds `?i=1` to the URL. It is normal,
  and it makes scripted HTTP checks of the live site fail.

### Speed-Check (static)

`index.html` and `speed.js`. Tests against `speed.cloudflare.com/__down` and
`__up` (requests of 100 MB or more are refused), so the web host does not affect
the result. `/meta` there gives the provider name and IP; the IP is shown only on
request and never saved. `USES` in `speed.js` holds the Good and Fair
limits of each use (video, calls, Teams, VPN, gaming, files); `help.html` lists them too.
`RESULTS` holds the headline, colour and line icon (Lucide) for each download speed;
the owner prefers line icons to emoji here.
Speeds from 1000 Mbps are shown in Gbps (`scaled` and `showSpeed`). Every changing number (dial, Download, Upload, Ping, Jitter) glides, and the dial's digits roll like Speedometer's: `roller()` in `speed.js` glides on a spring (`SPRING`) with a digit wheel per place, the decimal point fixed; the needle and arc follow the dial number; a new unit (Mbps to Gbps) shows at once. The four cards count as plain text instead of wheels (`plain`), and while a part is measured (readings every 150 ms) `moving` makes them go on along the readings' trend until the next one (sample B2, as in Speedometer; the owner chose it for the cards only, January 2027); the dial keeps its wheels and no trend. Set numbers through `nums`, `showSpeed` and `gauge` (pass `true` to skip rolling, as `screenshots/make.sh` does), never `textContent`.
Licence of the icons: `LICENSE-lucide.txt`, also on the server. Any borrowed code or icon
needs its licence text in the repo.
After a test, three boxes (`#facts`) show the speed in MB every second and the time
for a 1 GB movie. The owner tried other layouts and chose this one. A full test uses
up to 200 MB, so check the layout with sample numbers.
`LIMITS` in `speed.js` caps time and data; lower it when testing on a
mobile connection.

### Paisa-Calculator (static)

`index.html` and `paisa.js`. Tabs: Loan EMI (seven loan types in `LOANS`: home, vehicle,
personal, education with study-period interest, business, property, credit card
with fee and 18% GST; reducing or flat rate; optional prepayment that keeps the EMI and cuts
the tenure, fields in `PREPAY`), SIP (with yearly step-up), Lumpsum, FD and RD.
FD and RD add interest every quarter. Shows the result, a split bar, a stacked column chart per year and
a year-by-year table. Checked against known answers: ₹30 lakh at 8.5% for 20 years
gives an EMI of ₹26,035; ₹10,000 SIP at 12% for 10 years gives ₹23,23,391.

### Direct-Chat (static)

`index.html` and `direct.js`. Opens `https://wa.me/<number>?text=<message>` for a number that is not
in the contacts; own icon, never WhatsApp's logo or green. `read()` cleans whatever is typed or
pasted (spaces, 0 or 00 or +91 in front, Hindi digits, a number inside a sentence, a wa.me link)
and finds the country from a +code; `DIAL` holds the calling codes, `LENGTH` the countries with a
fixed number of digits (India, US, Canada). Country names come from the browser (`Intl.DisplayNames`).
Only the chosen country is saved (`localStorage` key `chat-country`), never a number or message.
On a computer the chat opens in a new tab, on a phone from the same page, so no empty tab stays behind.

### Salary-Calculator (static)

`index.html` and `salary.js`. CTC to in-hand pay every month, and the tax in the new and the old regime side
by side; the one with less tax is marked Better, and a click on either box shows that regime in the rest of the page.
`TAX` holds the rules of tax year 2026-27 (Budget 2026 kept the 2025 slabs: new regime from ₹4 lakh, ₹75,000
standard deduction, no tax up to ₹12 lakh taxable with marginal relief; old regime ₹2.5/3/5 lakh free by age, ₹50,000,
rebate up to ₹5 lakh; 4% cess; surcharge with its relief, capped at 25% in the new regime). Check them after every
Budget. `salary()` splits the CTC: basic is a part of it (50% to start with, since the labour codes of November 2025
count at least half of the pay for PF and gratuity), PF 12% of basic or ₹1,800 a month, gratuity 4.81% of basic, HRA 50%
of basic in the 8 metro cities (Delhi, Mumbai, Kolkata, Chennai, Bengaluru, Hyderabad, Pune, Ahmedabad, from 2026-27)
or 40%, the rest special allowance. The old regime takes HRA exemption, professional tax, 80C (with the employee PF),
80D, 80CCD(1B) and home loan interest. Checked against known answers (new regime ₹16 lakh taxable: ₹1,24,800; old
₹10 lakh: ₹1,17,000; ₹50.1 lakh shows the surcharge relief). Values stay in `localStorage` (key `salary`).

Eight tabs (`?tab=` opens one; the owner asked for all of them, December 2026): `pay` (the above), `hike`, `offers`,
`ctc`, `gratuity`, `exit`, `pf`, `leave`. The pure functions sit above the page code and are exported for Node tests.
- **Salary hike** and **Compare offers** share one view (`hikeView`); each keeps its own numbers (`v.sets`, swapped in
  `showTab`). Only the CTC (split with the first tab's options) or every part of a letter (`hikeSide()`: basic, allowances,
  fixed bonus, performance bonus, company's PF, gratuity, other benefits, every month; your PF = the company's). Shows the
  hike, CTC/fixed/in-hand before and after, and where the raise goes (in hand, tax, PF and gratuity, performance bonus).
  Checked with two real letters: 10.73% (+₹2,749 in hand) and 1.73% (in-hand unchanged, all to PF and gratuity).
- **Read from a picture** (`read.js`, loaded on the first use): Tesseract OCR in the browser, nothing is sent anywhere. Files
  in `lib/` (tesseract.js 7.0.0, core 6.1.2 SIMD and plain LSTM builds, `eng.traineddata.gz` 4.0.0_best_int; about 7 MB;
  Apache-2.0, `LICENSE-tesseract.txt`). Table lines spoil whole-page OCR, so `gridOf()` finds the ruled cells and reads each
  one (numbers with a digit whitelist); without lines it reads the page and places numbers by position. `interpret()` maps
  labels to parts (`PARTS`) and checks the parts against the CTC in the picture. Both test letters read exactly, in 1 to 4 s.
  Phones also get **Take a photo** (an input with `capture="environment"`: the phone's own camera app, so tap to focus,
  lenses and zoom work; the owner asked for this, December 2026). `tiltOf()` straightens a photo up to 6 degrees, and `cut()`
  stretches each cell's light and dark and removes table-line leftovers only when they run nearly the full cell (at 50% it
  erased the stems of B and P). Tested with photo-like copies of both letters (bigger, blurred, shaded, JPEG, up to 4 degrees).
- **CTC for an in-hand** (`ctcFor()`, a binary search over `salary()`), **Gratuity** (`gratuityOf()`: 15/26 × years, a part
  year over 6 months counts; 5 years, or 1 on a fixed-term contract; wages at least half the gross; ₹20 lakh cap; the tax-free
  part on basic only), **Leaving a job** (`settlementOf()`: days' pay, leave encashment, gratuity, bonus, minus notice
  recovery), **PF at retirement** (`pfAt()`: EPS takes 8.33% of basic up to ₹15,000, at most ₹1,250; interest on the monthly
  balance, added yearly; 8.25% for 2025-26; EPS pension 15,000 × service / 70 from 10 years) and **Leave and overtime**
  (`dayPayOf()`: salary ÷ 30, 26, 31 or 28 days; overtime twice the wages). Their money boxes start from the first tab's split.

### Fuel-Cost (static)

`index.html` and `fuel.js`. Saved vehicles (name, type, fuel: petrol, diesel, CNG or electric, mileage, tank) at the top, with the
city's fuel rates, and four tabs (`?tab=` opens one): `trip` (distance, there and back, toll, parking, people sharing), `log`
(fill-ups per vehicle; the real mileage tank to tank, money each month, backup file to move them to another device), `quick`
(rupees to litres and back, range of what is left, how much to fill for a trip) and `compare` (cost a km, month and year of
each fuel, and how long the monthly saving takes to pay back a dearer diesel, CNG or electric model). The owner chose these,
January 2027. Petrol and diesel rates come from OpenFuel (`raw.githubusercontent.com/SHN2004/OpenFuel/main/prices.json`, about
700 districts, taken daily from businesstoday.in; a hobby project that may stop, so the page keeps the last rates, shows their date
and lets the person type their own; cached in `fuel-prices` for 6 hours). The whole list is fetched, so the city is not sent.
CNG and electricity rates are typed by the person. `ALIASES` maps names like Bengaluru to the list's Bangalore. The sums
(`tripOf`, `logOf`, `monthsOf`, `compareOf`, `citiesOf`) are exported for Node tests. Everything else stays in `localStorage`
(key `fuel`).

### Share-Karo (PHP + MySQL for connecting only)

`index.html`, `share.js`, `api.php`. Sends files and text from browser to browser
over a WebRTC data channel; files never reach the server. Idea from LocalSend, own code
(credit in its README). `api.php` uses `../link-shortener/config.php` and makes four
`share_` tables in the same database. Pages ask it for news every 2 to 8 seconds and pause
after 30 idle minutes, because InfinityFree allows about 50,000 hits a day.
Devices with the same public IP see each other; others join by 6-digit code or QR
(`?c=123456`, not `#`: the host's browser check drops a hash). There is no TURN server,
so some networks cannot connect. Files over 200 MB (`BIG`) go to disk while they arrive.
A connection that cannot get through is tried again, up to `TRIES` (3), before "Not sent".
Phones get a Scan button next to the code box: Android Chrome reads the QR itself
(`BarcodeDetector`), other browsers load `jsQR.js` (Apache-2.0, `LICENSE-jsqr.txt`) the first time.
Scan picks the iPhone back camera that switches lens by itself (`Back Triple Camera` or `Back Dual Wide Camera`, as the camera
app does for close and far codes), shows **Camera** to switch between back cameras (the choice is kept, key `scan-camera`) and
1×/2×/4× where the track has `zoom` (Android Chrome). `hunt()` switches by itself until the code is read: after `SETTLE` (2.5 s) it looks
through every back camera once, measures the middle of the picture (`sharpness()`, Laplacian variance, at 1× only), stays on the sharpest
(or the current one if it is within 80%), then steps the zoom; when that camera later drops under half its sharpness it looks again.
Sharpness is only compared between lenses, never against a fixed limit (a small code on a plain wall scores low however sharp). It
never leaves the iPhone Auto camera, and a press of Camera or a zoom button stops it (`manual`). Fake cameras (January 2027): blurred
main lens, sharp close-up lens, joined in 3.9 s; tiny far code, joined at 2× in 9.4 s. Not yet tried on a real Android phone. jsQR reads the middle of the picture at full size every other time, so a
small far code is found (tested with fake cameras, January 2027: the old reader missed a code of 2 pixels a module). The route tooltip shows how many local paths the browser tried; ask for it when a test goes wrong.
Tested on an iPhone hotspot (December 2026): PC to the iPhone itself went local (host to host),
but PC to an Android on the same hotspot went srflx to srflx with "local paths 0 of 0": the
browsers' hidden local names (mDNS) are not found between two hotspot clients (the iPhone, being
the router, answers them). Both phones had joined with their own camera app. Camera permission
may make Chrome show real local addresses; whether using Scan once fixes this is not yet tested.
While files move the screen stays on (Wake Lock, asked again when the page comes back). Phones stop a page in the background, so a locked screen or another app breaks a transfer; each side tells the other (`away`/`back` messages) and a break then says why on both devices (`AWAY_GRACE`). Only an app could keep sending in the background (parking lot item 3). Raise `share.js?v=` when the script changes. Two pages on one PC reach only 1 to 2 MB/s,
even without our code, so measure speed between two real devices.

### Speedometer (static)

`index.html` and `speedo.js`. GPS speedometer for phones: live speed in km/h, mph or knots, top
speed, average while moving, distance, trip time, a speed alert (beep and vibration, a red mark on
the dial) and a full-screen HUD that is mirrored for the windshield. Uses `watchPosition`; the
location never leaves the device, and the trip and settings are kept in `localStorage`. The
phone's own speed value is used when there is one, else the speed comes from the positions of the
last 5 seconds. Held still in the hand, a phone can report up to about 10 km/h from GPS errors (on a table its sensors stop this), so a speed under `GPS.sure` (11 km/h) counts only when the phone shakes with steps (`STEPS`: RMS of the size of `devicemotion` acceleration over 2 s, so turning the phone does not count) or the position moved more than the accuracy (at least `GPS.drift`, 5 m) within those 5 seconds. The owner walks with it too and wants no fake speed (December 2026). iPhones (and recent Chrome) answer `DeviceMotionEvent.requestPermission` first, a moment later; without motion, walking shows after about 4 seconds. The big number and the arc glide on a spring and every digit is a rolling wheel (`SPRING`; the owner chose this from samples, December 2026); after each reading the number goes on along the trend for up to `LOOK` (1 s), so it keeps moving until the next reading (`goalAt()`, `smooth.rate`; sample B2, chosen by the owner, January 2027: on a made-up drive about 3.3 km/h off the real speed instead of 5); the alert and top speed use the real value, and the plain number is in `data-value` on `#speed` and `#hudSpeed` for tests. Headless Edge sometimes marks the page hidden or pauses animation frames, so a check of the wheels can fail there by chance (`Emulation.setFocusEmulationEnabled` helps). The number is sized to the dial (`cqw`) and is smaller from 100 (`.wide`). Each digit wheel is as wide as the widest digit of the phone's own font, measured at load (`--digit`), and `--fit` shrinks the dial number when that font is wider than .6em: a fixed width cut the digits on iPhones (San Francisco is wider; Chrome on iPhone uses the same engine and font). The page has `touch-action:manipulation`, so quick taps on + and − do not zoom on iPhones. Over the dial top (200 km/h) the dial doubles and goes back only under 90% of the smaller top (180), so it does not flip around 200; the arc glides to the new dial. Limits (good or fair accuracy, standing still, lost signal, ignored jumps) are in
`GPS`, units and dials in `UNITS`. Only works on `https`, so real tests happen on the server with
a phone in a moving vehicle; locally, test with a fake `navigator.geolocation` that feeds made-up
readings. Headless Edge can fake the GPS with `Emulation.setGeolocationOverride`, but it stops
sending after 20 to 50 positions (even on an empty page), so keep each run short. `Browser.grantPermissions`
denies every permission it does not list, so list `wakeLockScreen` too. Phones may stop sending
positions while you stand still: with no news for 6 seconds a slow last speed becomes 0, a fast one
shows "–" (signal lost). Distance after a break of over `GPS.gap` (10 s: screen off, tunnel, a phone quiet at a red light) adds the straight line from the last counted point (`brokeAt`), only with a good reading for the first 15 s, a move larger than both accuracies and no GPS jump; the moving time for it is the distance at the speed around it. Leaving breaks out made trips 2 to 34% short (January 2027); a test that feeds 14 made-up drives to `onFix` is in `previews/speedo-distance-test.js` (not in git). It also works without internet: see "Offline page and offline Speedometer".

The 3D ride under the dial is off on every new visit (first visit, a card or link, the back button, a reopened tab or app); only a refresh keeps it as it was (`reloaded`, from the navigation type, and a `pageshow` with `persisted` turns it off; the owner asked for this, December 2026). `ride.js` draws it with `three.js` (three.js r160, MIT, `LICENSE-three.txt`, wrapped as a plain script that sets `window.THREE`); `speedo.js` feeds it the speed with `ride?.feed(speed, walking, motion)`. A walker, bike, auto (auto-rickshaw), car, bus, train and plane, all own designs made in code, never copies of a brand: the bike is a classic roadster, the car a low sports car, the bus a long-distance coach, the train a high-speed train with a long nose. Curved bodies are an extruded side profile cut into small triangles (`refine`) and then bent (`reshape`). `refine` cuts the flat sides on a square grid, so the count grows with the area: cutting every triangle in four again and again once gave the train 1.5 million triangles and 5 frames a second (December 2026). Bent shells are drawn from both sides (`DOUBLE`), so hairline gaps along the seams show paint, not the road. After changing a shape, count its triangles (a few tens of thousands per ride is fine). Walking is found from steps (or, without a motion sensor, a walking pace), a plane from over 250 km/h (it stays a plane until you walk); otherwise it shows the ride the person picked (Bike, Auto, Car, Bus, Train), because GPS cannot tell those apart. A change must hold 2 seconds (5 for a plane), so one missed step or GPS jump does not flip it. A finger drag turns the model, a double tap brings it back. It stops drawing while it is off the screen, under the HUD or switched off (`hold`). For a plane's real speed, the phone's own speed value counts up to `GPS.fastest` (350 m/s); positions alone still stop at `GPS.jump`. Raise `ride.js?v=` when the script changes. Names the owner uses: **code wala aadmi** (the drawn figure, `person()` in `ride.js`: an oval torso that widens into the shoulders, one smooth head with eyes, brows and a smile, smooth short hair (the owner chose style A from samples, December 2026), foot-shaped trainers), **video wala aadmi** (the filmed person below) and **3D gaadiyan** (bike, auto, car, bus, train, plane). The person (standing, walking, jogging) is on film when it loads: `man/<dark|light>/` holds a looping video per move from every 45 degrees (`idle|walk|jog-<angle>.mp4`) and 36 photos per move for turning (`<move>-turn-<000..350>.webp`), rendered in Blender from CC0 MakeHuman and Quaternius assets (`LICENSE-man.txt`; the render scripts are in `previews/real3d/render/`, which is not in git). While a finger turns him the photos show; at rest the view settles on the nearest 45 degrees (`snapping`) and that video plays on from the same moment. Until a video loads, or when one fails (offline: `sw.js` does not keep the videos), the drawn walker shows. Nothing is drawn while the film covers the stage, and the videos pause with the 3D (`hold`). Test it through a server that answers Range requests with `video/mp4`, as Apache does.
