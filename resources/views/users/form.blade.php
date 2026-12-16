@extends('layouts.app')
@section('title', $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('content')
<h4 class="fw-bold mb-3">{{ $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna' }}</h4>
<form method="post" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="card card-body" style="max-width:640px">
    @csrf @if($user->exists) @method('PUT') @endif
    <div class="row g-3">
        @include('partials.field', ['name' => 'name', 'label' => 'Nama *', 'value' => $user->name, 'col' => 12])
        @include('partials.field', ['name' => 'email', 'label' => 'Email *', 'type' => 'email', 'value' => $user->email, 'col' => 12])
        @include('partials.field', ['name' => 'role', 'label' => 'Peran *', 'type' => 'select', 'options' => ['admin' => 'Admin', 'operator' => 'Operator', 'viewer' => 'Viewer'], 'value' => $user->role, 'col' => 6])
        @include('partials.field', ['name' => 'password', 'label' => $user->exists ? 'Password baru (kosongkan bila tidak diganti)' : 'Password * (min. 8 karakter)', 'type' => 'password', 'value' => '', 'col' => 6])
    </div>
    <div class="mt-3"><button class="btn btn-primary">Simpan</button> <a href="{{ route('users.index') }}" class="btn btn-light">Batal</a></div>
</form>
@endsection
