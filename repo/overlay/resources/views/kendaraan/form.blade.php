@extends('layouts.app')
@section('title', 'Data Kendaraan')
@section('content')
<h4 class="fw-bold mb-1">Data Kendaraan Dinas</h4>
<div class="text-muted mb-3">{{ $barang->nama_barang }} · KIB {{ $barang->no_kib }}</div>
<form method="post" action="{{ $kendaraan->exists ? route('kendaraan.update', $kendaraan) : route('kendaraan.store') }}" class="card card-body" style="max-width:900px">
    @csrf @if($kendaraan->exists) @method('PUT') @else <input type="hidden" name="barang_id" value="{{ $barang->id }}"> @endif
    <div class="row g-3">
        @include('partials.field', ['name' => 'nopol_lama', 'label' => 'Nopol Lama', 'value' => $kendaraan->nopol_lama, 'col' => 4])
        @include('partials.field', ['name' => 'nopol_baru', 'label' => 'Nopol Baru', 'value' => $kendaraan->nopol_baru, 'col' => 4])
        @include('partials.field', ['name' => 'jenis_kendaraan', 'label' => 'Jenis Kendaraan', 'value' => $kendaraan->jenis_kendaraan, 'col' => 4])
        @include('partials.field', ['name' => 'tgl_ganti_nopol', 'label' => 'Tgl Ganti Nopol', 'type' => 'date', 'value' => $kendaraan->tgl_ganti_nopol?->format('Y-m-d'), 'col' => 4])
        @include('partials.field', ['name' => 'stnk_tahunan', 'label' => 'STNK Tahunan', 'type' => 'date', 'value' => $kendaraan->stnk_tahunan?->format('Y-m-d'), 'col' => 4])
        @include('partials.field', ['name' => 'stnk_lima_tahunan', 'label' => 'STNK 5 Tahunan', 'type' => 'date', 'value' => $kendaraan->stnk_lima_tahunan?->format('Y-m-d'), 'col' => 4])
        @include('partials.field', ['name' => 'nama_pengguna', 'label' => 'Nama Pengguna', 'value' => $kendaraan->nama_pengguna, 'col' => 6])
        @include('partials.field', ['name' => 'nip', 'label' => 'NIP', 'value' => $kendaraan->nip, 'col' => 3])
        @include('partials.field', ['name' => 'golongan', 'label' => 'Gol.', 'value' => $kendaraan->golongan, 'col' => 3])
        @include('partials.field', ['name' => 'pangkat', 'label' => 'Pangkat', 'value' => $kendaraan->pangkat, 'col' => 4])
        @include('partials.field', ['name' => 'jabatan', 'label' => 'Jabatan', 'value' => $kendaraan->jabatan, 'col' => 4])
        @include('partials.field', ['name' => 'sub_bidang', 'label' => 'Sub Bidang', 'value' => $kendaraan->sub_bidang, 'col' => 4])
        @include('partials.field', ['name' => 'bidang', 'label' => 'Bidang', 'value' => $kendaraan->bidang, 'col' => 6])
        @include('partials.field', ['name' => 'riwayat_pengguna', 'label' => 'Riwayat Pengguna', 'type' => 'textarea', 'rows' => 3, 'value' => $kendaraan->riwayat_pengguna, 'col' => 12])
    </div>
    <div class="mt-3"><button class="btn btn-primary">Simpan</button> <a href="{{ route('kendaraan.index') }}" class="btn btn-light">Batal</a></div>
</form>
@endsection
