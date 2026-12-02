<?php
namespace App\Http\Controllers;

use App\Exports\VisitsExport;
use App\Models\Staff;
use App\Models\Visit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class VisitController extends Controller
{
    private function filtered(Request $r)
    {
        return Visit::with('staff')->filter($r)->latest('jam_masuk');
    }

    public function index(Request $r)
    {
        return view('admin.visits.index', [
            'visits' => $this->filtered($r)->paginate(15)->withQueryString(),
            'staff' => Staff::orderBy('nama')->get(), 'kategori' => Visit::KATEGORI,
        ]);
    }

    public function show(Visit $visit)
    {
        return view('admin.visits.show', ['visit' => $visit->load('staff')]);
    }

    public function edit(Visit $visit)
    {
        return view('admin.visits.edit', ['visit' => $visit, 'staff' => Staff::orderBy('nama')->get(), 'kategori' => Visit::KATEGORI]);
    }

    public function update(Request $r, Visit $visit)
    {
        $visit->update($r->validate([
            'nama' => 'required|max:100', 'instansi' => 'required|max:150', 'no_hp' => 'required|max:20',
            'kategori' => ['required', Rule::in(array_keys(Visit::KATEGORI))],
            'staff_id' => 'required|exists:staff,id', 'keperluan' => 'required|max:500',
        ]));
        return redirect()->route('admin.kunjungan.show', $visit)->with('ok', 'Data diperbarui.');
    }

    public function destroy(Visit $visit)
    {
        Storage::disk('public')->delete([$visit->foto, $visit->tanda_tangan]);
        $visit->delete();
        return redirect()->route('admin.kunjungan.index')->with('ok', 'Data dihapus.');
    }

    public function checkout(Request $r, Visit $visit)
    {
        $d = $r->validate(['rating' => ['nullable', Rule::in(array_keys(Visit::RATING))]]);
        if (!$visit->jam_keluar) {
            $visit->update(['jam_keluar' => now(), 'rating' => $d['rating'] ?? null]);
        }
        return back()->with('ok', 'Check-out tercatat.');
    }

    public function badge(Visit $visit) { return view('admin.badge', ['visit' => $visit->load('staff')]); }

    public function excel(Request $r)
    {
        return Excel::download(new VisitsExport($this->filtered($r)), 'buku-tamu-' . now()->format('Ymd') . '.xlsx');
    }

    public function pdf(Request $r)
    {
        $pdf = Pdf::loadView('admin.pdf', ['visits' => $this->filtered($r)->get(), 'r' => $r])->setPaper('a4', 'landscape');
        return $pdf->download('buku-tamu-' . now()->format('Ymd') . '.pdf');
    }
}
