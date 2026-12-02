<?php
namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index() { return view('admin.staff', ['staff' => Staff::orderBy('nama')->get()]); }

    public function store(Request $r)
    {
        Staff::create($r->validate([
            'nama' => 'required|max:100', 'jabatan' => 'nullable|max:50',
            'whatsapp' => ['nullable', 'regex:/^62[0-9]{8,13}$/'], 'email' => 'nullable|email',
        ], ['whatsapp.regex' => 'WhatsApp harus diawali 62 (contoh 628123456789).']));
        return back()->with('ok', 'Data guru/staf ditambahkan.');
    }

    public function destroy(Staff $staff)
    {
        if ($staff->visits()->exists()) return back()->withErrors(['staff' => 'Tidak bisa dihapus: sudah punya riwayat tamu.']);
        $staff->delete();
        return back()->with('ok', 'Dihapus.');
    }
}
