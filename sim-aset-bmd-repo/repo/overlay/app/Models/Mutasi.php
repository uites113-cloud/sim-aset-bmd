<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mutasi extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['tanggal' => 'date'];

    public function barang() { return $this->belongsTo(Barang::class)->withTrashed(); }
    public function ruangAsal() { return $this->belongsTo(Ruang::class, 'ruang_asal_id'); }
    public function ruangTujuan() { return $this->belongsTo(Ruang::class, 'ruang_tujuan_id'); }
    public function user() { return $this->belongsTo(User::class); }
}
