@extends('layouts.app')
@section('title', 'Mutasi Lokasi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Riwayat Mutasi Lokasi Barang</h4>
    @if(auth()->user()->canWrite())<a href="{{ route('mutasi.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Catat Mutasi</a>@endif
</div>
<form class="row g-2 mb-3" method="get"><div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama barang / No. KIB / noreg…"></div><div class="col-auto"><button class="btn btn-sm btn-primary">Cari</button></div></form>
<div class="card"><div class="table-responsive"><table class="table table-hover table-sm mb-0">
    <thead class="table-light"><tr><th>Tanggal</th><th>Barang</th><th>Dari</th><th>Ke</th><th>Pengguna Baru</th><th>Keterangan</th><th>Petugas</th></tr></thead>
    <tbody>
    @forelse($mutasis as $m)
        <tr><td class="text-nowrap">{{ $m->tanggal->format('d/m/Y') }}</td>
            <td><a class="text-decoration-none" href="{{ route('barang.show', $m->barang_id) }}">{{ $m->barang?->nama_barang }}</a><div class="small text-muted">KIB {{ $m->barang?->no_kib }}</div></td>
            <td class="small">{{ $m->ruangAsal?->nama ?? '-' }}</td><td class="small">{{ $m->ruangTujuan?->nama ?? '-' }}</td>
            <td class="small">{{ \Illuminate\Support\Str::limit($m->pengguna_tujuan, 50) }}</td><td class="small">{{ $m->keterangan }}</td><td class="small">{{ $m->user?->name }}</td></tr>
    @empty <tr><td colspan="7" class="text-center text-muted py-4">Belum ada mutasi.</td></tr> @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $mutasis->links() }}</div>
@endsection
