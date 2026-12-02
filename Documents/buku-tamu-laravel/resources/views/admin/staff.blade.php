@extends('layouts.app')
@section('title', 'Guru / Staf')
@section('content')
<div class="row g-3">
  <div class="col-md-4"><div class="card shadow-sm"><div class="card-body">
    <h6>Tambah Guru/Staf</h6>
    <form method="post" action="{{ route('admin.staff.store') }}">@csrf
      <input name="nama" class="form-control mb-2" placeholder="Nama" required>
      <input name="jabatan" class="form-control mb-2" placeholder="Jabatan (Guru/TU/Kepala Sekolah)">
      <input name="whatsapp" class="form-control mb-2" placeholder="WhatsApp, cth 628123456789">
      <input name="email" type="email" class="form-control mb-2" placeholder="Email (opsional)">
      <button class="btn btn-primary w-100">Simpan</button>
    </form>
  </div></div></div>
  <div class="col-md-8"><div class="card shadow-sm"><table class="table mb-0 align-middle">
    <thead><tr><th>Nama</th><th>Jabatan</th><th>WhatsApp</th><th></th></tr></thead><tbody>
    @foreach($staff as $s)<tr><td>{{ $s->nama }}</td><td>{{ $s->jabatan }}</td><td>{{ $s->whatsapp ?: '-' }}</td>
      <td class="text-end"><form method="post" action="{{ route('admin.staff.destroy', $s) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@endforeach
    </tbody></table></div></div>
</div>
@endsection
