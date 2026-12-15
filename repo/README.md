# SIM Aset BMD — BPPD Kabupaten Sidoarjo

Aplikasi administrasi Barang Milik Daerah (Peralatan dan Mesin) berbasis Laravel 12.
Kode aplikasi ada di `overlay/` (ditimpakan ke kerangka Laravel resmi saat build Docker).
Dokumentasi fitur dan hasil impor data: `overlay/README.md`.

## Jalankan dengan Docker
```bash
cp .env.example .env          # isi APP_KEY dan password database
docker compose up -d --build
```
Buka http://localhost:8080 — login `admin@bppd.local` / `Admin#2026` (segera ganti).
Migrasi dan impor data Excel berjalan otomatis saat container pertama kali start.

## Tanpa Docker
Lihat `overlay/README.md` (composer create-project lalu salin isi `overlay/`).

## Push ke GitHub
```bash
git init && git add . && git commit -m "SIM Aset BMD"
git branch -M main
git remote add origin https://github.com/uites113-cloud/sim-aset-bmd.git
git push -u origin main
```
Setiap push ke `main` membangun image dan mengunggahnya ke `ghcr.io/<akun>/<repo>:latest` (GitHub Actions).
