<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    protected $fillable = ['nama'];

    public function ruangs() { return $this->hasMany(Ruang::class); }
    public function barangs() { return $this->hasMany(Barang::class); }
}
