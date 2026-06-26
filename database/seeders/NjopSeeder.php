<?php

namespace Database\Seeders;

use App\Models\Kelurahan;
use App\Models\Njop;
use Illuminate\Database\Seeder;

class NjopSeeder extends Seeder
{
    public function run(): void
    {
        // NJOP data based on Perwali Kota Tomohon No. 5 Tahun 2020
        // NIR dalam Rupiah per meter persegi
        $njopData = [
            // Tomohon Selatan
            ['kelurahan' => 'Talete Satu', 'zona' => 'Komersial', 'nir' => 5500000],
            ['kelurahan' => 'Talete Satu', 'zona' => 'Residential', 'nir' => 2500000],
            ['kelurahan' => 'Talete Dua', 'zona' => 'Komersial', 'nir' => 5000000],
            ['kelurahan' => 'Talete Dua', 'zona' => 'Residential', 'nir' => 2200000],
            ['kelurahan' => 'Kampung Melayu', 'zona' => 'Komersial', 'nir' => 3500000],
            ['kelurahan' => 'Kampung Melayu', 'zona' => 'Residential', 'nir' => 1800000],
            ['kelurahan' => 'Tounelarate', 'zona' => 'Komersial', 'nir' => 2800000],
            ['kelurahan' => 'Tounelarate', 'zona' => 'Residential', 'nir' => 1500000],
            ['kelurahan' => 'Pinasungkulan', 'zona' => 'Komersial', 'nir' => 3200000],
            ['kelurahan' => 'Pinasungkulan', 'zona' => 'Residential', 'nir' => 1700000],
            ['kelurahan' => 'Motoai', 'zona' => 'Komersial', 'nir' => 2500000],
            ['kelurahan' => 'Motoai', 'zona' => 'Residential', 'nir' => 1200000],
            ['kelurahan' => 'Rurukan', 'zona' => 'Komersial', 'nir' => 3000000],
            ['kelurahan' => 'Rurukan', 'zona' => 'Residential', 'nir' => 1400000],
            ['kelurahan' => 'Rurukan Dua', 'zona' => 'Komersial', 'nir' => 2700000],
            ['kelurahan' => 'Rurukan Dua', 'zona' => 'Residential', 'nir' => 1300000],

            // Tomohon Tengah
            ['kelurahan' => 'Tomohon', 'zona' => 'Komersial', 'nir' => 8500000],
            ['kelurahan' => 'Tomohon', 'zona' => 'Residential', 'nir' => 4500000],
            ['kelurahan' => 'Tomohon', 'zona' => 'Industri', 'nir' => 6000000],
            ['kelurahan' => 'Tondano', 'zona' => 'Komersial', 'nir' => 7500000],
            ['kelurahan' => 'Tondano', 'zona' => 'Residential', 'nir' => 3800000],
            ['kelurahan' => 'Woloan Satu', 'zona' => 'Komersial', 'nir' => 4200000],
            ['kelurahan' => 'Woloan Satu', 'zona' => 'Residential', 'nir' => 2100000],
            ['kelurahan' => 'Woloan Dua', 'zona' => 'Komersial', 'nir' => 3800000],
            ['kelurahan' => 'Woloan Dua', 'zona' => 'Residential', 'nir' => 1900000],
            ['kelurahan' => 'Woloan Tiga', 'zona' => 'Komersial', 'nir' => 3500000],
            ['kelurahan' => 'Woloan Tiga', 'zona' => 'Residential', 'nir' => 1700000],
            ['kelurahan' => 'Kolongan', 'zona' => 'Komersial', 'nir' => 4800000],
            ['kelurahan' => 'Kolongan', 'zona' => 'Residential', 'nir' => 2400000],
            ['kelurahan' => 'Kimatete', 'zona' => 'Komersial', 'nir' => 5200000],
            ['kelurahan' => 'Kimatete', 'zona' => 'Residential', 'nir' => 2600000],
            ['kelurahan' => 'Paslaten Satu', 'zona' => 'Komersial', 'nir' => 4000000],
            ['kelurahan' => 'Paslaten Satu', 'zona' => 'Residential', 'nir' => 2000000],

            // Tomohon Utara
            ['kelurahan' => 'Lahendong', 'zona' => 'Komersial', 'nir' => 4500000],
            ['kelurahan' => 'Lahendong', 'zona' => 'Residential', 'nir' => 2300000],
            ['kelurahan' => 'Lahendong Satu', 'zona' => 'Komersial', 'nir' => 4200000],
            ['kelurahan' => 'Lahendong Satu', 'zona' => 'Residential', 'nir' => 2100000],
            ['kelurahan' => 'Lahendong Dua', 'zona' => 'Komersial', 'nir' => 3800000],
            ['kelurahan' => 'Lahendong Dua', 'zona' => 'Residential', 'nir' => 1900000],
            ['kelurahan' => 'SULUT', 'zona' => 'Komersial', 'nir' => 5500000],
            ['kelurahan' => 'SULUT', 'zona' => 'Residential', 'nir' => 2800000],
            ['kelurahan' => 'Kakarias', 'zona' => 'Komersial', 'nir' => 3500000],
            ['kelurahan' => 'Kakarias', 'zona' => 'Residential', 'nir' => 1800000],
            ['kelurahan' => 'Tumatangtang', 'zona' => 'Komersial', 'nir' => 3200000],
            ['kelurahan' => 'Tumatangtang', 'zona' => 'Residential', 'nir' => 1600000],
            ['kelurahan' => 'Tondansawah', 'zona' => 'Komersial', 'nir' => 3000000],
            ['kelurahan' => 'Tondansawah', 'zona' => 'Residential', 'nir' => 1500000],

            // Tomohon Barat
            ['kelurahan' => 'Ranowangko', 'zona' => 'Komersial', 'nir' => 4800000],
            ['kelurahan' => 'Ranowangko', 'zona' => 'Residential', 'nir' => 2400000],
            ['kelurahan' => 'Ranowangko Satu', 'zona' => 'Komersial', 'nir' => 4500000],
            ['kelurahan' => 'Ranowangko Satu', 'zona' => 'Residential', 'nir' => 2200000],
            ['kelurahan' => 'Ranowangko Dua', 'zona' => 'Komersial', 'nir' => 4200000],
            ['kelurahan' => 'Ranowangko Dua', 'zona' => 'Residential', 'nir' => 2000000],
            ['kelurahan' => 'Kinilow', 'zona' => 'Komersial', 'nir' => 5000000],
            ['kelurahan' => 'Kinilow', 'zona' => 'Residential', 'nir' => 2500000],
            ['kelurahan' => 'Kinilow Satu', 'zona' => 'Komersial', 'nir' => 4800000],
            ['kelurahan' => 'Kinilow Satu', 'zona' => 'Residential', 'nir' => 2300000],
            ['kelurahan' => 'Wawai', 'zona' => 'Komersial', 'nir' => 3500000],
            ['kelurahan' => 'Wawai', 'zona' => 'Residential', 'nir' => 1700000],

            // Tomohon Timur
            ['kelurahan' => 'Pangolombian', 'zona' => 'Komersial', 'nir' => 4000000],
            ['kelurahan' => 'Pangolombian', 'zona' => 'Residential', 'nir' => 2000000],
            ['kelurahan' => 'Pangolombian Satu', 'zona' => 'Komersial', 'nir' => 3800000],
            ['kelurahan' => 'Pangolombian Satu', 'zona' => 'Residential', 'nir' => 1900000],
            ['kelurahan' => 'Kayuwatu', 'zona' => 'Komersial', 'nir' => 5200000],
            ['kelurahan' => 'Kayuwatu', 'zona' => 'Residential', 'nir' => 2600000],
            ['kelurahan' => 'Kayuwatu Satu', 'zona' => 'Komersial', 'nir' => 4800000],
            ['kelurahan' => 'Kayuwatu Satu', 'zona' => 'Residential', 'nir' => 2400000],
            ['kelurahan' => 'Kota Batu', 'zona' => 'Komersial', 'nir' => 6000000],
            ['kelurahan' => 'Kota Batu', 'zona' => 'Residential', 'nir' => 3000000],
            ['kelurahan' => 'Kota Batu', 'zona' => 'Industri', 'nir' => 4500000],
            ['kelurahan' => 'Kota Batu Satu', 'zona' => 'Komersial', 'nir' => 5500000],
            ['kelurahan' => 'Kota Batu Satu', 'zona' => 'Residential', 'nir' => 2700000],
        ];

        foreach ($njopData as $data) {
            $kelurahan = Kelurahan::where('nama', $data['kelurahan'])->first();
            if (! $kelurahan) {
                continue;
            }

            Njop::updateOrCreate(
                [
                    'kelurahan_id' => $kelurahan->id,
                    'zona' => $data['zona'],
                ],
                [
                    'nir' => $data['nir'],
                ]
            );
        }
    }
}
