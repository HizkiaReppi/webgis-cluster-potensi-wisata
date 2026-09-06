<?php

use App\Models\ClusterResult;
use App\Services\InvestmentRecommendationService;

beforeEach(function () {
    $this->service = new InvestmentRecommendationService;
    $this->populasi = populasiUji();
});

it('memberi peringkat kepada seluruh kelurahan dalam populasi', function () {
    $peringkat = $this->service->rankAll($this->populasi);

    expect($peringkat)->toHaveCount(count($this->populasi))
        ->and($peringkat[0]['peringkat'])->toBe(1);

    foreach ($peringkat as $baris) {
        expect($baris)->toHaveKeys([
            'peringkat', 'id', 'nama', 'slug', 'kecamatan', 'potensi', 'potensi_label',
            'skor_total', 'grade', 'label', 'warna', 'persentil', 'indikator',
            'njop', 'wisata_count', 'fasilitas_count', 'panjang_jalan', 'dari',
        ]);
    }
});

it('mengurutkan hasil dari skor tertinggi ke terendah', function () {
    $skor = collect($this->service->rankAll($this->populasi))->pluck('skor_total')->all();

    expect($skor)->toBe(collect($skor)->sortDesc()->values()->all());
});

it('menetapkan peringkat yang menaik seiring turunnya skor', function () {
    $peringkat = $this->service->rankAll($this->populasi);

    for ($i = 1; $i < count($peringkat); $i++) {
        expect($peringkat[$i]['peringkat'])->toBeGreaterThanOrEqual($peringkat[$i - 1]['peringkat']);
    }
});

it('memberi peringkat sama untuk skor yang identik', function () {
    $kembar = $this->populasi;
    // Duplikat baris pertama dengan identitas berbeda agar skornya persis sama.
    $kembar[] = array_merge($kembar[0], ['id' => 99, 'nama' => 'Kembaran', 'slug' => 'kembaran']);

    $peringkat = collect($this->service->rankAll($kembar));
    $asli = $peringkat->firstWhere('id', $kembar[0]['id']);
    $salinan = $peringkat->firstWhere('id', 99);

    expect($salinan['skor_total'])->toBe($asli['skor_total'])
        ->and($salinan['peringkat'])->toBe($asli['peringkat']);
});

it('menghasilkan skor dan peringkat yang sama dengan analyze', function () {
    $peringkat = $this->service->rankAll($this->populasi);

    foreach ($peringkat as $baris) {
        $target = collect($this->populasi)->firstWhere('id', $baris['id']);
        $hasil = $this->service->analyze($target, $this->populasi);

        expect($hasil['skor']['total'])->toBe($baris['skor_total'])
            ->and($hasil['skor']['peringkat'])->toBe($baris['peringkat'])
            ->and($hasil['skor']['persentil'])->toBe($baris['persentil'])
            ->and($hasil['skor']['grade'])->toBe($baris['grade']);
    }
});

it('memberi persentil 100 pada peringkat teratas dan 0 pada terbawah', function () {
    $peringkat = $this->service->rankAll($this->populasi);

    expect($peringkat[0]['persentil'])->toBe(100)
        ->and(end($peringkat)['persentil'])->toBe(0);
});

it('menyertakan skor keempat indikator untuk tiap kelurahan', function () {
    $peringkat = $this->service->rankAll($this->populasi);

    foreach ($peringkat as $baris) {
        expect($baris['indikator'])->toHaveKeys([
            'nilai_lahan', 'daya_tarik', 'kesiapan_fasilitas', 'aksesibilitas',
        ]);

        foreach ($baris['indikator'] as $nilai) {
            expect($nilai)->toBeGreaterThanOrEqual(0)->toBeLessThanOrEqual(100);
        }
    }
});

it('menandai kelurahan tanpa hasil clustering sebagai belum di-cluster', function () {
    $tanpaCluster = $this->populasi;
    $tanpaCluster[3]['potensi'] = null;

    $baris = collect($this->service->rankAll($tanpaCluster))
        ->firstWhere('id', $tanpaCluster[3]['id']);

    expect($baris['potensi_label'])->toBe('Belum di-cluster')
        ->and($baris['potensi'])->toBeNull();
});

it('menempatkan kelurahan berpotensi tinggi di atas yang berpotensi rendah', function () {
    $peringkat = collect($this->service->rankAll($this->populasi));

    $tinggi = $peringkat->firstWhere('potensi', ClusterResult::POTENSI_TINGGI);
    $rendah = $peringkat->firstWhere('potensi', ClusterResult::POTENSI_RENDAH);

    expect($tinggi['peringkat'])->toBeLessThan($rendah['peringkat']);
});
