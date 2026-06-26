<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use App\Models\Kelurahan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KelurahanSeeder extends Seeder
{
    public function run(): void
    {
        $tomohonSelatan = Kecamatan::where('slug', 'tomohon-selatan')->first();
        $tomohonTengah = Kecamatan::where('slug', 'tomohon-tengah')->first();
        $tomohonUtara = Kecamatan::where('slug', 'tomohon-utara')->first();
        $tomohonBarat = Kecamatan::where('slug', 'tomohon-barat')->first();
        $tomohonTimur = Kecamatan::where('slug', 'tomohon-timur')->first();

        $kelurahans = [
            // Tomohon Selatan (8 kelurahan)
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Talete Satu', 'latitude' => 1.3089, 'longitude' => 124.8423],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Talete Dua', 'latitude' => 1.3105, 'longitude' => 124.8456],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Kampung Melayu', 'latitude' => 1.3056, 'longitude' => 124.8389],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Tounelarate', 'latitude' => 1.3023, 'longitude' => 124.8412],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Pinasungkulan', 'latitude' => 1.2989, 'longitude' => 124.8445],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Motoai', 'latitude' => 1.2956, 'longitude' => 124.8478],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Rurukan', 'latitude' => 1.2923, 'longitude' => 124.8434],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Rurukan Dua', 'latitude' => 1.2890, 'longitude' => 124.8467],

            // Tomohon Tengah (8 kelurahan)
            ['kecamatan' => $tomohonTengah, 'nama' => 'Tomohon', 'latitude' => 1.3234, 'longitude' => 124.8390],
            ['kecamatan' => $tomohonTengah, 'nama' => 'Tondano', 'latitude' => 1.3256, 'longitude' => 124.8367],
            ['kecamatan' => $tomohonTengah, 'nama' => 'Woloan Satu', 'latitude' => 1.3278, 'longitude' => 124.8345],
            ['kecamatan' => $tomohonTengah, 'nama' => 'Woloan Dua', 'latitude' => 1.3301, 'longitude' => 124.8323],
            ['kecamatan' => $tomohonTengah, 'nama' => 'Woloan Tiga', 'latitude' => 1.3289, 'longitude' => 124.8301],
            ['kecamatan' => $tomohonTengah, 'nama' => 'Kolongan', 'latitude' => 1.3267, 'longitude' => 124.8312],
            ['kecamatan' => $tomohonTengah, 'nama' => 'Kimatete', 'latitude' => 1.3245, 'longitude' => 124.8334],
            ['kecamatan' => $tomohonTengah, 'nama' => 'Paslaten Satu', 'latitude' => 1.3223, 'longitude' => 124.8356],

            // Tomohon Utara (7 kelurahan)
            ['kecamatan' => $tomohonUtara, 'nama' => 'Lahendong', 'latitude' => 1.3567, 'longitude' => 124.8234],
            ['kecamatan' => $tomohonUtara, 'nama' => 'Lahendong Satu', 'latitude' => 1.3589, 'longitude' => 124.8212],
            ['kecamatan' => $tomohonUtara, 'nama' => 'Lahendong Dua', 'latitude' => 1.3612, 'longitude' => 124.8190],
            ['kecamatan' => $tomohonUtara, 'nama' => 'SULUT', 'latitude' => 1.3545, 'longitude' => 124.8256],
            ['kecamatan' => $tomohonUtara, 'nama' => 'Kakarias', 'latitude' => 1.3523, 'longitude' => 124.8278],
            ['kecamatan' => $tomohonUtara, 'nama' => 'Tumatangtang', 'latitude' => 1.3501, 'longitude' => 124.8301],
            ['kecamatan' => $tomohonUtara, 'nama' => 'Tondansawah', 'latitude' => 1.3478, 'longitude' => 124.8323],

            // Tomohon Barat (6 kelurahan)
            ['kecamatan' => $tomohonBarat, 'nama' => 'Ranowangko', 'latitude' => 1.3434, 'longitude' => 124.8012],
            ['kecamatan' => $tomohonBarat, 'nama' => 'Ranowangko Satu', 'latitude' => 1.3456, 'longitude' => 124.7990],
            ['kecamatan' => $tomohonBarat, 'nama' => 'Ranowangko Dua', 'latitude' => 1.3478, 'longitude' => 124.7967],
            ['kecamatan' => $tomohonBarat, 'nama' => 'Kinilow', 'latitude' => 1.3412, 'longitude' => 124.8034],
            ['kecamatan' => $tomohonBarat, 'nama' => 'Kinilow Satu', 'latitude' => 1.3390, 'longitude' => 124.8056],
            ['kecamatan' => $tomohonBarat, 'nama' => 'Wawai', 'latitude' => 1.3367, 'longitude' => 124.8078],

            // Tomohon Timur (6 kelurahan)
            ['kecamatan' => $tomohonTimur, 'nama' => 'Pangolombian', 'latitude' => 1.3412, 'longitude' => 124.8678],
            ['kecamatan' => $tomohonTimur, 'nama' => 'Pangolombian Satu', 'latitude' => 1.3434, 'longitude' => 124.8701],
            ['kecamatan' => $tomohonTimur, 'nama' => 'Kayuwatu', 'latitude' => 1.3389, 'longitude' => 124.8656],
            ['kecamatan' => $tomohonTimur, 'nama' => 'Kayuwatu Satu', 'latitude' => 1.3367, 'longitude' => 124.8634],
            ['kecamatan' => $tomohonTimur, 'nama' => 'Kota Batu', 'latitude' => 1.3345, 'longitude' => 124.8612],
            ['kecamatan' => $tomohonTimur, 'nama' => 'Kota Batu Satu', 'latitude' => 1.3323, 'longitude' => 124.8590],
        ];

        foreach ($kelurahans as $kelurahan) {
            $kecamatan = $kelurahan['kecamatan'];
            unset($kelurahan['kecamatan']);

            $slug = Str::slug($kelurahan['nama']);
            $kelurahan['slug'] = $slug;
            $kelurahan['kecamatan_id'] = $kecamatan->id;

            // Simple polygon GeoJSON (square approximation)
            $kelurahan['polygon_geojson'] = [
                'type' => 'Polygon',
                'coordinates' => [[
                    [$kelurahan['longitude'] - 0.005, $kelurahan['latitude'] - 0.005],
                    [$kelurahan['longitude'] + 0.005, $kelurahan['latitude'] - 0.005],
                    [$kelurahan['longitude'] + 0.005, $kelurahan['latitude'] + 0.005],
                    [$kelurahan['longitude'] - 0.005, $kelurahan['latitude'] + 0.005],
                    [$kelurahan['longitude'] - 0.005, $kelurahan['latitude'] - 0.005],
                ]],
            ];

            Kelurahan::updateOrCreate(
                ['kecamatan_id' => $kecamatan->id, 'nama' => $kelurahan['nama']],
                $kelurahan
            );
        }
    }
}
