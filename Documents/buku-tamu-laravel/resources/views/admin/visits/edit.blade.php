@extends('layouts.app')
@section('title', 'Edit Kunjungan')
@section('content')
<div class="card shadow-sm"><div class="card-body">
<h5>Edit Data Kunjungan</h5>
<form method="post" action="{{ route('admin.kunjungan.update', $visit) }}" class="row g-3">@csrf @method('PUT')
  <div class="col-md-6"><label class="form-label">Nama</label><input name="nama" class="form-control" value="{{ old('nama', $visit->nama) }}" required></div>
  <div class="col-md-6"><label class="form-label">Instansi</label><input name="instansi" class="form-control" value="{{ old('instansi', $visit->instansi) }}" required></div>
  <div class="col-md-6"><label class="form-label">No. HP</label><input name="no_hp" class="form-control" value="{{ old('no_hp', $visit->no_hp) }}" required></div>
  <div class="col-md-3"><label class="form-label">Kategori</label><select name="kategori" class="form-select">@foreach($kategori as $k=>$l)<option value="{{ $k }}" @selected(old('kategori',$visit->kategori)==$k)>{{ $l }}</option>@endforeach</select></div>
  <div class="col-md-3"><label class="form-label">Dituju</label><select name="staff_id" class="form-select">@foreach($staff as $s)<option value="{{ $s->id }}" @selected(old('staff_id',$visit->staff_id)==$s->id)>{{ $s->nama }}</option>@endforeach</select></div>
  <div class="col-12"><label class="form-label">Keperluan</label><textarea name="keperluan" class="form-control" rows="3" required>{{ old('keperluan', $visit->keperluan) }}</textarea></div>
  <div class="col-12"><button class="btn btn-primary">Simpan</button> <a class="btn btn-link" href="{{ route('admin.kunjungan.show', $visit) }}">Batal</a></div>
</form></div></div>
@endsection
