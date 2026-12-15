<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Inventarisasi;
use App\Models\Kendaraan;
use App\Models\Mutasi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $kondisi = Barang::select('kondisi', DB::raw('count(*) as n'))->groupBy('kondisi')->pluck('n', 'kondisi');

        $perBidang = Barang::leftJoin('bidangs', 'bidangs.id', '=', 'barangs.bidang_id')
            ->selectRaw("coalesce(bidangs.nama, 'Tanpa Bidang') as nama, count(*) as n, sum(barangs.harga_perolehan) as nilai")
            ->groupByRaw("coalesce(bidangs.nama, 'Tanpa Bidang')")->orderByDesc('n')->get();

        $perKategori = Barang::selectRaw('substr(kode_barang, 7, 2) as gol, count(*) as n, sum(harga_perolehan) as nilai')
            ->groupByRaw('substr(kode_barang, 7, 2)')->orderByDesc('n')->get()
            ->map(fn ($r) => ['nama' => config('bmd.kategori.' . $r->gol, 'Lainnya'), 'n' => $r->n, 'nilai' => $r->nilai]);

        $perTahun = Barang::selectRaw('tahun_pembelian as th, count(*) as n')->whereNotNull('tahun_pembelian')
            ->groupBy('tahun_pembelian')->orderBy('tahun_pembelian')->get();

        $periode = Inventarisasi::max('periode');
        $sudahCek = $periode ? Inventarisasi::where('periode', $periode)->count() : 0;

        return view('dashboard', [
            'total' => Barang::count(),
            'nilai' => Barang::sum('harga_perolehan'),
            'kondisi' => $kondisi,
            'perBidang' => $perBidang,
            'perKategori' => $perKategori,
            'perTahun' => $perTahun,
            'periode' => $periode,
            'sudahCek' => $sudahCek,
            'stnk' => Kendaraan::with('barang')->whereHas('barang')->whereNotNull('stnk_tahunan')
                ->whereDate('stnk_tahunan', '<=', now()->addDays(60))->orderBy('stnk_tahunan')->limit(8)->get(),
            'mutasi' => Mutasi::with(['barang', 'ruangAsal', 'ruangTujuan'])->latest()->limit(6)->get(),
        ]);
    }
}
