# Deploy ke Vercel

Vercel tidak punya PHP bawaan; dipakai runtime komunitas `vercel-php@0.7.4` (PHP 8.3). **Belum diuji di akun Anda.**

## 1. Database eksternal (wajib)
Vercel tidak menyediakan MySQL. Siapkan MySQL terkelola (mis. TiDB Cloud Serverless, Aiven, Railway).
Postgres tidak disarankan karena runtime ini belum tentu memuat `pdo_pgsql`.

## 2. Siapkan branch yang siap Vercel
Repo ini hanya berisi kode aplikasi (`overlay/`), bukan proyek Laravel lengkap. Ada dua cara merakitnya:
- **Otomatis:** push ke `main`; GitHub Actions (`vercel-branch.yml`) merakit dan mengisi branch `vercel-build`.
- **Manual:** `bash scripts/build-vercel-project.sh` (butuh PHP 8.2+ & Composer) → folder `vercel-project/`, lalu push folder itu.

## 3. Impor project di Vercel
Add New → Project → pilih repo → **Production Branch: `vercel-build`**, Framework Preset: **Other**.

## 4. Environment Variables (Project → Settings)
```
APP_KEY=base64:...            # php artisan key:generate --show
APP_URL=https://nama-project.vercel.app
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
DB_HOST=...  DB_PORT=3306  DB_DATABASE=...  DB_USERNAME=...  DB_PASSWORD=...
# bila provider mewajibkan TLS: MYSQL_ATTR_SSL_CA=<path berkas CA>
```
Nilai lain (cookie session, cache array, log ke stderr, penyimpanan di /tmp) sudah diatur di `api/index.php`.

## 5. Migrasi & impor data (dari komputer Anda, sekali saja)
Di proyek Laravel lokal dengan `.env` mengarah ke database eksternal:
```bash
php artisan migrate --force --seed
```
Lalu Deploy. Login awal `admin@bppd.local` / `Admin#2026` (segera ganti).

## Batasan
- Tidak ada penyimpanan file permanen (aplikasi ini memang tidak mengunggah file).
- Cold start beberapa detik; batas eksekusi fungsi 30 dtk (diatur di `vercel.json`).
- Ekspor CSV besar dibatasi memori 1 GB fungsi.
