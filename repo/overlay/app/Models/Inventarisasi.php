<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventarisasi extends Model
{
    protected $guarded = ['id'];

    public function barang() { return $this->belongsTo(Barang::class)->withTrashed(); }
    public function user() { return $this->belongsTo(User::class); }
}
