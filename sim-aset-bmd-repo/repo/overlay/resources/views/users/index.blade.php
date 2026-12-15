@extends('layouts.app')
@section('title', 'Pengguna Aplikasi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Pengguna Aplikasi</h4>
    <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
</div>
<div class="alert alert-info small">Peran: <b>admin</b> = semua akses termasuk hapus & kelola pengguna · <b>operator</b> = input/ubah data, mutasi, cek fisik · <b>viewer</b> = hanya melihat.</div>
<div class="card"><table class="table table-sm mb-0">
    <thead class="table-light"><tr><th>Nama</th><th>Email</th><th>Peran</th><th></th></tr></thead>
    <tbody>@foreach($users as $u)
        <tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td><span class="badge text-bg-secondary">{{ $u->role }}</span></td>
            <td class="text-end"><a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
            @if($u->id !== auth()->id())<form method="post" action="{{ route('users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>@endif</td></tr>
    @endforeach</tbody>
</table></div>
@endsection
