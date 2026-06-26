<?php

namespace Database\Seeders;

use App\Models\FasilitasPendukung;
use App\Models\Kelurahan;
use Illuminate\Database\Seeder;

class FasilitasPendukungSeeder extends Seeder
{
    public function run(): void
    {
        $fasilitass = [
            // Hotels - Tomohon Tengah (pusat kota)
            ['kelurahan' => 'Tomohon', 'nama' => 'Hotel Tomohon', 'jenis' => 'hotel', 'latitude' => 1.3234, 'longitude' => 124.8390, 'alamat' => 'Jl. Sudirman No. 1', 'kontak' => '0431-123456'],
            ['kelurahan' => 'Tomohon', 'nama' => 'Hotel Massie', 'jenis' => 'hotel', 'latitude' => 1.3245, 'longitude' => 124.8389, 'alamat' => 'Jl. Sukarno No. 12', 'kontak' => '0431-234567'],
            ['kelurahan' => 'Tomohon', 'nama' => 'oyo Premium Tomohon', 'jenis' => 'hotel', 'latitude' => 1.3256, 'longitude' => 124.8388, 'alamat' => 'Jl. Piere Tendean', 'kontak' => '0431-345678'],
            ['kelurahan' => 'Tondano', 'nama' => 'Hotel Marian', 'jenis' => 'hotel', 'latitude' => 1.3256, 'longitude' => 124.8367, 'alamat' => 'Jl. Tondano No. 8', 'kontak' => '0431-456789'],

            // Hotels - Tomohon Utara (area wisata)
            ['kelurahan' => 'Lahendong', 'nama' => 'dVariasi Guest House', 'jenis' => 'guest_house', 'latitude' => 1.3578, 'longitude' => 124.8223, 'alamat' => 'Jl. Wisata Lahendong', 'kontak' => '0431-567890'],
            ['kelurahan' => 'Lahendong Satu', 'nama' => 'Green Hill Homestay', 'jenis' => 'homestay', 'latitude' => 1.3590, 'longitude' => 124.8201, 'alamat' => 'Dusun Linow', 'kontak' => '0431-678901'],
            ['kelurahan' => 'Kakarias', 'nama' => 'Kakarias Cottage', 'jenis' => 'guest_house', 'latitude' => 1.3523, 'longitude' => 124.8278, 'alamat' => 'Jl. Raya Kakarias', 'kontak' => '0431-789012'],

            // Hotels - Tomohon Barat
            ['kelurahan' => 'Kinilow', 'nama' => 'Danau Linow Hotel', 'jenis' => 'hotel', 'latitude' => 1.3423, 'longitude' => 124.8012, 'alamat' => 'Jl. Danau Linow', 'kontak' => '0431-890123'],
            ['kelurahan' => 'Kinilow Satu', 'nama' => 'Puncak Homestay', 'jenis' => 'homestay', 'latitude' => 1.3390, 'longitude' => 124.8056, 'alamat' => 'Dusun Kinilow', 'kontak' => '0431-901234'],

            // Hotels - Tomohon Timur
            ['kelurahan' => 'Kota Batu', 'nama' => 'Kota Batu Resort', 'jenis' => 'hotel', 'latitude' => 1.3345, 'longitude' => 124.8612, 'alamat' => 'Jl. Kahar Depei', 'kontak' => '0431-012345'],
            ['kelurahan' => 'Kota Batu', 'nama' => 'Bukit Barisan Hotel', 'jenis' => 'hotel', 'latitude' => 1.3334, 'longitude' => 124.8623, 'alamat' => 'Jl. Puncak Kota Batu', 'kontak' => '0431-112233'],
            ['kelurahan' => 'Kayuwatu', 'nama' => 'Kayuwatu Guest House', 'jenis' => 'guest_house', 'latitude' => 1.3389, 'longitude' => 124.8656, 'alamat' => 'Jl. Trans Sulawesi', 'kontak' => '0431-223344'],

            // Hotels - Tomohon Selatan
            ['kelurahan' => 'Talete Satu', 'nama' => 'Talete Inn', 'jenis' => 'hotel', 'latitude' => 1.3101, 'longitude' => 124.8412, 'alamat' => 'Jl. Talete No. 5', 'kontak' => '0431-334455'],
            ['kelurahan' => 'Talete Dua', 'nama' => 'Pinasungkulan Hotel', 'jenis' => 'hotel', 'latitude' => 1.3123, 'longitude' => 124.8445, 'alamat' => 'Jl. Pinasungkulan', 'kontak' => '0431-445566'],

            // Restorans
            ['kelurahan' => 'Tomohon', 'nama' => 'Rumah Makan Sinar Minahasa', 'jenis' => 'restoran', 'latitude' => 1.3245, 'longitude' => 124.8378, 'alamat' => 'Jl. Sudirman No. 25', 'kontak' => '0431-556677'],
            ['kelurahan' => 'Tomohon', 'nama' => 'RM Cendarua', 'jenis' => 'restoran', 'latitude' => 1.3256, 'longitude' => 124.8367, 'alamat' => 'Jl. Piere Tendean', 'kontak' => '0431-667788'],
            ['kelurahan' => 'Tondano', 'nama' => 'RM Amossa', 'jenis' => 'restoran', 'latitude' => 1.3267, 'longitude' => 124.8356, 'alamat' => 'Jl. Tondano', 'kontak' => '0431-778899'],
            ['kelurahan' => 'Woloan Satu', 'nama' => 'Rumah Makan Tinombala', 'jenis' => 'restoran', 'latitude' => 1.3278, 'longitude' => 124.8345, 'alamat' => 'Jl. Woloan', 'kontak' => '0431-889900'],
            ['kelurahan' => 'Kolongan', 'nama' => 'D\'Corner Restoran', 'jenis' => 'restoran', 'latitude' => 1.3267, 'longitude' => 124.8312, 'alamat' => 'Jl. Kolongan', 'kontak' => '0431-990011'],
            ['kelurahan' => 'Paslaten Satu', 'nama' => 'RM Sari Laut', 'jenis' => 'restoran', 'latitude' => 1.3223, 'longitude' => 124.8356, 'alamat' => 'Jl. Paslaten', 'kontak' => '0431-001122'],

            // Restorans - Utara
            ['kelurahan' => 'Lahendong', 'nama' => 'Warung Kopi Lahendong', 'jenis' => 'restoran', 'latitude' => 1.3589, 'longitude' => 124.8212, 'alamat' => 'Dusun Linow', 'kontak' => '0431-112233'],
            ['kelurahan' => 'Lahendong Satu', 'nama' => 'T House Restaurant', 'jenis' => 'restoran', 'latitude' => 1.3601, 'longitude' => 124.8190, 'alamat' => 'Jl. Wisata', 'kontak' => '0431-223344'],
            ['kelurahan' => 'SULUT', 'nama' => 'RM Nusantara', 'jenis' => 'restoran', 'latitude' => 1.3545, 'longitude' => 124.8256, 'alamat' => 'Jl. Utama', 'kontak' => '0431-334455'],
            ['kelurahan' => 'Tumatangtang', 'nama' => 'Warung Tumatangtang', 'jenis' => 'restoran', 'latitude' => 1.3501, 'longitude' => 124.8301, 'alamat' => 'Jl. Tumatangtang', 'kontak' => '0431-445566'],

            // Restorans - Barat
            ['kelurahan' => 'Ranowangko', 'nama' => 'RM Ranowangko Asli', 'jenis' => 'restoran', 'latitude' => 1.3445, 'longitude' => 124.8012, 'alamat' => 'Jl. Ranowangko', 'kontak' => '0431-556677'],
            ['kelurahan' => 'Ranowangko Satu', 'nama' => 'Tinombala Restaurant', 'jenis' => 'restoran', 'latitude' => 1.3456, 'longitude' => 124.7990, 'alamat' => 'Jl. Puncak Ranowangko', 'kontak' => '0431-667788'],
            ['kelurahan' => 'Kinilow', 'nama' => 'D\'Corner Resto', 'jenis' => 'restoran', 'latitude' => 1.3434, 'longitude' => 124.8023, 'alamat' => 'Jl. Danau Linow', 'kontak' => '0431-778899'],
            ['kelurahan' => 'Wawai', 'nama' => 'Warung Wawai', 'jenis' => 'restoran', 'latitude' => 1.3367, 'longitude' => 124.8078, 'alamat' => 'Jl. Wawai', 'kontak' => '0431-889900'],

            // Restorans - Timur
            ['kelurahan' => 'Pangolombian', 'nama' => 'RM Pangolombian', 'jenis' => 'restoran', 'latitude' => 1.3412, 'longitude' => 124.8678, 'alamat' => 'Jl. Pangolombian', 'kontak' => '0431-990011'],
            ['kelurahan' => 'Kota Batu', 'nama' => 'Puncak Cafe', 'jenis' => 'cafe', 'latitude' => 1.3356, 'longitude' => 124.8601, 'alamat' => 'Jl. Puncak Kota Batu', 'kontak' => '0431-001122'],
            ['kelurahan' => 'Kayuwatu', 'nama' => 'Kayu Mas Cafe', 'jenis' => 'cafe', 'latitude' => 1.3401, 'longitude' => 124.8645, 'alamat' => 'Jl. Trans Sulawesi', 'kontak' => '0431-112233'],

            // Restorans - Selatan
            ['kelurahan' => 'Talete Satu', 'nama' => 'RM Talete', 'jenis' => 'restoran', 'latitude' => 1.3112, 'longitude' => 124.8412, 'alamat' => 'Jl. Talete', 'kontak' => '0431-223344'],
            ['kelurahan' => 'Kampung Melayu', 'nama' => 'Kedai Kopi Melayu', 'jenis' => 'cafe', 'latitude' => 1.3067, 'longitude' => 124.8378, 'alamat' => 'Jl. Kampung Melayu', 'kontak' => '0431-334455'],
            ['kelurahan' => 'Tounelarate', 'nama' => 'Tounelarate Resto', 'jenis' => 'restoran', 'latitude' => 1.3034, 'longitude' => 124.8401, 'alamat' => 'Jl. Tounelarate', 'kontak' => '0431-445566'],
            ['kelurahan' => 'Rurukan', 'nama' => 'RM Rurukan Hills', 'jenis' => 'restoran', 'latitude' => 1.2923, 'longitude' => 124.8434, 'alamat' => 'Jl. Rurukan', 'kontak' => '0431-556677'],

            // Cafes
            ['kelurahan' => 'Tomohon', 'nama' => 'Kopi Kenangan Tomohon', 'jenis' => 'cafe', 'latitude' => 1.3245, 'longitude' => 124.8378, 'alamat' => 'Jl. Sudirman', 'kontak' => '0431-667788'],
            ['kelurahan' => 'Tomohon', 'nama' => 'D\'Juwita Cafe', 'jenis' => 'cafe', 'latitude' => 1.3256, 'longitude' => 124.8367, 'alamat' => 'Jl. Piere Tendean', 'kontak' => '0431-778899'],
            ['kelurahan' => 'Tondano', 'nama' => 'Kedai Kopi Tondano', 'jenis' => 'cafe', 'latitude' => 1.3267, 'longitude' => 124.8356, 'alamat' => 'Jl. Tondano', 'kontak' => '0431-889900'],
            ['kelurahan' => 'Kolongan', 'nama' => 'Caffe Kolongan', 'jenis' => 'cafe', 'latitude' => 1.3278, 'longitude' => 124.8301, 'alamat' => 'Jl. Kolongan', 'kontak' => '0431-990011'],

            // Guest Houses - various
            ['kelurahan' => 'Woloan Dua', 'nama' => 'Woloan Guest House', 'jenis' => 'guest_house', 'latitude' => 1.3312, 'longitude' => 124.8323, 'alamat' => 'Jl. Woloan', 'kontak' => '0431-001122'],
            ['kelurahan' => 'Woloan Tiga', 'nama' => 'Hill View Guest House', 'jenis' => 'guest_house', 'latitude' => 1.3289, 'longitude' => 124.8301, 'alamat' => 'Jl. Woloan Tiga', 'kontak' => '0431-112233'],
            ['kelurahan' => 'Kimatete', 'nama' => 'Kimatete Homestay', 'jenis' => 'homestay', 'latitude' => 1.3245, 'longitude' => 124.8323, 'alamat' => 'Jl. Kimatete', 'kontak' => '0431-223344'],

            // Homestays - lebih banyak di area wisata
            ['kelurahan' => 'Lahendong Dua', 'nama' => 'Linow Valley Homestay', 'jenis' => 'homestay', 'latitude' => 1.3623, 'longitude' => 124.8178, 'alamat' => 'Dusun Linow', 'kontak' => '0431-334455'],
            ['kelurahan' => 'Tondansawah', 'nama' => 'Mountain View Homestay', 'jenis' => 'homestay', 'latitude' => 1.3478, 'longitude' => 124.8323, 'alamat' => 'Jl. Tondansawah', 'kontak' => '0431-445566'],
            ['kelurahan' => 'Ranowangko Dua', 'nama' => 'Ranowangko Hills Homestay', 'jenis' => 'homestay', 'latitude' => 1.3489, 'longitude' => 124.7967, 'alamat' => 'Jl. Ranowangko', 'kontak' => '0431-556677'],
            ['kelurahan' => 'Pangolombian Satu', 'nama' => 'Pangolombian Cottage', 'jenis' => 'homestay', 'latitude' => 1.3445, 'longitude' => 124.8690, 'alamat' => 'Jl. Pangolombian', 'kontak' => '0431-667788'],
            ['kelurahan' => 'Kota Batu Satu', 'nama' => 'Kota Batu Hilltop Homestay', 'jenis' => 'homestay', 'latitude' => 1.3334, 'longitude' => 124.8589, 'alamat' => 'Jl. Puncak', 'kontak' => '0431-778899'],
            ['kelurahan' => 'Kayuwatu Satu', 'nama' => 'Kayuwatu Organic Homestay', 'jenis' => 'homestay', 'latitude' => 1.3367, 'longitude' => 124.8634, 'alamat' => 'Jl. Kayuwatu', 'kontak' => '0431-889900'],

            // Additional cafes di area wisata
            ['kelurahan' => 'Lahendong', 'nama' => 'Bunga Cafe', 'jenis' => 'cafe', 'latitude' => 1.3589, 'longitude' => 124.8212, 'alamat' => 'Jl. Taman Bunga', 'kontak' => '0431-990011'],
            ['kelurahan' => 'Kinilow', 'nama' => 'Linow Lake Cafe', 'jenis' => 'cafe', 'latitude' => 1.3434, 'longitude' => 124.8012, 'alamat' => 'Jl. Danau Linow', 'kontak' => '0431-001122'],
            ['kelurahan' => 'Rurukan', 'nama' => 'Forest Cafe Tomohon', 'jenis' => 'cafe', 'latitude' => 1.2934, 'longitude' => 124.8445, 'alamat' => 'Jl. Rurukan', 'kontak' => '0431-112233'],
            ['kelurahan' => 'Motoai', 'nama' => 'Highland Coffee', 'jenis' => 'cafe', 'latitude' => 1.2967, 'longitude' => 124.8467, 'alamat' => 'Jl. Motoai', 'kontak' => '0431-223344'],
        ];

        foreach ($fasilitass as $data) {
            $kelurahan = Kelurahan::where('nama', $data['kelurahan'])->first();
            if (! $kelurahan) {
                continue;
            }

            FasilitasPendukung::updateOrCreate(
                [
                    'kelurahan_id' => $kelurahan->id,
                    'nama' => $data['nama'],
                    'jenis' => $data['jenis'],
                ],
                [
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                    'alamat' => $data['alamat'] ?? null,
                    'kontak' => $data['kontak'] ?? null,
                ]
            );
        }
    }
}
