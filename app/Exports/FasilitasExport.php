<?php

namespace App\Exports;

use App\Models\FasilitasPendukung;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FasilitasExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return FasilitasPendukung::with('kelurahan.kecamatan')
            ->join('kelurahans', 'fasilitas_pendukungs.kelurahan_id', '=', 'kelurahans.id')
            ->join('kecamatans', 'kelurahans.kecamatan_id', '=', 'kecamatans.id')
            ->orderBy('kecamatans.nama')
            ->orderBy('fasilitas_pendukungs.nama')
            ->select('fasilitas_pendukungs.*')
            ->get()
            ->map(fn (FasilitasPendukung $fp) => [
                'Nama' => $fp->nama,
                'Jenis' => $fp->jenis_label,
                'Kelurahan' => $fp->kelurahan?->nama,
                'Kecamatan' => $fp->kelurahan?->kecamatan?->nama,
                'Latitude' => $fp->latitude,
                'Longitude' => $fp->longitude,
                'Alamat' => $fp->alamat,
                'Kontak' => $fp->kontak,
            ]);
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Jenis',
            'Kelurahan',
            'Kecamatan',
            'Latitude',
            'Longitude',
            'Alamat',
            'Kontak',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'E5E7EB']],
            ],
        ];
    }
}
