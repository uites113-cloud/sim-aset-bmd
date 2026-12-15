<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Bidang;
use App\Models\Ruang;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Mengimpor data sensus BMD dari CSV hasil pembersihan file Excel
 * (database/seeders/data/*.csv). Aman dijalankan ulang: data barang
 * tidak diimpor lagi bila tabel barangs sudah terisi.
 */
class BmdSeeder extends Seeder
{
    private string $dir;

    public function run(): void
    {
        $this->dir = database_path('seeders/data/');

        User::firstOrCreate(['email' => 'admin@bppd.local'], [
            'name' => 'Administrator', 'password' => 'Admin#2026', 'role' => 'admin',
        ]);

        if (Barang::withTrashed()->exists()) {
            $this->command?->warn('Data barang sudah ada, impor dilewati.');
            return;
        }

        DB::transaction(function () {
            $now = now();

            // Bidang
            $names = [];
            foreach (['barang', 'ruang', 'pegawai'] as $f) {
                foreach ($this->csv($f) as $r) {
                    if (!empty($r['bidang'])) $names[$r['bidang']] = true;
                }
            }
            foreach (array_keys($names) as $n) Bidang::firstOrCreate(['nama' => $n]);
            $bidang = Bidang::pluck('id', 'nama')->all();

            // Ruang
            foreach ($this->csv('ruang') as $r) {
                Ruang::firstOrCreate(['kode' => $r['kode_ruang']], [
                    'nama' => $r['nama_ruang'], 'bidang_id' => $bidang[$r['bidang']] ?? null,
                ]);
            }
            $ruang = Ruang::pluck('id', 'kode')->all();

            // Pegawai
            $rows = [];
            foreach ($this->csv('pegawai') as $r) {
                $rows[] = [
                    'nama' => $r['nama'], 'nip' => $r['nip'] ?: null, 'golongan' => $r['golongan'] ?: null,
                    'pangkat' => $r['pangkat'] ?: null, 'jabatan' => $r['jabatan'] ?: null,
                    'sub_bidang' => $r['sub_bidang'] ?: null, 'bidang_id' => $bidang[$r['bidang']] ?? null,
                    'created_at' => $now, 'updated_at' => $now,
                ];
            }
            foreach (array_chunk($rows, 200) as $c) DB::table('pegawais')->insert($c);

            // Barang
            $rows = [];
            foreach ($this->csv('barang') as $r) {
                $rows[] = [
                    'no_kib' => $r['no_kib'] ?: null, 'no_perjenis' => $r['no_perjenis'] ?: null,
                    'no_urut_sim' => $r['no_urut_sim'] ?: null, 'kode_barang' => $r['kode_barang'],
                    'nama_barang' => $r['nama_barang'], 'noreg_aplikasi' => $r['noreg_aplikasi'] ?: null,
                    'uraian' => $r['uraian'] ?: null, 'noreg_manual' => $r['noreg_manual'] ?: null,
                    'merk_type' => $r['merk_type'] ?: null, 'ukuran' => $r['ukuran'] ?: null,
                    'bahan' => $r['bahan'] ?: null, 'tahun_pembelian' => $r['tahun_pembelian'] ?: null,
                    'serial_number' => $r['serial_number'] ?: null, 'no_rangka' => $r['no_rangka'] ?: null,
                    'no_mesin' => $r['no_mesin'] ?: null, 'nopol' => $r['nopol'] ?: null,
                    'no_bpkb' => $r['no_bpkb'] ?: null, 'warna' => $r['warna'] ?: null,
                    'asal_usul' => $r['asal_usul'] ?: null, 'harga_perolehan' => (int) $r['harga_perolehan'],
                    'ruang_id' => $ruang[$r['kode_ruang']] ?? null, 'bidang_id' => $bidang[$r['bidang']] ?? null,
                    'pengguna' => $r['pengguna'] ?: null, 'kondisi' => $r['kondisi'] ?: 'B',
                    'keterangan' => $r['keterangan'] ?: null, 'periode_pengadaan' => $r['periode_pengadaan'] ?: null,
                    'sumber' => $r['sumber'] ?: null, 'created_at' => $now, 'updated_at' => $now,
                ];
            }
            foreach (array_chunk($rows, 200) as $c) DB::table('barangs')->insert($c);
            $barang = [];
            foreach (DB::table('barangs')->select('id', 'no_kib', 'kode_barang')->get() as $b) {
                $barang[$b->no_kib . '|' . $b->kode_barang] = $b->id;
            }

            // Kendaraan dinas
            $rows = [];
            foreach ($this->csv('kendaraan') as $r) {
                $key = $r['no_kib'] . '|' . $r['kode_barang'];
                if (!isset($barang[$key])) continue;
                $row = ['barang_id' => $barang[$key], 'created_at' => $now, 'updated_at' => $now];
                foreach (['nopol_lama', 'nopol_baru', 'tgl_ganti_nopol', 'stnk_tahunan', 'stnk_lima_tahunan', 'nama_pengguna',
                          'nip', 'golongan', 'pangkat', 'jabatan', 'sub_bidang', 'bidang', 'jenis_kendaraan', 'riwayat_pengguna'] as $k) {
                    $row[$k] = $r[$k] !== '' ? $r[$k] : null;
                }
                $rows[] = $row;
            }
            foreach (array_chunk($rows, 100) as $c) DB::table('kendaraans')->insert($c);

            // Riwayat cek fisik (sensus Agustus 2025)
            $rows = [];
            foreach ($this->csv('inventarisasi') as $r) {
                $key = $r['no_kib'] . '|' . $r['kode_barang'];
                if (!isset($barang[$key])) continue;
                $rows[] = [
                    'barang_id' => $barang[$key], 'periode' => $r['periode'], 'status' => $r['status'],
                    'catatan' => $r['catatan'] ?: null, 'created_at' => $now, 'updated_at' => $now,
                ];
            }
            foreach (array_chunk($rows, 200) as $c) DB::table('inventarisasis')->insert($c);
        });

        $this->command?->info('Impor selesai: ' . Barang::count() . ' barang.');
    }

    /** @return \Generator<array<string,string>> */
    private function csv(string $name): \Generator
    {
        $h = fopen($this->dir . $name . '.csv', 'r');
        $head = fgetcsv($h, 0, ',', '"', '');
        while (($row = fgetcsv($h, 0, ',', '"', '')) !== false) {
            if ($row === [null]) continue;
            yield array_combine($head, array_pad($row, count($head), ''));
        }
        fclose($h);
    }
}
