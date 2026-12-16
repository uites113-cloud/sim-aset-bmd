<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{
    protected $fillable = ['kode', 'nama', 'bidang_id', 'keterangan'];

    public function bidang() { return $this->belongsTo(Bidang::class); }
    public function barangs() { return $this->hasMany(Barang::class); }

    public function getLabelAttribute(): string
    {
        return $this->kode . ' - ' . $this->nama;
    }
}
