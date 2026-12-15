<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    private const MODES = [
        'kategori' => ['Kategori Barang', 'substr(barangs.kode_barang, 7, 2)'],
        'bidang'   => ['Bidang', "coalesce(bidangs.nama, 'Tanpa Bidang')"],
        'ruang'    => ['Ruangan', "coalesce(ruangs.kode || ' - ' || ruangs.nama, 'Tanpa Ruangan')"],
        'tahun'    => ['Tahun Perolehan', "coalesce(barangs.tahun_pembelian, '-')"],
        'kondisi'  => ['Kondisi', 'barangs.kondisi'],
    ];

    public function index(Request $r)
    {
        $by = (string) $r->query('by', 'kategori');
        if (!array_key_exists($by, self::MODES)) {
            $by = 'kategori';
        }
        [$judul, $expr] = self::MODES[$by];

        // Penggabungan string: MySQL memakai CONCAT, SQLite memakai ||
        if ($by === 'ruang' && \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'mysql') {
            $expr = "coalesce(concat(ruangs.kode, ' - ', ruangs.nama), 'Tanpa Ruangan')";
        }

        $rows = Barang::query()
            ->leftJoin('bidangs', 'bidangs.id', '=', 'barangs.bidang_id')
            ->leftJoin('ruangs', 'ruangs.id', '=', 'barangs.ruang_id')
            ->selectRaw("$expr as grup, count(*) as jumlah, sum(barangs.harga_perolehan) as nilai,
                sum(case when barangs.kondisi = 'B' then 1 else 0 end) as baik,
                sum(case when barangs.kondisi = 'RR' then 1 else 0 end) as rr,
                sum(case when barangs.kondisi = 'RB' then 1 else 0 end) as rb")
            ->groupByRaw($expr)->orderByRaw($by === 'tahun' ? $expr . ' desc' : 'jumlah desc')->get();

        if ($by === 'kategori') {
            $rows->each(fn ($x) => $x->label = $x->grup . ' - ' . config('bmd.kategori.' . $x->grup, 'Lainnya'));
        } elseif ($by === 'kondisi') {
            $rows->each(fn ($x) => $x->label = config('bmd.kondisi.' . $x->grup, $x->grup));
        } else {
            $rows->each(fn ($x) => $x->label = $x->grup);
        }

        return view('laporan.index', compact('rows', 'by', 'judul') + ['modes' => array_map(fn ($m) => $m[0], self::MODES)]);
    }
}
