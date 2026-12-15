<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Ruang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RuangController extends Controller
{
    public function index()
    {
        $ruangs = Ruang::with('bidang')->withCount('barangs')->withSum('barangs', 'harga_perolehan')->orderBy('kode')->get();
        return view('ruang.index', compact('ruangs'));
    }

    public function create()
    {
        return view('ruang.form', ['ruang' => new Ruang(), 'bidangs' => Bidang::orderBy('nama')->pluck('nama', 'id')]);
    }

    public function store(Request $r)
    {
        Ruang::create($this->payload($r));
        return redirect()->route('ruang.index')->with('ok', 'Ruangan ditambahkan.');
    }

    /** Kartu Inventaris Ruangan (KIR) */
    public function show(Ruang $ruang)
    {
        $barangs = $ruang->barangs()->orderBy('kode_barang')->orderBy('no_kib')->get();
        $ruang->load('bidang');
        return view('ruang.kir', compact('ruang', 'barangs'));
    }

    public function edit(Ruang $ruang)
    {
        return view('ruang.form', ['ruang' => $ruang, 'bidangs' => Bidang::orderBy('nama')->pluck('nama', 'id')]);
    }

    public function update(Request $r, Ruang $ruang)
    {
        $ruang->update($this->payload($r, $ruang));
        return redirect()->route('ruang.index')->with('ok', 'Ruangan diperbarui.');
    }

    public function destroy(Ruang $ruang)
    {
        if ($ruang->barangs()->exists()) {
            return back()->with('err', 'Ruangan masih berisi barang, pindahkan barangnya lebih dulu.');
        }
        $ruang->delete();
        return redirect()->route('ruang.index')->with('ok', 'Ruangan dihapus.');
    }

    private function payload(Request $r, ?Ruang $ruang = null): array
    {
        return $r->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('ruangs', 'kode')->ignore($ruang?->id)],
            'nama' => 'required|string|max:255',
            'bidang_id' => 'nullable|exists:bidangs,id',
            'keterangan' => 'nullable|string|max:1000',
        ]);
    }
}
