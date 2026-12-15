<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bidangs', function (Blueprint $t) {
            $t->id();
            $t->string('nama')->unique();
            $t->timestamps();
        });

        Schema::create('ruangs', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 20)->unique();
            $t->string('nama');
            $t->foreignId('bidang_id')->nullable()->constrained('bidangs')->nullOnDelete();
            $t->text('keterangan')->nullable();
            $t->timestamps();
        });

        Schema::create('pegawais', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('nip', 30)->nullable()->index();
            $t->string('golongan', 20)->nullable();
            $t->string('pangkat')->nullable();
            $t->string('jabatan')->nullable();
            $t->string('sub_bidang')->nullable();
            $t->foreignId('bidang_id')->nullable()->constrained('bidangs')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('barangs', function (Blueprint $t) {
            $t->id();
            $t->string('no_kib', 30)->nullable()->index();
            $t->string('no_perjenis', 30)->nullable();
            $t->string('no_urut_sim', 30)->nullable();
            $t->string('kode_barang', 40)->index();
            $t->string('nama_barang')->index();
            $t->string('noreg_aplikasi', 30)->nullable()->index();
            $t->text('uraian')->nullable();
            $t->string('noreg_manual', 30)->nullable();
            $t->text('merk_type')->nullable();
            $t->text('ukuran')->nullable();
            $t->string('bahan')->nullable();
            $t->string('tahun_pembelian', 4)->nullable()->index();
            $t->string('serial_number')->nullable();
            $t->string('no_rangka')->nullable();
            $t->string('no_mesin')->nullable();
            $t->string('nopol', 30)->nullable();
            $t->string('no_bpkb')->nullable();
            $t->string('warna')->nullable();
            $t->string('asal_usul', 50)->nullable();
            $t->unsignedBigInteger('harga_perolehan')->default(0);
            $t->foreignId('ruang_id')->nullable()->constrained('ruangs')->nullOnDelete();
            $t->foreignId('bidang_id')->nullable()->constrained('bidangs')->nullOnDelete();
            $t->text('pengguna')->nullable();
            $t->string('kondisi', 2)->default('B')->index(); // B | RR | RB
            $t->text('keterangan')->nullable();
            $t->string('periode_pengadaan', 30)->nullable();
            $t->string('sumber', 30)->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('mutasis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $t->date('tanggal');
            $t->foreignId('ruang_asal_id')->nullable()->constrained('ruangs')->nullOnDelete();
            $t->foreignId('ruang_tujuan_id')->nullable()->constrained('ruangs')->nullOnDelete();
            $t->text('pengguna_asal')->nullable();
            $t->text('pengguna_tujuan')->nullable();
            $t->text('keterangan')->nullable();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('inventarisasis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $t->string('periode', 7)->index(); // YYYY-MM
            $t->string('status', 30);
            $t->string('kondisi', 2)->nullable();
            $t->text('catatan')->nullable();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->unique(['barang_id', 'periode']);
        });

        Schema::create('kendaraans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('barang_id')->unique()->constrained('barangs')->cascadeOnDelete();
            $t->string('nopol_lama', 30)->nullable();
            $t->string('nopol_baru', 30)->nullable();
            $t->date('tgl_ganti_nopol')->nullable();
            $t->date('stnk_tahunan')->nullable()->index();
            $t->date('stnk_lima_tahunan')->nullable();
            $t->string('nama_pengguna')->nullable();
            $t->string('nip', 30)->nullable();
            $t->string('golongan', 20)->nullable();
            $t->string('pangkat')->nullable();
            $t->string('jabatan')->nullable();
            $t->string('sub_bidang')->nullable();
            $t->string('bidang')->nullable();
            $t->string('jenis_kendaraan')->nullable();
            $t->text('riwayat_pengguna')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['kendaraans', 'inventarisasis', 'mutasis', 'barangs', 'pegawais', 'ruangs', 'bidangs'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
    }
};
