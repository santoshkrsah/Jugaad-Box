#!/bin/bash
# Makes the README screenshots of the home page and every tool, in light and dark mode.
# Run from Git Bash on Windows:  bash screenshots/make.sh
# It needs Microsoft Edge, uses sample data only, and writes light.png and dark.png
# into the screenshots/ folder of each repo.
set -euo pipefail
cd "$(dirname "$0")/.."
ROOT=$(pwd -W)
EDGE="/c/Program Files (x86)/Microsoft/Edge/Application/msedge.exe"
TMP_DIR=$(mktemp -d); TMP_WIN=$(cygpath -m "$TMP_DIR")

field() { sed -n "s/.*\"$1\": *\"\([^\"]*\)\".*/\1/p" "$2" | head -1; }
cats() { sed -n 's/.*"category": *\[\(.*\)\].*/\1/p' "$1" | sed 's/", *"/|/g; s/"//g'; }

# The home page is PHP, so its cards are built here from the same tool.json files.
cards() {
  local j d name c n
  for j in */tool.json; do
    d=${j%/*}; name=$(field name "$j"); c=$(cats "$j")
    if grep -q '"soon": *true' "$j"; then
      echo "2$name|<div class=\"item soon\" data-path=\"$d/\" data-cats=\"$c\"><div class=\"card\"><div class=\"icon\"><img src=\"$d/favicon.svg\" width=\"44\" height=\"44\"></div><h2>$name</h2><p>$(field description "$j")</p><span class=\"badge\">Coming soon</span></div></div>"
    else
      # the first four are the same as $first in index.php
      case $d in QR-Code-Generator) n=1;; Direct-Chat) n=2;; Paisa-Calculator) n=3;; Share-Karo) n=4;; *) n=5;; esac
      echo "1$n$name|<div class=\"item\" data-path=\"$d/\" data-cats=\"$c\"><a href=\"$d/\" class=\"card\"><div class=\"icon\"><img src=\"$d/favicon.svg\" width=\"44\" height=\"44\"></div><h2>$name</h2><p>$(field description "$j")</p></a><button type=\"button\" class=\"star\">☆</button></div>"
    fi
  done | sort -f | cut -d'|' -f2-
}

# page FOLDER SOURCE SCRIPT: photographs SOURCE after running SCRIPT in it.
page() {
  local folder=$1 source=$2 mode out
  mkdir -p "$folder/screenshots"
  # The copy is opened from a temporary folder, so theme.js cannot tell the tool: put its name on the Help button.
  local named=''; [ "$folder" = . ] || named='addEventListener("DOMContentLoaded", () => { document.querySelector("#site-footer a").lastChild.data = "How to use " + document.title; });'
  for mode in light dark; do
    out="$folder/screenshots/$mode.png"
    BASE="file:///$ROOT/$folder/" MODE=$mode RUN="$named$3" perl -0pe '
      s|<head>|<head><base href="$ENV{BASE}"><script>localStorage.clear();localStorage.setItem("theme","$ENV{MODE}")</script>|;
      s|</body>|<style>body.has-footer{min-height:0}</style><script>$ENV{RUN}</script></body>|' "$source" > "$TMP_DIR/page.html"
    "$EDGE" --headless --disable-gpu --hide-scrollbars --allow-file-access-from-files --user-data-dir="$TMP_WIN/profile" \
      --virtual-time-budget=5000 --window-size=1280,2600 --screenshot="$TMP_WIN/$mode.png" "file:///$TMP_WIN/page.html" 2>/dev/null
    for _ in $(seq 20); do [ -s "$TMP_DIR/$mode.png" ] && break; sleep 1; done
    sleep 1
    # Cut the empty space below the page.
    powershell.exe -NoProfile -Command "
      Add-Type -AssemblyName System.Drawing
      \$b = [Drawing.Bitmap]::FromFile('$TMP_WIN/$mode.png'); \$y = \$b.Height - 1; \$c = \$b.GetPixel(5, \$y)
      while (\$y -gt 0) { \$same = \$true; for (\$x = 5; \$x -lt \$b.Width; \$x += 3) { if (\$b.GetPixel(\$x, \$y) -ne \$c) { \$same = \$false; break } }; if (-not \$same) { break }; \$y-- }
      \$h = [Math]::Min(\$b.Height, \$y + 20); \$n = \$b.Clone((New-Object Drawing.Rectangle 0, 0, \$b.Width, \$h), \$b.PixelFormat)
      \$n.Save('$ROOT/$out'); \$b.Dispose(); \$n.Dispose(); Write-Output \"$out \$h px\""
    mv "$TMP_DIR/$mode.png" "$TMP_DIR/$mode-used.png"
  done
}

CARDS=$(cards) perl -0pe 's/<\?php foreach.*?endforeach; \?>/$ENV{CARDS}/s; s/<\?php if \(!\$tools\).*?endif; \?>//s; s/<\?(php|=).*?(\?>|\z)//gs' index.php > "$TMP_DIR/home.html"
page . "$TMP_DIR/home.html" ''

# The page behind the login, with made-up links.
perl -0pe 's/<\?php if \(!is_admin\(\)\): \?>.*?<\?php else: \?>//s; s/location\.origin \+ <\?= json_encode\(\$basePath\) \?>/"https:\/\/tools.infy.click"/; s/<\?(php|=).*?(\?>|\z)//gs;
  s|const \$ = id|window.fetch = async () => ({ status:200, ok:true, json:async () => [
    { code:"diwali", url:"https://example.com/offers/diwali-sale-2026?utm_source=whatsapp&utm_campaign=festival", clicks:248, created:"2026-11-02T10:15:00" },
    { code:"menu", url:"https://example.com/restaurant/menu/november/full-menu-with-prices.pdf", clicks:96, created:"2026-10-21T18:40:00" },
    { code:"aB3xK9", url:"https://example.com/blog/how-to-make-the-perfect-cup-of-masala-chai", clicks:1, created:"2026-10-05T09:05:00" }] });\nconst \$ = id|' link-shortener/index.php > "$TMP_DIR/links.html"
page link-shortener "$TMP_DIR/links.html" ''

page QR-Code-Generator QR-Code-Generator/index.html 'const t = document.getElementById("text"); t.value = "https://tools.infy.click"; t.dispatchEvent(new Event("input", { bubbles:true }));'
page Diff-Checker Diff-Checker/index.html 'document.getElementById("example").click();'
page Speed-Check Speed-Check/index.html 'const r = { time:new Date("2026-12-16T18:30:00").getTime(), down:142, up:48.5, ping:14, jitter:3, provider:"Example Fiber" };
  showHistory([r, { ...r, time:r.time - 864e5, down:137, up:46.1, ping:16 }, { ...r, time:r.time - 1728e5, down:92.4, up:38.7, ping:21 }]);
  gauge(r.down, "Download speed", true); verdict(r); for (const id of ["down", "up"]) showSpeed(id, r[id], true);
  nums.ping.set(r.ping, true); nums.jitter.set(r.jitter, true); $("provider").textContent = r.provider; $("network").hidden = false; $("start").textContent = "Test again";'
page Paisa-Calculator Paisa-Calculator/index.html ''
page Salary-Calculator Salary-Calculator/index.html ''
# Made-up vehicles; the rate list is a one-city sample (the real one may arrive and replace its rates).
page Fuel-Cost Fuel-Cost/index.html 'const P = fuelPage; P.loadCities({ last_updated_ist:"2027-01-01T06:00:00+05:30", petrol:[{ city:"Patna", state:"Bihar", price:113.59 }], diesel:[{ city:"Patna", state:"Bihar", price:99.36 }] });
  const pl = document.getElementById("place"); pl.value = "Patna, Bihar"; pl.dispatchEvent(new Event("change"));
  P.v.vehicles[0].name = "Swift"; P.v.vehicles.push({ id:"bk1", name:"Splendor", kind:"bike", fuel:"petrol", eff:60, tank:10 });
  P.v.trip = { km:180, round:true, toll:340, parking:60, people:3 }; P.showVehicles(); P.fillNumbers(); P.showTab("trip");'
page Direct-Chat Direct-Chat/index.html 'number.value = "98765 43210"; text.value = "Hi, is the study table still available? I can pick it up today."; tidy();'
# The QR code must show the real site, not the path of this PC.
page Share-Karo Share-Karo/index.html 'window.URL = class extends URL { constructor(path, base) { super(path, String(base).startsWith("file:") ? "https://tools.infy.click/Share-Karo/" : base); } };
  $("name").value = "Masala Chai"; showCode("482915"); showDevices([{ id:"a", name:"Kadak Jalebi", kind:"Android · Chrome", near:true }, { id:"b", name:"Tez Samosa", kind:"Windows · Edge", near:true }, { id:"c", name:"Desi Lassi", kind:"iPhone · Safari", near:false }]);
  setChosen([new File([new Uint8Array(4200000)], "Goa trip.jpg"), new File([new Uint8Array(1300000)], "Tickets.pdf")]);'
# A sample trip: the GPS readings are made up and fed to the page.
page Speedometer Speedometer/index.html 'GPS.lost = 1e9; let cb; Object.defineProperty(navigator, "geolocation", { value:{ watchPosition(s) { cb = s; return 1; }, clearWatch() {} } }); window.beep = () => {};
  state.trip = { max:23.9, dist:12430, moving:980, time:0 }; state.alertOn = true; showAlert(); $("start").click(); runStart = Date.now() - 1307000;
  for (let t = 0; t < 4; t++) cb({ timestamp:1e12 + t * 1000, coords:{ latitude:28.6 + t * 20 / 111195, longitude:77.2, accuracy:6, speed:20 } }); showTrip();
  state.ride.on = true; showRide(); showSpeed(true); ride?.jump(20, false, true); /* no rolling wheels or ride change half way */'
