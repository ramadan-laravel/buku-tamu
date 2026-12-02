<!doctype html>
<html lang="id"><head><meta charset="utf-8">
<style>body{font-family:DejaVu Sans,sans-serif;font-size:9pt} table{width:100%;border-collapse:collapse} th,td{border:1px solid #444;padding:3px 5px} th{background:#ddd} h3{margin:0 0 4px}</style></head>
<body>
<h3>Rekap Buku Tamu — {{ config('app.name') }}</h3>
<p>Periode: {{ $r->dari ?: 'awal' }} s.d. {{ $r->sampai ?: 'sekarang' }} · Total: {{ $visits->count() }} tamu · Dicetak {{ now()->format('d/m/Y H:i') }}</p>
<table><thead><tr><th>No</th><th>Tanggal</th><th>Nama</th><th>Instansi</th><th>Kategori</th><th>Dituju</th><th>Keperluan</th><th>Masuk</th><th>Keluar</th><th>Durasi</th></tr></thead><tbody>
@foreach($visits as $i => $v)
<tr><td>{{ $i+1 }}</td><td>{{ $v->jam_masuk->format('d/m/Y') }}</td><td>{{ $v->nama }}</td><td>{{ $v->instansi }}</td><td>{{ $v->kategori_label }}</td><td>{{ $v->staff->nama }}</td><td>{{ $v->keperluan }}</td><td>{{ $v->jam_masuk->format('H:i') }}</td><td>{{ $v->jam_keluar?->format('H:i') }}</td><td>{{ $v->durasi }}</td></tr>
@endforeach
</tbody></table></body></html>
