<?php

namespace App\Exports;

use App\Models\Njop;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class NjopExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Njop::with('kelurahan.kecamatan')
            ->join('kelurahans', 'njops.kelurahan_id', '=', 'kelurahans.id')
            ->join('kecamatans', 'kelurahans.kecamatan_id', '=', 'kecamatans.id')
            ->orderBy('kecamatans.nama')
            ->orderBy('kelurahans.nama')
            ->select('njops.*')
            ->get()
            ->map(fn (Njop $njop) => [
                'Kelurahan' => $njop->kelurahan?->nama,
                'Kecamatan' => $njop->kelurahan?->kecamatan?->nama,
                'Zona' => $njop->zona,
                'NIR (Rp/m²)' => $njop->nir,
            ]);
    }

    public function headings(): array
    {
        return [
            'Kelurahan',
            'Kecamatan',
            'Zona',
            'NIR (Rp/m²)',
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
