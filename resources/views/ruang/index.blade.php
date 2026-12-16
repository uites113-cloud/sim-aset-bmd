@extends('layouts.app')
@section('title', 'Ruangan & KIR')
@section('content')
@php($w = auth()->user()->canWrite())
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Ruangan & Kartu Inventaris Ruangan (KIR)</h4>
    @if($w)<a href="{{ route('ruang.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Ruangan</a>@endif
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover table-sm mb-0">
    <thead class="table-light"><tr><th>Kode</th><th>Nama Ruang</th><th>Bidang</th><th class="text-end">Jml Barang</th><th class="text-end">Nilai (Rp)</th><th></th></tr></thead>
    <tbody>
    @foreach($ruangs as $r)
        <tr>
            <td class="kode">{{ $r->kode }}</td>
            <td><a class="text-decoration-none fw-semibold" href="{{ route('ruang.show', $r) }}">{{ $r->nama }}</a></td>
            <td class="small">{{ $r->bidang?->nama }}</td>
            <td class="text-end">{{ number_format($r->barangs_count, 0, ',', '.') }}</td>
            <td class="text-end">{{ number_format($r->barangs_sum_harga_perolehan ?? 0, 0, ',', '.') }}</td>
            <td class="text-nowrap">
                <a href="{{ route('ruang.show', $r) }}" class="btn btn-sm btn-light" title="Lihat / cetak KIR"><i class="bi bi-printer"></i> KIR</a>
                @if($w)<a href="{{ route('ruang.edit', $r) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>@endif
                @if(auth()->user()->isAdmin() && $r->barangs_count == 0)
                    <form method="post" action="{{ route('ruang.destroy', $r) }}" class="d-inline" onsubmit="return confirm('Hapus ruangan ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table></div></div>
@endsection
