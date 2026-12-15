# Jugaad Box (home page)

Home page for tools.infy.click (PHP, InfinityFree). `index.php` shows a card for
every folder that has a `tool.json`.

Each tool lives in its own folder with its own git repo. This repo ignores those
folders.

## Add a new tool

1. Create a folder, for example `my-tool/`, with its own `index.php`.
2. Add `my-tool/tool.json`:

   ```json
   { "name": "My Tool", "description": "What it does.", "icon": "🛠️" }
   ```

   `icon` can be an emoji or an image file in the tool folder, such as
   `favicon.svg`.

   Add `"soon": true` to show a "Coming soon" card with no link.


3. For the shared dark/light button, load `<script src="../theme.js"></script>`
   in `<head>`, define dark colours under `:root[data-theme="dark"]`, and put
   `<span data-theme-slot></span>` where the button should appear.
4. Add `my-tool/.gitignore` with `config.php` if the tool holds passwords.
5. Run `git init` inside `my-tool/` and push it to a new GitHub repo.
6. Upload the folder to `htdocs/my-tool/`.

7. Add a section for the tool in `help.html`, with the folder name as its `id`.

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
| Everything else (home page, `theme.js`, root `.htaccess`) | github.com/santoshkrsah/Jugaad-Box |
