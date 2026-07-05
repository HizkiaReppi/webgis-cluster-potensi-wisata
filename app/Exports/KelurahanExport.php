<?php

namespace App\Exports;

use App\Models\Kelurahan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KelurahanExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Kelurahan::with(['kecamatan', 'objekWisatas', 'fasilitasPendukungs', 'njops'])
            ->join('kecamatans', 'kelurahans.kecamatan_id', '=', 'kecamatans.id')
            ->orderBy('kecamatans.nama')
            ->orderBy('kelurahans.nama')
            ->select('kelurahans.*')
            ->get()
            ->map(fn (Kelurahan $k) => [
                'Kelurahan' => $k->nama,
                'Kecamatan' => $k->kecamatan?->nama,
                'Latitude' => $k->latitude,
                'Longitude' => $k->longitude,
                'Jumlah Wisata' => $k->objekWisatas->count(),
                'Jumlah Fasilitas' => $k->fasilitasPendukungs->count(),
                'Rata-rata NJOP' => $k->njops->avg('nir'),
            ]);
    }

    public function headings(): array
    {
        return [
            'Kelurahan',
            'Kecamatan',
            'Latitude',
            'Longitude',
            'Jumlah Wisata',
            'Jumlah Fasilitas',
            'Rata-rata NJOP',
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
