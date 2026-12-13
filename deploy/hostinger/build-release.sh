#!/usr/bin/env bash
set -euo pipefail

echo "==> 1. Verifikasi test suite..."
php artisan test

echo "==> 2. Build aset produksi Vite + Tailwind CSS v4..."
npm ci
npm run build

echo "==> 3. Generate sitemap lokal untuk verifikasi..."
php artisan sitemap:generate

echo "==> 4. Menyiapkan paket distribusi di dist/hostinger..."
rm -rf dist/hostinger
mkdir -p dist/hostinger/laravel-app dist/hostinger/public_html

rsync -a --delete \
    --exclude='.git' \
    --exclude='node_modules' \
    --exclude='dist' \
    --exclude='public' \
    --exclude='.env' \
    --exclude='storage/logs/*.log' \
    --exclude='database/database.sqlite' \
    ./ dist/hostinger/laravel-app/

rsync -a --delete public/ dist/hostinger/public_html/
cp deploy/hostinger/public_html_index.php dist/hostinger/public_html/index.php
mkdir -p dist/hostinger/laravel-app/storage/app/public
cp deploy/hostinger/storage_.htaccess dist/hostinger/laravel-app/storage/app/public/.htaccess

echo "==> Selesai! Unggah dist/hostinger/laravel-app dan dist/hostinger/public_html ke /home/uXXXXXXXXX/domains/slira.id/"
