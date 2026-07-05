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
        $tomohonBarat = Kecamatan::where('slug', 'tomohon-barat')->first();
        $tomohonSelatan = Kecamatan::where('slug', 'tomohon-selatan')->first();
        $tomohonTengah = Kecamatan::where('slug', 'tomohon-tengah')->first();
        $tomohonTimur = Kecamatan::where('slug', 'tomohon-timur')->first();
        $tomohonUtara = Kecamatan::where('slug', 'tomohon-utara')->first();

        $kelurahans = [
            // TomohonBarat (8 kelurahan)
            ['kecamatan' => $tomohonBarat, 'nama' => 'Taratara', 'latitude' => 1.309613, 'longitude' => 124.776931],
            ['kecamatan' => $tomohonBarat, 'nama' => 'TarataraDua', 'latitude' => 1.340273, 'longitude' => 124.768827],
            ['kecamatan' => $tomohonBarat, 'nama' => 'TarataraSatu', 'latitude' => 1.30129, 'longitude' => 124.75405],
            ['kecamatan' => $tomohonBarat, 'nama' => 'TarataraTiga', 'latitude' => 1.32299, 'longitude' => 124.77926],
            ['kecamatan' => $tomohonBarat, 'nama' => 'WoloanDua', 'latitude' => 1.317418, 'longitude' => 124.8018],
            ['kecamatan' => $tomohonBarat, 'nama' => 'WoloanSatu', 'latitude' => 1.3167, 'longitude' => 124.819063],
            ['kecamatan' => $tomohonBarat, 'nama' => 'WoloanSatuUtara', 'latitude' => 1.322189, 'longitude' => 124.8134],
            ['kecamatan' => $tomohonBarat, 'nama' => 'WoloanTiga', 'latitude' => 1.3094, 'longitude' => 124.795183],

            // TomohonSelatan (12 kelurahan)
            ['kecamatan' => $tomohonSelatan, 'nama' => 'KampungJawa', 'latitude' => 1.291929, 'longitude' => 124.818729],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Lahendong', 'latitude' => 1.27355, 'longitude' => 124.817625],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Lansot', 'latitude' => 1.3047, 'longitude' => 124.818936],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Pangolombian', 'latitude' => 1.270589, 'longitude' => 124.847778],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Pinaras', 'latitude' => 1.289555, 'longitude' => 124.794155],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Tondangow', 'latitude' => 1.261325, 'longitude' => 124.835838],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Tumatangtang', 'latitude' => 1.29144, 'longitude' => 124.83132],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'TumatangtangSatu', 'latitude' => 1.2931, 'longitude' => 124.824257],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Uluindano', 'latitude' => 1.2994, 'longitude' => 124.832829],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'Walian', 'latitude' => 1.298094, 'longitude' => 124.844778],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'WalianDua', 'latitude' => 1.298888, 'longitude' => 124.841963],
            ['kecamatan' => $tomohonSelatan, 'nama' => 'WalianSatu', 'latitude' => 1.299909, 'longitude' => 124.835527],

            // TomohonTengah (9 kelurahan)
            ['kecamatan' => $tomohonTengah, 'nama' => 'Kamasi', 'latitude' => 1.32542, 'longitude' => 124.82819],
            ['kecamatan' => $tomohonTengah, 'nama' => 'KamasiSatu', 'latitude' => 1.329743, 'longitude' => 124.832571],
            ['kecamatan' => $tomohonTengah, 'nama' => 'Kolongan', 'latitude' => 1.32042, 'longitude' => 124.8313],
            ['kecamatan' => $tomohonTengah, 'nama' => 'KolonganSatu', 'latitude' => 1.314756, 'longitude' => 124.8307],
            ['kecamatan' => $tomohonTengah, 'nama' => 'MataniDua', 'latitude' => 1.303807, 'longitude' => 124.849943],
            ['kecamatan' => $tomohonTengah, 'nama' => 'MataniSatu', 'latitude' => 1.31505, 'longitude' => 124.860658],
            ['kecamatan' => $tomohonTengah, 'nama' => 'MataniTiga', 'latitude' => 1.315167, 'longitude' => 124.8399],
            ['kecamatan' => $tomohonTengah, 'nama' => 'TaleteDua', 'latitude' => 1.339967, 'longitude' => 124.848211],
            ['kecamatan' => $tomohonTengah, 'nama' => 'TaleteSatu', 'latitude' => 1.332973, 'longitude' => 124.84728],

            // TomohonTimur (5 kelurahan)
            ['kecamatan' => $tomohonTimur, 'nama' => 'Kumelembuai', 'latitude' => 1.351538, 'longitude' => 124.878563],
            ['kecamatan' => $tomohonTimur, 'nama' => 'PaslatenDua', 'latitude' => 1.323073, 'longitude' => 124.851636],
            ['kecamatan' => $tomohonTimur, 'nama' => 'PaslatenSatu', 'latitude' => 1.334262, 'longitude' => 124.852385],
            ['kecamatan' => $tomohonTimur, 'nama' => 'Rurukan', 'latitude' => 1.345911, 'longitude' => 124.870889],
            ['kecamatan' => $tomohonTimur, 'nama' => 'RurukanSatu', 'latitude' => 1.340836, 'longitude' => 124.882164],

            // TomohonUtara (11 kelurahan)
            ['kecamatan' => $tomohonUtara, 'nama' => 'Kakaskasen', 'latitude' => 1.34186, 'longitude' => 124.83962],
            ['kecamatan' => $tomohonUtara, 'nama' => 'KakaskasenDua', 'latitude' => 1.353256, 'longitude' => 124.825489],
            ['kecamatan' => $tomohonUtara, 'nama' => 'KakaskasenSatu', 'latitude' => 1.357457, 'longitude' => 124.822714],
            ['kecamatan' => $tomohonUtara, 'nama' => 'KakaskasenTiga', 'latitude' => 1.3475, 'longitude' => 124.822375],
            ['kecamatan' => $tomohonUtara, 'nama' => 'Kayawu', 'latitude' => 1.337864, 'longitude' => 124.796473],
            ['kecamatan' => $tomohonUtara, 'nama' => 'Kinilow', 'latitude' => 1.367157, 'longitude' => 124.827471],
            ['kecamatan' => $tomohonUtara, 'nama' => 'KinilowSatu', 'latitude' => 1.361638, 'longitude' => 124.833275],
            ['kecamatan' => $tomohonUtara, 'nama' => 'TinoorDua', 'latitude' => 1.394385, 'longitude' => 124.826846],
            ['kecamatan' => $tomohonUtara, 'nama' => 'TinoorSatu', 'latitude' => 1.37959, 'longitude' => 124.82591],
            ['kecamatan' => $tomohonUtara, 'nama' => 'Wailan', 'latitude' => 1.340175, 'longitude' => 124.810588],
        ];

        foreach ($kelurahans as $kelurahan) {
            $kecamatan = $kelurahan['kecamatan'];
            unset($kelurahan['kecamatan']);

            $slug = Str::slug($kelurahan['nama']);
            $kelurahan['slug'] = $slug;
            $kelurahan['kecamatan_id'] = $kecamatan->id;

            Kelurahan::updateOrCreate(
                ['kecamatan_id' => $kecamatan->id, 'nama' => $kelurahan['nama']],
                $kelurahan
            );
        }
    }
}
