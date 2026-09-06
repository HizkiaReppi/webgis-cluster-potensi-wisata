<?php

namespace App\Services;

use App\Models\ClusterResult;
use App\Models\Kelurahan;
use Illuminate\Support\Collection;

/**
 * Menyusun rekomendasi investasi per kelurahan berdasarkan hasil clustering K-Means
 * dan empat indikator dasar: nilai lahan (NJOP/NIR), daya tarik wisata,
 * kesiapan fasilitas pendukung, dan aksesibilitas jaringan jalan.
 *
 * Seluruh perhitungan bersifat relatif terhadap populasi kelurahan di Kota Tomohon
 * sehingga skor selalu dapat ditelusuri ke data sumber.
 */
class InvestmentRecommendationService
{
    /**
     * NIR pada data sumber dicatat dalam ribu rupiah per meter persegi.
     * Ubah konstanta ini bila satuan data berubah.
     */
    public const NIR_UNIT_MULTIPLIER = 1000;

    /**
     * Bobot komposit indikator (total 1.0).
     */
    private const BOBOT_INDIKATOR = [
        'nilai_lahan' => 0.30,
        'daya_tarik' => 0.30,
        'kesiapan_fasilitas' => 0.25,
        'aksesibilitas' => 0.15,
    ];

    /**
     * Porsi skor klaster K-Means terhadap skor kelayakan akhir.
     */
    private const BOBOT_KLASTER = 0.35;

    /**
     * Skor dasar tiap tingkat potensi hasil clustering.
     */
    private const SKOR_KLASTER = [
        ClusterResult::POTENSI_TINGGI => 100.0,
        ClusterResult::POTENSI_SEDANG => 65.0,
        ClusterResult::POTENSI_RENDAH => 35.0,
    ];

    /**
     * Faktor pengali kondisi jalan terhadap skor aksesibilitas.
     */
    private const FAKTOR_KONDISI_JALAN = [
        'baik' => 1.0,
        'sedang' => 0.85,
        'rusak' => 0.65,
    ];

    /**
     * Katalog sektor usaha beserta bobot kecocokan terhadap tiap indikator.
     *
     * Bobot bernilai negatif berarti indikator dibalik (nilai rendah lebih disukai),
     * misalnya harga lahan murah untuk usaha berbasis lahan luas.
     *
     * @var array<string, array{
     *     nama: string,
     *     ikon: string,
     *     ringkas: string,
     *     luas_tipikal: int,
     *     skala: string,
     *     horizon: string,
     *     bobot: array{nilai_lahan: float, daya_tarik: float, kesiapan_fasilitas: float, aksesibilitas: float}
     * }>
     */
    private const SEKTOR = [
        'hotel_resort' => [
            'nama' => 'Hotel & Resort',
            'ikon' => '🏨',
            'ringkas' => 'Akomodasi berskala menengah-atas untuk wisatawan menginap.',
            'luas_tipikal' => 2000,
            'skala' => 'Besar',
            'horizon' => 'Jangka panjang (5-10 tahun)',
            'bobot' => ['nilai_lahan' => 0.20, 'daya_tarik' => 0.35, 'kesiapan_fasilitas' => 0.20, 'aksesibilitas' => 0.25],
        ],
        'homestay' => [
            'nama' => 'Homestay & Guest House',
            'ikon' => '🏡',
            'ringkas' => 'Akomodasi berbasis rumah warga dengan modal terjangkau.',
            'luas_tipikal' => 300,
            'skala' => 'Kecil',
            'horizon' => 'Jangka pendek (1-3 tahun)',
            'bobot' => ['nilai_lahan' => -0.25, 'daya_tarik' => 0.40, 'kesiapan_fasilitas' => 0.10, 'aksesibilitas' => 0.25],
        ],
        'resto_cafe' => [
            'nama' => 'Restoran & Kafe Panorama',
            'ikon' => '☕',
            'ringkas' => 'Kuliner dan kafe yang memanfaatkan arus kunjungan harian.',
            'luas_tipikal' => 500,
            'skala' => 'Menengah',
            'horizon' => 'Jangka pendek (1-3 tahun)',
            'bobot' => ['nilai_lahan' => 0.30, 'daya_tarik' => 0.25, 'kesiapan_fasilitas' => 0.30, 'aksesibilitas' => 0.15],
        ],
        'agrowisata' => [
            'nama' => 'Agrowisata & Kebun Edukasi',
            'ikon' => '🌱',
            'ringkas' => 'Wisata pertanian, florikultura, dan edukasi berbasis lahan luas.',
            'luas_tipikal' => 5000,
            'skala' => 'Menengah',
            'horizon' => 'Jangka menengah (3-5 tahun)',
            'bobot' => ['nilai_lahan' => -0.30, 'daya_tarik' => 0.20, 'kesiapan_fasilitas' => 0.10, 'aksesibilitas' => 0.40],
        ],
        'ekowisata' => [
            'nama' => 'Ekowisata & Camping Ground',
            'ikon' => '⛺',
            'ringkas' => 'Wisata alam terbuka, glamping, dan jalur trekking.',
            'luas_tipikal' => 8000,
            'skala' => 'Menengah',
            'horizon' => 'Jangka menengah (3-5 tahun)',
            'bobot' => ['nilai_lahan' => -0.35, 'daya_tarik' => 0.30, 'kesiapan_fasilitas' => 0.05, 'aksesibilitas' => 0.30],
        ],
        'retail' => [
            'nama' => 'Ruko & Pusat Perbelanjaan',
            'ikon' => '🏪',
            'ringkas' => 'Properti komersial pada koridor bernilai ekonomi tinggi.',
            'luas_tipikal' => 400,
            'skala' => 'Menengah',
            'horizon' => 'Jangka menengah (3-5 tahun)',
            'bobot' => ['nilai_lahan' => 0.45, 'daya_tarik' => 0.10, 'kesiapan_fasilitas' => 0.30, 'aksesibilitas' => 0.15],
        ],
        'mice' => [
            'nama' => 'Venue MICE & Convention',
            'ikon' => '🎪',
            'ringkas' => 'Gedung pertemuan, pameran, dan wedding venue.',
            'luas_tipikal' => 1500,
            'skala' => 'Besar',
            'horizon' => 'Jangka panjang (5-10 tahun)',
            'bobot' => ['nilai_lahan' => 0.35, 'daya_tarik' => 0.15, 'kesiapan_fasilitas' => 0.30, 'aksesibilitas' => 0.20],
        ],
        'umkm' => [
            'nama' => 'Sentra Oleh-oleh & UMKM Kreatif',
            'ikon' => '🎁',
            'ringkas' => 'Galeri produk lokal, kuliner khas, dan kriya Minahasa.',
            'luas_tipikal' => 250,
            'skala' => 'Kecil',
            'horizon' => 'Jangka pendek (1-3 tahun)',
            'bobot' => ['nilai_lahan' => 0.20, 'daya_tarik' => 0.45, 'kesiapan_fasilitas' => 0.20, 'aksesibilitas' => 0.15],
        ],
    ];

    /**
     * Susun rekomendasi lengkap untuk satu kelurahan.
     *
     * @return array<string, mixed>
     */
    public function forKelurahan(Kelurahan $kelurahan): array
    {
        $population = $this->buildPopulation();
        $target = collect($population)->firstWhere('id', $kelurahan->id);

        if ($target === null) {
            $target = $this->extractMetrics($kelurahan->loadMissing([
                'kecamatan', 'njops', 'objekWisatas', 'fasilitasPendukungs', 'aksesibilitas', 'clusterResult',
            ]));
            $population[] = $target;
        }

        return $this->analyze($target, $population);
    }

    /**
     * Ambil metrik seluruh kelurahan sebagai populasi pembanding.
     *
     * @return array<int, array<string, mixed>>
     */
    public function buildPopulation(): array
    {
        return Kelurahan::with([
            'kecamatan',
            'njops',
            'objekWisatas',
            'fasilitasPendukungs',
            'aksesibilitas',
            'clusterResult',
        ])
            ->get()
            ->map(fn (Kelurahan $kelurahan) => $this->extractMetrics($kelurahan))
            ->all();
    }

    /**
     * Ubah satu model kelurahan menjadi baris metrik mentah.
     *
     * @return array<string, mixed>
     */
    private function extractMetrics(Kelurahan $kelurahan): array
    {
        $wisatas = $kelurahan->objekWisatas;
        $fasilitas = $kelurahan->fasilitasPendukungs;
        $cluster = $kelurahan->clusterResult;

        return [
            'id' => $kelurahan->id,
            'nama' => $kelurahan->nama,
            'slug' => $kelurahan->slug,
            'kecamatan' => $kelurahan->kecamatan?->nama,
            'kecamatan_id' => $kelurahan->kecamatan_id,
            'latitude' => $kelurahan->latitude !== null ? (float) $kelurahan->latitude : null,
            'longitude' => $kelurahan->longitude !== null ? (float) $kelurahan->longitude : null,
            'njop' => (float) ($kelurahan->njops->avg('nir') ?? 0),
            'njop_zona' => $kelurahan->njops
                ->groupBy('zona')
                ->map(fn (Collection $rows) => (float) $rows->avg('nir'))
                ->all(),
            'wisata_count' => $wisatas->count(),
            'fasilitas_count' => $fasilitas->count(),
            'panjang_jalan' => (float) ($kelurahan->aksesibilitas?->panjang_jalan_km ?? 0),
            'kondisi_jalan' => $kelurahan->aksesibilitas?->kondisi ?? 'baik',
            'kondisi_jalan_label' => $kelurahan->aksesibilitas?->kondisi_label ?? '-',
            'keterangan_jalan' => $kelurahan->aksesibilitas?->keterangan,
            'wisata_kategori' => $wisatas
                ->groupBy(fn ($wisata) => strtolower((string) $wisata->kategori))
                ->map(fn (Collection $rows) => $rows->count())
                ->all(),
            'fasilitas_jenis' => $fasilitas
                ->groupBy(fn ($item) => strtolower((string) $item->jenis))
                ->map(fn (Collection $rows) => $rows->count())
                ->all(),
            'wisatas' => $wisatas->map(fn ($wisata) => [
                'nama' => $wisata->nama,
                'kategori' => $wisata->kategori,
                'latitude' => $wisata->latitude !== null ? (float) $wisata->latitude : null,
                'longitude' => $wisata->longitude !== null ? (float) $wisata->longitude : null,
            ])->values()->all(),
            'fasilitas' => $fasilitas->map(fn ($item) => [
                'nama' => $item->nama,
                'jenis' => $item->jenis,
                'jenis_label' => $item->jenis_label,
                'ikon' => $item->icon,
            ])->values()->all(),
            'potensi' => $cluster?->potensi,
            'cluster_number' => $cluster?->cluster_number,
        ];
    }

    /**
     * Inti analisis. Murni perhitungan, tanpa akses database, agar mudah diuji.
     *
     * @param  array<string, mixed>  $target
     * @param  array<int, array<string, mixed>>  $population
     * @return array<string, mixed>
     */
    public function analyze(array $target, array $population): array
    {
        // Dihitung sekali lalu dipakai bersama, agar skor dan peringkat di sini
        // selalu identik dengan yang dihasilkan rankAll().
        $skorPopulasi = $this->hitungSkorPopulasi($population);

        $indikator = $this->buildIndikator($target, $population);
        $skor = $this->buildSkor($target, $population, $skorPopulasi);
        $sektor = $this->buildSektor($target, $indikator);
        $benchmark = $this->buildBenchmark($target, $population);

        return [
            'kelurahan' => [
                'id' => $target['id'] ?? null,
                'nama' => $target['nama'] ?? '-',
                'slug' => $target['slug'] ?? null,
                'kecamatan' => $target['kecamatan'] ?? '-',
                'latitude' => $target['latitude'] ?? null,
                'longitude' => $target['longitude'] ?? null,
            ],
            'klaster' => $this->buildKlaster($target),
            'skor' => $skor,
            'indikator' => $indikator,
            'ringkasan' => $this->buildRingkasan($target, $indikator, $skor, $sektor),
            'sektor' => $sektor,
            'kekuatan' => $this->buildKekuatan($target, $indikator, $benchmark),
            'peluang' => $this->buildPeluang($target, $indikator, $benchmark),
            'risiko' => $this->buildRisiko($target, $indikator, $benchmark),
            'langkah' => $this->buildLangkah($target, $indikator, $sektor),
            'benchmark' => $benchmark,
            'biaya_lahan' => $this->buildBiayaLahan($target),
            'pembanding' => $this->buildPembanding($target, $population),
            'aset' => [
                'wisata' => $target['wisatas'] ?? [],
                'fasilitas' => $target['fasilitas'] ?? [],
            ],
            'metodologi' => $this->buildMetodologi(),
        ];
    }

    /**
     * Skor 0-100 untuk empat indikator dasar beserta peringkat dan interpretasinya.
     *
     * @param  array<string, mixed>  $target
     * @param  array<int, array<string, mixed>>  $population
     * @return array<int, array<string, mixed>>
     */
    private function buildIndikator(array $target, array $population): array
    {
        $total = count($population);

        $njopSkor = $this->minMaxScore($target['njop'], array_column($population, 'njop'));
        $wisataSkor = $this->minMaxScore($target['wisata_count'], array_column($population, 'wisata_count'));
        $fasilitasSkor = $this->minMaxScore($target['fasilitas_count'], array_column($population, 'fasilitas_count'));
        $jalanSkor = $this->minMaxScore($target['panjang_jalan'], array_column($population, 'panjang_jalan'))
            * (self::FAKTOR_KONDISI_JALAN[$target['kondisi_jalan'] ?? 'baik'] ?? 1.0);

        return [
            [
                'kode' => 'nilai_lahan',
                'label' => 'Nilai Lahan (NJOP/NIR)',
                'deskripsi' => 'Indikator kekuatan ekonomi dan nilai pasar lahan.',
                'nilai' => round((float) $target['njop'], 2),
                'satuan' => 'NIR',
                'nilai_format' => $this->formatRupiah($target['njop'] * self::NIR_UNIT_MULTIPLIER).'/m²',
                'skor' => round($njopSkor, 1),
                'bobot' => self::BOBOT_INDIKATOR['nilai_lahan'],
                'peringkat' => $this->rankOf($target['njop'], array_column($population, 'njop')),
                'dari' => $total,
                'warna' => '#1565C0',
                'interpretasi' => $this->interpretasiNilaiLahan($njopSkor),
            ],
            [
                'kode' => 'daya_tarik',
                'label' => 'Daya Tarik Wisata',
                'deskripsi' => 'Jumlah objek wisata sebagai magnet kunjungan.',
                'nilai' => (int) $target['wisata_count'],
                'satuan' => 'objek',
                'nilai_format' => $target['wisata_count'].' objek wisata',
                'skor' => round($wisataSkor, 1),
                'bobot' => self::BOBOT_INDIKATOR['daya_tarik'],
                'peringkat' => $this->rankOf($target['wisata_count'], array_column($population, 'wisata_count')),
                'dari' => $total,
                'warna' => '#2E7D32',
                'interpretasi' => $this->interpretasiDayaTarik($target, $wisataSkor),
            ],
            [
                'kode' => 'kesiapan_fasilitas',
                'label' => 'Kesiapan Fasilitas',
                'deskripsi' => 'Ketersediaan hotel, restoran, kafe, dan penginapan.',
                'nilai' => (int) $target['fasilitas_count'],
                'satuan' => 'unit',
                'nilai_format' => $target['fasilitas_count'].' unit fasilitas',
                'skor' => round($fasilitasSkor, 1),
                'bobot' => self::BOBOT_INDIKATOR['kesiapan_fasilitas'],
                'peringkat' => $this->rankOf($target['fasilitas_count'], array_column($population, 'fasilitas_count')),
                'dari' => $total,
                'warna' => '#F9A825',
                'interpretasi' => $this->interpretasiFasilitas($target, $fasilitasSkor),
            ],
            [
                'kode' => 'aksesibilitas',
                'label' => 'Aksesibilitas Jalan',
                'deskripsi' => 'Panjang jaringan jalan dan kondisi permukaannya.',
                'nilai' => round((float) $target['panjang_jalan'], 2),
                'satuan' => 'km',
                'nilai_format' => $this->formatAngka($target['panjang_jalan']).' km ('.($target['kondisi_jalan_label'] ?? '-').')',
                'skor' => round($jalanSkor, 1),
                'bobot' => self::BOBOT_INDIKATOR['aksesibilitas'],
                'peringkat' => $this->rankOf($target['panjang_jalan'], array_column($population, 'panjang_jalan')),
                'dari' => $total,
                'warna' => '#7C3AED',
                'interpretasi' => $this->interpretasiAksesibilitas($target, $jalanSkor),
            ],
        ];
    }

    /**
     * Gabungkan skor klaster dan skor komposit indikator menjadi skor kelayakan.
     *
     * @param  array<string, mixed>  $target
     * @param  array<int, array<string, mixed>>  $indikator
     * @param  array<int, array<string, mixed>>  $population
     * @return array<string, mixed>
     */
    private function buildSkor(array $target, array $population, array $skorPopulasi): array
    {
        $milikTarget = null;
        foreach ($skorPopulasi as $item) {
            if ($item['baris']['id'] === ($target['id'] ?? null)) {
                $milikTarget = $item;
                break;
            }
        }

        // Kelurahan di luar populasi (misalnya belum punya hasil clustering) dihitung tersendiri.
        $milikTarget ??= $this->hitungSkorPopulasi([$target])[0];

        $komposit = $milikTarget['skor_komposit'];
        $klaster = $milikTarget['skor_klaster'];
        $total = $milikTarget['skor_total'];

        $peringkat = 1;
        foreach ($skorPopulasi as $item) {
            if ($item['skor_total'] > $total + 0.0001) {
                $peringkat++;
            }
        }

        return [
            'total' => round($total, 1),
            'komposit_indikator' => round($komposit, 1),
            'skor_klaster' => round($klaster, 1),
            'bobot_klaster' => self::BOBOT_KLASTER,
            'grade' => $this->grade($total),
            'label' => $this->labelKelayakan($total),
            'warna' => $this->warnaSkor($total),
            'peringkat' => $peringkat,
            'dari' => count($population),
            'persentil' => count($population) > 1
                ? (int) round((1 - (($peringkat - 1) / (count($population) - 1))) * 100)
                : 100,
        ];
    }

    /**
     * Hitung skor indikator, komposit, dan skor total untuk setiap kelurahan
     * dalam satu lintasan. Menjadi dasar bersama bagi pemeringkatan dan halaman peringkat.
     *
     * @param  array<int, array<string, mixed>>  $population
     * @return array<int, array<string, mixed>>
     */
    private function hitungSkorPopulasi(array $population): array
    {
        // Rentang tiap fitur dihitung sekali saja.
        $rentang = [];
        foreach (['njop', 'wisata_count', 'fasilitas_count', 'panjang_jalan'] as $fitur) {
            $nilai = array_column($population, $fitur);
            $rentang[$fitur] = ['min' => min($nilai), 'max' => max($nilai)];
        }

        $skala = function (string $fitur, float|int $nilai) use ($rentang): float {
            $min = $rentang[$fitur]['min'];
            $max = $rentang[$fitur]['max'];

            if ($max - $min == 0) {
                return 50.0;
            }

            return (($nilai - $min) / ($max - $min)) * 100;
        };

        $hasil = [];

        foreach ($population as $baris) {
            $indikator = [
                'nilai_lahan' => $skala('njop', $baris['njop']),
                'daya_tarik' => $skala('wisata_count', $baris['wisata_count']),
                'kesiapan_fasilitas' => $skala('fasilitas_count', $baris['fasilitas_count']),
                'aksesibilitas' => $skala('panjang_jalan', $baris['panjang_jalan'])
                    * (self::FAKTOR_KONDISI_JALAN[$baris['kondisi_jalan'] ?? 'baik'] ?? 1.0),
            ];

            $komposit = 0.0;
            foreach ($indikator as $kode => $nilai) {
                $komposit += (self::BOBOT_INDIKATOR[$kode] ?? 0) * $nilai;
            }

            $potensi = $baris['potensi'] ?? null;
            $skorKlaster = self::SKOR_KLASTER[$potensi] ?? 0.0;
            $total = $potensi === null
                ? $komposit
                : (self::BOBOT_KLASTER * $skorKlaster) + ((1 - self::BOBOT_KLASTER) * $komposit);

            $hasil[] = [
                'baris' => $baris,
                'indikator' => $indikator,
                'skor_komposit' => $komposit,
                'skor_klaster' => $skorKlaster,
                'skor_total' => $total,
            ];
        }

        return $hasil;
    }

    /**
     * Peringkat lengkap seluruh kelurahan, siap dipakai halaman peringkat dan pembandingan.
     *
     * @param  array<int, array<string, mixed>>|null  $population  Isi bila populasi sudah dimuat sebelumnya.
     * @return array<int, array<string, mixed>>
     */
    public function rankAll(?array $population = null): array
    {
        $population ??= $this->buildPopulation();
        $dihitung = $this->hitungSkorPopulasi($population);

        // Urutkan menurun berdasarkan skor total, lalu tetapkan peringkat.
        usort($dihitung, fn (array $a, array $b) => $b['skor_total'] <=> $a['skor_total']);

        $jumlah = count($dihitung);
        $peringkat = [];
        $posisi = 0;
        $skorSebelumnya = null;
        $posisiSebelumnya = 1;

        foreach ($dihitung as $urutan => $item) {
            $baris = $item['baris'];
            $total = $item['skor_total'];

            // Data sudah terurut menurun; skor kembar berbagi peringkat yang sama.
            $posisi++;
            if ($skorSebelumnya !== null && abs($skorSebelumnya - $total) <= 0.0001) {
                $posisiKini = $posisiSebelumnya;
            } else {
                $posisiKini = $posisi;
            }
            $skorSebelumnya = $total;
            $posisiSebelumnya = $posisiKini;
            $posisi = max($posisi, $posisiKini);

            $peringkat[] = [
                'peringkat' => $posisiKini,
                'urutan' => $urutan + 1,
                'id' => $baris['id'],
                'nama' => $baris['nama'],
                'slug' => $baris['slug'],
                'kecamatan' => $baris['kecamatan'],
                'kecamatan_id' => $baris['kecamatan_id'],
                'potensi' => $baris['potensi'],
                'potensi_label' => $baris['potensi']
                    ? (ClusterResult::potensiOptions()[$baris['potensi']] ?? $baris['potensi'])
                    : 'Belum di-cluster',
                'skor_total' => round($total, 1),
                'skor_komposit' => round($item['skor_komposit'], 1),
                'grade' => $this->grade($total),
                'label' => $this->labelKelayakan($total),
                'warna' => $this->warnaSkor($total),
                'persentil' => $jumlah > 1
                    ? (int) round((1 - (($posisiKini - 1) / ($jumlah - 1))) * 100)
                    : 100,
                'indikator' => array_map(
                    fn (float $nilai) => round($nilai, 1),
                    $item['indikator']
                ),
                'njop' => round((float) $baris['njop'], 2),
                'njop_format' => $this->formatRupiah($baris['njop'] * self::NIR_UNIT_MULTIPLIER).'/m²',
                'wisata_count' => (int) $baris['wisata_count'],
                'fasilitas_count' => (int) $baris['fasilitas_count'],
                'panjang_jalan' => round((float) $baris['panjang_jalan'], 2),
                'dari' => $jumlah,
            ];
        }

        return $peringkat;
    }

    /**
     * @param  array<int, array{kode: string, skor: float}>  $indikator
     */
    private function skorKomposit(array $indikator): float
    {
        $total = 0.0;
        foreach ($indikator as $item) {
            $total += (self::BOBOT_INDIKATOR[$item['kode']] ?? 0) * $item['skor'];
        }

        return $total;
    }

    /**
     * @param  array<string, mixed>  $target
     * @return array<string, mixed>
     */
    private function buildKlaster(array $target): array
    {
        $potensi = $target['potensi'];

        return [
            'nomor' => $target['cluster_number'],
            'potensi' => $potensi,
            'label' => $potensi ? (ClusterResult::potensiOptions()[$potensi] ?? $potensi) : 'Belum di-cluster',
            'warna' => match ($potensi) {
                ClusterResult::POTENSI_TINGGI => '#E53935',
                ClusterResult::POTENSI_SEDANG => '#F9A825',
                ClusterResult::POTENSI_RENDAH => '#43A047',
                default => '#9CA3AF',
            },
            'karakter' => match ($potensi) {
                ClusterResult::POTENSI_TINGGI => 'Kawasan inti perkotaan dengan nilai lahan tertinggi. Cocok untuk investasi komersial bernilai tambah tinggi dengan perputaran cepat.',
                ClusterResult::POTENSI_SEDANG => 'Kawasan transisi yang menyeimbangkan nilai lahan, daya tarik wisata, dan fasilitas. Titik masuk paling seimbang antara biaya dan potensi.',
                ClusterResult::POTENSI_RENDAH => 'Kawasan pinggiran dengan lahan luas dan terjangkau. Cocok untuk investasi berbasis lahan dan wisata alam jangka menengah.',
                default => 'Kelurahan ini belum memiliki hasil clustering. Jalankan proses K-Means untuk mendapatkan klasifikasi potensi.',
            },
        ];
    }

    /**
     * Peringkat kecocokan sektor usaha, diurutkan dari yang paling sesuai.
     *
     * @param  array<string, mixed>  $target
     * @param  array<int, array<string, mixed>>  $indikator
     * @return array<int, array<string, mixed>>
     */
    private function buildSektor(array $target, array $indikator): array
    {
        $skorIndikator = collect($indikator)->pluck('skor', 'kode')->all();
        $hasil = [];

        foreach (self::SEKTOR as $kode => $definisi) {
            $skor = 0.0;
            $totalBobot = 0.0;

            foreach ($definisi['bobot'] as $indikatorKode => $bobot) {
                $nilai = $skorIndikator[$indikatorKode] ?? 0.0;
                $nilai = $bobot < 0 ? (100 - $nilai) : $nilai;
                $skor += abs($bobot) * $nilai;
                $totalBobot += abs($bobot);
            }

            $skor = $totalBobot > 0 ? $skor / $totalBobot : 0.0;
            $bonus = $this->bonusSektor($kode, $target);
            $skor = max(0.0, min(100.0, $skor + $bonus['nilai']));

            $hasil[] = [
                'kode' => $kode,
                'nama' => $definisi['nama'],
                'ikon' => $definisi['ikon'],
                'ringkas' => $definisi['ringkas'],
                'skor' => round($skor, 1),
                'kesesuaian' => $this->labelKesesuaian($skor),
                'warna' => $this->warnaSkor($skor),
                'skala_modal' => $definisi['skala'],
                'horizon' => $definisi['horizon'],
                'luas_tipikal' => $definisi['luas_tipikal'],
                'estimasi_biaya_lahan' => $this->formatRupiah(
                    $definisi['luas_tipikal'] * $target['njop'] * self::NIR_UNIT_MULTIPLIER
                ),
                'alasan' => $bonus['alasan'],
            ];
        }

        usort($hasil, fn (array $a, array $b) => $b['skor'] <=> $a['skor']);

        return $hasil;
    }

    /**
     * Penyesuaian kontekstual per sektor berdasarkan komposisi aset nyata di kelurahan.
     *
     * @param  array<string, mixed>  $target
     * @return array{nilai: float, alasan: array<int, string>}
     */
    private function bonusSektor(string $kode, array $target): array
    {
        $wisata = (int) $target['wisata_count'];
        $kategori = $target['wisata_kategori'] ?? [];
        $jenis = $target['fasilitas_jenis'] ?? [];

        $alam = ($kategori['alam'] ?? 0) + ($kategori['agrowisata'] ?? 0);
        $budaya = ($kategori['budaya'] ?? 0) + ($kategori['religious'] ?? 0);
        $hotel = ($jenis['hotel'] ?? 0) + ($jenis['guest_house'] ?? 0) + ($jenis['homestay'] ?? 0);
        $kuliner = ($jenis['restoran'] ?? 0) + ($jenis['cafe'] ?? 0);

        $nilai = 0.0;
        $alasan = [];

        switch ($kode) {
            case 'hotel_resort':
                if ($wisata >= 3 && $hotel === 0) {
                    $nilai += 12;
                    $alasan[] = "Terdapat {$wisata} objek wisata tanpa satu pun unit akomodasi — permintaan menginap belum terlayani.";
                } elseif ($wisata >= 2 && $hotel <= 1) {
                    $nilai += 7;
                    $alasan[] = "Rasio {$wisata} objek wisata berbanding {$hotel} akomodasi masih di bawah kebutuhan.";
                } elseif ($hotel >= 3) {
                    $nilai -= 6;
                    $alasan[] = "Sudah ada {$hotel} unit akomodasi — persaingan pasar akomodasi relatif ketat.";
                }
                if ($alam >= 2) {
                    $nilai += 4;
                    $alasan[] = "Didukung {$alam} daya tarik alam/agrowisata yang menjadi nilai jual kamar dengan panorama.";
                }
                break;

            case 'homestay':
                if ($wisata >= 1 && $hotel === 0) {
                    $nilai += 10;
                    $alasan[] = 'Belum ada akomodasi sama sekali, sementara objek wisata sudah tersedia.';
                }
                if ($budaya >= 1) {
                    $nilai += 5;
                    $alasan[] = "Terdapat {$budaya} objek budaya/religius yang cocok dengan konsep menginap berbasis komunitas.";
                }
                break;

            case 'resto_cafe':
                if ($wisata >= 2 && $kuliner <= 1) {
                    $nilai += 10;
                    $alasan[] = "Arus kunjungan dari {$wisata} objek wisata belum diimbangi layanan kuliner (baru {$kuliner} unit).";
                } elseif ($kuliner >= 4) {
                    $nilai -= 5;
                    $alasan[] = "Sudah terdapat {$kuliner} unit kuliner — diferensiasi konsep menjadi kunci.";
                }
                if ($hotel >= 2) {
                    $nilai += 4;
                    $alasan[] = "Kehadiran {$hotel} unit akomodasi menjamin permintaan makan-minum harian.";
                }
                break;

            case 'agrowisata':
                if ($alam >= 1) {
                    $nilai += 8;
                    $alasan[] = "Sudah memiliki {$alam} daya tarik alam/agro sebagai basis pengembangan kawasan.";
                }
                if ($target['njop'] > 0 && $target['panjang_jalan'] >= 5) {
                    $nilai += 6;
                    $alasan[] = 'Jaringan jalan panjang memudahkan pembukaan akses ke lahan produktif.';
                }
                break;

            case 'ekowisata':
                if ($alam >= 1) {
                    $nilai += 10;
                    $alasan[] = "Terdapat {$alam} objek wisata alam yang dapat dirangkai menjadi paket ekowisata.";
                }
                if ($target['panjang_jalan'] >= 7) {
                    $nilai += 5;
                    $alasan[] = 'Wilayah luas dengan jaringan jalan panjang, ideal untuk jalur trekking dan area berkemah.';
                }
                break;

            case 'retail':
                if ($target['potensi'] === ClusterResult::POTENSI_TINGGI) {
                    $nilai += 10;
                    $alasan[] = 'Berada pada klaster potensi tinggi — koridor komersial dengan perputaran ekonomi paling aktif.';
                }
                if ($target['potensi'] === ClusterResult::POTENSI_RENDAH) {
                    $nilai -= 8;
                    $alasan[] = 'Klaster potensi rendah menandakan kepadatan aktivitas komersial yang masih terbatas.';
                }
                break;

            case 'mice':
                if ($target['potensi'] === ClusterResult::POTENSI_TINGGI && $kuliner >= 1) {
                    $nilai += 8;
                    $alasan[] = 'Lokasi pusat kota dengan layanan pendukung katering sudah tersedia.';
                }
                if ($target['fasilitas_count'] === 0) {
                    $nilai -= 8;
                    $alasan[] = 'Belum ada fasilitas pendukung sama sekali untuk melayani peserta acara.';
                }
                break;

            case 'umkm':
                if ($wisata >= 2) {
                    $nilai += 8;
                    $alasan[] = "{$wisata} objek wisata menjadi sumber trafik langsung bagi gerai oleh-oleh.";
                }
                if ($budaya >= 1) {
                    $nilai += 5;
                    $alasan[] = 'Kehadiran objek budaya memperkuat narasi produk kriya dan kuliner khas.';
                }
                break;
        }

        return ['nilai' => $nilai, 'alasan' => $alasan];
    }

    /**
     * Perbandingan terhadap rata-rata kota dan kecamatan.
     *
     * @param  array<string, mixed>  $target
     * @param  array<int, array<string, mixed>>  $population
     * @return array<string, mixed>
     */
    private function buildBenchmark(array $target, array $population): array
    {
        $kota = collect($population);
        $kecamatan = $kota->where('kecamatan_id', $target['kecamatan_id'] ?? null);

        $metrik = ['njop', 'wisata_count', 'fasilitas_count', 'panjang_jalan'];
        $label = [
            'njop' => 'Nilai Lahan (NIR)',
            'wisata_count' => 'Objek Wisata',
            'fasilitas_count' => 'Fasilitas Pendukung',
            'panjang_jalan' => 'Panjang Jalan (km)',
        ];

        $baris = [];
        foreach ($metrik as $key) {
            $rataKota = (float) $kota->avg($key);
            $rataKecamatan = $kecamatan->isEmpty() ? 0.0 : (float) $kecamatan->avg($key);
            $nilai = (float) $target[$key];

            $baris[] = [
                'kode' => $key,
                'label' => $label[$key],
                'nilai' => round($nilai, 2),
                'rata_kota' => round($rataKota, 2),
                'rata_kecamatan' => round($rataKecamatan, 2),
                'selisih_kota_persen' => $rataKota > 0 ? round((($nilai - $rataKota) / $rataKota) * 100, 1) : 0.0,
                'selisih_kecamatan_persen' => $rataKecamatan > 0 ? round((($nilai - $rataKecamatan) / $rataKecamatan) * 100, 1) : 0.0,
            ];
        }

        return [
            'baris' => $baris,
            'jumlah_kelurahan_kota' => $kota->count(),
            'jumlah_kelurahan_kecamatan' => $kecamatan->count(),
        ];
    }

    /**
     * @param  array<string, mixed>  $target
     * @param  array<int, array<string, mixed>>  $indikator
     * @param  array<string, mixed>  $benchmark
     * @return array<int, string>
     */
    private function buildKekuatan(array $target, array $indikator, array $benchmark): array
    {
        $skor = collect($indikator)->pluck('skor', 'kode')->all();
        $peringkat = collect($indikator)->pluck('peringkat', 'kode')->all();
        $total = collect($indikator)->first()['dari'] ?? 0;
        $poin = [];

        if ($skor['nilai_lahan'] >= 60) {
            $poin[] = "Nilai lahan berada di peringkat {$peringkat['nilai_lahan']} dari {$total} kelurahan — indikasi kuat aktivitas ekonomi dan likuiditas properti.";
        }
        if ($target['wisata_count'] >= 2) {
            $daftar = collect($target['wisata_kategori'] ?? [])
                ->map(fn (int $jumlah, string $kategori) => "{$jumlah} {$kategori}")
                ->implode(', ');
            $poin[] = "Memiliki {$target['wisata_count']} objek wisata ({$daftar}) sebagai magnet kunjungan yang sudah berjalan.";
        }
        if ($target['fasilitas_count'] >= 3) {
            $poin[] = "Ekosistem pendukung sudah terbentuk dengan {$target['fasilitas_count']} unit fasilitas — risiko rantai pasok lebih rendah.";
        }
        if ($skor['aksesibilitas'] >= 60) {
            $poin[] = 'Jaringan jalan '.$this->formatAngka($target['panjang_jalan'])." km dalam kondisi {$target['kondisi_jalan']} memberi keleluasaan pengembangan tapak.";
        }

        $njopBaris = collect($benchmark['baris'])->firstWhere('kode', 'njop');
        if ($njopBaris && $njopBaris['selisih_kota_persen'] < -20) {
            $poin[] = 'Harga lahan '.abs($njopBaris['selisih_kota_persen']).'% di bawah rata-rata kota — biaya akuisisi lahan sangat kompetitif.';
        }

        if ($poin === []) {
            $poin[] = 'Belum ada indikator yang menonjol. Kelurahan ini berperan sebagai kawasan penyangga dengan lahan yang masih terbuka.';
        }

        return $poin;
    }

    /**
     * @param  array<string, mixed>  $target
     * @param  array<int, array<string, mixed>>  $indikator
     * @param  array<string, mixed>  $benchmark
     * @return array<int, string>
     */
    private function buildPeluang(array $target, array $indikator, array $benchmark): array
    {
        $jenis = $target['fasilitas_jenis'] ?? [];
        $poin = [];

        $akomodasi = ($jenis['hotel'] ?? 0) + ($jenis['guest_house'] ?? 0) + ($jenis['homestay'] ?? 0);
        $kuliner = ($jenis['restoran'] ?? 0) + ($jenis['cafe'] ?? 0);

        if ($target['wisata_count'] > 0 && $akomodasi === 0) {
            $poin[] = "Celah akomodasi: {$target['wisata_count']} objek wisata belum didukung satu pun hotel, guest house, atau homestay.";
        }
        if ($target['wisata_count'] > 0 && $kuliner === 0) {
            $poin[] = 'Celah kuliner: belum ada restoran maupun kafe yang menangkap belanja wisatawan di lokasi.';
        }
        if ($target['wisata_count'] > 0) {
            $rasio = round($target['fasilitas_count'] / max(1, $target['wisata_count']), 2);
            $poin[] = "Rasio fasilitas per objek wisata {$rasio} — ".($rasio < 1
                ? 'setiap objek wisata rata-rata belum memiliki satu fasilitas pendukung.'
                : 'ekosistem layanan sudah mengimbangi jumlah daya tarik.');
        }

        $absen = [];
        foreach (['hotel' => 'Hotel', 'restoran' => 'Restoran', 'cafe' => 'Kafe', 'guest_house' => 'Guest House', 'homestay' => 'Homestay'] as $kode => $label) {
            if (($jenis[$kode] ?? 0) === 0) {
                $absen[] = $label;
            }
        }
        if ($absen !== [] && count($absen) < 5) {
            $poin[] = 'Jenis usaha yang belum hadir di kelurahan ini: '.implode(', ', $absen).'.';
        }

        $njopBaris = collect($benchmark['baris'])->firstWhere('kode', 'njop');
        if ($njopBaris && $njopBaris['selisih_kecamatan_persen'] < -15) {
            $poin[] = 'Nilai lahan '.abs($njopBaris['selisih_kecamatan_persen']).'% lebih murah dibanding rata-rata kecamatan, namun tetap berada di kawasan yang sama — peluang land banking.';
        }

        $jalanBaris = collect($benchmark['baris'])->firstWhere('kode', 'panjang_jalan');
        if ($jalanBaris && $jalanBaris['selisih_kota_persen'] > 30) {
            $poin[] = 'Jaringan jalan '.round($jalanBaris['selisih_kota_persen']).'% lebih panjang dari rata-rata kota — memungkinkan pengembangan kawasan terpadu multi-tapak.';
        }

        if ($poin === []) {
            $poin[] = 'Struktur pasar sudah cukup lengkap. Peluang terbesar ada pada peningkatan kualitas dan diferensiasi layanan, bukan penambahan unit baru.';
        }

        return $poin;
    }

    /**
     * @param  array<string, mixed>  $target
     * @param  array<int, array<string, mixed>>  $indikator
     * @param  array<string, mixed>  $benchmark
     * @return array<int, string>
     */
    private function buildRisiko(array $target, array $indikator, array $benchmark): array
    {
        $skor = collect($indikator)->pluck('skor', 'kode')->all();
        $poin = [];

        if ($skor['nilai_lahan'] >= 75) {
            $poin[] = 'Biaya akuisisi lahan tinggi — porsi modal untuk tanah akan mendominasi struktur investasi.';
        }
        if ($target['wisata_count'] === 0) {
            $poin[] = 'Belum ada objek wisata di dalam kelurahan; trafik kunjungan bergantung pada limpahan dari wilayah tetangga.';
        }
        if ($target['fasilitas_count'] === 0) {
            $poin[] = 'Tidak ada fasilitas pendukung eksisting — pengembang perlu menyiapkan sendiri rantai pasok dan tenaga kerja terlatih.';
        }
        if ($skor['aksesibilitas'] < 30) {
            $poin[] = 'Jaringan jalan relatif pendek; perlu verifikasi lebar jalan dan daya dukung untuk kendaraan besar saat konstruksi.';
        }
        if (($target['kondisi_jalan'] ?? 'baik') !== 'baik') {
            $poin[] = "Kondisi jalan tercatat {$target['kondisi_jalan']} — tambahkan anggaran perbaikan akses menuju tapak.";
        }
        if ($target['potensi'] === null) {
            $poin[] = 'Kelurahan belum masuk hasil clustering, sehingga penilaian hanya bersandar pada indikator mentah.';
        }

        $poin[] = 'Angka NJOP/NIR bersumber dari data zona nilai tanah dan bukan harga transaksi pasar; lakukan appraisal independen sebelum akuisisi.';

        return $poin;
    }

    /**
     * @param  array<string, mixed>  $target
     * @param  array<int, array<string, mixed>>  $indikator
     * @param  array<int, array<string, mixed>>  $sektor
     * @return array<int, string>
     */
    private function buildLangkah(array $target, array $indikator, array $sektor): array
    {
        $teratas = $sektor[0] ?? null;
        $nama = $target['nama'];
        $langkah = [];

        if ($teratas) {
            $langkah[] = "Validasi pasar untuk {$teratas['nama']} di {$nama}: survei okupansi dan tarif pembanding pada radius 5 km.";
        }

        $langkah[] = "Cek kesesuaian RTRW dan izin pemanfaatan ruang Kota Tomohon untuk tapak yang dibidik di {$nama}.";
        $langkah[] = 'Lakukan appraisal harga pasar dan penelusuran legalitas sertifikat pada lahan target.';

        if ($target['fasilitas_count'] === 0) {
            $langkah[] = 'Petakan pemasok bahan baku dan tenaga kerja dari kelurahan tetangga karena ekosistem lokal belum terbentuk.';
        }
        if ($target['wisata_count'] > 0) {
            $langkah[] = 'Jajaki kerja sama paket kunjungan dengan pengelola objek wisata yang sudah beroperasi di lokasi.';
        }

        $langkah[] = 'Hitung ulang kelayakan finansial dengan asumsi biaya lahan pada panel ini sebagai basis awal.';

        return $langkah;
    }

    /**
     * Ringkasan eksekutif satu paragraf.
     *
     * @param  array<string, mixed>  $target
     * @param  array<int, array<string, mixed>>  $indikator
     * @param  array<string, mixed>  $skor
     * @param  array<int, array<string, mixed>>  $sektor
     */
    private function buildRingkasan(array $target, array $indikator, array $skor, array $sektor): string
    {
        $nama = $target['nama'];
        $kecamatan = $target['kecamatan'] ?? '-';
        $potensi = $target['potensi']
            ? 'klaster potensi '.$target['potensi']
            : 'wilayah yang belum ter-cluster';
        $teratas = $sektor[0]['nama'] ?? 'usaha pariwisata';
        $kedua = $sektor[1]['nama'] ?? null;

        $terkuat = collect($indikator)->sortByDesc('skor')->first();

        $kalimat = "{$nama} (Kecamatan {$kecamatan}) masuk {$potensi} dengan skor kelayakan investasi {$skor['total']} "
            ."dari 100, berada di peringkat {$skor['peringkat']} dari {$skor['dari']} kelurahan se-Kota Tomohon. ";

        $kalimat .= "Keunggulan utamanya ada pada {$terkuat['label']} ({$terkuat['nilai_format']}). ";

        $kalimat .= "Berdasarkan kombinasi indikator tersebut, bentuk investasi yang paling sesuai adalah {$teratas}";
        $kalimat .= $kedua ? ", diikuti {$kedua}." : '.';

        return $kalimat;
    }

    /**
     * Estimasi biaya lahan berdasarkan NIR untuk beberapa luasan tapak umum.
     *
     * @param  array<string, mixed>  $target
     * @return array<string, mixed>
     */
    private function buildBiayaLahan(array $target): array
    {
        $perMeter = $target['njop'] * self::NIR_UNIT_MULTIPLIER;

        $zona = [];
        foreach ($target['njop_zona'] ?? [] as $namaZona => $nilai) {
            $zona[] = [
                'zona' => $namaZona,
                'nir' => round((float) $nilai, 2),
                'per_m2' => $this->formatRupiah($nilai * self::NIR_UNIT_MULTIPLIER),
            ];
        }

        return [
            'nir' => round((float) $target['njop'], 2),
            'per_m2' => $this->formatRupiah($perMeter),
            'per_m2_angka' => round($perMeter, 2),
            'zona' => $zona,
            'skenario' => collect([250, 500, 1000, 5000])
                ->map(fn (int $luas) => [
                    'luas' => $luas,
                    'luas_label' => number_format($luas, 0, ',', '.').' m²',
                    'total' => $this->formatRupiah($luas * $perMeter),
                ])
                ->all(),
            'catatan' => 'Estimasi dihitung dari NIR zona nilai tanah, belum termasuk pajak, biaya balik nama, dan premi harga pasar.',
        ];
    }

    /**
     * Tiga kelurahan dengan profil indikator paling mirip.
     *
     * @param  array<string, mixed>  $target
     * @param  array<int, array<string, mixed>>  $population
     * @return array<int, array<string, mixed>>
     */
    private function buildPembanding(array $target, array $population): array
    {
        $kolom = ['njop', 'wisata_count', 'fasilitas_count', 'panjang_jalan'];
        $rentang = [];
        foreach ($kolom as $key) {
            $nilai = array_column($population, $key);
            $rentang[$key] = ['min' => min($nilai), 'max' => max($nilai)];
        }

        $normalisasi = function (array $row) use ($kolom, $rentang): array {
            $vektor = [];
            foreach ($kolom as $key) {
                $span = $rentang[$key]['max'] - $rentang[$key]['min'];
                $vektor[] = $span > 0 ? (($row[$key] - $rentang[$key]['min']) / $span) : 0.5;
            }

            return $vektor;
        };

        $vektorTarget = $normalisasi($target);
        $maxJarak = sqrt(count($kolom));

        return collect($population)
            ->reject(fn (array $row) => $row['id'] === $target['id'])
            ->map(function (array $row) use ($normalisasi, $vektorTarget, $maxJarak) {
                $vektor = $normalisasi($row);
                $jarak = 0.0;
                foreach ($vektor as $i => $nilai) {
                    $jarak += ($nilai - $vektorTarget[$i]) ** 2;
                }
                $jarak = sqrt($jarak);

                return [
                    'id' => $row['id'],
                    'nama' => $row['nama'],
                    'slug' => $row['slug'],
                    'kecamatan' => $row['kecamatan'],
                    'potensi' => $row['potensi'],
                    'potensi_label' => $row['potensi']
                        ? (ClusterResult::potensiOptions()[$row['potensi']] ?? $row['potensi'])
                        : 'Belum di-cluster',
                    'wisata_count' => $row['wisata_count'],
                    'fasilitas_count' => $row['fasilitas_count'],
                    'kemiripan' => round(max(0, 1 - ($jarak / $maxJarak)) * 100, 1),
                ];
            })
            ->sortByDesc('kemiripan')
            ->take(3)
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function buildMetodologi(): array
    {
        return [
            'ringkas' => 'Skor kelayakan menggabungkan hasil K-Means (bobot '
                .round(self::BOBOT_KLASTER * 100).'%) dengan indeks komposit empat indikator (bobot '
                .round((1 - self::BOBOT_KLASTER) * 100).'%).',
            'bobot' => [
                ['label' => 'Nilai Lahan (NJOP/NIR)', 'nilai' => self::BOBOT_INDIKATOR['nilai_lahan']],
                ['label' => 'Daya Tarik Wisata', 'nilai' => self::BOBOT_INDIKATOR['daya_tarik']],
                ['label' => 'Kesiapan Fasilitas', 'nilai' => self::BOBOT_INDIKATOR['kesiapan_fasilitas']],
                ['label' => 'Aksesibilitas Jalan', 'nilai' => self::BOBOT_INDIKATOR['aksesibilitas']],
            ],
            'catatan' => 'Skor indikator dihitung dengan normalisasi Min-Max terhadap seluruh kelurahan di Kota Tomohon, '
                .'metode yang sama dengan proses clustering K-Means pada aplikasi ini.',
        ];
    }

    /**
     * Skala nilai ke rentang 0-100 relatif terhadap populasi.
     *
     * @param  array<int, float|int>  $values
     */
    private function minMaxScore(float|int $value, array $values): float
    {
        $min = min($values);
        $max = max($values);

        if ($max - $min == 0) {
            return 50.0;
        }

        return (($value - $min) / ($max - $min)) * 100;
    }

    /**
     * Peringkat nilai (1 = tertinggi) dengan penanganan nilai kembar.
     *
     * @param  array<int, float|int>  $values
     */
    private function rankOf(float|int $value, array $values): int
    {
        $lebihTinggi = count(array_filter($values, fn ($item) => $item > $value));

        return $lebihTinggi + 1;
    }

    private function grade(float $skor): string
    {
        return match (true) {
            $skor >= 85 => 'A+',
            $skor >= 75 => 'A',
            $skor >= 65 => 'B+',
            $skor >= 55 => 'B',
            $skor >= 45 => 'C+',
            $skor >= 35 => 'C',
            default => 'D',
        };
    }

    private function labelKelayakan(float $skor): string
    {
        return match (true) {
            $skor >= 75 => 'Sangat Direkomendasikan',
            $skor >= 60 => 'Direkomendasikan',
            $skor >= 45 => 'Layak dengan Catatan',
            $skor >= 30 => 'Perlu Kajian Lanjutan',
            default => 'Belum Prioritas',
        };
    }

    private function labelKesesuaian(float $skor): string
    {
        return match (true) {
            $skor >= 75 => 'Sangat Sesuai',
            $skor >= 60 => 'Sesuai',
            $skor >= 45 => 'Cukup Sesuai',
            default => 'Kurang Sesuai',
        };
    }

    private function warnaSkor(float $skor): string
    {
        return match (true) {
            $skor >= 75 => '#2E7D32',
            $skor >= 60 => '#43A047',
            $skor >= 45 => '#F9A825',
            $skor >= 30 => '#FB8C00',
            default => '#E53935',
        };
    }

    private function interpretasiNilaiLahan(float $skor): string
    {
        return match (true) {
            $skor >= 75 => 'Nilai lahan premium. Cocok untuk usaha bermargin tinggi, namun modal akuisisi besar.',
            $skor >= 50 => 'Nilai lahan menengah-atas. Keseimbangan wajar antara biaya masuk dan prospek apresiasi.',
            $skor >= 25 => 'Nilai lahan menengah-bawah. Biaya masuk terjangkau dengan ruang apresiasi jangka menengah.',
            default => 'Nilai lahan terendah di kota. Ideal untuk akuisisi lahan luas dan land banking.',
        };
    }

    /**
     * @param  array<string, mixed>  $target
     */
    private function interpretasiDayaTarik(array $target, float $skor): string
    {
        if ($target['wisata_count'] === 0) {
            return 'Belum ada objek wisata terdata. Investasi perlu menciptakan daya tarik baru atau mengandalkan limpahan wisatawan sekitar.';
        }

        return match (true) {
            $skor >= 60 => 'Salah satu konsentrasi objek wisata terpadat — trafik kunjungan sudah terbentuk.',
            $skor >= 30 => 'Daya tarik wisata cukup untuk mendukung usaha berskala kecil hingga menengah.',
            default => 'Daya tarik wisata masih terbatas, perlu strategi pemasaran mandiri.',
        };
    }

    /**
     * @param  array<string, mixed>  $target
     */
    private function interpretasiFasilitas(array $target, float $skor): string
    {
        if ($target['fasilitas_count'] === 0) {
            return 'Belum ada fasilitas pendukung. Pasar terbuka lebar, namun tidak ada ekosistem layanan yang bisa dimanfaatkan.';
        }

        return match (true) {
            $skor >= 60 => 'Ekosistem layanan matang. Risiko operasional rendah, persaingan lebih ketat.',
            $skor >= 30 => 'Fasilitas pendukung tersedia secukupnya, masih ada ruang untuk pemain baru.',
            default => 'Fasilitas pendukung minim — peluang menjadi penggerak pertama di kelurahan ini.',
        };
    }

    /**
     * @param  array<string, mixed>  $target
     */
    private function interpretasiAksesibilitas(array $target, float $skor): string
    {
        return match (true) {
            $skor >= 60 => 'Jaringan jalan luas dan kondisi memadai — mendukung kawasan pengembangan berskala besar.',
            $skor >= 30 => 'Jaringan jalan memadai untuk operasional harian usaha skala menengah.',
            default => 'Jaringan jalan terbatas. Umumnya menandakan tapak kompak di kawasan padat perkotaan.',
        };
    }

    private function formatRupiah(float $nilai): string
    {
        if ($nilai >= 1_000_000_000) {
            return 'Rp '.rtrim(rtrim(number_format($nilai / 1_000_000_000, 2, ',', '.'), '0'), ',').' M';
        }

        if ($nilai >= 1_000_000) {
            return 'Rp '.rtrim(rtrim(number_format($nilai / 1_000_000, 1, ',', '.'), '0'), ',').' jt';
        }

        return 'Rp '.number_format($nilai, 0, ',', '.');
    }

    private function formatAngka(float|int $nilai): string
    {
        return rtrim(rtrim(number_format((float) $nilai, 2, ',', '.'), '0'), ',');
    }
}
