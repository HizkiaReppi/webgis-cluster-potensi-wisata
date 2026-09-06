<?php

use App\Services\ClusterEvaluationService;

beforeEach(function () {
    $this->evaluator = new ClusterEvaluationService;
});

/**
 * Dua klaster yang terpisah sangat jauh: silhouette harus mendekati 1.
 *
 * @return array{points: array<int, array<int, float>>, assignments: array<int, int>, centroids: array<int, array<int, float>>}
 */
function duaKlasterTerpisah(): array
{
    return [
        'points' => [
            [0.0, 0.0], [0.1, 0.0], [0.0, 0.1],
            [10.0, 10.0], [10.1, 10.0], [10.0, 10.1],
        ],
        'assignments' => [0, 0, 0, 1, 1, 1],
        'centroids' => [
            [0.033333, 0.033333],
            [10.033333, 10.033333],
        ],
    ];
}

/**
 * Dua "klaster" yang sebenarnya bercampur: silhouette harus rendah.
 *
 * @return array{points: array<int, array<int, float>>, assignments: array<int, int>, centroids: array<int, array<int, float>>}
 */
function duaKlasterBercampur(): array
{
    return [
        'points' => [
            [0.0, 0.0], [1.0, 1.0], [0.1, 0.1],
            [0.9, 0.9], [0.2, 0.2], [0.8, 0.8],
        ],
        // Sengaja diselang-seling sehingga penempatannya tidak mencerminkan kedekatan.
        'assignments' => [0, 1, 1, 0, 0, 1],
        'centroids' => [
            [0.366667, 0.366667],
            [0.633333, 0.633333],
        ],
    ];
}

it('memberi silhouette mendekati 1 untuk klaster yang terpisah jelas', function () {
    $d = duaKlasterTerpisah();

    $skor = $this->evaluator->silhouetteScore($d['points'], $d['assignments']);

    expect($skor)->toBeGreaterThan(0.98)->toBeLessThanOrEqual(1.0);
});

it('memberi silhouette rendah untuk klaster yang saling bercampur', function () {
    $d = duaKlasterBercampur();

    $skor = $this->evaluator->silhouetteScore($d['points'], $d['assignments']);

    expect($skor)->toBeLessThan(0.3);
});

it('menilai klaster terpisah lebih baik daripada klaster bercampur', function () {
    $terpisah = duaKlasterTerpisah();
    $campur = duaKlasterBercampur();

    $skorTerpisah = $this->evaluator->silhouetteScore($terpisah['points'], $terpisah['assignments']);
    $skorCampur = $this->evaluator->silhouetteScore($campur['points'], $campur['assignments']);

    $dbTerpisah = $this->evaluator->daviesBouldinIndex($terpisah['points'], $terpisah['assignments'], $terpisah['centroids']);
    $dbCampur = $this->evaluator->daviesBouldinIndex($campur['points'], $campur['assignments'], $campur['centroids']);

    // Silhouette: makin besar makin baik. Davies-Bouldin: makin kecil makin baik.
    expect($skorTerpisah)->toBeGreaterThan($skorCampur)
        ->and($dbTerpisah)->toBeLessThan($dbCampur);
});

it('mengembalikan silhouette 0 bila hanya ada satu klaster', function () {
    $points = [[0.0, 0.0], [1.0, 1.0], [2.0, 2.0]];

    expect($this->evaluator->silhouetteScore($points, [0, 0, 0]))->toBe(0.0);
});

it('memberi silhouette 0 untuk klaster beranggota tunggal', function () {
    $points = [[0.0, 0.0], [0.1, 0.0], [10.0, 10.0]];
    $perSample = $this->evaluator->silhouettePerSample($points, [0, 0, 1]);

    expect($perSample[2])->toBe(0.0)
        ->and($perSample[0])->toBeGreaterThan(0.9);
});

it('menghitung WCSS sebagai jumlah kuadrat jarak ke centroid', function () {
    $points = [[0.0, 0.0], [2.0, 0.0]];
    $assignments = [0, 0];
    $centroids = [[1.0, 0.0]];

    // Dua titik berjarak 1 dari centroid: 1^2 + 1^2 = 2
    expect($this->evaluator->withinClusterSumOfSquares($points, $assignments, $centroids))->toBe(2.0);
});

it('menurunkan WCSS ketika jumlah klaster bertambah', function () {
    $points = [[0.0, 0.0], [1.0, 0.0], [10.0, 0.0], [11.0, 0.0]];

    $satuKlaster = $this->evaluator->withinClusterSumOfSquares($points, [0, 0, 0, 0], [[5.5, 0.0]]);
    $duaKlaster = $this->evaluator->withinClusterSumOfSquares($points, [0, 0, 1, 1], [[0.5, 0.0], [10.5, 0.0]]);

    expect($duaKlaster)->toBeLessThan($satuKlaster);
});

it('memberi Calinski-Harabasz lebih tinggi untuk klaster yang lebih terpisah', function () {
    $terpisah = duaKlasterTerpisah();
    $campur = duaKlasterBercampur();

    $chTerpisah = $this->evaluator->calinskiHarabaszIndex($terpisah['points'], $terpisah['assignments'], $terpisah['centroids']);
    $chCampur = $this->evaluator->calinskiHarabaszIndex($campur['points'], $campur['assignments'], $campur['centroids']);

    expect($chTerpisah)->toBeGreaterThan($chCampur);
});

it('mengembalikan seluruh metrik sekaligus lewat evaluate', function () {
    $d = duaKlasterTerpisah();

    $hasil = $this->evaluator->evaluate($d['points'], $d['assignments'], $d['centroids']);

    expect($hasil)->toHaveKeys([
        'wcss', 'silhouette', 'silhouette_per_sample',
        'davies_bouldin', 'calinski_harabasz', 'cluster_sizes',
    ]);

    expect($hasil['silhouette_per_sample'])->toHaveCount(6)
        ->and($hasil['cluster_sizes'])->toBe([0 => 3, 1 => 3])
        ->and($hasil['silhouette'])->toBeGreaterThan(0.98);
});

it('menghitung ukuran tiap klaster', function () {
    expect($this->evaluator->clusterSizes([0, 1, 1, 2, 2, 2]))->toBe([0 => 1, 1 => 2, 2 => 3]);
});

it('cocok dengan nilai yang dihitung manual pada kasus rujukan', function () {
    // Empat titik pada satu garis: {0,1} sebagai klaster 0 dan {5,6} sebagai klaster 1.
    // Nilai harapan diturunkan manual dari definisi baku tiap metrik.
    $points = [[0.0, 0.0], [1.0, 0.0], [5.0, 0.0], [6.0, 0.0]];
    $assignments = [0, 0, 1, 1];
    $centroids = [[0.5, 0.0], [5.5, 0.0]];

    $perSample = $this->evaluator->silhouettePerSample($points, $assignments);

    expect(round($perSample[0], 7))->toBe(0.8181818)
        ->and(round($perSample[1], 7))->toBe(0.7777778)
        ->and(round($this->evaluator->silhouetteScore($points, $assignments), 7))->toBe(0.7979798)
        ->and(round($this->evaluator->daviesBouldinIndex($points, $assignments, $centroids), 7))->toBe(0.2)
        ->and(round($this->evaluator->calinskiHarabaszIndex($points, $assignments, $centroids), 7))->toBe(50.0)
        ->and(round($this->evaluator->withinClusterSumOfSquares($points, $assignments, $centroids), 7))->toBe(1.0);
});
