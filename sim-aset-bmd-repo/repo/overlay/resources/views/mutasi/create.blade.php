@extends('layouts.app')
@section('title', 'Catat Mutasi')
@section('content')
<h4 class="fw-bold mb-3">Catat Mutasi Lokasi</h4>

@if(!$barang)
    <form method="get" class="card card-body mb-3" style="max-width:760px">
        <label class="form-label fw-semibold">Cari barang yang dipindahkan</label>
        <div class="input-group"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama barang, No. KIB, noreg, serial…" autofocus><button class="btn btn-primary">Cari</button></div>
    </form>
    @if(request('q'))
    <div class="card" style="max-width:760px"><div class="list-group list-group-flush">
        @forelse($hasil as $b)
            <a href="{{ route('mutasi.create', ['barang' => $b->id]) }}" class="list-group-item list-group-item-action">
                <b>{{ $b->nama_barang }}</b> <span class="text-muted small">KIB {{ $b->no_kib }} · {{ $b->merk_type ? \Illuminate\Support\Str::limit($b->merk_type, 40) : '' }}</span>
                <div class="small text-muted">{{ $b->ruang?->nama ?? 'Tanpa ruang' }}</div></a>
        @empty <div class="list-group-item text-muted">Tidak ditemukan.</div> @endforelse
    </div></div>
    @endif
@else
    <div class="card card-body mb-3" style="max-width:760px">
        <div class="fw-bold">{{ $barang->nama_barang }}</div>
        <div class="small text-muted">KIB {{ $barang->no_kib }} · {{ $barang->kode_barang }}</div>
        <div class="small mt-1">Lokasi saat ini: <b>{{ $barang->ruang?->label ?? '-' }}</b> · Pengguna: {{ $barang->pengguna ?: '-' }}</div>
    </div>
    <form method="post" action="{{ route('mutasi.store') }}" class="card card-body" style="max-width:760px">
        @csrf <input type="hidden" name="barang_id" value="{{ $barang->id }}">
        <div class="row g-3">
            @include('partials.field', ['name' => 'tanggal', 'label' => 'Tanggal Mutasi *', 'type' => 'date', 'value' => now()->format('Y-m-d'), 'col' => 4])
            @include('partials.field', ['name' => 'ruang_tujuan_id', 'label' => 'Ruangan Tujuan *', 'type' => 'select', 'options' => $ruangs, 'value' => null, 'col' => 8])
            @include('partials.field', ['name' => 'pengguna_tujuan', 'label' => 'Pengguna / Penanggung Jawab Baru', 'value' => $barang->pengguna, 'col' => 12])
            @include('partials.field', ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea', 'value' => null, 'col' => 12])
        </div>
        <div class="mt-3"><button class="btn btn-primary">Simpan Mutasi</button> <a href="{{ route('barang.show', $barang) }}" class="btn btn-light">Batal</a></div>
    </form>
@endif
@endsection
