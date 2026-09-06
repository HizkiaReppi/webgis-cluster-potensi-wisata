<?php

namespace App\Services;

/**
 * Menghitung metrik kualitas hasil clustering.
 *
 * Seluruh method bersifat murni: menerima matriks titik ternormalisasi,
 * penempatan klaster, dan centroid; tidak menyentuh database sama sekali.
 *
 * @phpstan-type Titik array<int, float>
 */
class ClusterEvaluationService
{
    /**
     * Hitung seluruh metrik sekaligus.
     *
     * @param  array<int, array<int, float>>  $points  Titik data ternormalisasi
     * @param  array<int, int>  $assignments  Indeks klaster tiap titik
     * @param  array<int, array<int, float>>  $centroids  Posisi centroid tiap klaster
     * @return array{
     *     wcss: float,
     *     silhouette: float,
     *     silhouette_per_sample: array<int, float>,
     *     davies_bouldin: float,
     *     calinski_harabasz: float,
     *     cluster_sizes: array<int, int>
     * }
     */
    public function evaluate(array $points, array $assignments, array $centroids): array
    {
        $perSample = $this->silhouettePerSample($points, $assignments);

        return [
            'wcss' => round($this->withinClusterSumOfSquares($points, $assignments, $centroids), 6),
            'silhouette' => $perSample === [] ? 0.0 : round(array_sum($perSample) / count($perSample), 6),
            'silhouette_per_sample' => array_map(fn (float $nilai) => round($nilai, 6), $perSample),
            'davies_bouldin' => round($this->daviesBouldinIndex($points, $assignments, $centroids), 6),
            'calinski_harabasz' => round($this->calinskiHarabaszIndex($points, $assignments, $centroids), 6),
            'cluster_sizes' => $this->clusterSizes($assignments),
        ];
    }

    /**
     * Within-Cluster Sum of Squares (inertia). Semakin kecil semakin rapat klaster.
     *
     * @param  array<int, array<int, float>>  $points
     * @param  array<int, int>  $assignments
     * @param  array<int, array<int, float>>  $centroids
     */
    public function withinClusterSumOfSquares(array $points, array $assignments, array $centroids): float
    {
        $total = 0.0;

        foreach ($points as $index => $point) {
            $cluster = $assignments[$index] ?? null;

            if ($cluster === null || ! isset($centroids[$cluster])) {
                continue;
            }

            $total += $this->squaredDistance($point, $centroids[$cluster]);
        }

        return $total;
    }

    /**
     * Silhouette Score rata-rata. Rentang -1 sampai 1; makin mendekati 1 makin baik.
     *
     * @param  array<int, array<int, float>>  $points
     * @param  array<int, int>  $assignments
     */
    public function silhouetteScore(array $points, array $assignments): float
    {
        $perSample = $this->silhouettePerSample($points, $assignments);

        if ($perSample === []) {
            return 0.0;
        }

        return array_sum($perSample) / count($perSample);
    }

    /**
     * Silhouette per titik data.
     *
     * s(i) = (b(i) - a(i)) / max(a(i), b(i))
     * a(i) = rata-rata jarak ke anggota klaster sendiri
     * b(i) = rata-rata jarak terkecil ke klaster lain
     *
     * Titik yang menjadi satu-satunya anggota klaster bernilai 0 (konvensi sklearn).
     *
     * @param  array<int, array<int, float>>  $points
     * @param  array<int, int>  $assignments
     * @return array<int, float>
     */
    public function silhouettePerSample(array $points, array $assignments): array
    {
        $anggota = $this->groupByCluster($assignments);

        // Silhouette tidak terdefinisi bila hanya ada satu klaster.
        if (count($anggota) < 2) {
            return array_fill(0, count($points), 0.0);
        }

        $hasil = [];

        foreach ($points as $index => $point) {
            $klasterSendiri = $assignments[$index] ?? null;

            if ($klasterSendiri === null) {
                $hasil[$index] = 0.0;

                continue;
            }

            $jumlahAnggotaSendiri = count($anggota[$klasterSendiri]);

            if ($jumlahAnggotaSendiri <= 1) {
                $hasil[$index] = 0.0;

                continue;
            }

            $a = $this->rataJarakKe($point, $anggota[$klasterSendiri], $points, $index);

            $b = PHP_FLOAT_MAX;
            foreach ($anggota as $klasterLain => $indeksLain) {
                if ($klasterLain === $klasterSendiri) {
                    continue;
                }

                $b = min($b, $this->rataJarakKe($point, $indeksLain, $points));
            }

            $pembagi = max($a, $b);
            $hasil[$index] = $pembagi > 0.0 ? (($b - $a) / $pembagi) : 0.0;
        }

        return $hasil;
    }

    /**
     * Davies-Bouldin Index. Semakin kecil semakin baik (klaster rapat dan saling berjauhan).
     *
     * @param  array<int, array<int, float>>  $points
     * @param  array<int, int>  $assignments
     * @param  array<int, array<int, float>>  $centroids
     */
    public function daviesBouldinIndex(array $points, array $assignments, array $centroids): float
    {
        $anggota = $this->groupByCluster($assignments);
        $jumlahKlaster = count($anggota);

        if ($jumlahKlaster < 2) {
            return 0.0;
        }

        // Sebaran rata-rata tiap klaster terhadap centroidnya.
        $sebaran = [];
        foreach ($anggota as $klaster => $indeks) {
            if (! isset($centroids[$klaster])) {
                $sebaran[$klaster] = 0.0;

                continue;
            }

            $jumlah = 0.0;
            foreach ($indeks as $i) {
                $jumlah += $this->distance($points[$i], $centroids[$klaster]);
            }

            $sebaran[$klaster] = $indeks === [] ? 0.0 : $jumlah / count($indeks);
        }

        $total = 0.0;
        foreach ($anggota as $i => $_) {
            $maksimum = 0.0;

            foreach ($anggota as $j => $__) {
                if ($i === $j) {
                    continue;
                }

                $jarakCentroid = $this->distance($centroids[$i], $centroids[$j]);

                if ($jarakCentroid <= 0.0) {
                    continue;
                }

                $maksimum = max($maksimum, ($sebaran[$i] + $sebaran[$j]) / $jarakCentroid);
            }

            $total += $maksimum;
        }

        return $total / $jumlahKlaster;
    }

    /**
     * Calinski-Harabasz Index (variance ratio criterion). Semakin besar semakin baik.
     *
     * @param  array<int, array<int, float>>  $points
     * @param  array<int, int>  $assignments
     * @param  array<int, array<int, float>>  $centroids
     */
    public function calinskiHarabaszIndex(array $points, array $assignments, array $centroids): float
    {
        $n = count($points);
        $anggota = $this->groupByCluster($assignments);
        $k = count($anggota);

        if ($k < 2 || $n <= $k) {
            return 0.0;
        }

        $pusatGlobal = $this->meanPoint($points);

        // Between-cluster dispersion
        $between = 0.0;
        foreach ($anggota as $klaster => $indeks) {
            if (! isset($centroids[$klaster])) {
                continue;
            }

            $between += count($indeks) * $this->squaredDistance($centroids[$klaster], $pusatGlobal);
        }

        $within = $this->withinClusterSumOfSquares($points, $assignments, $centroids);

        if ($within <= 0.0) {
            return 0.0;
        }

        return ($between / ($k - 1)) / ($within / ($n - $k));
    }

    /**
     * Jumlah anggota tiap klaster.
     *
     * @param  array<int, int>  $assignments
     * @return array<int, int>
     */
    public function clusterSizes(array $assignments): array
    {
        $ukuran = [];

        foreach ($assignments as $cluster) {
            $ukuran[$cluster] = ($ukuran[$cluster] ?? 0) + 1;
        }

        ksort($ukuran);

        return $ukuran;
    }

    /**
     * Kelompokkan indeks titik berdasarkan klasternya.
     *
     * @param  array<int, int>  $assignments
     * @return array<int, array<int, int>>
     */
    private function groupByCluster(array $assignments): array
    {
        $anggota = [];

        foreach ($assignments as $index => $cluster) {
            $anggota[$cluster][] = $index;
        }

        ksort($anggota);

        return $anggota;
    }

    /**
     * Rata-rata jarak dari satu titik ke sekumpulan indeks titik lain.
     *
     * @param  array<int, float>  $point
     * @param  array<int, int>  $indeks
     * @param  array<int, array<int, float>>  $points
     * @param  int|null  $kecualikan  Indeks yang dilewati (dirinya sendiri)
     */
    private function rataJarakKe(array $point, array $indeks, array $points, ?int $kecualikan = null): float
    {
        $jumlah = 0.0;
        $hitungan = 0;

        foreach ($indeks as $i) {
            if ($i === $kecualikan) {
                continue;
            }

            $jumlah += $this->distance($point, $points[$i]);
            $hitungan++;
        }

        return $hitungan === 0 ? 0.0 : $jumlah / $hitungan;
    }

    /**
     * Titik rata-rata (centroid global) dari seluruh data.
     *
     * @param  array<int, array<int, float>>  $points
     * @return array<int, float>
     */
    private function meanPoint(array $points): array
    {
        if ($points === []) {
            return [];
        }

        $dimensi = count(reset($points));
        $rata = array_fill(0, $dimensi, 0.0);

        foreach ($points as $point) {
            for ($d = 0; $d < $dimensi; $d++) {
                $rata[$d] += $point[$d] ?? 0.0;
            }
        }

        $n = count($points);

        return array_map(fn (float $nilai) => $nilai / $n, $rata);
    }

    /**
     * @param  array<int, float>  $a
     * @param  array<int, float>  $b
     */
    private function distance(array $a, array $b): float
    {
        return sqrt($this->squaredDistance($a, $b));
    }

    /**
     * @param  array<int, float>  $a
     * @param  array<int, float>  $b
     */
    private function squaredDistance(array $a, array $b): float
    {
        $jumlah = 0.0;
        $dimensi = count($a);

        for ($i = 0; $i < $dimensi; $i++) {
            $selisih = ($a[$i] ?? 0.0) - ($b[$i] ?? 0.0);
            $jumlah += $selisih * $selisih;
        }

        return $jumlah;
    }
}
