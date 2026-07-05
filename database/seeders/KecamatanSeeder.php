<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use Illuminate\Database\Seeder;

class KecamatanSeeder extends Seeder
{
    public function run(): void
    {
        $kecamatans = [
            ['nama' => 'Tomohon Barat', 'slug' => 'tomohon-barat'],
            ['nama' => 'Tomohon Selatan', 'slug' => 'tomohon-selatan'],
            ['nama' => 'Tomohon Tengah', 'slug' => 'tomohon-tengah'],
            ['nama' => 'Tomohon Timur', 'slug' => 'tomohon-timur'],
            ['nama' => 'Tomohon Utara', 'slug' => 'tomohon-utara'],
        ];

        foreach ($kecamatans as $kecamatan) {
            Kecamatan::updateOrCreate(
                ['slug' => $kecamatan['slug']],
                $kecamatan
            );
        }
    }
}
