@extends('layouts.app')
@section('title', 'Kendaraan Dinas')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Kendaraan Dinas</h4>
    <form class="d-flex gap-2" method="get"><input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nopol / pengguna…"><button class="btn btn-sm btn-primary">Cari</button></form>
</div>
<div class="card"><div class="table-responsive"><table class="table table-sm table-hover mb-0">
    <thead class="table-light"><tr><th>Nopol</th><th>Jenis</th><th>Merk / Type</th><th>Pengguna</th><th>Jabatan</th><th>STNK Tahunan</th><th>STNK 5 Tahunan</th><th></th></tr></thead>
    <tbody>
    @foreach($kendaraans as $k)
        @php($due = $k->stnk_tahunan)
        <tr>
            <td class="fw-bold">{{ $k->nopol_baru ?: $k->nopol_lama }}</td><td class="small">{{ $k->jenis_kendaraan }}</td>
            <td class="small"><a href="{{ route('barang.show', $k->barang_id) }}" class="text-decoration-none">{{ \Illuminate\Support\Str::limit($k->barang?->merk_type ?? $k->barang?->nama_barang, 40) }}</a></td>
            <td class="small">{{ $k->nama_pengguna }}</td><td class="small">{{ $k->jabatan }}</td>
            <td class="text-nowrap @if($due && $due->isPast()) text-danger fw-bold @elseif($due && $due->lte(now()->addDays(60))) text-warning fw-bold @endif">{{ $due?->format('d/m/Y') ?? '-' }}</td>
            <td class="text-nowrap">{{ $k->stnk_lima_tahunan?->format('d/m/Y') ?? '-' }}</td>
            <td>@if(auth()->user()->canWrite())<a href="{{ route('kendaraan.edit', $k) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>@endif</td>
        </tr>
    @endforeach
    </tbody>
</table></div></div>
<div class="small text-muted mt-2">Merah = STNK tahunan sudah lewat; kuning = jatuh tempo ≤ 60 hari. Tambahkan kendaraan baru dari halaman detail barang berkategori Alat Angkutan (02).</div>
@endsection
