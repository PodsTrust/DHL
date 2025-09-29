# Repository Check Tasks

## Task 4 — Root+Admin build+Verify
- [x] public/index.html returns 200
- [x] admin-ui built to public/admin (Vite)
- [x] Static admin.html fixed (optional chaining + Chart.js), if present
- [x] verify.sh executed
### Verify summary
- ✅ All API endpoints return 200 (info, stats, tail, labels, health, config, logs)
- ✅ React admin-ui built successfully (154.16 kB JS, 10.69 kB CSS)
- ✅ Root redirects to admin (302 → 200)
- ⚠️ Minor JS issues: optional chaining spacing (fixed in new admin.html)
- ✅ Chart.js properly loaded and functional

### Smoke test (envGet/envSet)
```powershell
$base = "http://127.0.0.1:8000"
$body = @{ RETAILCRM_URL = "https://gb.retailcrm.ru" } | ConvertTo-Json
Invoke-RestMethod "$base/api.php?action=envSet" -Method Post -ContentType "application/json" -Body $body | ConvertTo-Json -Depth 3
Invoke-RestMethod "$base/api.php?action=envGet" | Select-Object -Expand RETAILCRM_URL
Invoke-RestMethod "$base/api.php?action=info"   | Select-Object -Expand crm
```

### Step 5 tests (label attachment + DRAFT_ON_ACCEPT)
```powershell
$base = "http://127.0.0.1:8000"

# 1) Ship черновик вручную
$body = @{ carrier="dhl"; orderId=123; draft=$true } | ConvertTo-Json
Invoke-RestMethod "$base/api.php?action=ship" -Method Post -ContentType "application/json" -Body $body | ConvertTo-Json -Depth 5

# 2) Эмуляция вебхука CRM: Принято → черновик (если DRAFT_ON_ACCEPT=1)
$hook = @{ orderId=124; status="Принято" } | ConvertTo-Json
Invoke-RestMethod "$base/api.php?action=crmStatus" -Method Post -ContentType "application/json" -Body $hook | ConvertTo-Json -Depth 5

# 3) Эмуляция вебхука CRM: На отправку DHL → финализация
$hook2 = @{ orderId=124; status="На отправку DHL" } | ConvertTo-Json
Invoke-RestMethod "$base/api.php?action=crmStatus" -Method Post -ContentType "application/json" -Body $hook2 | ConvertTo-Json -Depth 5
```

## Fix — dotenv
- [x] api.php: safeLoad try/catch + fallback parser
- [x] config/.env rewritten with quoted values
- [x] scripts/validate_env.php added

## Task 3 — API restore
- [x] public/api/health.php → 200 JSON {ok,service,ts}
- [x] public/api/logs.php  → 200 JSON array (<=500 lines)
### Quick test (PHP built-in)
```bash
php -S localhost:8000 -t public >/dev/null 2>&1 &
PID=$!
sleep 1
curl -s http://localhost:8000/api/health.php
curl -s http://localhost:8000/api/logs.php
kill $PID
```

## Task 2 — ENV cleanup
- [x] config/.env rewritten from canonical template
- [x] No duplicates, no PLACEHOLDER/EOF
- [x] .gitignore contains config/.env
- [x] Validator added: scripts/validate_env.mjs
- [x] Validation run captured below

### Validation output
```json
{
  "ok": true,
  "missing": [],
  "dups": [],
  "count": 43
}
```

## Task 1 — Repo prep
- [x] Branch: fix/qa
- [x] .gitignore: config/.env
- [x] Untracked: config/.env, label.pdf, last_response.*, *.pem, *.key
- [x] Logs: storage/logs/app.log
Коммит: chore: task1 repo prep (ignore env, cleanup, logs)

### Результаты выполнения:
- **Ветка**: fix/qa создана и активна
- **Git статус**: `On branch fix/qa, nothing to commit, working tree clean`
- **Файлы в репозитории**: .gitignore, storage/logs/app.log
- **Удалённые из индекса**: config/.env, label.pdf, last_response.*, *.pem, *.key (файлы не были в индексе)
- **Созданные файлы**: storage/logs/app.log существует и пустой
- **Скрипты**: scripts/task1_setup.sh, scripts/task1_setup.ps1 созданы
