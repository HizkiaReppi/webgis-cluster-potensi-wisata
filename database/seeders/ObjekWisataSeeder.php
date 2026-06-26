<?php

namespace Database\Seeders;

use App\Models\Kelurahan;
use App\Models\ObjekWisata;
use Illuminate\Database\Seeder;

class ObjekWisataSeeder extends Seeder
{
    public function run(): void
    {
        $objekWisatas = [
            // Wisata Alam - Lahendong
            ['kelurahan' => 'Lahendong', 'nama' => 'Taman Bunga Lahendong', 'kategori' => 'alam', 'latitude' => 1.3578, 'longitude' => 124.8223, 'deskripsi' => 'Taman bunga yang terkenal dengan berbagai jenis bunga endemik Sulawesi Utara. Menawarkan pemandangan Gunung Lokon dan wajah kota dari ketinggian.'],
            ['kelurahan' => 'Lahendong', 'nama' => 'Bukit Doa Tomohon', 'kategori' => 'alam', 'latitude' => 1.3590, 'longitude' => 124.8201, 'deskripsi' => 'Bukit dengan patung doa dan pemandangan spektakuler Kota Tomohon dari ketinggian.'],
            ['kelurahan' => 'Lahendong Satu', 'nama' => 'Air Terjun Mahembang', 'kategori' => 'alam', 'latitude' => 1.3612, 'longitude' => 124.8189, 'deskripsi' => 'Air terjun tersembunyi di kawasan hutan Pinamoroboban. Menawarkan kesejukan alam pegunungan.'],
            ['kelurahan' => 'Lahendong Dua', 'nama' => 'Pasar Bunga Tomohon', 'kategori' => 'alam', 'latitude' => 1.3634, 'longitude' => 124.8167, 'deskripsi' => 'Pasar bunga terbesar di Sulawesi Utara dengan berbagai jenis bunga ornamental dan tanaman hias.'],

            // Wisata Alam - Kota Batu area
            ['kelurahan' => 'Kota Batu', 'nama' => 'Puncak Gin Raps', 'kategori' => 'alam', 'latitude' => 1.3334, 'longitude' => 124.8623, 'deskripsi' => 'Spot viewing terbaik untuk menikmati matahari terbit di atas Gunung Lokon dan wajah Tomohon.'],
            ['kelurahan' => 'Kota Batu Satu', 'nama' => 'Kawahapi Tanamera', 'kategori' => 'alam', 'latitude' => 1.3312, 'longitude' => 124.8601, 'deskripsi' => 'Kawah mikro yang populer untuk fotografi dan wisata edukasi geologi.'],
            ['kelurahan' => 'Kota Batu', 'nama' => 'Agrowisata Kopi Khas Tomohon', 'kategori' => 'alam', 'latitude' => 1.3356, 'longitude' => 124.8645, 'deskripsi' => 'Kebun kopi tradisional dengan proses pengolahan kopi Liberika dan Arabika khas Tomohon.'],

            // Wisata Alam - Kinilow area
            ['kelurahan' => 'Kinilow', 'nama' => 'Danau Linow', 'kategori' => 'alam', 'latitude' => 1.3423, 'longitude' => 124.8012, 'deskripsi' => 'Danau vulkanik dengan air berwarna hijau tosca yang berubah sesuai cahaya matahari.'],
            ['kelurahan' => 'Kinilow Satu', 'nama' => 'Air Terjun Rainbou', 'kategori' => 'alam', 'latitude' => 1.3401, 'longitude' => 124.8034, 'deskripsi' => 'Air terjun bertingkat dengan kolam alami yang cocok untuk berenang.'],

            // Wisata Budaya/Religious
            ['kelurahan' => 'Tomohon', 'nama' => 'Gereja GMIM Tondano', 'kategori' => 'religious', 'latitude' => 1.3245, 'longitude' => 124.8378, 'deskripsi' => 'Gereja bersejarah dengan arsitektur kolonial Belanda yang megah.'],
            ['kelurahan' => 'Woloan Satu', 'nama' => 'Museum Linow', 'kategori' => 'budaya', 'latitude' => 1.3289, 'longitude' => 124.8334, 'deskripsi' => 'Museum yang menyimpan artefak dan benda bersejarah dari masa kolonial hingga kemerdekaan.'],
            ['kelurahan' => 'Kolongan', 'nama' => 'Sentra Kerajinan Kayu Tomohon', 'kategori' => 'budaya', 'latitude' => 1.3278, 'longitude' => 124.8301, 'deskripsi' => 'Pusat kerajinan kayu dan ukiran khas Tomohon yang terkenal di Indonesia Timur.'],

            // Wisata Alam - Rurukan
            ['kelurahan' => 'Rurukan', 'nama' => 'Taman Nasional Tangkoko', 'kategori' => 'alam', 'latitude' => 1.2912, 'longitude' => 124.8456, 'deskripsi' => 'Ekosistem hutan tropis dengan satwa endemik seperti Tarsius dan Kuskus Beruang.'],
            ['kelurahan' => 'Rurukan Dua', 'nama' => 'Situs Bersejarah Rurukan', 'kategori' => 'budaya', 'latitude' => 1.2889, 'longitude' => 124.8489, 'deskripsi' => 'Kampung tua dengan rumah-rumah adat Tone yang masih dipertahankan hingga kini.'],

            // Wisata Buatan
            ['kelurahan' => 'Talete Satu', 'nama' => 'Taman Hiburan Danmotif', 'kategori' => 'buatan', 'latitude' => 1.3101, 'longitude' => 124.8412, 'deskripsi' => 'Taman rekreasi keluarga dengan berbagai wahana dan permainan anak-anak.'],
            ['kelurahan' => 'Talete Dua', 'nama' => 'Outbound Adventure Tomohon', 'kategori' => 'buatan', 'latitude' => 1.3123, 'longitude' => 124.8445, 'deskripsi' => 'Tempat outbound dan team building dengan fasilitas lengkap di tengah alam pegunungan.'],
            ['kelurahan' => 'Pinasungkulan', 'nama' => 'Farm House Tomohon', 'kategori' => 'buatan', 'latitude' => 1.2990, 'longitude' => 124.8434, 'deskripsi' => 'Wisata agro dengan konsep farm house yang populer untuk swafoto dan belajar pertanian modern.'],

            // Religious sites
            ['kelurahan' => 'Tondano', 'nama' => 'Masjid Al-Muhajirin', 'kategori' => 'religious', 'latitude' => 1.3267, 'longitude' => 124.8356, 'deskripsi' => 'Masjid utama Kota Tomohon dengan arsitektur modern dan kapasitas besar.'],
            ['kelurahan' => 'Kakarias', 'nama' => 'Kapel Santa Maria Fatima', 'kategori' => 'religious', 'latitude' => 1.3512, 'longitude' => 124.8289, 'deskripsi' => 'Kapel Katolik dengan pemandangan gunung yang indah dan suasana damai untuk berdoa.'],

            // More alam destinations
            ['kelurahan' => 'Pangolombian', 'nama' => 'Puncak Lereng Klasafet', 'kategori' => 'alam', 'latitude' => 1.3423, 'longitude' => 124.8667, 'deskripsi' => 'Spot camping dan glamping dengan pemandangan kabut pagi yang spectacular.'],
            ['kelurahan' => 'Pangolombian Satu', 'nama' => 'Kebun Teh Rurukan', 'kategori' => 'alam', 'latitude' => 1.3445, 'longitude' => 124.8690, 'deskripsi' => 'Kebun teh organik dengan proses pengolahan tradisional dan tours edukasi.'],
            ['kelurahan' => 'Kayuwatu', 'nama' => 'Bukit Kasih Sayang', 'kategori' => 'alam', 'latitude' => 1.3401, 'longitude' => 124.8645, 'deskripsi' => 'Bukit dengan monumen simbol kasih saying antar umat beragama di Sulawesi Utara.'],

            // Tomohon Barat alam
            ['kelurahan' => 'Ranowangko', 'nama' => 'Danau Kawah Tangg', 'kategori' => 'alam', 'latitude' => 1.3445, 'longitude' => 124.8001, 'deskripsi' => 'Danau kawah dengan pemandangan Gunung Lokon yang megah.'],
            ['kelurahan' => 'Ranowangko Satu', 'nama' => 'Bukit Teletubbies Tomohon', 'kategori' => 'alam', 'latitude' => 1.3467, 'longitude' => 124.7978, 'deskripsi' => 'Hamparan padang savana hijau dengan kontur berbukit yang mengingatkan pada film Teletubbies.'],

            // More budaya
            ['kelurahan' => 'Tumatangtang', 'nama' => 'Workshop Seni Ukir Tomohon', 'kategori' => 'budaya', 'latitude' => 1.3490, 'longitude' => 124.8312, 'deskripsi' => 'Sentra workshop ukiran kayu tangan dengan master pengrajin berpengalaman.'],
            ['kelurahan' => 'Wawai', 'nama' => 'Rumah Adat Tone', 'kategori' => 'budaya', 'latitude' => 1.3378, 'longitude' => 124.8067, 'deskripsi' => 'Rumah adat Tone yang telah menjadi warisan budaya tak benda Sulawesi Utara.'],

            // Additional alam
            ['kelurahan' => 'Kampung Melayu', 'nama' => 'Taman Kota Tomohon', 'kategori' => 'alam', 'latitude' => 1.3067, 'longitude' => 124.8378, 'deskripsi' => 'Taman kota dengan fasilitas olahraga dan ruang terbuka hijau di pusat kota.'],
            ['kelurahan' => 'Tounelarate', 'nama' => 'Spot Foto Maata Borobudur', 'kategori' => 'budaya', 'latitude' => 1.3034, 'longitude' => 124.8401, 'deskripsi' => 'Replika Borobudur miniatur yang populer untuk swafoto dan edukasi.'],
            ['kelurahan' => 'Motoai', 'nama' => 'Hutan Pinamorobobotan', 'kategori' => 'alam', 'latitude' => 1.2967, 'longitude' => 124.8467, 'deskripsi' => 'Hutan pinus dengan udara sejuk dan trek hiking untuk pecinta alam.'],
            ['kelurahan' => 'SULUT', 'nama' => 'Danau Sonder', 'kategori' => 'alam', 'latitude' => 1.3556, 'longitude' => 124.8245, 'deskripsi' => 'Danau vulkanik kedua di Tomohon dengan ekosistem air tawar unik.'],

            // Religious
            ['kelurahan' => 'Tondansawah', 'nama' => 'Makam Bersejarah Tomohon', 'kategori' => 'religious', 'latitude' => 1.3489, 'longitude' => 124.8312, 'deskripsi' => 'Kompleks makam bersejarah dari era kerajaan dan masa kolonial.'],
            ['kelurahan' => 'Paslaten Satu', 'nama' => 'Vihara Dhamia', 'kategori' => 'religious', 'latitude' => 1.3212, 'longitude' => 124.8367, 'deskripsi' => 'Vihara dengan arsitektur China yang indah dan suasana tenang untuk meditasi.'],

            // Kayuwatu area
            ['kelurahan' => 'Kayuwatu Satu', 'nama' => 'Agrowisata Strawberry Tomohon', 'kategori' => 'alam', 'latitude' => 1.3378, 'longitude' => 124.8623, 'deskripsi' => 'Kebun strawberry organik yang buka untuk游客dengan layanan petik sendiri.'],

            // Woloan area
            ['kelurahan' => 'Woloan Dua', 'nama' => 'Situs Warisan Kolonial Woloan', 'kategori' => 'budaya', 'latitude' => 1.3312, 'longitude' => 124.8312, 'deskripsi' => 'Kawasan bersejarah dengan bangunan-bangunan peninggalan Belanda yang masih berdiri kokoh.'],
            ['kelurahan' => 'Woloan Tiga', 'nama' => 'Museum Etnika Tomohon', 'kategori' => 'budaya', 'latitude' => 1.3301, 'longitude' => 124.8290, 'deskripsi' => 'Museum yang menampilkan berbagai suku bangsa di Sulawesi Utara dan budayanya.'],
            ['kelurahan' => 'Kimatete', 'nama' => 'Pasar Tradisional Tomohon', 'kategori' => 'budaya', 'latitude' => 1.3256, 'longitude' => 124.8323, 'deskripsi' => 'Pasar tradisional dengan suasana khas Minahasa dan dagangan hasil bumi lokal.'],

            // Ranowangko
            ['kelurahan' => 'Ranowangko Dua', 'nama' => 'Taman Miniature Tomohon', 'kategori' => 'buatan', 'latitude' => 1.3489, 'longitude' => 124.7956, 'deskripsi' => 'Taman dengan miniature ikon-ikon wisata Tomohon dan Indonesia Timur.'],
        ];

        foreach ($objekWisatas as $data) {
            $kelurahan = Kelurahan::where('nama', $data['kelurahan'])->first();
            if (! $kelurahan) {
                continue;
            }

            ObjekWisata::updateOrCreate(
                [
                    'kelurahan_id' => $kelurahan->id,
                    'nama' => $data['nama'],
                ],
                [
                    'kategori' => $data['kategori'],
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                    'deskripsi' => $data['deskripsi'] ?? null,
                ]
            );
        }
    }
}
