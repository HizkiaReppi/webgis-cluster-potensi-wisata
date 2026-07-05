<?php

namespace App\Exports;

use App\Models\ClusterResult;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ClusteringExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return ClusterResult::with(['kelurahan.kecamatan'])
            ->join('kelurahans', 'cluster_results.kelurahan_id', '=', 'kelurahans.id')
            ->join('kecamatans', 'kelurahans.kecamatan_id', '=', 'kecamatans.id')
            ->orderBy('kecamatans.nama')
            ->orderBy('kelurahans.nama')
            ->select('cluster_results.*')
            ->get()
            ->map(fn (ClusterResult $cr) => [
                'Kelurahan' => $cr->kelurahan?->nama,
                'Kecamatan' => $cr->kelurahan?->kecamatan?->nama,
                'NJOP (Rp)' => $cr->njop_raw,
                'Jumlah Wisata' => $cr->wisata_count,
                'Jumlah Fasilitas' => $cr->fasilitas_count,
                'Panjang Jalan (KM)' => $cr->panjang_jalan_raw,
                'Cluster' => $cr->cluster_number + 1,
                'Potensi' => $cr->potensi_label,
            ]);
    }

    public function headings(): array
    {
        return [
            'Kelurahan',
            'Kecamatan',
            'NJOP (Rp)',
            'Jumlah Wisata',
            'Jumlah Fasilitas',
            'Panjang Jalan (KM)',
            'Cluster',
            'Potensi',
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
