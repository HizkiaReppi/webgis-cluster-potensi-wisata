<?php

namespace App\Imports;

use App\Models\Kelurahan;
use App\Models\Njop;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class NjopImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $collection): void
    {
        foreach ($collection as $row) {
            $kelurahanName = $row['kelurahan'] ?? null;
            $zona = $row['zona'] ?? null;
            $nir = $row['nir'] ?? $row['nir_rp_m2'] ?? null;

            if (empty($kelurahanName) || empty($zona) || empty($nir)) {
                continue;
            }

            // Find kelurahan by name (case-insensitive)
            $kelurahan = Kelurahan::whereRaw('LOWER(nama) = ?', [strtolower($kelurahanName)])->first();

            if (! $kelurahan) {
                continue;
            }

            // Create or update NJOP record
            Njop::updateOrCreate(
                [
                    'kelurahan_id' => $kelurahan->id,
                    'zona' => ucfirst(strtolower($zona)),
                ],
                [
                    'nir' => (int) $nir,
                ]
            );
        }
    }
}
