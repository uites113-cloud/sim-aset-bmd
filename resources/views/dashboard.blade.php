@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h4 class="fw-bold mb-3">Dashboard Aset</h4>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card"><div class="card-body">
        <div class="text-muted small">Total Barang</div><div class="stat-num">{{ number_format($total, 0, ',', '.') }}</div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body">
        <div class="text-muted small">Nilai Perolehan</div><div class="stat-num fs-4">Rp {{ number_format($nilai, 0, ',', '.') }}</div></div></div></div>
    <div class="col-md-2"><div class="card"><div class="card-body">
        <div class="text-muted small">Baik (B)</div><div class="stat-num text-success">{{ number_format($kondisi['B'] ?? 0, 0, ',', '.') }}</div></div></div></div>
    <div class="col-md-2"><div class="card"><div class="card-body">
        <div class="text-muted small">Rusak Ringan (RR)</div><div class="stat-num text-warning">{{ number_format($kondisi['RR'] ?? 0, 0, ',', '.') }}</div></div></div></div>
    <div class="col-md-2"><div class="card"><div class="card-body">
        <div class="text-muted small">Rusak Berat (RB)</div><div class="stat-num text-danger">{{ number_format($kondisi['RB'] ?? 0, 0, ',', '.') }}</div></div></div></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-4"><div class="card h-100"><div class="card-body">
        <h6 class="fw-bold">Kondisi Barang</h6><canvas id="cKondisi" height="220"></canvas></div></div></div>
    <div class="col-lg-8"><div class="card h-100"><div class="card-body">
        <h6 class="fw-bold">Jumlah Barang per Bidang</h6><canvas id="cBidang" height="110"></canvas></div></div></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7"><div class="card h-100"><div class="card-body">
        <h6 class="fw-bold">Barang per Kategori</h6><canvas id="cKategori" height="140"></canvas></div></div></div>
    <div class="col-lg-5"><div class="card h-100"><div class="card-body">
        <h6 class="fw-bold">Perolehan per Tahun</h6><canvas id="cTahun" height="140"></canvas></div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-4"><div class="card h-100"><div class="card-body">
        <h6 class="fw-bold">Cek Fisik Terakhir</h6>
        @if($periode)
            @php($pct = $total ? round($sudahCek / $total * 100) : 0)
            <div class="small text-muted mb-1">Periode {{ $periode }}: {{ number_format($sudahCek, 0, ',', '.') }} dari {{ number_format($total, 0, ',', '.') }} barang</div>
            <div class="progress mb-2" style="height:14px"><div class="progress-bar" style="width:{{ $pct }}%">{{ $pct }}%</div></div>
            <a href="{{ route('inventarisasi.index', ['periode' => $periode]) }}" class="btn btn-sm btn-outline-primary">Lihat progres per ruang</a>
        @else
            <p class="text-muted small mb-0">Belum ada data cek fisik.</p>
        @endif
    </div></div></div>

    <div class="col-lg-4"><div class="card h-100"><div class="card-body">
        <h6 class="fw-bold">STNK Jatuh Tempo ≤ 60 hari</h6>
        @forelse($stnk as $k)
            <div class="d-flex justify-content-between small border-bottom py-1">
                <span>{{ $k->nopol_baru ?: $k->nopol_lama }} <span class="text-muted">· {{ $k->jenis_kendaraan }}</span></span>
                <span class="{{ $k->stnk_tahunan->isPast() ? 'text-danger fw-bold' : 'text-warning' }}">{{ $k->stnk_tahunan->format('d/m/Y') }}</span>
            </div>
        @empty
            <p class="text-muted small mb-0">Tidak ada STNK yang akan jatuh tempo.</p>
        @endforelse
    </div></div></div>

    <div class="col-lg-4"><div class="card h-100"><div class="card-body">
        <h6 class="fw-bold">Mutasi Terbaru</h6>
        @forelse($mutasi as $m)
            <div class="small border-bottom py-1">
                <a href="{{ route('barang.show', $m->barang_id) }}" class="text-decoration-none">{{ $m->barang?->nama_barang }}</a>
                <div class="text-muted">{{ $m->tanggal->format('d/m/Y') }} · {{ $m->ruangAsal?->nama }} → {{ $m->ruangTujuan?->nama }}</div>
            </div>
        @empty
            <p class="text-muted small mb-0">Belum ada mutasi tercatat.</p>
        @endforelse
    </div></div></div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const kondisi = @json($kondisi);
new Chart(document.getElementById('cKondisi'), { type:'doughnut',
  data:{ labels:['Baik','Rusak Ringan','Rusak Berat'], datasets:[{ data:[kondisi.B||0, kondisi.RR||0, kondisi.RB||0], backgroundColor:['#2e9e6b','#f0ad4e','#d9534f'] }] },
  options:{ plugins:{ legend:{ position:'bottom' } } } });

const bidang = @json($perBidang->map(fn($r) => ['nama'=>$r->nama,'n'=>$r->n]));
new Chart(document.getElementById('cBidang'), { type:'bar',
  data:{ labels:bidang.map(x=>x.nama), datasets:[{ label:'Jumlah barang', data:bidang.map(x=>x.n), backgroundColor:'#27528f' }] },
  options:{ plugins:{ legend:{ display:false } } } });

const kat = @json($perKategori);
new Chart(document.getElementById('cKategori'), { type:'bar',
  data:{ labels:kat.map(x=>x.nama), datasets:[{ label:'Jumlah barang', data:kat.map(x=>x.n), backgroundColor:'#4da3ff' }] },
  options:{ indexAxis:'y', plugins:{ legend:{ display:false } } } });

const th = @json($perTahun);
new Chart(document.getElementById('cTahun'), { type:'line',
  data:{ labels:th.map(x=>x.th), datasets:[{ label:'Barang', data:th.map(x=>x.n), borderColor:'#27528f', tension:.25, fill:false }] },
  options:{ plugins:{ legend:{ display:false } } } });
</script>
@endpush
