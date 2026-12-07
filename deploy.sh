#!/usr/bin/env bash
set -euo pipefail
umask 002

# ========== AUTODETECT ==========
PROJECT_DIR="${PROJECT_DIR:-$(pwd)}"
PHP_BIN="${PHP_BIN:-php}"
COMPOSER_BIN="${COMPOSER_BIN:-composer}"

RUN_SEED="${RUN_SEED:-1}"
SEEDER_CLASS="${SEEDER_CLASS:-}"
RUN_SCOUT_IMPORT="${RUN_SCOUT_IMPORT:-1}"

cd "$PROJECT_DIR"
export COMPOSER_ALLOW_SUPERUSER=1

if [[ ! -f artisan ]]; then
  echo "❌ artisan not found in $PROJECT_DIR"
  exit 1
fi

echo "==> Branch"
BRANCH="${BRANCH:-$(git rev-parse --abbrev-ref HEAD)}"
echo "Branch: $BRANCH"

echo "==> Git pull"
git fetch --all --prune
git pull origin "$BRANCH"

echo "==> Composer"
$COMPOSER_BIN install --no-interaction --prefer-dist --optimize-autoloader --no-dev

echo "==> Migrate"
$PHP_BIN artisan migrate --force

echo "==> Meilisearch init"
$PHP_BIN artisan search:init-products || true

echo "==> Cache rebuild"
$PHP_BIN artisan cache:clear || true
$PHP_BIN artisan config:clear || true
$PHP_BIN artisan route:clear || true
$PHP_BIN artisan view:clear || true

$PHP_BIN artisan config:cache
$PHP_BIN artisan route:cache
$PHP_BIN artisan view:cache
$PHP_BIN artisan event:cache || true

echo "==> Queue restart"
$PHP_BIN artisan queue:restart || true

echo "==> Schedule monitor sync"
$PHP_BIN artisan schedule-monitor:sync || true

if [[ "$RUN_SEED" == "1" ]]; then
  echo "==> Seeding"
  if [[ -n "$SEEDER_CLASS" ]]; then
    $PHP_BIN artisan db:seed --class="$SEEDER_CLASS" --force
  else
    $PHP_BIN artisan db:seed --force
  fi
fi

if [[ "$RUN_SCOUT_IMPORT" == "1" ]]; then
  echo "==> Scout import product variants"
  $PHP_BIN artisan scout:flush "App\Domain\Catalog\Models\Product"
  $PHP_BIN artisan scout:import "App\Domain\Catalog\Models\Product"
fi

echo "==> Fix permissions"
sudo chattr -R -i storage bootstrap/cache || true
sudo chattr -R -a storage bootstrap/cache || true

sudo chown -R deploy:www-data storage bootstrap/cache
sudo find storage bootstrap/cache -type d -exec chmod 2775 {} \;
sudo find storage bootstrap/cache -type f -exec chmod 664 {} \;

sudo chmod 640 storage/oauth-*.key 2>/dev/null || true
sudo chown deploy:www-data storage/oauth-*.key 2>/dev/null || true
