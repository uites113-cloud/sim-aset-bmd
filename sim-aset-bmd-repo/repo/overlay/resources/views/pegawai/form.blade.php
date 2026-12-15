@extends('layouts.app')
@section('title', $pegawai->exists ? 'Ubah Pegawai' : 'Tambah Pegawai')
@section('content')
<h4 class="fw-bold mb-3">{{ $pegawai->exists ? 'Ubah Pegawai' : 'Tambah Pegawai' }}</h4>
<form method="post" action="{{ $pegawai->exists ? route('pegawai.update', $pegawai) : route('pegawai.store') }}" class="card card-body" style="max-width:820px">
    @csrf @if($pegawai->exists) @method('PUT') @endif
    <div class="row g-3">
        @include('partials.field', ['name' => 'nama', 'label' => 'Nama *', 'value' => $pegawai->nama, 'col' => 8])
        @include('partials.field', ['name' => 'nip', 'label' => 'NIP', 'value' => $pegawai->nip, 'col' => 4])
        @include('partials.field', ['name' => 'golongan', 'label' => 'Golongan/Ruang', 'value' => $pegawai->golongan, 'col' => 3])
        @include('partials.field', ['name' => 'pangkat', 'label' => 'Pangkat', 'value' => $pegawai->pangkat, 'col' => 9])
        @include('partials.field', ['name' => 'jabatan', 'label' => 'Jabatan', 'value' => $pegawai->jabatan, 'col' => 12])
        @include('partials.field', ['name' => 'sub_bidang', 'label' => 'Sub Bidang', 'value' => $pegawai->sub_bidang, 'col' => 6])
        @include('partials.field', ['name' => 'bidang_id', 'label' => 'Bidang', 'type' => 'select', 'options' => $bidangs, 'value' => $pegawai->bidang_id, 'col' => 6])
    </div>
    <div class="mt-3"><button class="btn btn-primary">Simpan</button> <a href="{{ route('pegawai.index') }}" class="btn btn-light">Batal</a></div>
</form>
@endsection
