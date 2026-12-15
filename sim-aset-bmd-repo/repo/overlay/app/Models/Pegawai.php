<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $fillable = ['nama', 'nip', 'golongan', 'pangkat', 'jabatan', 'sub_bidang', 'bidang_id'];

    public function bidang() { return $this->belongsTo(Bidang::class); }
}
