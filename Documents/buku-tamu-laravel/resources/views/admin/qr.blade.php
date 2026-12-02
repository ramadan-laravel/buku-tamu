@extends('layouts.app')
@section('title', 'QR Code')
@section('content')
<div class="text-center mt-4">
  <h4>Scan untuk mengisi Buku Tamu</h4>
  <div class="d-inline-block bg-white p-4 rounded shadow-sm my-3">{!! $svg !!}</div>
  <p class="text-muted">{{ url('/') }}</p>
  <button class="btn btn-primary" onclick="window.print()">🖨 Cetak</button>
</div>
@endsection
