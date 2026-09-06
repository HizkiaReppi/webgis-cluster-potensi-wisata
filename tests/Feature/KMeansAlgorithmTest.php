<?php

use App\Services\ClusterEvaluationService;
use App\Services\KMeansService;
use App\Services\NormalizationService;

beforeEach(function () {
    $this->evaluator = new ClusterEvaluationService;
    $this->kmeans = new KMeansService(new NormalizationService, $this->evaluator);

    // Tiga gugus yang terpisah jelas, masing-masing tiga titik.
    $this->tigaGugus = [
        [0.00, 0.00], [0.05, 0.02], [0.02, 0.05],
        [0.50, 0.50], [0.55, 0.52], [0.52, 0.55],
        [1.00, 1.00], [0.95, 0.98], [0.98, 0.95],
    ];
});

it('menempatkan setiap titik ke salah satu klaster yang diminta', function () {
    $hasil = $this->kmeans->cluster($this->tigaGugus, 3);

    expect($hasil['assignments'])->toHaveCount(9)
        ->and($hasil['centroids'])->toHaveCount(3)
        ->and(array_unique($hasil['assignments']))->toHaveCount(3);

    foreach ($hasil['assignments'] as $cluster) {
        expect($cluster)->toBeGreaterThanOrEqual(0)->toBeLessThan(3);
    }
});

it('mengelompokkan titik yang berdekatan ke klaster yang sama', function () {
    $hasil = $this->kmeans->cluster($this->tigaGugus, 3);
    $a = $hasil['assignments'];

    // Tiap gugus tiga titik berurutan harus berakhir di klaster yang sama.
    expect($a[0])->toBe($a[1])->toBe($a[2])
        ->and($a[3])->toBe($a[4])->toBe($a[5])
        ->and($a[6])->toBe($a[7])->toBe($a[8]);

    // Dan ketiga gugus harus berbeda satu sama lain.
    expect([$a[0], $a[3], $a[6]])->toHaveCount(3)
        ->and(array_unique([$a[0], $a[3], $a[6]]))->toHaveCount(3);
});

it('berhenti karena konvergen, bukan karena batas iterasi', function () {
    $hasil = $this->kmeans->cluster($this->tigaGugus, 3, 100);

    expect($hasil['converged'])->toBeTrue()
        ->and($hasil['iterations'])->toBeLessThan(100);
});

it('menghormati batas maksimum iterasi', function () {
    $hasil = $this->kmeans->cluster($this->tigaGugus, 3, 1);

    expect($hasil['iterations'])->toBe(1);
});

it('menghasilkan penempatan yang sama untuk seed yang sama', function () {
    mt_srand(42);
    $pertama = $this->kmeans->cluster($this->tigaGugus, 3);

    mt_srand(42);
    $kedua = $this->kmeans->cluster($this->tigaGugus, 3);

    expect($kedua['assignments'])->toBe($pertama['assignments'])
        ->and(round($kedua['wcss'], 10))->toBe(round($pertama['wcss'], 10));
});

it('menurunkan WCSS ketika n_init diperbesar', function () {
    // Data dengan banyak optimum lokal supaya pengulangan inisialisasi terasa efeknya.
    $titik = [];
    for ($i = 0; $i < 40; $i++) {
        $titik[] = [sin($i * 1.7) * 0.5 + 0.5, cos($i * 2.3) * 0.5 + 0.5];
    }

    mt_srand(7);
    $sekali = $this->kmeans->cluster($titik, 5, 100, 'random', 1);

    mt_srand(7);
    $berkali = $this->kmeans->cluster($titik, 5, 100, 'random', 20);

    expect($berkali['wcss'])->toBeLessThanOrEqual($sekali['wcss']);
});

it('mendukung inisialisasi random maupun kmeans++', function () {
    foreach (['random', 'kmeans++'] as $metode) {
        $hasil = $this->kmeans->cluster($this->tigaGugus, 3, 100, $metode);

        expect($hasil['assignments'])->toHaveCount(9)
            ->and(array_unique($hasil['assignments']))->toHaveCount(3);
    }
});

it('menghasilkan WCSS yang konsisten dengan perhitungan evaluator', function () {
    $hasil = $this->kmeans->cluster($this->tigaGugus, 3);

    $wcssEvaluator = $this->evaluator->withinClusterSumOfSquares(
        $this->tigaGugus,
        $hasil['assignments'],
        $hasil['centroids']
    );

    expect(round($hasil['wcss'], 10))->toBe(round($wcssEvaluator, 10));
});

it('menurunkan WCSS seiring bertambahnya jumlah klaster', function () {
    $sebelumnya = null;

    foreach ([2, 3, 4] as $k) {
        $wcss = $this->kmeans->cluster($this->tigaGugus, $k)['wcss'];

        if ($sebelumnya !== null) {
            expect($wcss)->toBeLessThanOrEqual($sebelumnya);
        }

        $sebelumnya = $wcss;
    }
});

it('mempertahankan centroid klaster yang kehilangan anggota', function () {
    // k lebih besar dari jumlah gugus alami, sehingga ada klaster yang bisa kosong.
    $hasil = $this->kmeans->cluster($this->tigaGugus, 5, 100);

    foreach ($hasil['centroids'] as $centroid) {
        expect($centroid)->toHaveCount(2);

        foreach ($centroid as $nilai) {
            expect(is_finite($nilai))->toBeTrue();
        }
    }
});

it('memberi bobot setara pada keempat variabel saat menetapkan label potensi', function () {
    // Klaster A unggul hanya pada variabel pertama (analogi NJOP) dengan nilai maksimum.
    // Klaster B unggul pada tiga variabel lain, masing-masing lebih tinggi dari A.
    // Bila pelabelan dijumlahkan pada skala asli, A akan selalu menang karena
    // rentang variabel pertama jauh lebih besar; pada skala ternormalisasi, B yang menang.
    $service = new KMeansService(new NormalizationService, new ClusterEvaluationService);

    $hitungSkor = (new ReflectionClass($service))->getMethod('calculateCentroidScores');
    $hitungSkor->setAccessible(true);

    $centroidA = [1.0, 0.1, 0.1, 0.1];   // maksimum di variabel pertama saja
    $centroidB = [0.2, 0.9, 0.9, 0.9];   // unggul di tiga variabel lain

    $skor = $hitungSkor->invoke($service, [$centroidA, $centroidB]);

    expect($skor[1])->toBeGreaterThan($skor[0])
        ->and(round($skor[0], 4))->toBe(1.3)
        ->and(round($skor[1], 4))->toBe(2.9);
});

it('menetapkan label potensi menurut urutan skor centroid', function () {
    $service = new KMeansService(new NormalizationService, new ClusterEvaluationService);

    $petakan = (new ReflectionClass($service))->getMethod('mapToPotentialLevels');
    $petakan->setAccessible(true);

    // Klaster 0 skor terendah, klaster 2 skor tertinggi.
    $mapping = $petakan->invoke($service, [0 => 0.5, 1 => 2.0, 2 => 3.1]);

    expect($mapping[0])->toBe('rendah')
        ->and($mapping[1])->toBe('sedang')
        ->and($mapping[2])->toBe('tinggi');
});

it('menolak pelabelan untuk k di luar dua atau tiga', function () {
    $service = new KMeansService(new NormalizationService, new ClusterEvaluationService);

    $petakan = (new ReflectionClass($service))->getMethod('mapToPotentialLevels');
    $petakan->setAccessible(true);

    expect(fn () => $petakan->invoke($service, [0 => 0.1, 1 => 0.2, 2 => 0.3, 3 => 0.4]))
        ->toThrow(InvalidArgumentException::class);
});

it('memetakan dua klaster menjadi rendah dan tinggi', function () {
    $service = new KMeansService(new NormalizationService, new ClusterEvaluationService);

    $petakan = (new ReflectionClass($service))->getMethod('mapToPotentialLevels');
    $petakan->setAccessible(true);

    $mapping = $petakan->invoke($service, [0 => 2.5, 1 => 0.4]);

    expect($mapping[1])->toBe('rendah')
        ->and($mapping[0])->toBe('tinggi');
});
