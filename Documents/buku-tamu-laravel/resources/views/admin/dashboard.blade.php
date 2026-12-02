@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><div class="text-muted">Tamu Hari Ini</div><div class="display-5">{{ $hariIni }}</div></div></div></div>
  <div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><div class="text-muted">Tamu Bulan Ini</div><div class="display-5">{{ $bulanIni }}</div></div></div></div>
  <div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><div class="text-muted">Masih di Sekolah</div><div class="display-5">{{ $masihDi->count() }}</div></div></div></div>
</div>
<div class="row g-3">
  <div class="col-lg-5"><div class="card shadow-sm"><div class="card-body">
    <h6>Kunjungan per Kategori (bulan ini)</h6><canvas id="chart" height="220"></canvas>
    <hr><h6>Kepuasan Layanan (bulan ini)</h6>
    @foreach(\App\Models\Visit::RATING as $k => $l)<span class="me-3">{{ $l }}: <strong>{{ $puas[$k] ?? 0 }}</strong></span>@endforeach
  </div></div></div>
  <div class="col-lg-7"><div class="card shadow-sm"><div class="card-body">
    <h6>Tamu yang Masih Berada di Sekolah</h6>
    <table class="table table-sm align-middle"><thead><tr><th>#</th><th>Nama</th><th>Dituju</th><th>Masuk</th><th></th></tr></thead><tbody>
    @forelse($masihDi as $v)
      <tr><td>{{ $v->nomor_antrean }}</td><td><a href="{{ route('admin.kunjungan.show', $v) }}">{{ $v->nama }}</a><div class="small text-muted">{{ $v->instansi }}</div></td>
      <td>{{ $v->staff->nama }}</td><td>{{ $v->jam_masuk->format('H:i') }}</td>
      <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.kunjungan.show', $v) }}">Check-out</a></td></tr>
    @empty<tr><td colspan="5" class="text-muted text-center">Tidak ada tamu.</td></tr>@endforelse
    </tbody></table>
  </div></div></div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chart'), {type: 'doughnut',
  data: {labels: @json($labels), datasets: [{data: @json($data)}]}});
</script>
@endpush
