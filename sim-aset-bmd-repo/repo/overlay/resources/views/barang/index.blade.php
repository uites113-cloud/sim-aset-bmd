@extends('layouts.app')
@section('title', 'Data Barang')
@section('content')
@php($w = auth()->user()->canWrite())
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Data Barang <small class="text-muted fs-6">Peralatan dan Mesin</small></h4>
    <div class="no-print">
        <a href="{{ route('barang.export', request()->query()) }}" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-spreadsheet"></i> Ekspor CSV</a>
        @if($w)<a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Barang</a>@endif
    </div>
</div>

<form class="card card-body mb-3 no-print" method="get">
    <div class="row g-2">
        <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama, merk, kode, No. KIB, noreg, serial, nopol…"></div>
        <div class="col-md-2"><select name="kategori" class="form-select form-select-sm"><option value="">Semua kategori</option>
            @foreach(config('bmd.kategori') as $k => $n)<option value="{{ $k }}" @selected(request('kategori') === (string) $k)>{{ $k }} - {{ $n }}</option>@endforeach</select></div>
        <div class="col-md-2"><select name="bidang_id" class="form-select form-select-sm"><option value="">Semua bidang</option>
            @foreach($bidangs as $id => $n)<option value="{{ $id }}" @selected(request('bidang_id') == $id)>{{ $n }}</option>@endforeach</select></div>
        <div class="col-md-2"><select name="ruang_id" class="form-select form-select-sm"><option value="">Semua ruang</option>
            @foreach($ruangs as $id => $n)<option value="{{ $id }}" @selected(request('ruang_id') == $id)>{{ $n }}</option>@endforeach</select></div>
        <div class="col-md-1"><select name="kondisi" class="form-select form-select-sm"><option value="">Kondisi</option>
            @foreach(config('bmd.kondisi') as $k => $n)<option value="{{ $k }}" @selected(request('kondisi') === $k)>{{ $k }}</option>@endforeach</select></div>
        <div class="col-md-1"><select name="tahun_pembelian" class="form-select form-select-sm"><option value="">Tahun</option>
            @foreach($tahuns as $t)<option @selected(request('tahun_pembelian') == $t)>{{ $t }}</option>@endforeach</select></div>
    </div>
    <div class="mt-2"><select name="sumber" class="form-select form-select-sm d-inline-block w-auto me-2"><option value="">Semua status data</option><option value="reklas_terjual" @selected(request('sumber') === 'reklas_terjual')>Daftar reklas karena terjual (26 Okt 2026)</option></select><button class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Terapkan</button>
        <a href="{{ route('barang.index') }}" class="btn btn-sm btn-light">Reset</a>
        <span class="text-muted small ms-3">{{ number_format($barangs->total(), 0, ',', '.') }} barang · nilai Rp {{ number_format($total, 0, ',', '.') }}</span></div>
</form>

<div class="card"><div class="table-responsive">
<table class="table table-hover table-sm mb-0">
    <thead class="table-light"><tr><th>No. KIB</th><th>Kode Barang</th><th>Nama Barang / Merk</th><th>Tahun</th><th class="text-end">Harga</th><th>Ruang</th><th>Bidang</th><th>Kondisi</th><th class="no-print"></th></tr></thead>
    <tbody>
    @forelse($barangs as $b)
        <tr>
            <td>{{ $b->no_kib }}</td>
            <td class="kode">{{ $b->kode_barang }}</td>
            <td><a href="{{ route('barang.show', $b) }}" class="fw-semibold text-decoration-none">{{ $b->nama_barang }}</a>
                <div class="small text-muted">{{ \Illuminate\Support\Str::limit($b->merk_type, 60) }}</div>
                @if($b->sumber === 'reklas_terjual')<span class="badge text-bg-dark">Reklas: terjual</span>@endif</td>
            <td>{{ $b->tahun_pembelian }}</td>
            <td class="text-end">{{ number_format($b->harga_perolehan, 0, ',', '.') }}</td>
            <td class="small">{{ $b->ruang?->nama }}</td>
            <td class="small">{{ $b->bidang?->nama }}</td>
            <td><span class="badge text-bg-{{ ['B' => 'success', 'RR' => 'warning', 'RB' => 'danger'][$b->kondisi] ?? 'secondary' }}">{{ $b->kondisi }}</span></td>
            <td class="text-nowrap no-print">
                <a href="{{ route('barang.show', $b) }}" class="btn btn-sm btn-light" title="Detail"><i class="bi bi-eye"></i></a>
                @if($w)<a href="{{ route('barang.edit', $b) }}" class="btn btn-sm btn-light" title="Ubah"><i class="bi bi-pencil"></i></a>@endif
            </td>
        </tr>
    @empty
        <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada barang yang cocok.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3 no-print">{{ $barangs->links() }}</div>
@endsection
