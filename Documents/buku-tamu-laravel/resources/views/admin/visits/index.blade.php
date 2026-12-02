@extends('layouts.app')
@section('title', 'Data Kunjungan')
@section('content')
<form class="row g-2 mb-3" method="get">
  <div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / instansi"></div>
  <div class="col-md-2"><input type="date" name="dari" value="{{ request('dari') }}" class="form-control" title="Dari tanggal"></div>
  <div class="col-md-2"><input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control" title="Sampai tanggal"></div>
  <div class="col-md-2"><select name="kategori" class="form-select"><option value="">Semua kategori</option>@foreach($kategori as $k=>$l)<option value="{{ $k }}" @selected(request('kategori')==$k)>{{ $l }}</option>@endforeach</select></div>
  <div class="col-md-2"><select name="staff_id" class="form-select"><option value="">Semua guru/staf</option>@foreach($staff as $s)<option value="{{ $s->id }}" @selected(request('staff_id')==$s->id)>{{ $s->nama }}</option>@endforeach</select></div>
  <div class="col-md-1"><button class="btn btn-primary w-100">Cari</button></div>
</form>
@if(auth()->user()->role === 'admin')
<div class="mb-3">
  <a class="btn btn-success btn-sm" href="{{ route('admin.export.excel', request()->query()) }}">⬇ Excel</a>
  <a class="btn btn-danger btn-sm" href="{{ route('admin.export.pdf', request()->query()) }}">⬇ PDF</a>
  <span class="text-muted small ms-2">Ekspor mengikuti filter di atas (isi rentang tanggal untuk rekap bulanan/tahunan).</span>
</div>
@endif
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead><tr><th>Foto</th><th>Tanggal</th><th>Nama</th><th>Kategori</th><th>Dituju</th><th>Masuk</th><th>Keluar</th><th></th></tr></thead><tbody>
  @forelse($visits as $v)
  <tr>
    <td><img src="{{ asset('storage/'.$v->foto) }}" width="48" height="48" class="rounded" style="object-fit:cover"></td>
    <td>{{ $v->jam_masuk->format('d/m/Y') }}</td>
    <td>{{ $v->nama }}<div class="small text-muted">{{ $v->instansi }}</div></td>
    <td>{{ $v->kategori_label }}</td><td>{{ $v->staff->nama }}</td>
    <td>{{ $v->jam_masuk->format('H:i') }}</td>
    <td>{!! $v->jam_keluar ? e($v->jam_keluar->format('H:i')).'<div class="small text-muted">'.e($v->durasi).'</div>' : '<span class="badge text-bg-warning">Di sekolah</span>' !!}</td>
    <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.kunjungan.show', $v) }}">Detail</a></td>
  </tr>
  @empty<tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $visits->links('pagination::bootstrap-5') }}</div>
@endsection
