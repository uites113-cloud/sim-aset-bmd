<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Inventarisasi;
use App\Models\Ruang;
use Illuminate\Http\Request;

class InventarisasiController extends Controller
{
    /** Progres cek fisik per ruangan untuk satu periode (YYYY-MM) */
    public function index(Request $r)
    {
        $periode = $r->get('periode') ?: (Inventarisasi::max('periode') ?: now()->format('Y-m'));

        $ruangs = Ruang::withCount([
            'barangs',
            'barangs as dicek_count' => fn ($q) => $q->whereHas('inventarisasis', fn ($w) => $w->where('periode', $periode)),
        ])->orderBy('kode')->get()->filter(fn ($x) => $x->barangs_count > 0);

        $ringkas = Inventarisasi::where('periode', $periode)->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');
        $periodes = Inventarisasi::distinct()->orderByDesc('periode')->pluck('periode');

        return view('inventarisasi.index', compact('periode', 'ruangs', 'ringkas', 'periodes'));
    }

    /** Form cek fisik semua barang dalam satu ruangan */
    public function cek(Request $r)
    {
        $r->validate(['ruang_id' => 'required|exists:ruangs,id', 'periode' => ['required', 'regex:/^\d{4}-\d{2}$/']]);
        $ruang = Ruang::findOrFail($r->ruang_id);
        $periode = $r->periode;

        $barangs = Barang::where('ruang_id', $ruang->id)
            ->with(['inventarisasis' => fn ($q) => $q->where('periode', $periode)])
            ->orderBy('nama_barang')->orderBy('no_kib')->get();

        return view('inventarisasi.cek', compact('ruang', 'periode', 'barangs'));
    }

    public function simpan(Request $r)
    {
        $d = $r->validate([
            'periode' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'ruang_id' => 'required|exists:ruangs,id',
            'rows' => 'required|array',
            'rows.*.status' => 'nullable|in:' . implode(',', array_keys(config('bmd.status_inventarisasi'))),
            'rows.*.kondisi' => 'nullable|in:B,RR,RB',
            'rows.*.catatan' => 'nullable|string|max:1000',
        ]);

        $n = 0;
        foreach ($d['rows'] as $barangId => $row) {
            if (empty($row['status'])) continue;
            Inventarisasi::updateOrCreate(
                ['barang_id' => (int) $barangId, 'periode' => $d['periode']],
                ['status' => $row['status'], 'kondisi' => $row['kondisi'] ?? null, 'catatan' => $row['catatan'] ?? null, 'user_id' => auth()->id()]
            );
            if (!empty($row['kondisi'])) {
                Barang::whereKey($barangId)->where('kondisi', '!=', $row['kondisi'])->update(['kondisi' => $row['kondisi']]);
            }
            $n++;
        }

        return redirect()->route('inventarisasi.index', ['periode' => $d['periode']])->with('ok', "$n barang tercatat pada cek fisik {$d['periode']}.");
    }
}
