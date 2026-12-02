<?php
namespace App\Http\Controllers;

use App\Models\Visit;

class DashboardController extends Controller
{
    public function index()
    {
        $perKategori = Visit::whereYear('jam_masuk', now()->year)->whereMonth('jam_masuk', now()->month)
            ->selectRaw('kategori, count(*) as total')->groupBy('kategori')->pluck('total', 'kategori');

        return view('admin.dashboard', [
            'hariIni'  => Visit::whereDate('jam_masuk', today())->count(),
            'bulanIni' => Visit::whereYear('jam_masuk', now()->year)->whereMonth('jam_masuk', now()->month)->count(),
            'masihDi'  => Visit::with('staff')->whereNull('jam_keluar')->whereDate('jam_masuk', today())->latest('jam_masuk')->get(),
            'labels'   => $perKategori->keys()->map(fn ($k) => Visit::KATEGORI[$k] ?? $k)->values(),
            'data'     => $perKategori->values(),
            'puas'     => Visit::whereYear('jam_masuk', now()->year)->whereMonth('jam_masuk', now()->month)->whereNotNull('rating')->selectRaw('rating, count(*) as t')->groupBy('rating')->pluck('t', 'rating'),
        ]);
    }
}
