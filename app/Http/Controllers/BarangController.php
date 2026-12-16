<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Bidang;
use App\Models\Ruang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    private const FILTERS = ['q', 'kategori', 'bidang_id', 'ruang_id', 'kondisi', 'tahun_pembelian', 'sumber'];

    public function index(Request $r)
    {
        $barangs = Barang::with(['ruang', 'bidang'])->filter($r->only(self::FILTERS))
            ->orderBy('kode_barang')->orderBy('no_kib')->paginate(25)->withQueryString();

        return view('barang.index', [
            'barangs' => $barangs,
            'bidangs' => Bidang::orderBy('nama')->pluck('nama', 'id'),
            'ruangs' => Ruang::orderBy('kode')->get()->pluck('label', 'id'),
            'tahuns' => Barang::whereNotNull('tahun_pembelian')->distinct()->orderByDesc('tahun_pembelian')->pluck('tahun_pembelian'),
            'total' => Barang::filter($r->only(self::FILTERS))->sum('harga_perolehan'),
        ]);
    }

    public function create()
    {
        return view('barang.form', $this->formData(new Barang(['kondisi' => 'B', 'asal_usul' => 'Pengadaan', 'tahun_pembelian' => date('Y')])));
    }

    public function store(Request $r)
    {
        $barang = Barang::create($this->payload($r));
        return redirect()->route('barang.show', $barang)->with('ok', 'Barang berhasil ditambahkan.');
    }

    public function show(Barang $barang)
    {
        $barang->load(['ruang', 'bidang', 'mutasis.ruangAsal', 'mutasis.ruangTujuan', 'mutasis.user', 'inventarisasis' => fn ($q) => $q->latest('periode'), 'kendaraan']);
        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        return view('barang.form', $this->formData($barang));
    }

    public function update(Request $r, Barang $barang)
    {
        $barang->update($this->payload($r));
        return redirect()->route('barang.show', $barang)->with('ok', 'Data barang diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete(); // soft delete, data tetap tersimpan
        return redirect()->route('barang.index')->with('ok', 'Barang dihapus (arsip).');
    }

    public function export(Request $r)
    {
        $q = Barang::with(['ruang', 'bidang'])->filter($r->only(self::FILTERS))->orderBy('kode_barang')->orderBy('no_kib');
        $head = ['No. KIB', 'Kode Barang', 'Nama Barang', 'Noreg Aplikasi', 'Uraian', 'Merk/Type', 'Ukuran', 'Bahan', 'Tahun', 'Serial Number',
                 'No. Rangka', 'No. Mesin', 'Nopol', 'No. BPKB', 'Warna', 'Asal Usul', 'Harga Perolehan', 'Kode Ruang', 'Ruang', 'Bidang',
                 'Pengguna', 'Kondisi', 'Keterangan'];

        return response()->streamDownload(function () use ($q, $head) {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($o, $head, ';');
            $q->chunk(500, function ($rows) use ($o) {
                foreach ($rows as $b) {
                    fputcsv($o, [$b->no_kib, $b->kode_barang, $b->nama_barang, $b->noreg_aplikasi, $b->uraian, $b->merk_type, $b->ukuran,
                        $b->bahan, $b->tahun_pembelian, $b->serial_number, $b->no_rangka, $b->no_mesin, $b->nopol, $b->no_bpkb, $b->warna,
                        $b->asal_usul, $b->harga_perolehan, $b->ruang?->kode, $b->ruang?->nama, $b->bidang?->nama, $b->pengguna,
                        $b->kondisi, $b->keterangan], ';');
                }
            });
            fclose($o);
        }, 'data-barang-' . date('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function formData(Barang $barang): array
    {
        return [
            'barang' => $barang,
            'bidangs' => Bidang::orderBy('nama')->pluck('nama', 'id'),
            'ruangs' => Ruang::orderBy('kode')->get()->pluck('label', 'id'),
        ];
    }

    private function payload(Request $r): array
    {
        $d = $r->validate([
            'no_kib' => 'nullable|string|max:30', 'no_perjenis' => 'nullable|string|max:30', 'no_urut_sim' => 'nullable|string|max:30',
            'kode_barang' => ['required', 'regex:/^1\.3\.2\.\d{2}(\.\d{2}){0,2}(\.\d{3})?$/'],
            'nama_barang' => 'required|string|max:255', 'noreg_aplikasi' => 'nullable|string|max:30',
            'uraian' => 'nullable|string|max:2000', 'noreg_manual' => 'nullable|string|max:30',
            'merk_type' => 'nullable|string|max:2000', 'ukuran' => 'nullable|string|max:2000', 'bahan' => 'nullable|string|max:255',
            'tahun_pembelian' => 'nullable|digits:4', 'serial_number' => 'nullable|string|max:255',
            'no_rangka' => 'nullable|string|max:255', 'no_mesin' => 'nullable|string|max:255', 'nopol' => 'nullable|string|max:30',
            'no_bpkb' => 'nullable|string|max:255', 'warna' => 'nullable|string|max:255', 'asal_usul' => 'nullable|string|max:50',
            'harga_perolehan' => 'required|integer|min:0', 'ruang_id' => 'nullable|exists:ruangs,id', 'bidang_id' => 'nullable|exists:bidangs,id',
            'pengguna' => 'nullable|string|max:1000', 'kondisi' => 'required|in:B,RR,RB', 'keterangan' => 'nullable|string|max:2000',
            'periode_pengadaan' => 'nullable|string|max:30',
        ], ['kode_barang.regex' => 'Format kode barang harus seperti 1.3.2.05.02.01.029']);

        // Bidang otomatis mengikuti ruang bila tidak diisi
        if (empty($d['bidang_id']) && !empty($d['ruang_id'])) {
            $d['bidang_id'] = Ruang::find($d['ruang_id'])?->bidang_id;
        }
        return $d;
    }
}
