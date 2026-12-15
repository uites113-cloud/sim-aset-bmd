#!/usr/bin/env bash
# Merakit proyek Laravel LENGKAP yang siap di-deploy ke Vercel:
# kerangka Laravel resmi + kode aplikasi (overlay/) + berkas Vercel (vercel/).
# Butuh: PHP 8.2+ dan Composer.   Pakai: bash scripts/build-vercel-project.sh [folder-keluaran]
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="${1:-$ROOT/vercel-project}"

rm -rf "$OUT"
composer create-project laravel/laravel:^12.0 "$OUT" --prefer-dist --no-interaction
cp -R "$ROOT/overlay/." "$OUT/"
cp -R "$ROOT/vercel/." "$OUT/"

echo "Selesai: $OUT"
