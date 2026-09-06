<?php

use App\Models\ClusterResult;
use App\Services\InvestmentRecommendationService;

/**
 * Bangun satu baris metrik kelurahan untuk pengujian.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function metrikKelurahan(array $overrides = []): array
{
    return array_merge([
        'id' => 1,
        'nama' => 'Kelurahan Uji',
        'slug' => 'kelurahan-uji',
        'kecamatan' => 'Tomohon Tengah',
        'kecamatan_id' => 1,
        'latitude' => 1.34,
        'longitude' => 124.83,
        'njop' => 200.0,
        'njop_zona' => ['Komersial' => 200.0],
        'wisata_count' => 2,
        'fasilitas_count' => 2,
        'panjang_jalan' => 4.0,
        'kondisi_jalan' => 'baik',
        'kondisi_jalan_label' => 'Baik',
        'keterangan_jalan' => null,
        'wisata_kategori' => ['alam' => 2],
        'fasilitas_jenis' => ['cafe' => 2],
        'wisatas' => [],
        'fasilitas' => [],
        'potensi' => ClusterResult::POTENSI_SEDANG,
        'cluster_number' => 0,
    ], $overrides);
}

/**
 * Populasi minimal dengan rentang nilai yang jelas untuk normalisasi Min-Max.
 *
 * @return array<int, array<string, mixed>>
 */
function populasiUji(): array
{
    return [
        metrikKelurahan([
            'id' => 1,
            'nama' => 'Pusat Kota',
            'njop' => 550.0,
            'wisata_count' => 1,
            'fasilitas_count' => 1,
            'panjang_jalan' => 0.5,
            'wisata_kategori' => ['budaya' => 1],
            'fasilitas_jenis' => ['restoran' => 1],
            'potensi' => ClusterResult::POTENSI_TINGGI,
            'cluster_number' => 2,
        ]),
        metrikKelurahan([
            'id' => 2,
            'nama' => 'Kawasan Transisi',
            'njop' => 280.0,
            'wisata_count' => 6,
            'fasilitas_count' => 4,
            'panjang_jalan' => 2.0,
            'wisata_kategori' => ['alam' => 4, 'budaya' => 2],
            'fasilitas_jenis' => ['hotel' => 2, 'cafe' => 2],
            'potensi' => ClusterResult::POTENSI_SEDANG,
            'cluster_number' => 0,
        ]),
        metrikKelurahan([
            'id' => 3,
            'nama' => 'Pinggiran Alam',
            'njop' => 54.0,
            'wisata_count' => 5,
            'fasilitas_count' => 0,
            'panjang_jalan' => 11.0,
            'wisata_kategori' => ['alam' => 5],
            'fasilitas_jenis' => [],
            'potensi' => ClusterResult::POTENSI_RENDAH,
            'cluster_number' => 1,
        ]),
        metrikKelurahan([
            'id' => 4,
            'nama' => 'Penyangga Sepi',
            'kecamatan' => 'Tomohon Barat',
            'kecamatan_id' => 2,
            'njop' => 90.0,
            'wisata_count' => 0,
            'fasilitas_count' => 0,
            'panjang_jalan' => 5.0,
            'wisata_kategori' => [],
            'fasilitas_jenis' => [],
            'potensi' => ClusterResult::POTENSI_RENDAH,
            'cluster_number' => 1,
        ]),
    ];
}

beforeEach(function () {
    $this->service = new InvestmentRecommendationService;
    $this->populasi = populasiUji();
});

it('menghasilkan seluruh bagian laporan rekomendasi', function () {
    $hasil = $this->service->analyze($this->populasi[1], $this->populasi);

    expect($hasil)->toHaveKeys([
        'kelurahan', 'klaster', 'skor', 'indikator', 'ringkasan', 'sektor',
        'kekuatan', 'peluang', 'risiko', 'langkah', 'benchmark',
        'biaya_lahan', 'pembanding', 'aset', 'metodologi',
    ]);

    expect($hasil['indikator'])->toHaveCount(4)
        ->and($hasil['sektor'])->toHaveCount(8)
        ->and($hasil['benchmark']['baris'])->toHaveCount(4)
        ->and($hasil['pembanding'])->toHaveCount(3);
});

it('memberi skor indikator 0 sampai 100 sesuai posisi relatif dalam populasi', function () {
    $tertinggiNjop = $this->service->analyze($this->populasi[0], $this->populasi);
    $terendahNjop = $this->service->analyze($this->populasi[2], $this->populasi);

    $skorTertinggi = collect($tertinggiNjop['indikator'])->firstWhere('kode', 'nilai_lahan')['skor'];
    $skorTerendah = collect($terendahNjop['indikator'])->firstWhere('kode', 'nilai_lahan')['skor'];

    expect($skorTertinggi)->toBe(100.0)
        ->and($skorTerendah)->toBe(0.0);
});

it('menurunkan skor aksesibilitas ketika kondisi jalan tidak baik', function () {
    $baik = $this->service->analyze($this->populasi[2], $this->populasi);

    $rusak = $this->populasi;
    $rusak[2]['kondisi_jalan'] = 'rusak';
    $hasilRusak = $this->service->analyze($rusak[2], $rusak);

    $skorBaik = collect($baik['indikator'])->firstWhere('kode', 'aksesibilitas')['skor'];
    $skorRusak = collect($hasilRusak['indikator'])->firstWhere('kode', 'aksesibilitas')['skor'];

    expect($skorRusak)->toBeLessThan($skorBaik);
});

it('memberi peringkat skor kelayakan yang konsisten di seluruh populasi', function () {
    $peringkat = collect($this->populasi)
        ->map(fn (array $row) => $this->service->analyze($row, $this->populasi))
        ->map(fn (array $hasil) => [
            'nama' => $hasil['kelurahan']['nama'],
            'skor' => $hasil['skor']['total'],
            'peringkat' => $hasil['skor']['peringkat'],
        ]);

    // Peringkat 1 selalu ada, dan skor yang lebih tinggi tidak pernah berperingkat lebih buruk.
    expect($peringkat->min('peringkat'))->toBe(1);

    $urut = $peringkat->sortByDesc('skor')->values();
    $urut->each(function (array $baris, int $index) use ($urut) {
        if ($index === 0) {
            return;
        }
        expect($baris['peringkat'])->toBeGreaterThanOrEqual($urut[$index - 1]['peringkat']);
    });

    expect($urut->first()['skor'])->toBeGreaterThan($urut->last()['skor']);
});

it('mengurutkan sektor usaha dari skor tertinggi', function () {
    $hasil = $this->service->analyze($this->populasi[2], $this->populasi);
    $skor = collect($hasil['sektor'])->pluck('skor')->all();

    expect($skor)->toBe(collect($skor)->sortDesc()->values()->all());
});

it('merekomendasikan usaha berbasis lahan luas untuk kawasan pinggiran bernilai lahan rendah', function () {
    $hasil = $this->service->analyze($this->populasi[2], $this->populasi);
    $tigaTeratas = collect($hasil['sektor'])->take(3)->pluck('kode');

    expect($tigaTeratas)->toContain('ekowisata');
});

it('merekomendasikan properti komersial untuk kawasan bernilai lahan tertinggi', function () {
    $hasil = $this->service->analyze($this->populasi[0], $this->populasi);
    $tigaTeratas = collect($hasil['sektor'])->take(3)->pluck('kode');

    expect($tigaTeratas)->toContain('retail');
});

it('menandai celah akomodasi ketika ada objek wisata tanpa penginapan', function () {
    $hasil = $this->service->analyze($this->populasi[2], $this->populasi);

    expect(implode(' ', $hasil['peluang']))->toContain('Celah akomodasi');
});

it('menyoroti risiko ketika kelurahan tidak punya objek wisata maupun fasilitas', function () {
    $hasil = $this->service->analyze($this->populasi[3], $this->populasi);
    $risiko = implode(' ', $hasil['risiko']);

    expect($risiko)->toContain('Belum ada objek wisata')
        ->and($risiko)->toContain('Tidak ada fasilitas pendukung');
});

it('menghitung estimasi biaya lahan dari NIR dikali luas tapak', function () {
    $hasil = $this->service->analyze($this->populasi[0], $this->populasi);

    // NIR 550 (ribu rupiah) x 1.000 = Rp 550.000 per m²
    expect($hasil['biaya_lahan']['per_m2_angka'])->toBe(550000.0)
        ->and($hasil['biaya_lahan']['skenario'])->toHaveCount(4);

    $seribuMeter = collect($hasil['biaya_lahan']['skenario'])->firstWhere('luas', 1000);
    expect($seribuMeter['total'])->toBe('Rp 550 jt');
});

it('membandingkan nilai kelurahan terhadap rata-rata kota dan kecamatan', function () {
    $hasil = $this->service->analyze($this->populasi[0], $this->populasi);
    $njop = collect($hasil['benchmark']['baris'])->firstWhere('kode', 'njop');

    expect($njop['rata_kota'])->toBe(243.5)
        ->and($njop['selisih_kota_persen'])->toBeGreaterThan(0)
        ->and($hasil['benchmark']['jumlah_kelurahan_kecamatan'])->toBe(3);
});

it('mengurutkan kelurahan pembanding dari kemiripan tertinggi', function () {
    $hasil = $this->service->analyze($this->populasi[1], $this->populasi);
    $kemiripan = collect($hasil['pembanding'])->pluck('kemiripan')->all();

    expect($kemiripan)->toBe(collect($kemiripan)->sortDesc()->values()->all())
        ->and(collect($hasil['pembanding'])->pluck('id'))->not->toContain($this->populasi[1]['id']);
});

it('tetap menghasilkan skor ketika kelurahan belum masuk hasil clustering', function () {
    $tanpaCluster = $this->populasi;
    $tanpaCluster[3]['potensi'] = null;
    $tanpaCluster[3]['cluster_number'] = null;

    $hasil = $this->service->analyze($tanpaCluster[3], $tanpaCluster);

    expect($hasil['skor']['total'])->toBe($hasil['skor']['komposit_indikator'])
        ->and($hasil['klaster']['label'])->toBe('Belum di-cluster')
        ->and(implode(' ', $hasil['risiko']))->toContain('belum masuk hasil clustering');
});

it('menyusun ringkasan eksekutif yang menyebut nama, skor, dan sektor utama', function () {
    $hasil = $this->service->analyze($this->populasi[1], $this->populasi);

    expect($hasil['ringkasan'])
        ->toContain('Kawasan Transisi')
        ->toContain((string) $hasil['skor']['total'])
        ->toContain($hasil['sektor'][0]['nama']);
});
