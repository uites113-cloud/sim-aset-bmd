<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventarisasiController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MutasiController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\RuangController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\Role;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('barang-export', [BarangController::class, 'export'])->name('barang.export');

    // ---- Tulis: admin & operator (didaftarkan SEBELUM rute baca agar /create tidak tertangkap {id}) ----
    Route::middleware(Role::class . ':admin,operator')->group(function () {
        Route::resource('barang', BarangController::class)->only(['create', 'store', 'edit', 'update']);
        Route::resource('ruang', RuangController::class)->only(['create', 'store', 'edit', 'update']);
        Route::resource('pegawai', PegawaiController::class)->only(['create', 'store', 'edit', 'update'])->parameters(['pegawai' => 'pegawai']);
        Route::get('mutasi/create', [MutasiController::class, 'create'])->name('mutasi.create');
        Route::post('mutasi', [MutasiController::class, 'store'])->name('mutasi.store');
        Route::get('inventarisasi/cek', [InventarisasiController::class, 'cek'])->name('inventarisasi.cek');
        Route::post('inventarisasi', [InventarisasiController::class, 'simpan'])->name('inventarisasi.simpan');
        Route::resource('kendaraan', KendaraanController::class)->only(['create', 'store', 'edit', 'update']);
    });

    // ---- Hapus & kelola pengguna: admin ----
    Route::middleware(Role::class . ':admin')->group(function () {
        Route::delete('barang/{barang}', [BarangController::class, 'destroy'])->name('barang.destroy');
        Route::delete('ruang/{ruang}', [RuangController::class, 'destroy'])->name('ruang.destroy');
        Route::delete('pegawai/{pegawai}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');
        Route::resource('users', UserController::class)->except(['show']);
    });

    // ---- Baca: semua peran ----
    Route::resource('barang', BarangController::class)->only(['index', 'show']);
    Route::resource('ruang', RuangController::class)->only(['index', 'show']);
    Route::resource('pegawai', PegawaiController::class)->only(['index'])->parameters(['pegawai' => 'pegawai']);
    Route::get('mutasi', [MutasiController::class, 'index'])->name('mutasi.index');
    Route::get('inventarisasi', [InventarisasiController::class, 'index'])->name('inventarisasi.index');
    Route::get('kendaraan', [KendaraanController::class, 'index'])->name('kendaraan.index');
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
});
