<?php

namespace Database\Seeders;

use App\Models\Aksesibilitas;
use App\Models\Kelurahan;
use Illuminate\Database\Seeder;

class AksesibilitasSeeder extends Seeder
{
    public function run(): void
    {
        // Data aksesibilitas jalan per kelurahan
        $aksesibilitasData = [
            // Tomohon Selatan
            ['kelurahan' => 'Talete Satu', 'panjang_jalan_km' => 8.5, 'kondisi' => 'baik', 'keterangan' => 'Jalan utama beraspal dengan lebar 8 meter'],
            ['kelurahan' => 'Talete Dua', 'panjang_jalan_km' => 6.2, 'kondisi' => 'baik', 'keterangan' => 'Jalan aspal dengan drainase baik'],
            ['kelurahan' => 'Kampung Melayu', 'panjang_jalan_km' => 5.8, 'kondisi' => 'sedang', 'keterangan' => 'Jalan beraspal sebagian sudah mengalami kerusakan ringan'],
            ['kelurahan' => 'Tounelarate', 'panjang_jalan_km' => 4.5, 'kondisi' => 'sedang', 'keterangan' => 'Jalan beraspal dengan beberapa titik kerusakan'],
            ['kelurahan' => 'Pinasungkulan', 'panjang_jalan_km' => 5.2, 'kondisi' => 'baik', 'keterangan' => 'Jalan utama dalam kondisi baik'],
            ['kelurahan' => 'Motoai', 'panjang_jalan_km' => 3.8, 'kondisi' => 'rusak', 'keterangan' => 'Jalan berbatu dengan beberapa kerusakan berat'],
            ['kelurahan' => 'Rurukan', 'panjang_jalan_km' => 4.2, 'kondisi' => 'sedang', 'keterangan' => 'Jalan sempit dengan kontur berbukit'],
            ['kelurahan' => 'Rurukan Dua', 'panjang_jalan_km' => 3.5, 'kondisi' => 'rusak', 'keterangan' => 'Jalan tanah dan berbatu yang sulit dilalui kendaraan besar'],

            // Tomohon Tengah
            ['kelurahan' => 'Tomohon', 'panjang_jalan_km' => 12.5, 'kondisi' => 'baik', 'keterangan' => 'Jalan protokol dengan trotoar dan lampu jalan'],
            ['kelurahan' => 'Tondano', 'panjang_jalan_km' => 10.2, 'kondisi' => 'baik', 'keterangan' => 'Jalan utama beraspal dengan marka jelas'],
            ['kelurahan' => 'Woloan Satu', 'panjang_jalan_km' => 7.8, 'kondisi' => 'baik', 'keterangan' => 'Jalan aspal lebar 6 meter'],
            ['kelurahan' => 'Woloan Dua', 'panjang_jalan_km' => 6.5, 'kondisi' => 'baik', 'keterangan' => 'Jalan beraspal dengan drainase lengkap'],
            ['kelurahan' => 'Woloan Tiga', 'panjang_jalan_km' => 5.8, 'kondisi' => 'sedang', 'keterangan' => 'Jalan campuran aspal dan beton'],
            ['kelurahan' => 'Kolongan', 'panjang_jalan_km' => 6.2, 'kondisi' => 'baik', 'keterangan' => 'Jalan beraspal dalam kondisi baik'],
            ['kelurahan' => 'Kimatete', 'panjang_jalan_km' => 5.5, 'kondisi' => 'baik', 'keterangan' => 'Jalan utama beraspal'],
            ['kelurahan' => 'Paslaten Satu', 'panjang_jalan_km' => 6.8, 'kondisi' => 'sedang', 'keterangan' => 'Jalan beraspal dengan beberapa lubang'],

            // Tomohon Utara
            ['kelurahan' => 'Lahendong', 'panjang_jalan_km' => 9.5, 'kondisi' => 'baik', 'keterangan' => 'Jalan wisata dengan pemandangan indah'],
            ['kelurahan' => 'Lahendong Satu', 'panjang_jalan_km' => 7.2, 'kondisi' => 'baik', 'keterangan' => 'Jalan beraspal ke area penginapan'],
            ['kelurahan' => 'Lahendong Dua', 'panjang_jalan_km' => 5.5, 'kondisi' => 'sedang', 'keterangan' => 'Jalan sempit dengan tikungan tajam'],
            ['kelurahan' => 'SULUT', 'panjang_jalan_km' => 8.8, 'kondisi' => 'baik', 'keterangan' => 'Jalan utama ke arah bitung'],
            ['kelurahan' => 'Kakarias', 'panjang_jalan_km' => 6.2, 'kondisi' => 'sedang', 'keterangan' => 'Jalan beraspal dengan perbaikan berkala'],
            ['kelurahan' => 'Tumatangtang', 'panjang_jalan_km' => 5.8, 'kondisi' => 'sedang', 'keterangan' => 'Jalan dengan kontur berbukit'],
            ['kelurahan' => 'Tondansawah', 'panjang_jalan_km' => 4.5, 'kondisi' => 'rusak', 'keterangan' => 'Jalan rusak berat di beberapa segmen'],

            // Tomohon Barat
            ['kelurahan' => 'Ranowangko', 'panjang_jalan_km' => 8.2, 'kondisi' => 'baik', 'keterangan' => 'Jalan utama dengan fasilitas lengkap'],
            ['kelurahan' => 'Ranowangko Satu', 'panjang_jalan_km' => 6.5, 'kondisi' => 'baik', 'keterangan' => 'Jalan aspal ke area wisata'],
            ['kelurahan' => 'Ranowangko Dua', 'panjang_jalan_km' => 5.2, 'kondisi' => 'sedang', 'keterangan' => 'Jalan sempit dengan median berbatu'],
            ['kelurahan' => 'Kinilow', 'panjang_jalan_km' => 7.8, 'kondisi' => 'baik', 'keterangan' => 'Jalan wisata ke Danau Linow'],
            ['kelurahan' => 'Kinilow Satu', 'panjang_jalan_km' => 5.5, 'kondisi' => 'sedang', 'keterangan' => 'Jalan beraspal dengan med-an berlubang'],
            ['kelurahan' => 'Wawai', 'panjang_jalan_km' => 4.8, 'kondisi' => 'rusak', 'keterangan' => 'Jalan rusak di beberapa titik'],

            // Tomohon Timur
            ['kelurahan' => 'Pangolombian', 'panjang_jalan_km' => 6.8, 'kondisi' => 'sedang', 'keterangan' => 'Jalan beraspal dengan kontur perbukitan'],
            ['kelurahan' => 'Pangolombian Satu', 'panjang_jalan_km' => 5.2, 'kondisi' => 'sedang', 'keterangan' => 'Jalan sempit dengan pemandangan indah'],
            ['kelurahan' => 'Kayuwatu', 'panjang_jalan_km' => 8.5, 'kondisi' => 'baik', 'keterangan' => 'Jalan trans Sulawesi dalam kondisi baik'],
            ['kelurahan' => 'Kayuwatu Satu', 'panjang_jalan_km' => 6.2, 'kondisi' => 'baik', 'keterangan' => 'Jalan beraspal ke area pertanian'],
            ['kelurahan' => 'Kota Batu', 'panjang_jalan_km' => 9.5, 'kondisi' => 'baik', 'keterangan' => 'Jalan utama dengan pemandangan kawah'],
            ['kelurahan' => 'Kota Batu Satu', 'panjang_jalan_km' => 7.2, 'kondisi' => 'baik', 'keterangan' => 'Jalan wisata ke puncak'],
        ];

        foreach ($aksesibilitasData as $data) {
            $kelurahan = Kelurahan::where('nama', $data['kelurahan'])->first();
            if (! $kelurahan) {
                continue;
            }

            Aksesibilitas::updateOrCreate(
                ['kelurahan_id' => $kelurahan->id],
                [
                    'panjang_jalan_km' => $data['panjang_jalan_km'],
                    'kondisi' => $data['kondisi'],
                    'keterangan' => $data['keterangan'] ?? null,
                ]
            );
        }
    }
}
