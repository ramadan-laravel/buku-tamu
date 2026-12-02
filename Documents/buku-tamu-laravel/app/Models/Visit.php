<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Visit extends Model
{
    public const KATEGORI = [
        'wali_murid' => 'Wali Murid',
        'tamu_dinas' => 'Tamu Dinas',
        'vendor'     => 'Vendor / Kurir',
        'alumni'     => 'Alumni',
        'lainnya'    => 'Lainnya',
    ];
    public const RATING = ['puas' => '😀 Puas', 'cukup' => '😐 Cukup', 'kurang' => '🙁 Kurang'];

    protected $guarded = [];
    protected $casts = ['jam_masuk' => 'datetime', 'jam_keluar' => 'datetime'];

    public function staff() { return $this->belongsTo(Staff::class); }

    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI[$this->kategori] ?? $this->kategori;
    }

    public function getDurasiAttribute(): ?string
    {
        if (!$this->jam_keluar) return null;
        $m = (int) $this->jam_masuk->diffInMinutes($this->jam_keluar, true);
        return intdiv($m, 60) > 0 ? intdiv($m, 60) . ' j ' . ($m % 60) . ' m' : $m . ' menit';
    }

    public function scopeFilter($q, Request $r)
    {
        return $q
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('nama', 'like', "%$s%")->orWhere('instansi', 'like', "%$s%")))
            ->when($r->dari, fn ($q, $v) => $q->whereDate('jam_masuk', '>=', $v))
            ->when($r->sampai, fn ($q, $v) => $q->whereDate('jam_masuk', '<=', $v))
            ->when($r->kategori, fn ($q, $v) => $q->where('kategori', $v))
            ->when($r->staff_id, fn ($q, $v) => $q->where('staff_id', $v));
    }
}
