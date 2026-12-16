<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'tgl_ganti_nopol' => 'date',
        'stnk_tahunan' => 'date',
        'stnk_lima_tahunan' => 'date',
    ];

    public function barang() { return $this->belongsTo(Barang::class); }
}
