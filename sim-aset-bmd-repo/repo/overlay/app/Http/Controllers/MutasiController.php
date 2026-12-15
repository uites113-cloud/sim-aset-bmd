<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Mutasi;
use App\Models\Ruang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MutasiController extends Controller
{
    public function index(Request $r)
    {
        $mutasis = Mutasi::with(['barang', 'ruangAsal', 'ruangTujuan', 'user'])
            ->when($r->q, fn ($q, $t) => $q->whereHas('barang', fn ($b) => $b->where('nama_barang', 'like', "%$t%")->orWhere('no_kib', 'like', "%$t%")->orWhere('noreg_aplikasi', 'like', "%$t%")))
            ->latest('tanggal')->latest('id')->paginate(25)->withQueryString();
        return view('mutasi.index', compact('mutasis'));
    }

    public function create(Request $r)
    {
        $barang = $r->filled('barang') ? Barang::with('ruang')->find($r->barang) : null;
        $hasil = (!$barang && $r->filled('q')) ? Barang::with('ruang')->filter(['q' => $r->q])->limit(20)->get() : collect();

        return view('mutasi.create', [
            'barang' => $barang,
            'hasil' => $hasil,
            'ruangs' => Ruang::orderBy('kode')->get()->pluck('label', 'id'),
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tanggal' => 'required|date',
            'ruang_tujuan_id' => 'required|exists:ruangs,id',
            'pengguna_tujuan' => 'nullable|string|max:1000',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $barang = DB::transaction(function () use ($d) {
            $b = Barang::findOrFail($d['barang_id']);
            $tujuan = Ruang::findOrFail($d['ruang_tujuan_id']);

            Mutasi::create([
                'barang_id' => $b->id, 'tanggal' => $d['tanggal'],
                'ruang_asal_id' => $b->ruang_id, 'ruang_tujuan_id' => $tujuan->id,
                'pengguna_asal' => $b->pengguna, 'pengguna_tujuan' => $d['pengguna_tujuan'] ?? $b->pengguna,
                'keterangan' => $d['keterangan'] ?? null, 'user_id' => auth()->id(),
            ]);

            $b->update([
                'ruang_id' => $tujuan->id,
                'bidang_id' => $tujuan->bidang_id ?? $b->bidang_id,
                'pengguna' => $d['pengguna_tujuan'] ?? $b->pengguna,
            ]);
            return $b;
        });

        return redirect()->route('barang.show', $barang)->with('ok', 'Mutasi lokasi tercatat.');
    }
}
