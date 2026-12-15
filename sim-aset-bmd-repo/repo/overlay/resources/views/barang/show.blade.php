@extends('layouts.app')
@section('title', $barang->nama_barang)
@section('content')
@php($w = auth()->user()->canWrite())
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <a href="{{ route('barang.index') }}" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Data Barang</a>
        <h4 class="fw-bold mb-0">{{ $barang->nama_barang }}</h4>
        <span class="kode text-muted">{{ $barang->kode_barang }}</span> · <span class="text-muted small">{{ $barang->kategori }}</span>
    </div>
    <div class="no-print text-nowrap">
        @if($w)
            <a href="{{ route('mutasi.create', ['barang' => $barang->id]) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-left-right"></i> Mutasi</a>
            @if($barang->golongan === '02' && !$barang->kendaraan)<a href="{{ route('kendaraan.create', ['barang' => $barang->id]) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-truck"></i> Data Kendaraan</a>@endif
            <a href="{{ route('barang.edit', $barang) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i> Ubah</a>
        @endif
        @if(auth()->user()->isAdmin())
            <form method="post" action="{{ route('barang.destroy', $barang) }}" class="d-inline" onsubmit="return confirm('Hapus (arsipkan) barang ini?')">@csrf @method('DELETE')
                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8"><div class="card"><div class="card-body">
        <table class="table table-sm table-borderless mb-0">
            @foreach([
                'No. KIB' => $barang->no_kib, 'No. Per Jenis' => $barang->no_perjenis, 'No. Urut SIM BMD' => $barang->no_urut_sim,
                'Noreg Aplikasi' => $barang->noreg_aplikasi, 'Noreg Manual' => $barang->noreg_manual, 'Uraian' => $barang->uraian,
                'Merk / Type' => $barang->merk_type, 'Ukuran / CC' => $barang->ukuran, 'Bahan' => $barang->bahan, 'Warna' => $barang->warna,
                'Serial Number' => $barang->serial_number, 'No. Rangka' => $barang->no_rangka, 'No. Mesin' => $barang->no_mesin,
                'Nopol' => $barang->nopol, 'No. BPKB' => $barang->no_bpkb, 'Tahun Pembelian' => $barang->tahun_pembelian,
                'Asal-Usul' => $barang->asal_usul, 'Periode Pengadaan' => $barang->periode_pengadaan,
                'Harga Perolehan' => 'Rp ' . number_format($barang->harga_perolehan, 0, ',', '.'),
            ] as $k => $v)
                @if($v !== null && $v !== '' && $v !== '-')<tr><th class="text-muted fw-normal" style="width:200px">{{ $k }}</th><td>{{ $v }}</td></tr>@endif
            @endforeach
        </table>
    </div></div></div>

    <div class="col-lg-4">
        <div class="card mb-3"><div class="card-body">
            <h6 class="fw-bold">Lokasi & Kondisi</h6>
            <div class="small text-muted">Ruangan</div><div class="mb-2">{{ $barang->ruang?->label ?? '-' }}</div>
            <div class="small text-muted">Bidang</div><div class="mb-2">{{ $barang->bidang?->nama ?? '-' }}</div>
            <div class="small text-muted">Pengguna / Penanggung Jawab</div><div class="mb-2">{{ $barang->pengguna ?: '-' }}</div>
            <div class="small text-muted">Kondisi</div>
            <span class="badge text-bg-{{ ['B' => 'success', 'RR' => 'warning', 'RB' => 'danger'][$barang->kondisi] ?? 'secondary' }}">{{ $barang->kondisi_label }}</span>
            @if($barang->keterangan)<div class="small text-muted mt-2">{{ $barang->keterangan }}</div>@endif
        </div></div>

        @if($barang->kendaraan)
        <div class="card mb-3"><div class="card-body">
            <h6 class="fw-bold">Kendaraan Dinas @if($w)<a href="{{ route('kendaraan.edit', $barang->kendaraan) }}" class="small fw-normal float-end">ubah</a>@endif</h6>
            <div class="small">Nopol: <b>{{ $barang->kendaraan->nopol_baru ?: $barang->kendaraan->nopol_lama }}</b></div>
            <div class="small">STNK tahunan: {{ $barang->kendaraan->stnk_tahunan?->format('d/m/Y') ?? '-' }}</div>
            <div class="small">STNK 5 tahunan: {{ $barang->kendaraan->stnk_lima_tahunan?->format('d/m/Y') ?? '-' }}</div>
            <div class="small">Pengguna: {{ $barang->kendaraan->nama_pengguna ?? '-' }}</div>
        </div></div>
        @endif
    </div>

    <div class="col-lg-6"><div class="card"><div class="card-body">
        <h6 class="fw-bold">Riwayat Mutasi</h6>
        @forelse($barang->mutasis as $m)
            <div class="small border-bottom py-2"><b>{{ $m->tanggal->format('d/m/Y') }}</b> · {{ $m->ruangAsal?->nama ?? '-' }} → {{ $m->ruangTujuan?->nama ?? '-' }}
                @if($m->keterangan)<div class="text-muted">{{ $m->keterangan }}</div>@endif
                <div class="text-muted">oleh {{ $m->user?->name ?? '-' }}</div></div>
        @empty <p class="text-muted small mb-0">Belum ada mutasi.</p> @endforelse
    </div></div></div>

    <div class="col-lg-6"><div class="card"><div class="card-body">
        <h6 class="fw-bold">Riwayat Cek Fisik</h6>
        @forelse($barang->inventarisasis as $i)
            <div class="small border-bottom py-2"><b>{{ $i->periode }}</b> · {{ config('bmd.status_inventarisasi.' . $i->status, $i->status) }}
                @if($i->kondisi) · kondisi {{ $i->kondisi }}@endif
                @if($i->catatan)<div class="text-muted">{{ $i->catatan }}</div>@endif</div>
        @empty <p class="text-muted small mb-0">Belum pernah dicek.</p> @endforelse
    </div></div></div>
</div>
@endsection
