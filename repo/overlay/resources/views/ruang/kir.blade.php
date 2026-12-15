@extends('layouts.app')
@section('title', 'KIR ' . $ruang->nama)
@section('content')
<div class="no-print mb-3 d-flex justify-content-between">
    <a href="{{ route('ruang.index') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Daftar ruangan</a>
    <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="bi bi-printer"></i> Cetak KIR</button>
</div>
<div class="card"><div class="card-body">
    <div class="text-center mb-3">
        <h5 class="fw-bold mb-0">KARTU INVENTARIS RUANGAN (KIR)</h5>
        <div>{{ config('bmd.instansi') }}</div>
    </div>
    <table class="table table-sm table-borderless w-auto">
        <tr><td>Kode Ruang</td><td>: <b>{{ $ruang->kode }}</b></td></tr>
        <tr><td>Nama Ruang</td><td>: <b>{{ $ruang->nama }}</b></td></tr>
        <tr><td>Bidang</td><td>: {{ $ruang->bidang?->nama ?? '-' }}</td></tr>
    </table>
    <table class="table table-bordered table-sm" style="font-size:.85rem">
        <thead class="table-light"><tr><th>No</th><th>Nama Barang</th><th>Merk / Type</th><th>Kode Barang</th><th>No. KIB</th><th>Noreg</th><th>Tahun</th><th class="text-end">Harga (Rp)</th><th>Kondisi</th><th>Pengguna</th></tr></thead>
        <tbody>
        @forelse($barangs as $i => $b)
            <tr><td>{{ $i + 1 }}</td><td>{{ $b->nama_barang }}</td><td>{{ \Illuminate\Support\Str::limit($b->merk_type, 50) }}</td><td class="kode">{{ $b->kode_barang }}</td>
                <td>{{ $b->no_kib }}</td><td>{{ $b->noreg_aplikasi }}</td><td>{{ $b->tahun_pembelian }}</td><td class="text-end">{{ number_format($b->harga_perolehan, 0, ',', '.') }}</td>
                <td>{{ $b->kondisi }}</td><td>{{ \Illuminate\Support\Str::limit($b->pengguna, 40) }}</td></tr>
        @empty
            <tr><td colspan="10" class="text-center text-muted">Ruangan kosong.</td></tr>
        @endforelse
        </tbody>
        <tfoot><tr class="fw-bold"><td colspan="7" class="text-end">Total</td><td class="text-end">{{ number_format($barangs->sum('harga_perolehan'), 0, ',', '.') }}</td><td colspan="2">{{ $barangs->count() }} barang</td></tr></tfoot>
    </table>
    <div class="row mt-5 text-center"><div class="col-6"></div><div class="col-6">Sidoarjo, {{ now()->translatedFormat('d F Y') }}<br>Pengurus Barang<br><br><br><br>(................................)</div></div>
</div></div>
@endsection
