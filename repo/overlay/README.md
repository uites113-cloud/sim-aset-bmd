# SIM Aset BMD — BPPD Kabupaten Sidoarjo (Laravel)

Aplikasi administrasi Barang Milik Daerah (Peralatan dan Mesin) berdasarkan data
`__DATA_BASE_BMD_BPPD_2026_Sensus_Gilang.xlsx`. Stack: Laravel 11/12, Blade, Bootstrap 5 (CDN), Chart.js (CDN).
Tidak perlu `npm`/Vite.

## Instalasi (PHP 8.2+, Composer, MySQL/MariaDB disarankan)
```bash
composer create-project laravel/laravel sim-bmd
cd sim-bmd
# 1. salin SELURUH isi folder paket ini ke dalam sim-bmd (timpa file yang sama)
# 2. atur .env: koneksi DB, lalu tambahkan/ubah:
#    APP_NAME="SIM Aset BMD"
#    APP_LOCALE=id
#    APP_TIMEZONE=Asia/Jakarta
php artisan migrate --seed
php artisan serve
```
Login awal: `admin@bppd.local` / `Admin#2026` → **segera ganti** di menu Pengguna Aplikasi.

File yang menimpa bawaan Laravel: `routes/web.php`, `app/Models/User.php`,
`app/Providers/AppServiceProvider.php`, `database/seeders/DatabaseSeeder.php`.

## Fitur
- **Dashboard**: total barang & nilai, kondisi B/RR/RB, grafik per bidang/kategori/tahun, progres cek fisik, STNK jatuh tempo, mutasi terbaru
- **Data Barang**: cari & filter (kategori, bidang, ruang, kondisi, tahun, status reklas), tambah/ubah/arsipkan, detail + riwayat, ekspor CSV (Excel)
- **Ruangan & KIR**: master ruang + Kartu Inventaris Ruangan siap cetak
- **Mutasi Lokasi**: pindah barang antar ruang/pengguna, riwayat otomatis
- **Cek Fisik / Sensus**: per periode & per ruangan, progres %, kondisi ikut diperbarui
- **Kendaraan Dinas**: nopol, pengguna, masa STNK (penanda jatuh tempo)
- **Pegawai**, **Laporan Rekap** (per kategori/bidang/ruang/tahun/kondisi, cetak), **Pengguna** (admin/operator/viewer)

## Hasil impor data Excel
| Data | Jumlah |
|---|---|
| Barang (Peralatan & Mesin) | 2.549 — total Rp26.811.571.452 (sama dengan total di Excel) |
| ...di antaranya "Daftar Reklas karena Terjual 26 Okt 2026" | 259 (diberi label & filter khusus) |
| Ruangan | 45 · Pegawai 204 · Kendaraan dinas 79 · Riwayat cek fisik Agu 2025 578 |

Catatan pembersihan: kondisi dinormalkan ke B/RR/RB (teks asli disimpan di *Keterangan*); kode barang
berspasi diseragamkan menjadi titik; bidang disatukan penamaannya. Beberapa No. KIB di Excel dipakai dua
aset berbeda (mis. 2215/2216), maka kunci pencocokan memakai No. KIB + Kode Barang.
Data mentah hasil bersih ada di `database/seeders/data/*.csv`; seeder hanya mengimpor bila tabel barang masih kosong.
