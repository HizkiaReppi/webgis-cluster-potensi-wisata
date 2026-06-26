<?php

namespace App\Services;

use App\Models\ClusterResult;
use App\Models\Kelurahan;
use Illuminate\Support\Collection;

class KMeansService
{
    public function __construct(
        private NormalizationService $normalizer
    ) {}

    /**
     * Run K-Means clustering algorithm.
     *
     * @param  int  $k  Number of clusters
     * @param  int  $maxIterations  Maximum iterations
     * @param  string  $initialization  Initialization method: 'random' or 'kmeans++'
     * @return array{success: bool, message: string, iterations: int, clusters: array}
     */
    public function run(int $k = 3, int $maxIterations = 100, string $initialization = 'kmeans++'): array
    {
        // 1. Get clustering data
        $data = $this->getClusteringData();

        if ($data->isEmpty()) {
            return [
                'success' => false,
                'message' => 'Tidak ada data kelurahan untuk di-clustering. Pastikan data master sudah diisi.',
                'iterations' => 0,
                'clusters' => [],
            ];
        }

        // 2. Prepare data array
        $dataArray = $data->toArray();

        // 3. Normalize data
        $normalized = $this->normalizer->minMaxNormalize($dataArray);

        // 4. Initialize centroids
        $centroids = $initialization === 'kmeans++'
            ? $this->initializeKMeansPlusPlus($normalized, $k)
            : $this->initializeRandom($normalized, $k);

        // 5. Run K-Means iterations
        $assignments = [];
        $iteration = 0;
        $converged = false;

        while ($iteration < $maxIterations && ! $converged) {
            $iteration++;

            // Assign each data point to nearest centroid
            $newAssignments = $this->assignToClusters($normalized, $centroids, $k);

            // Recalculate centroids
            $newCentroids = $this->recalculateCentroids($normalized, $newAssignments, $k);

            // Check convergence
            $converged = $this->hasConverged($centroids, $newCentroids);

            $assignments = $newAssignments;
            $centroids = $newCentroids;
        }

        // 6. Map clusters to potential levels based on mean values
        $clusterMeans = $this->calculateClusterMeans($normalized, $assignments, $k);
        $potentialMapping = $this->mapToPotentialLevels($clusterMeans);

        // 7. Store results in database
        $this->storeResults($data, $normalized, $assignments, $potentialMapping, $iteration);

        return [
            'success' => true,
            'message' => "Clustering selesai dalam {$iteration} iterasi.",
            'iterations' => $iteration,
            'clusters' => $this->formatClusterResults($data, $assignments, $potentialMapping),
        ];
    }

    /**
     * Get clustering data for all kelurahan.
     */
    private function getClusteringData(): Collection
    {
        return Kelurahan::with(['njops', 'objekWisatas', 'fasilitasPendukungs', 'aksesibilitas'])
            ->get()
            ->map(function (Kelurahan $kelurahan) {
                return [
                    'id' => $kelurahan->id,
                    'nama' => $kelurahan->nama,
                    'kecamatan' => $kelurahan->kecamatan?->nama,
                    'njop' => (float) ($kelurahan->njops->avg('nir') ?? 0),
                    'wisata_count' => $kelurahan->objekWisatas->count(),
                    'fasilitas_count' => $kelurahan->fasilitasPendukungs->count(),
                    'panjang_jalan' => (float) ($kelurahan->aksesibilitas?->panjang_jalan_km ?? 0),
                ];
            });
    }

    /**
     * Initialize centroids randomly from data points.
     */
    private function initializeRandom(array $data, int $k): array
    {
        $indices = array_rand($data, $k);
        if (! is_array($indices)) {
            $indices = [$indices];
        }

        return array_map(fn ($idx) => $this->extractFeatures($data[$idx]), $indices);
    }

    /**
     * Initialize centroids using K-Means++ algorithm for better convergence.
     */
    private function initializeKMeansPlusPlus(array $data, int $k): array
    {
        $n = count($data);

        // Choose first centroid randomly
        $firstIndex = random_int(0, $n - 1);
        $centroids[] = $this->extractFeatures($data[$firstIndex]);

        // Choose remaining centroids
        for ($i = 1; $i < $k; $i++) {
            $distances = [];
            $totalDistance = 0;

            // Calculate distance to nearest centroid for each point
            foreach ($data as $j => $point) {
                $minDist = PHP_FLOAT_MAX;
                foreach ($centroids as $centroid) {
                    $dist = $this->euclideanDistance($this->extractFeatures($point), $centroid);
                    $minDist = min($minDist, $dist);
                }
                $distances[$j] = $minDist;
                $totalDistance += $minDist;
            }

            // Choose next centroid with probability proportional to distance squared
            $random = mt_rand() / mt_getrandmax() * $totalDistance;
            $cumulative = 0;
            foreach ($distances as $j => $dist) {
                $cumulative += $dist;
                if ($cumulative >= $random) {
                    $centroids[] = $this->extractFeatures($data[$j]);
                    break;
                }
            }
        }

        return $centroids;
    }

    /**
     * Extract feature vector from data point.
     */
    private function extractFeatures(array $point): array
    {
        return [
            $point['njop_normalized'] ?? 0,
            $point['wisata_count_normalized'] ?? 0,
            $point['fasilitas_count_normalized'] ?? 0,
            $point['panjang_jalan_normalized'] ?? 0,
        ];
    }

    /**
     * Assign each data point to the nearest centroid.
     */
    private function assignToClusters(array $data, array $centroids, int $k): array
    {
        $assignments = [];

        foreach ($data as $index => $point) {
            $features = $this->extractFeatures($point);
            $minDist = PHP_FLOAT_MAX;
            $cluster = 0;

            for ($i = 0; $i < $k; $i++) {
                $dist = $this->euclideanDistance($features, $centroids[$i]);
                if ($dist < $minDist) {
                    $minDist = $dist;
                    $cluster = $i;
                }
            }

            $assignments[$index] = $cluster;
        }

        return $assignments;
    }

    /**
     * Recalculate centroid positions based on current assignments.
     */
    private function recalculateCentroids(array $data, array $assignments, int $k): array
    {
        $centroids = array_fill(0, $k, [0, 0, 0, 0]);
        $counts = array_fill(0, $k, 0);

        foreach ($data as $index => $point) {
            $cluster = $assignments[$index];
            $features = $this->extractFeatures($point);

            for ($i = 0; $i < 4; $i++) {
                $centroids[$cluster][$i] += $features[$i];
            }
            $counts[$cluster]++;
        }

        // Calculate mean for each centroid
        for ($i = 0; $i < $k; $i++) {
            if ($counts[$i] > 0) {
                $centroids[$i] = array_map(fn ($val) => $val / $counts[$i], $centroids[$i]);
            }
        }

        return $centroids;
    }

    /**
     * Calculate Euclidean distance between two points.
     */
    private function euclideanDistance(array $a, array $b): float
    {
        $sum = 0;
        for ($i = 0; $i < count($a); $i++) {
            $sum += pow($a[$i] - $b[$i], 2);
        }

        return sqrt($sum);
    }

    /**
     * Check if centroids have converged.
     */
    private function hasConverged(array $old, array $new, float $threshold = 0.0001): bool
    {
        for ($i = 0; $i < count($old); $i++) {
            if ($this->euclideanDistance($old[$i], $new[$i]) > $threshold) {
                return false;
            }
        }

        return true;
    }

    /**
     * Calculate mean feature values for each cluster.
     */
    private function calculateClusterMeans(array $data, array $assignments, int $k): array
    {
        $sums = array_fill(0, $k, [0, 0, 0, 0]);
        $counts = array_fill(0, $k, 0);

        foreach ($data as $index => $point) {
            $cluster = $assignments[$index];
            $features = $this->extractFeatures($point);

            for ($i = 0; $i < 4; $i++) {
                $sums[$cluster][$i] += $features[$i];
            }
            $counts[$cluster]++;
        }

        // Calculate means
        $means = [];
        for ($i = 0; $i < $k; $i++) {
            $divisor = $counts[$i] > 0 ? $counts[$i] : 1;
            $means[$i] = array_sum($sums[$i]) / ($divisor * 4); // Average across all features
        }

        return $means;
    }

    /**
     * Map clusters to potential levels based on mean values.
     */
    private function mapToPotentialLevels(array $clusterMeans): array
    {
        // Sort clusters by mean value (descending)
        $sorted = $clusterMeans;
        arsort($sorted);

        $keys = array_keys($sorted);
        $mapping = [];

        // Highest mean = tinggi, medium = sedang, lowest = rendah
        $potentials = [ClusterResult::POTENSI_TINGGI, ClusterResult::POTENSI_SEDANG, ClusterResult::POTENSI_RENDAH];

        foreach ($keys as $i => $clusterNum) {
            $mapping[$clusterNum] = $potentials[$i] ?? ClusterResult::POTENSI_RENDAH;
        }

        return $mapping;
    }

    /**
     * Store clustering results in database.
     */
    private function storeResults(Collection $data, array $normalized, array $assignments, array $potentialMapping, int $iteration): void
    {
        // Clear existing results first (truncate commits implicitly in MySQL)
        ClusterResult::truncate();

        // Get stats for denormalization
        $stats = $this->normalizer->getStats($data->toArray());

        // Insert new results
        $records = [];
        foreach ($data as $index => $kelurahan) {
            $norm = $normalized[$index];
            $cluster = $assignments[$index];

            $records[] = [
                'kelurahan_id' => $kelurahan['id'],
                'cluster_number' => $cluster,
                'potensi' => $potentialMapping[$cluster],
                'njop_normalized' => $norm['njop_normalized'],
                'wisata_count_normalized' => $norm['wisata_count_normalized'],
                'fasilitas_count_normalized' => $norm['fasilitas_count_normalized'],
                'panjang_jalan_normalized' => $norm['panjang_jalan_normalized'],
                'njop_raw' => $this->normalizer->denormalize(
                    $norm['njop_normalized'],
                    $stats['njop']['min'],
                    $stats['njop']['max']
                ),
                'wisata_count' => $kelurahan['wisata_count'],
                'fasilitas_count' => $kelurahan['fasilitas_count'],
                'panjang_jalan_raw' => $this->normalizer->denormalize(
                    $norm['panjang_jalan_normalized'],
                    $stats['panjang_jalan']['min'],
                    $stats['panjang_jalan']['max']
                ),
                'iteration_count' => $iteration,
                'converged_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Bulk insert for better performance
        foreach (array_chunk($records, 100) as $chunk) {
            ClusterResult::insert($chunk);
        }
    }

    /**
     * Format clustering results for response.
     */
    private function formatClusterResults(Collection $data, array $assignments, array $potentialMapping): array
    {
        $results = [];

        foreach ($data as $index => $kelurahan) {
            $cluster = $assignments[$index];
            $results[] = [
                'kelurahan_id' => $kelurahan['id'],
                'nama' => $kelurahan['nama'],
                'kecamatan' => $kelurahan['kecamatan'],
                'cluster' => $cluster,
                'potensi' => $potentialMapping[$cluster],
                'njop' => $kelurahan['njop'],
                'wisata_count' => $kelurahan['wisata_count'],
                'fasilitas_count' => $kelurahan['fasilitas_count'],
                'panjang_jalan' => $kelurahan['panjang_jalan'],
            ];
        }

        return $results;
    }

    /**
     * Get clustering statistics.
     */
    public function getStatistics(): array
    {
        $total = ClusterResult::count();
        $tinggi = ClusterResult::where('potensi', ClusterResult::POTENSI_TINGGI)->count();
        $sedang = ClusterResult::where('potensi', ClusterResult::POTENSI_SEDANG)->count();
        $rendah = ClusterResult::where('potensi', ClusterResult::POTENSI_RENDAH)->count();

        return [
            'total_kelurahan' => $total,
            'cluster_tinggi' => $tinggi,
            'cluster_sedang' => $sedang,
            'cluster_rendah' => $rendah,
        ];
    }
}
