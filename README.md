# Jugaad Box (home page)

**Live (test site):** <https://tools.infy.click/> · [Help](https://tools.infy.click/help.html)

Home page for tools.infy.click (PHP, InfinityFree). `index.php` shows a card for
every folder that has a `tool.json`.

Each tool lives in its own folder with its own git repo. This repo ignores those
folders.

## Screenshots

The home page on a computer. Each tool's repo has its own screenshots.

**Light mode**

![Jugaad Box in light mode](screenshots/light.png)

**Dark mode**

![Jugaad Box in dark mode](screenshots/dark.png)

## Tools

| Tool | What it does | Live (test site) |
| --- | --- | --- |
| [Diff Checker](https://github.com/santoshkrsah/Diff-Checker) | Find differences in text, images, PDF, Excel and folders | [Open](https://tools.infy.click/Diff-Checker/) |
| [Direct Chat](https://github.com/santoshkrsah/Direct-Chat) | Send a WhatsApp message to any number without saving it | [Open](https://tools.infy.click/Direct-Chat/) |
| [Link Shortener](https://github.com/santoshkrsah/link-shortener) | Turn a long link into a short one and count its clicks | [Open](https://tools.infy.click/link-shortener/) |
| [Paisa Calculator](https://github.com/santoshkrsah/Paisa-Calculator) | Loan EMI, SIP, lumpsum, FD and RD | [Open](https://tools.infy.click/Paisa-Calculator/) |
| [QR Code Generator](https://github.com/santoshkrsah/QR-Code-Generator) | QR codes for links, Wi-Fi, UPI payments and more | [Open](https://tools.infy.click/QR-Code-Generator/) |
| [Share Karo](https://github.com/santoshkrsah/Share-Karo) | Send files and text from one device to another. Fast, private, no cloud. | [Open](https://tools.infy.click/Share-Karo/) |
| [Speed Check](https://github.com/santoshkrsah/Speed-Check) | Internet download and upload speed | [Open](https://tools.infy.click/Speed-Check/) |
| [Speedometer](https://github.com/santoshkrsah/Speedometer) | Your speed with the phone's GPS, with a speed alert and HUD | [Open](https://tools.infy.click/Speedometer/) |

## Add a new tool

1. Create a folder, for example `my-tool/`, with its own `index.php`.
2. Add `my-tool/tool.json`:

   ```json
   { "name": "My Tool", "description": "What it does.", "icon": "🛠️", "category": ["Text"] }
   ```

   `icon` can be an emoji or an image file in the tool folder, such as
   `favicon.svg`.

   `category` lists the filter buttons the tool appears under (one or more):
   Money, PDF & Files, Photos, Text, Internet or Daily use. A new name adds a new button.

   Add `"soon": true` to show a "Coming soon" card with no link.


3. For the shared dark/light button, load `<script src="../theme.js?v=7"></script>`
   in `<head>` (with the same number as the other pages), define dark colours under
   `:root[data-theme="dark"]`, and put `<span data-theme-slot></span>` where the button
   should appear. Give boxes the class `card` (or `pane`): `theme.js` adds the site's soft
   shadow to them.
4. Add `my-tool/.gitignore` with `config.php` if the tool holds passwords.
5. Run `git init` inside `my-tool/` and push it to a new GitHub repo.
6. Upload the folder to `htdocs/my-tool/`.

7. Add a section for the tool in `help.html`, with the folder name as its `id`.

8. For the link preview in chats, copy the `og:` block below `<title>` from another tool
   page, change the name and description (the ones in `tool.json`), and add `og.png`: the
   tool icon (its `favicon.svg`) as a 256 x 256 PNG, square with straight corners (no see-through corners: WhatsApp paints them white).

9. Add the tool to `screenshots/make.sh`, run `bash screenshots/make.sh`, and show the
   pictures in its README and in the list above.

10. Put the test site address and the Help link at the top of its README (copy the `Live (test site)`
    line from another tool), and fill in the description, website and topics in the About box on GitHub.

The whole site is hidden from search engines (root `.htaccess` and `theme.js`).
Also add `<meta name="robots" content="noindex, nofollow">` to each new page.

Short links live at the root (`/abc123`), so do not name a tool folder the same
as an existing short link.

## Which repo gets a change

| Change in | Repo |
| --- | --- |
| `link-shortener/` | github.com/santoshkrsah/link-shortener |
| `QR-Code-Generator/` | github.com/santoshkrsah/QR-Code-Generator |
| `Diff-Checker/` | github.com/santoshkrsah/Diff-Checker |
| `Speed-Check/` | github.com/santoshkrsah/Speed-Check |
| `Paisa-Calculator/` | github.com/santoshkrsah/Paisa-Calculator |
| `Share-Karo/` | github.com/santoshkrsah/Share-Karo |
| `Speedometer/` | github.com/santoshkrsah/Speedometer |
| `Direct-Chat/` | github.com/santoshkrsah/Direct-Chat |
| Everything else (home page, `theme.js`, root `.htaccess`) | github.com/santoshkrsah/Jugaad-Box |
