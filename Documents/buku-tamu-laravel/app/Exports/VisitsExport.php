<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class VisitsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private $query) {}

    public function collection() { return $this->query->get(); }

    public function headings(): array
    {
        return ['No', 'Tanggal', 'Nama', 'Instansi', 'No. HP', 'Kategori', 'Dituju', 'Keperluan', 'Masuk', 'Keluar', 'Durasi', 'Penilaian'];
    }

    public function map($v): array
    {
        return [
            $v->nomor_antrean, $v->jam_masuk->format('d/m/Y'), $v->nama, $v->instansi, $v->no_hp,
            $v->kategori_label, $v->staff->nama, $v->keperluan,
            $v->jam_masuk->format('H:i'), $v->jam_keluar?->format('H:i'), $v->durasi, $v->rating,
        ];
    }
}
