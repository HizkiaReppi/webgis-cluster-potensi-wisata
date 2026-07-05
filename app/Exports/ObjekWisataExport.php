<?php

namespace App\Exports;

use App\Models\ObjekWisata;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ObjekWisataExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return ObjekWisata::with('kelurahan.kecamatan')
            ->join('kelurahans', 'objek_wisatas.kelurahan_id', '=', 'kelurahans.id')
            ->join('kecamatans', 'kelurahans.kecamatan_id', '=', 'kecamatans.id')
            ->orderBy('kecamatans.nama')
            ->orderBy('objek_wisatas.nama')
            ->select('objek_wisatas.*')
            ->get()
            ->map(fn (ObjekWisata $ow) => [
                'Nama' => $ow->nama,
                'Kategori' => $ow->kategori_label,
                'Kelurahan' => $ow->kelurahan?->nama,
                'Kecamatan' => $ow->kelurahan?->kecamatan?->nama,
                'Latitude' => $ow->latitude,
                'Longitude' => $ow->longitude,
                'Deskripsi' => $ow->deskripsi,
            ]);
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Kategori',
            'Kelurahan',
            'Kecamatan',
            'Latitude',
            'Longitude',
            'Deskripsi',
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
