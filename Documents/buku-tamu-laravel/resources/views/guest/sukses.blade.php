@extends('layouts.app')
@section('title', 'Berhasil')
@section('content')
<div class="text-center mt-5">
  <div style="font-size:64px">✅</div>
  <h3>Terima kasih, {{ $visit->nama }}!</h3>
  <p class="text-muted">Kunjungan Anda telah tercatat pukul {{ $visit->jam_masuk->format('H:i') }}.</p>
  <div class="card d-inline-block shadow-sm"><div class="card-body px-5">
    <div class="text-muted">Nomor Antrean</div>
    <div class="display-3 fw-bold">{{ str_pad($visit->nomor_antrean, 3, '0', STR_PAD_LEFT) }}</div>
    <div>Menemui: <strong>{{ $visit->staff->nama }}</strong></div>
  </div></div>
  <p class="mt-4">Silakan menuju <strong>ruang tunggu</strong>. Petugas akan memanggil Anda.</p>
  <a href="{{ route('tamu') }}" class="btn btn-outline-primary">Isi untuk tamu lain</a>
</div>
@endsection
