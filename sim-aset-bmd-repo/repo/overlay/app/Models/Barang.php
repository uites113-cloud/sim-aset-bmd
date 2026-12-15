<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = ['harga_perolehan' => 'integer'];

    public function ruang() { return $this->belongsTo(Ruang::class); }
    public function bidang() { return $this->belongsTo(Bidang::class); }
    public function mutasis() { return $this->hasMany(Mutasi::class)->latest('tanggal')->latest('id'); }
    public function inventarisasis() { return $this->hasMany(Inventarisasi::class); }
    public function kendaraan() { return $this->hasOne(Kendaraan::class); }

    /** Kode golongan 2 digit dari kode barang, mis. 1.3.2.05.02.01.029 => 05 */
    public function getGolonganAttribute(): string
    {
        return explode('.', $this->kode_barang)[3] ?? '';
    }

    public function getKategoriAttribute(): string
    {
        return config('bmd.kategori.' . $this->golongan, 'Lainnya');
    }

    public function getKondisiLabelAttribute(): string
    {
        return config('bmd.kondisi.' . $this->kondisi, $this->kondisi);
    }

    public function scopeFilter($q, array $f)
    {
        if (!empty($f['q'])) {
            $t = '%' . $f['q'] . '%';
            $q->where(function ($w) use ($t) {
                foreach (['nama_barang', 'merk_type', 'kode_barang', 'no_kib', 'noreg_aplikasi', 'serial_number', 'nopol', 'uraian', 'pengguna'] as $c) {
                    $w->orWhere($c, 'like', $t);
                }
            });
        }
        foreach (['bidang_id', 'ruang_id', 'kondisi', 'tahun_pembelian'] as $c) {
            if (!empty($f[$c])) {
                $q->where($c, $f[$c]);
            }
        }
        if (!empty($f['sumber'])) {
            $q->where('sumber', $f['sumber']);
        }
        if (!empty($f['kategori'])) {
            $q->where('kode_barang', 'like', '1.3.2.' . $f['kategori'] . '.%');
        }
        return $q;
    }
}
