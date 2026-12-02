@extends('layouts.app')
@section('title', 'Isi Buku Tamu')
@section('content')
<div class="text-center my-4"><h2>Selamat Datang 👋</h2><p class="text-muted">Silakan isi buku tamu digital sebelum bertemu pihak sekolah.</p></div>
<form method="post" action="{{ route('tamu.simpan') }}" id="form" class="card shadow-sm"><div class="card-body">
  @csrf
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input name="nama" class="form-control" value="{{ old('nama') }}" required></div>
    <div class="col-md-6"><label class="form-label">Asal Instansi / Alamat</label><input name="instansi" class="form-control" value="{{ old('instansi') }}" required></div>
    <div class="col-md-6"><label class="form-label">No. WhatsApp / Telepon</label><input name="no_hp" type="tel" class="form-control" value="{{ old('no_hp') }}" required></div>
    <div class="col-md-6"><label class="form-label">Pihak yang Dituju</label>
      <select name="staff_id" class="form-select" required><option value="">-- pilih --</option>
        @foreach($staff as $s)<option value="{{ $s->id }}" @selected(old('staff_id') == $s->id)>{{ $s->nama }}{{ $s->jabatan ? ' — '.$s->jabatan : '' }}</option>@endforeach
      </select></div>
    <div class="col-12"><label class="form-label d-block">Kategori Tamu</label>
      @foreach($kategori as $k => $label)
        <input type="radio" class="btn-check" name="kategori" id="k{{ $k }}" value="{{ $k }}" @checked(old('kategori') == $k) required>
        <label class="btn btn-outline-primary me-1 mb-1" for="k{{ $k }}">{{ $label }}</label>
      @endforeach</div>
    <div class="col-12"><label class="form-label">Keperluan Kunjungan</label><textarea name="keperluan" rows="2" class="form-control" required>{{ old('keperluan') }}</textarea></div>

    <div class="col-md-6">
      <label class="form-label">Foto Selfie</label>
      <div class="border rounded p-2 text-center bg-white">
        <video id="video" autoplay playsinline muted class="w-100 rounded" style="max-height:260px;background:#000"></video>
        <img id="preview" class="w-100 rounded d-none" style="max-height:260px;object-fit:contain" alt="Foto">
        <button type="button" id="snap" class="btn btn-secondary btn-sm mt-2">📸 Ambil Foto</button>
        <button type="button" id="retake" class="btn btn-outline-secondary btn-sm mt-2 d-none">Ulangi</button>
        <div id="camErr" class="text-danger small mt-1"></div>
      </div>
      <input type="hidden" name="foto" id="foto">
    </div>
    <div class="col-md-6">
      <label class="form-label">Tanda Tangan</label>
      <div class="border rounded p-2 bg-white text-center">
        <canvas id="pad" width="500" height="260" class="w-100 border rounded" style="touch-action:none;cursor:crosshair"></canvas>
        <button type="button" id="clear" class="btn btn-outline-secondary btn-sm mt-2">Hapus</button>
      </div>
      <input type="hidden" name="tanda_tangan" id="ttd">
    </div>
  </div>
  <button class="btn btn-primary btn-lg w-100 mt-4">Kirim</button>
</div></form>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id);
// ---- Webcam (butuh HTTPS atau localhost) ----
const video = $('video'), preview = $('preview');
navigator.mediaDevices?.getUserMedia({video: {facingMode: 'user'}, audio: false})
  .then(s => video.srcObject = s)
  .catch(() => $('camErr').textContent = 'Kamera tidak dapat diakses. Izinkan akses kamera & gunakan HTTPS.');
$('snap').onclick = () => {
  if (!video.videoWidth) return;
  const c = document.createElement('canvas'); c.width = 640; c.height = 480;
  c.getContext('2d').drawImage(video, 0, 0, 640, 480);
  $('foto').value = c.toDataURL('image/jpeg', 0.8);
  preview.src = $('foto').value; preview.classList.remove('d-none'); video.classList.add('d-none');
  $('snap').classList.add('d-none'); $('retake').classList.remove('d-none');
};
$('retake').onclick = () => {
  $('foto').value = ''; preview.classList.add('d-none'); video.classList.remove('d-none');
  $('snap').classList.remove('d-none'); $('retake').classList.add('d-none');
};
// ---- Tanda tangan ----
const pad = $('pad'), ctx = pad.getContext('2d'); let drawing = false, signed = false;
ctx.lineWidth = 2.5; ctx.lineCap = 'round'; ctx.strokeStyle = '#000';
const pos = e => { const r = pad.getBoundingClientRect(); return [(e.clientX - r.left) * pad.width / r.width, (e.clientY - r.top) * pad.height / r.height]; };
pad.addEventListener('pointerdown', e => { drawing = true; ctx.beginPath(); ctx.moveTo(...pos(e)); pad.setPointerCapture(e.pointerId); });
pad.addEventListener('pointermove', e => { if (!drawing) return; ctx.lineTo(...pos(e)); ctx.stroke(); signed = true; });
['pointerup', 'pointercancel'].forEach(t => pad.addEventListener(t, () => drawing = false));
$('clear').onclick = () => { ctx.clearRect(0, 0, pad.width, pad.height); signed = false; $('ttd').value = ''; };
// ---- Submit ----
$('form').addEventListener('submit', e => {
  if (!$('foto').value) { e.preventDefault(); return alert('Silakan ambil foto selfie dahulu.'); }
  if (!signed) { e.preventDefault(); return alert('Silakan bubuhkan tanda tangan.'); }
  $('ttd').value = pad.toDataURL('image/png');
});
</script>
@endpush
