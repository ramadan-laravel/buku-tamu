<?php
namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class GuestController extends Controller
{
    public function create()
    {
        return view('guest.form', ['staff' => Staff::orderBy('nama')->get(), 'kategori' => Visit::KATEGORI]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'nama'         => 'required|string|max:100',
            'instansi'     => 'required|string|max:150',
            'no_hp'        => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'kategori'     => ['required', Rule::in(array_keys(Visit::KATEGORI))],
            'staff_id'     => 'required|exists:staff,id',
            'keperluan'    => 'required|string|max:500',
            'foto'         => 'required|string|starts_with:data:image/|max:4000000',
            'tanda_tangan' => 'required|string|starts_with:data:image/|max:2000000',
        ], [
            'foto.required' => 'Silakan ambil foto selfie terlebih dahulu.',
            'tanda_tangan.required' => 'Silakan bubuhkan tanda tangan.',
        ]);

        $visit = DB::transaction(function () use ($d) {
            $d['foto'] = $this->saveImage($d['foto'], 'foto');
            $d['tanda_tangan'] = $this->saveImage($d['tanda_tangan'], 'ttd');
            $d['jam_masuk'] = now();
            $d['nomor_antrean'] = Visit::whereDate('jam_masuk', today())->count() + 1;
            return Visit::create($d);
        });

        $this->notify($visit->load('staff'));

        return redirect()->route('sukses', $visit);
    }

    public function sukses(Visit $visit)
    {
        abort_if($visit->created_at->diffInMinutes(now()) > 30, 404);
        return view('guest.sukses', ['visit' => $visit->load('staff')]);
    }

    private function saveImage(string $dataUrl, string $folder): string
    {
        abort_unless(preg_match('#^data:image/(png|jpeg);base64,#', $dataUrl, $m), 422, 'Format gambar tidak valid');
        $bin = base64_decode(substr($dataUrl, strpos($dataUrl, ',') + 1), true);
        abort_if($bin === false, 422, 'Gambar rusak');
        $path = "$folder/" . now()->format('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . ($m[1] === 'png' ? 'png' : 'jpg');
        Storage::disk('public')->put($path, $bin);
        return $path;
    }

    // Notifikasi WhatsApp (Fonnte) ke guru/staf yang dituju — gagal kirim tidak membatalkan data kunjungan.
    private function notify(Visit $v): void
    {
        $token = config('fonnte.token');
        if (!$token || !$v->staff->whatsapp) return;
        try {
            Http::timeout(8)->withHeaders(['Authorization' => $token])->post('https://api.fonnte.com/send', [
                'target'  => $v->staff->whatsapp,
                'message' => "📣 *Ada tamu untuk Anda*\nNama: {$v->nama}\nInstansi: {$v->instansi}\nKategori: {$v->kategori_label}\nKeperluan: {$v->keperluan}\nJam: {$v->jam_masuk->format('H:i')}\nNo. Antrean: {$v->nomor_antrean}",
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
