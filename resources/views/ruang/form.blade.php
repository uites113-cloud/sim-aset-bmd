@extends('layouts.app')
@section('title', $ruang->exists ? 'Ubah Ruangan' : 'Tambah Ruangan')
@section('content')
<h4 class="fw-bold mb-3">{{ $ruang->exists ? 'Ubah Ruangan' : 'Tambah Ruangan' }}</h4>
<form method="post" action="{{ $ruang->exists ? route('ruang.update', $ruang) : route('ruang.store') }}" class="card card-body" style="max-width:760px">
    @csrf @if($ruang->exists) @method('PUT') @endif
    <div class="row g-3">
        @include('partials.field', ['name' => 'kode', 'label' => 'Kode Ruang *', 'value' => $ruang->kode, 'col' => 4, 'hint' => 'mis. 01.06'])
        @include('partials.field', ['name' => 'nama', 'label' => 'Nama Ruang *', 'value' => $ruang->nama, 'col' => 8])
        @include('partials.field', ['name' => 'bidang_id', 'label' => 'Bidang', 'type' => 'select', 'options' => $bidangs, 'value' => $ruang->bidang_id, 'col' => 12])
        @include('partials.field', ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea', 'value' => $ruang->keterangan, 'col' => 12])
    </div>
    <div class="mt-3"><button class="btn btn-primary">Simpan</button> <a href="{{ route('ruang.index') }}" class="btn btn-light">Batal</a></div>
</form>
@endsection
