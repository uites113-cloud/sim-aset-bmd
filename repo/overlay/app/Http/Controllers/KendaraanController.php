<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kendaraan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index(Request $r)
    {
        $kendaraans = Kendaraan::with('barang.ruang')->whereHas('barang')
            ->when($r->q, fn ($q, $t) => $q->where(fn ($w) => $w->where('nopol_baru', 'like', "%$t%")->orWhere('nopol_lama', 'like', "%$t%")->orWhere('nama_pengguna', 'like', "%$t%")))
            ->orderBy('stnk_tahunan')->get();
        return view('kendaraan.index', compact('kendaraans'));
    }

    public function create(Request $r)
    {
        $barang = Barang::findOrFail($r->query('barang'));
        return view('kendaraan.form', ['kendaraan' => new Kendaraan(['barang_id' => $barang->id]), 'barang' => $barang]);
    }

    public function store(Request $r)
    {
        $d = $this->payload($r);
        $d['barang_id'] = $r->validate(['barang_id' => 'required|exists:barangs,id|unique:kendaraans,barang_id'])['barang_id'];
        Kendaraan::create($d);
        return redirect()->route('kendaraan.index')->with('ok', 'Data kendaraan ditambahkan.');
    }

    public function edit(Kendaraan $kendaraan)
    {
        return view('kendaraan.form', ['kendaraan' => $kendaraan, 'barang' => $kendaraan->barang]);
    }

    public function update(Request $r, Kendaraan $kendaraan)
    {
        $kendaraan->update($this->payload($r));
        return redirect()->route('kendaraan.index')->with('ok', 'Data kendaraan diperbarui.');
    }

    private function payload(Request $r): array
    {
        return $r->validate([
            'nopol_lama' => 'nullable|string|max:30', 'nopol_baru' => 'nullable|string|max:30',
            'tgl_ganti_nopol' => 'nullable|date', 'stnk_tahunan' => 'nullable|date', 'stnk_lima_tahunan' => 'nullable|date',
            'nama_pengguna' => 'nullable|string|max:255', 'nip' => 'nullable|string|max:30', 'golongan' => 'nullable|string|max:20',
            'pangkat' => 'nullable|string|max:255', 'jabatan' => 'nullable|string|max:255', 'sub_bidang' => 'nullable|string|max:255',
            'bidang' => 'nullable|string|max:255', 'jenis_kendaraan' => 'nullable|string|max:255', 'riwayat_pengguna' => 'nullable|string|max:3000',
        ]);
    }
}
