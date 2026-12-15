@extends('layouts.app')
@section('title', 'Cek Fisik ' . $ruang->nama)
@section('content')
<a href="{{ route('inventarisasi.index', ['periode' => $periode]) }}" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Progres cek fisik</a>
<h4 class="fw-bold mb-0">Cek Fisik: {{ $ruang->label }}</h4>
<div class="text-muted mb-3">Periode {{ $periode }} · {{ $barangs->count() }} barang. Kosongkan status bila belum dicek.</div>

<form method="post" action="{{ route('inventarisasi.simpan') }}">
    @csrf
    <input type="hidden" name="periode" value="{{ $periode }}"><input type="hidden" name="ruang_id" value="{{ $ruang->id }}">
    <div class="card"><div class="table-responsive"><table class="table table-sm align-middle mb-0">
        <thead class="table-light"><tr><th>Barang</th><th style="width:200px">Status</th><th style="width:110px">Kondisi</th><th style="width:260px">Catatan</th></tr></thead>
        <tbody>
        @foreach($barangs as $b)
            @php($inv = $b->inventarisasis->first())
            <tr>
                <td><a class="fw-semibold text-decoration-none" target="_blank" href="{{ route('barang.show', $b) }}">{{ $b->nama_barang }}</a>
                    <div class="small text-muted">KIB {{ $b->no_kib }} · noreg {{ $b->noreg_aplikasi }} · {{ \Illuminate\Support\Str::limit($b->merk_type, 40) }}</div></td>
                <td><select name="rows[{{ $b->id }}][status]" class="form-select form-select-sm">
                    <option value="">— belum dicek —</option>
                    @foreach(config('bmd.status_inventarisasi') as $k => $n)<option value="{{ $k }}" @selected(($inv->status ?? '') === $k)>{{ $n }}</option>@endforeach
                </select></td>
                <td><select name="rows[{{ $b->id }}][kondisi]" class="form-select form-select-sm">
                    @foreach(config('bmd.kondisi') as $k => $n)<option value="{{ $k }}" @selected(($inv->kondisi ?? $b->kondisi) === $k)>{{ $k }}</option>@endforeach
                </select></td>
                <td><input name="rows[{{ $b->id }}][catatan]" value="{{ $inv->catatan ?? '' }}" class="form-control form-control-sm"></td>
            </tr>
        @endforeach
        </tbody>
    </table></div></div>
    <div class="mt-3 d-flex gap-2 align-items-center">
        <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan Hasil Cek</button>
        <button type="button" class="btn btn-outline-success btn-sm" onclick="document.querySelectorAll('select[name$=\'[status]\']').forEach(s=>{ if(!s.value) s.value='ada'; })">Tandai semua yang kosong = Ada</button>
        <small class="text-muted">Kondisi yang diubah akan ikut memperbarui data barang.</small>
    </div>
</form>
@endsection
