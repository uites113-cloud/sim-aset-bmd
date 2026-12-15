@extends('layouts.app')
@section('title', 'Laporan Rekap')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <h4 class="fw-bold mb-0">Laporan Rekapitulasi Aset</h4>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i> Cetak</button>
</div>
<ul class="nav nav-pills mb-3 no-print">
    @foreach($modes as $k => $n)<li class="nav-item"><a class="nav-link {{ $by === $k ? 'active' : '' }}" href="{{ route('laporan.index', ['by' => $k]) }}">Per {{ $n }}</a></li>@endforeach
</ul>
<div class="card"><div class="card-body">
    <div class="text-center mb-3"><h5 class="fw-bold mb-0">REKAPITULASI PERALATAN DAN MESIN MENURUT {{ strtoupper($judul) }}</h5><div>{{ config('bmd.instansi') }}</div><small class="text-muted">Per {{ now()->translatedFormat('d F Y') }}</small></div>
    <table class="table table-bordered table-sm">
        <thead class="table-light"><tr><th>{{ $judul }}</th><th class="text-end">Jumlah</th><th class="text-end">Baik (B)</th><th class="text-end">Rusak Ringan (RR)</th><th class="text-end">Rusak Berat (RB)</th><th class="text-end">Nilai Perolehan (Rp)</th></tr></thead>
        <tbody>
        @foreach($rows as $r)
            <tr><td>{{ $r->label }}</td><td class="text-end">{{ number_format($r->jumlah, 0, ',', '.') }}</td><td class="text-end">{{ number_format($r->baik, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($r->rr, 0, ',', '.') }}</td><td class="text-end">{{ number_format($r->rb, 0, ',', '.') }}</td><td class="text-end">{{ number_format($r->nilai, 0, ',', '.') }}</td></tr>
        @endforeach
        </tbody>
        <tfoot class="fw-bold table-light"><tr><td>TOTAL</td><td class="text-end">{{ number_format($rows->sum('jumlah'), 0, ',', '.') }}</td><td class="text-end">{{ number_format($rows->sum('baik'), 0, ',', '.') }}</td>
            <td class="text-end">{{ number_format($rows->sum('rr'), 0, ',', '.') }}</td><td class="text-end">{{ number_format($rows->sum('rb'), 0, ',', '.') }}</td><td class="text-end">{{ number_format($rows->sum('nilai'), 0, ',', '.') }}</td></tr></tfoot>
    </table>
</div></div>
@endsection
