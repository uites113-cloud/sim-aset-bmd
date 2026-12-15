@extends('layouts.app')
@section('title', 'Pegawai')
@section('content')
@php($w = auth()->user()->canWrite())
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Data Pegawai / Pengguna Barang</h4>
    @if($w)<a href="{{ route('pegawai.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Pegawai</a>@endif
</div>
<form class="row g-2 mb-3" method="get">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama, NIP, jabatan…"></div>
    <div class="col-md-3"><select name="bidang_id" class="form-select form-select-sm"><option value="">Semua bidang</option>@foreach($bidangs as $id => $n)<option value="{{ $id }}" @selected(request('bidang_id') == $id)>{{ $n }}</option>@endforeach</select></div>
    <div class="col-auto"><button class="btn btn-sm btn-primary">Cari</button></div>
</form>
<div class="card"><div class="table-responsive"><table class="table table-hover table-sm mb-0">
    <thead class="table-light"><tr><th>Nama</th><th>NIP</th><th>Gol.</th><th>Pangkat</th><th>Jabatan</th><th>Bidang</th><th></th></tr></thead>
    <tbody>
    @forelse($pegawais as $p)
        <tr><td class="fw-semibold">{{ $p->nama }}</td><td class="kode">{{ $p->nip }}</td><td>{{ $p->golongan }}</td><td class="small">{{ $p->pangkat }}</td><td class="small">{{ $p->jabatan }}</td><td class="small">{{ $p->bidang?->nama }}</td>
            <td class="text-nowrap">
                @if($w)<a href="{{ route('pegawai.edit', $p) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>@endif
                @if(auth()->user()->isAdmin())<form method="post" action="{{ route('pegawai.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus pegawai ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>@endif
            </td></tr>
    @empty <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data.</td></tr> @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $pegawais->links() }}</div>
@endsection
