<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index(Request $r)
    {
        $pegawais = Pegawai::with('bidang')
            ->when($r->q, fn ($q, $t) => $q->where(fn ($w) => $w->where('nama', 'like', "%$t%")->orWhere('nip', 'like', "%$t%")->orWhere('jabatan', 'like', "%$t%")))
            ->when($r->bidang_id, fn ($q, $b) => $q->where('bidang_id', $b))
            ->orderBy('nama')->paginate(25)->withQueryString();

        return view('pegawai.index', ['pegawais' => $pegawais, 'bidangs' => Bidang::orderBy('nama')->pluck('nama', 'id')]);
    }

    public function create()
    {
        return view('pegawai.form', ['pegawai' => new Pegawai(), 'bidangs' => Bidang::orderBy('nama')->pluck('nama', 'id')]);
    }

    public function store(Request $r)
    {
        Pegawai::create($this->payload($r));
        return redirect()->route('pegawai.index')->with('ok', 'Pegawai ditambahkan.');
    }

    public function edit(Pegawai $pegawai)
    {
        return view('pegawai.form', ['pegawai' => $pegawai, 'bidangs' => Bidang::orderBy('nama')->pluck('nama', 'id')]);
    }

    public function update(Request $r, Pegawai $pegawai)
    {
        $pegawai->update($this->payload($r));
        return redirect()->route('pegawai.index')->with('ok', 'Data pegawai diperbarui.');
    }

    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('ok', 'Pegawai dihapus.');
    }

    private function payload(Request $r): array
    {
        return $r->validate([
            'nama' => 'required|string|max:255', 'nip' => 'nullable|string|max:30', 'golongan' => 'nullable|string|max:20',
            'pangkat' => 'nullable|string|max:255', 'jabatan' => 'nullable|string|max:255', 'sub_bidang' => 'nullable|string|max:255',
            'bidang_id' => 'nullable|exists:bidangs,id',
        ]);
    }
}
