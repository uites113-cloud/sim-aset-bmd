@extends('layouts.app')
@section('title', $barang->exists ? 'Ubah Barang' : 'Tambah Barang')
@section('content')
<h4 class="fw-bold mb-3">{{ $barang->exists ? 'Ubah Barang' : 'Tambah Barang' }}</h4>

@if($errors->any())<div class="alert alert-danger">Terdapat isian yang belum benar, periksa kolom bertanda merah.</div>@endif

<form method="post" action="{{ $barang->exists ? route('barang.update', $barang) : route('barang.store') }}">
    @csrf
    @if($barang->exists) @method('PUT') @endif

    <div class="card mb-3"><div class="card-body"><h6 class="fw-bold mb-3">Identitas Barang</h6><div class="row g-3">
        @include('partials.field', ['name' => 'kode_barang', 'label' => 'Kode Barang *', 'value' => $barang->kode_barang, 'col' => 4, 'hint' => 'Contoh: 1.3.2.10.01.02.001'])
        @include('partials.field', ['name' => 'nama_barang', 'label' => 'Nama Barang / Jenis Barang *', 'value' => $barang->nama_barang, 'col' => 8])
        @include('partials.field', ['name' => 'no_kib', 'label' => 'No. KIB', 'value' => $barang->no_kib, 'col' => 3])
        @include('partials.field', ['name' => 'no_perjenis', 'label' => 'No. Per Jenis', 'value' => $barang->no_perjenis, 'col' => 3])
        @include('partials.field', ['name' => 'no_urut_sim', 'label' => 'No. Urut SIM BMD', 'value' => $barang->no_urut_sim, 'col' => 3])
        @include('partials.field', ['name' => 'noreg_aplikasi', 'label' => 'Noreg Aplikasi', 'value' => $barang->noreg_aplikasi, 'col' => 3])
        @include('partials.field', ['name' => 'uraian', 'label' => 'Uraian Barang', 'type' => 'textarea', 'value' => $barang->uraian, 'col' => 12])
        @include('partials.field', ['name' => 'merk_type', 'label' => 'Merk / Type', 'value' => $barang->merk_type, 'col' => 6])
        @include('partials.field', ['name' => 'ukuran', 'label' => 'Ukuran / CC', 'value' => $barang->ukuran, 'col' => 3])
        @include('partials.field', ['name' => 'bahan', 'label' => 'Bahan', 'value' => $barang->bahan, 'col' => 3])
        @include('partials.field', ['name' => 'warna', 'label' => 'Warna', 'value' => $barang->warna, 'col' => 3])
        @include('partials.field', ['name' => 'serial_number', 'label' => 'Serial Number', 'value' => $barang->serial_number, 'col' => 3])
        @include('partials.field', ['name' => 'noreg_manual', 'label' => 'Noreg Manual', 'value' => $barang->noreg_manual, 'col' => 3])
    </div></div></div>

    <div class="card mb-3"><div class="card-body"><h6 class="fw-bold mb-3">Perolehan & Kendaraan</h6><div class="row g-3">
        @include('partials.field', ['name' => 'tahun_pembelian', 'label' => 'Tahun Pembelian', 'value' => $barang->tahun_pembelian, 'col' => 3])
        @include('partials.field', ['name' => 'harga_perolehan', 'label' => 'Harga Perolehan (Rp) *', 'type' => 'number', 'value' => $barang->harga_perolehan ?? 0, 'col' => 3])
        @include('partials.field', ['name' => 'asal_usul', 'label' => 'Asal-Usul', 'value' => $barang->asal_usul, 'col' => 3])
        @include('partials.field', ['name' => 'periode_pengadaan', 'label' => 'Periode Pengadaan', 'value' => $barang->periode_pengadaan, 'col' => 3, 'hint' => 'mis. TW 1-2026'])
        @include('partials.field', ['name' => 'nopol', 'label' => 'Nopol', 'value' => $barang->nopol, 'col' => 3])
        @include('partials.field', ['name' => 'no_rangka', 'label' => 'No. Rangka', 'value' => $barang->no_rangka, 'col' => 3])
        @include('partials.field', ['name' => 'no_mesin', 'label' => 'No. Mesin', 'value' => $barang->no_mesin, 'col' => 3])
        @include('partials.field', ['name' => 'no_bpkb', 'label' => 'No. BPKB', 'value' => $barang->no_bpkb, 'col' => 3])
    </div></div></div>

    <div class="card mb-3"><div class="card-body"><h6 class="fw-bold mb-3">Lokasi, Pengguna & Kondisi</h6><div class="row g-3">
        @include('partials.field', ['name' => 'ruang_id', 'label' => 'Ruangan', 'type' => 'select', 'options' => $ruangs, 'value' => $barang->ruang_id, 'col' => 6])
        @include('partials.field', ['name' => 'bidang_id', 'label' => 'Bidang', 'type' => 'select', 'options' => $bidangs, 'value' => $barang->bidang_id, 'col' => 3, 'hint' => 'Kosongkan = ikut bidang ruangan'])
        @include('partials.field', ['name' => 'kondisi', 'label' => 'Kondisi *', 'type' => 'select', 'options' => config('bmd.kondisi'), 'value' => $barang->kondisi, 'col' => 3])
        @include('partials.field', ['name' => 'pengguna', 'label' => 'Pengguna / Penanggung Jawab', 'value' => $barang->pengguna, 'col' => 12])
        @include('partials.field', ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea', 'value' => $barang->keterangan, 'col' => 12])
    </div></div></div>

    <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
    <a href="{{ $barang->exists ? route('barang.show', $barang) : route('barang.index') }}" class="btn btn-light">Batal</a>
</form>
@endsection
