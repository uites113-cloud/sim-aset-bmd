@extends('layouts.app')
@section('title', 'Cek Fisik / Sensus')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="fw-bold mb-0">Cek Fisik / Sensus Barang</h4>
    <form method="get" class="d-flex gap-2 align-items-center">
        <label class="small text-muted">Periode</label>
        <input type="month" name="periode" value="{{ $periode }}" class="form-control form-control-sm" list="pl">
        <datalist id="pl">@foreach($periodes as $p)<option value="{{ $p }}">@endforeach</datalist>
        <button class="btn btn-sm btn-primary">Tampilkan</button>
    </form>
</div>

<div class="row g-2 mb-3">
    @foreach(config('bmd.status_inventarisasi') as $k => $n)
        <div class="col"><div class="card card-body py-2"><div class="small text-muted">{{ $n }}</div><div class="fs-5 fw-bold">{{ number_format($ringkas[$k] ?? 0, 0, ',', '.') }}</div></div></div>
    @endforeach
</div>

<div class="card"><div class="table-responsive"><table class="table table-sm table-hover mb-0">
    <thead class="table-light"><tr><th>Kode</th><th>Ruangan</th><th class="text-end">Jml Barang</th><th class="text-end">Sudah Dicek</th><th style="width:220px">Progres</th><th></th></tr></thead>
    <tbody>
    @foreach($ruangs as $r)
        @php($pct = $r->barangs_count ? round($r->dicek_count / $r->barangs_count * 100) : 0)
        <tr><td class="kode">{{ $r->kode }}</td><td>{{ $r->nama }}</td><td class="text-end">{{ $r->barangs_count }}</td><td class="text-end">{{ $r->dicek_count }}</td>
            <td><div class="progress" style="height:12px"><div class="progress-bar {{ $pct >= 100 ? 'bg-success' : '' }}" style="width:{{ $pct }}%"></div></div></td>
            <td>@if(auth()->user()->canWrite())<a class="btn btn-sm btn-outline-primary" href="{{ route('inventarisasi.cek', ['ruang_id' => $r->id, 'periode' => $periode]) }}">Cek ruangan</a>@endif</td></tr>
    @endforeach
    </tbody>
</table></div></div>
@endsection
