@extends('layouts.app')
@section('title', 'Detail Kunjungan')
@section('content')
<div class="card shadow-sm"><div class="card-body"><div class="row g-4">
  <div class="col-md-4">
    <img src="{{ asset('storage/'.$visit->foto) }}" class="img-fluid rounded mb-3">
    <div class="small text-muted">Tanda tangan</div>
    <img src="{{ asset('storage/'.$visit->tanda_tangan) }}" class="img-fluid border rounded bg-white">
  </div>
  <div class="col-md-8">
    <h4>{{ $visit->nama }} <span class="badge text-bg-secondary">{{ $visit->kategori_label }}</span></h4>
    <table class="table table-sm">
      <tr><th width="160">No. Antrean</th><td>{{ $visit->nomor_antrean }}</td></tr>
      <tr><th>Instansi</th><td>{{ $visit->instansi }}</td></tr>
      <tr><th>No. HP</th><td>{{ $visit->no_hp }}</td></tr>
      <tr><th>Dituju</th><td>{{ $visit->staff->nama }}</td></tr>
      <tr><th>Keperluan</th><td>{{ $visit->keperluan }}</td></tr>
      <tr><th>Masuk</th><td>{{ $visit->jam_masuk->format('d/m/Y H:i') }}</td></tr>
      <tr><th>Keluar</th><td>{{ $visit->jam_keluar?->format('d/m/Y H:i') ?? '-' }} {{ $visit->durasi ? '('.$visit->durasi.')' : '' }}</td></tr>
      <tr><th>Penilaian</th><td>{{ \App\Models\Visit::RATING[$visit->rating] ?? '-' }}</td></tr>
    </table>

    @unless($visit->jam_keluar)
    <form method="post" action="{{ route('admin.kunjungan.checkout', $visit) }}" class="border rounded p-3 mb-3 bg-light">@csrf
      <div class="mb-2 fw-semibold">Check-out — bagaimana layanan kami?</div>
      @foreach(\App\Models\Visit::RATING as $k => $l)
        <input type="radio" class="btn-check" name="rating" id="r{{ $k }}" value="{{ $k }}">
        <label class="btn btn-outline-secondary fs-5 me-1" for="r{{ $k }}">{{ $l }}</label>
      @endforeach
      <div><button class="btn btn-success mt-3">Catat Jam Keluar</button></div>
    </form>
    @endunless

    <a class="btn btn-outline-dark" target="_blank" href="{{ route('admin.kunjungan.badge', $visit) }}">🖨 Cetak Badge</a>
    @if(auth()->user()->role === 'admin')
      <a class="btn btn-outline-primary" href="{{ route('admin.kunjungan.edit', $visit) }}">Edit</a>
      <form method="post" action="{{ route('admin.kunjungan.destroy', $visit) }}" class="d-inline" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')
        <button class="btn btn-outline-danger">Hapus</button></form>
    @endif
    <a class="btn btn-link" href="{{ route('admin.kunjungan.index') }}">← Kembali</a>
  </div>
</div></div></div>
@endsection
