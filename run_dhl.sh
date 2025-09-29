#!/usr/bin/env bash
set -euo pipefail

mkdir -p "$HOME/work"
cd "$HOME/work"
unzip -o "$HOME/Downloads/dhl-retailcrm 4.zip" -d .
[ -d "dhl-retailcrm 4" ] && mv -f "dhl-retailcrm 4" dhl-retailcrm || true
cd dhl-retailcrm

command -v php >/dev/null || brew install php
command -v composer >/dev/null || brew install composer

composer install --no-interaction --prefer-dist

mkdir -p storage/logs
cat > .env <<'EOF'
RETAILCRM_URL=https://gb.retailcrm.ru
RETAILCRM_API_KEY=kzS07Lv2b3ZrQPb39j3sotq8FwyGOCh2
DHL_SITE_ID=apZ3aK3pY7fG3l
DHL_PASSWORD=P$6gC@3hL$8uN@5f
DHL_ACCOUNT=376174699
DHL_ENV=test
LOG_PATH=storage/logs/app.log
EOF

RLOG="run_$(date +%F_%H-%M-%S).log"
php -d display_errors=1 cli_create.php | tee "$RLOG"

tail -n 200 storage/logs/app.log || true
echo "Log file: $RLOG"
