# Verify report
[00:45:22] Start verification at 2025-09-16T00:45:22+03:00
[00:45:23] Node: v24.5.0, npm: 11.5.1
[00:45:23] PHP: PHP 8.4.11 (cli) (built: Jul 29 2025 15:30:21) (NTS)
[00:45:23] HTML validate (public)
html-validate unavailable, skipped
[00:45:28] Static JS scan
JS static checks found issues:
- /Users/nikita/Documents/dhl-retailcrm 3/public/admin.html:75 → Invalid optional chaining spacing "? .", use ?.
- /Users/nikita/Documents/dhl-retailcrm 3/public/admin.html:75 → Invalid optional chaining spacing "? .", use ?.
- /Users/nikita/Documents/dhl-retailcrm 3/public/admin.html:166 → Invalid optional chaining spacing "? .", use ?.
- /Users/nikita/Documents/dhl-retailcrm 3/public/admin.html:263 → Invalid optional chaining spacing "? .", use ?.
- /Users/nikita/Documents/dhl-retailcrm 3/public/admin.html:264 → Invalid optional chaining spacing "? .", use ?.
- /Users/nikita/Documents/dhl-retailcrm 3/public/admin.html:1 → Chart used but Chart.js not imported/loaded
[00:45:32] admin-ui: npm i

up to date, audited 213 packages in 2s

36 packages are looking for funding
  run `npm fund` for details

2 moderate severity vulnerabilities

To address all issues (including breaking changes), run:
  npm audit fix --force

Run `npm audit` for details.
[00:45:34] admin-ui: build

> dhl-retailcrm-admin@0.1.0 build
> vite build

vite v5.4.20 building for production...
transforming...
✓ 31 modules transformed.
rendering chunks...
computing gzip size...
../public/admin/index.html                   0.70 kB │ gzip:  0.35 kB
../public/admin/assets/index-Bmt0A1tK.css   10.69 kB │ gzip:  2.85 kB
../public/admin/assets/index-f34qZnve.js   154.16 kB │ gzip: 49.28 kB
✓ built in 3.44s
[00:45:39] Start PHP server on 127.0.0.1:8000 (docroot: public)
[00:45:40] Probes:
- http://127.0.0.1:8000/ → 302 (expect 200)
- http://127.0.0.1:8000/admin/ → 200 (expect 200)
- http://127.0.0.1:8000/api.php?action=info → 200 (expect 200)
- http://127.0.0.1:8000/api.php?action=stats → 200 (expect 200)
- http://127.0.0.1:8000/api.php?action=tail&file=app → 200 (expect 200)
- http://127.0.0.1:8000/api.php?action=labels → 200 (expect 200)
- http://127.0.0.1:8000/api/health.php → 200 (expect 200)
- http://127.0.0.1:8000/api/config.php → 200 (expect 200)
- http://127.0.0.1:8000/api/logs.php → 200 (expect 200)
- JSON check: /api.php?action=info
[00:45:41] Done.
