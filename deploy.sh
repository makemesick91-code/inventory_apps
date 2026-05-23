#!/bin/bash
# Script deploy otomatis untuk Hostinger
set -e

BASEDIR="$(cd "$(dirname "$0")" && pwd)"

echo "[deploy] Membuat index.php..."
cat > "$BASEDIR/index.php" << 'PHPEOF'
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$app->handleRequest(Request::capture());
PHPEOF
chmod 644 "$BASEDIR/index.php"

echo "[deploy] Cek .env..."
if [ ! -f "$BASEDIR/.env" ]; then
    echo "[deploy] PERINGATAN: .env tidak ditemukan, buat manual dengan kredensial produksi!"
    cat > "$BASEDIR/.env" << 'ENVEOF'
APP_NAME="Inventori Klinik"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://inv.daengtisia.online

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

SESSION_DRIVER=file
SESSION_LIFETIME=120

CACHE_STORE=file
QUEUE_CONNECTION=sync
ENVEOF
    echo "[deploy] File .env dibuat dengan template kosong. ISI dengan kredensial yang benar!"
else
    echo "[deploy] .env sudah ada, tidak ditimpa."
fi

echo "[deploy] Set permissions storage & cache..."
chmod -R 775 "$BASEDIR/storage" 2>/dev/null || true
chmod -R 775 "$BASEDIR/bootstrap/cache" 2>/dev/null || true

echo "[deploy] Clear cache Laravel..."
php "$BASEDIR/artisan" config:clear
php "$BASEDIR/artisan" route:clear
php "$BASEDIR/artisan" view:clear

echo "[deploy] Selesai!"
