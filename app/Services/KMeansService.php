<?php

namespace App\Services;

use App\Models\ClusteringRun;
use App\Models\ClusterResult;
use App\Models\Kelurahan;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class KMeansService
{
    private const RANDOM_SEED = 42;

    private array $featureColumns = ['njop', 'wisata_count', 'fasilitas_count', 'panjang_jalan'];

    /**
     * Berapa kali inisialisasi diulang; hasil dengan WCSS terendah yang dipakai.
     * Setara parameter n_init pada sklearn.
     */
    public const DEFAULT_N_INIT = 10;

    /**
     * Jumlah riwayat run yang dipertahankan di tabel clustering_runs.
     */
    public const MAX_RUN_HISTORY = 20;

    public function __construct(
        private NormalizationService $normalizer,
        private ClusterEvaluationService $evaluator
    ) {}

    /**
     * Run K-Means clustering algorithm.
     *
     * @param  int  $k  Jumlah klaster
     * @param  int  $maxIterations  Batas maksimum iterasi
     * @param  string  $initialization  Metode inisialisasi: 'random' atau 'kmeans++'
     * @param  int  $nInit  Jumlah pengulangan inisialisasi (hasil WCSS terendah yang dipakai)
     * @return array<string, mixed>
     */
    public function run(
        int $k = 3,
        int $maxIterations = 100,
        string $initialization = 'kmeans++',
        int $nInit = self::DEFAULT_N_INIT
    ): array {
        // Seed tetap agar hasil dapat direproduksi. Catatan: ini menyetel Mersenne Twister milik PHP,
        // yang menghasilkan barisan acak berbeda dari numpy random_state=42 pada sklearn.
        $this->setRandomSeed();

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
        $stats = $this->normalizer->getStats($dataArray, $this->featureColumns);
        $normalized = $this->normalizer->minMaxNormalize($dataArray, $this->featureColumns);

        // 4-5. Jalankan K-Means (inti algoritma, murni tanpa akses database)
        $matrix = $this->toMatrix($normalized);
        $hasil = $this->cluster($matrix, $k, $maxIterations, $initialization, $nInit);

        $centroids = $hasil['centroids'];
        $assignments = $hasil['assignments'];
        $iteration = $hasil['iterations'];

        // 6. Petakan klaster ke tingkat potensi berdasarkan skor centroid ternormalisasi
        $centroidScores = $this->calculateCentroidScores($centroids);
        $potentialMapping = $this->mapToPotentialLevels($centroidScores);

        // 7. Hitung metrik kualitas klaster
        $metrik = $this->evaluator->evaluate($matrix, $assignments, $centroids);

        // 8. Catat riwayat run beserta metriknya
        $run = $this->storeRun(
            k: $k,
            maxIterations: $maxIterations,
            initialization: $initialization,
            nInit: $nInit,
            iteration: $iteration,
            converged: $hasil['converged'],
            centroids: $centroids,
            centroidsOriginal: $this->denormalizeCentroids($centroids, $stats),
            stats: $stats,
            potentialMapping: $potentialMapping,
            centroidScores: $centroidScores,
            metrik: $metrik,
        );

        // 9. Simpan penempatan klaster untuk run terakhir
        $this->storeResults($data, $normalized, $assignments, $potentialMapping, $iteration, $centroidScores, $run->id);

        return [
            'success' => true,
            'message' => "Clustering selesai dalam {$iteration} iterasi.",
            'run_id' => $run->id,
            'iterations' => $iteration,
            'converged' => $hasil['converged'],
            'centroids' => $centroids,
            'centroids_asli' => $this->denormalizeCentroids($centroids, $stats),
            'centroid_scores' => $centroidScores,
            'potensi_mapping' => $potentialMapping,
            'feature_stats' => $stats,
            'metrik' => $metrik,
            'clusters' => $this->formatClusterResults($data, $assignments, $potentialMapping),
        ];
    }

    /**
     * Inti algoritma K-Means. Murni: menerima matriks titik, tidak menyentuh database.
     *
     * Inisialisasi diulang sebanyak $nInit kali dan hasil dengan WCSS terendah yang dipilih,
     * setara perilaku n_init pada sklearn.
     *
     * @param  array<int, array<int, float>>  $points
     * @return array{
     *     assignments: array<int, int>,
     *     centroids: array<int, array<int, float>>,
     *     iterations: int,
     *     converged: bool,
     *     wcss: float
     * }
     */
    public function cluster(
        array $points,
        int $k,
        int $maxIterations = 100,
        string $initialization = 'kmeans++',
        int $nInit = self::DEFAULT_N_INIT
    ): array {
        $terbaik = null;

        for ($percobaan = 0; $percobaan < max(1, $nInit); $percobaan++) {
            $kandidat = $this->clusterSekali($points, $k, $maxIterations, $initialization);

            if ($terbaik === null || $kandidat['wcss'] < $terbaik['wcss']) {
                $terbaik = $kandidat;
            }
        }

        return $terbaik;
    }

    /**
     * Satu kali percobaan K-Means dari satu inisialisasi centroid.
     *
     * @param  array<int, array<int, float>>  $points
     * @return array{
     *     assignments: array<int, int>,
     *     centroids: array<int, array<int, float>>,
     *     iterations: int,
     *     converged: bool,
     *     wcss: float
     * }
     */
    private function clusterSekali(array $points, int $k, int $maxIterations, string $initialization): array
    {
        $centroids = $initialization === 'random'
            ? $this->initializeRandom($points, $k)
            : $this->initializeKMeansPlusPlus($points, $k);

        $assignments = [];
        $iteration = 0;
        $converged = false;

        while ($iteration < $maxIterations && ! $converged) {
            $iteration++;

            $newAssignments = $this->assignToClusters($points, $centroids, $k);
            $newCentroids = $this->recalculateCentroids($points, $newAssignments, $k, $centroids);

            $converged = $this->hasConverged($centroids, $newCentroids);

            $assignments = $newAssignments;
            $centroids = $newCentroids;
        }

        return [
            'assignments' => $assignments,
            'centroids' => $centroids,
            'iterations' => $iteration,
            'converged' => $converged,
            'wcss' => $this->evaluator->withinClusterSumOfSquares($points, $assignments, $centroids),
        ];
    }

    /**
     * Jalankan clustering untuk beberapa nilai k tanpa menyimpan apa pun.
     *
     * Dipakai untuk Elbow Method dan perbandingan Silhouette guna membuktikan
     * nilai k yang paling sesuai secara empiris.
     *
     * @return array{success: bool, message: string, hasil: array<int, array<string, mixed>>}
     */
    public function evaluateRangeOfK(
        int $kMin = 2,
        int $kMax = 10,
        int $maxIterations = 100,
        string $initialization = 'kmeans++'
    ): array {
        $this->setRandomSeed();

        $data = $this->getClusteringData();

        if ($data->isEmpty()) {
            return [
                'success' => false,
                'message' => 'Tidak ada data kelurahan untuk dievaluasi.',
                'hasil' => [],
            ];
        }

        $dataArray = $data->toArray();
        $normalized = $this->normalizer->minMaxNormalize($dataArray, $this->featureColumns);
        $matrix = $this->toMatrix($normalized);

        // Jumlah klaster tidak boleh melebihi jumlah data.
        $kMax = min($kMax, count($matrix) - 1);
        $kMin = max(2, $kMin);

        $hasil = [];
        for ($k = $kMin; $k <= $kMax; $k++) {
            $run = $this->cluster($matrix, $k, $maxIterations, $initialization);
            $metrik = $this->evaluator->evaluate($matrix, $run['assignments'], $run['centroids']);

            $hasil[] = [
                'k' => $k,
                'wcss' => $metrik['wcss'],
                'silhouette' => $metrik['silhouette'],
                'davies_bouldin' => $metrik['davies_bouldin'],
                'calinski_harabasz' => $metrik['calinski_harabasz'],
                'iterations' => $run['iterations'],
                'converged' => $run['converged'],
                'cluster_sizes' => $metrik['cluster_sizes'],
            ];
        }

        // Lengkapi tiap baris dengan penurunan WCSS terhadap k sebelumnya.
        foreach ($hasil as $i => $baris) {
            $hasil[$i]['delta_wcss'] = $i === 0
                ? null
                : round($hasil[$i - 1]['wcss'] - $baris['wcss'], 6);
        }

        $elbow = $this->detectElbow($hasil);
        $silhouetteTerbaik = $this->argMax($hasil, 'silhouette');

        return [
            'success' => true,
            'message' => "Evaluasi selesai untuk k={$kMin} sampai k={$kMax}.",
            'hasil' => $hasil,
            'elbow_k' => $elbow,
            'silhouette_terbaik_k' => $silhouetteTerbaik,
            'davies_bouldin_terbaik_k' => $this->argMin($hasil, 'davies_bouldin'),
        ];
    }

    /**
     * Tentukan titik siku (elbow) kurva WCSS secara objektif.
     *
     * Memakai metode jarak tegak lurus terhadap garis lurus yang menghubungkan
     * titik pertama dan terakhir kurva; k dengan jarak terbesar adalah sikunya.
     *
     * @param  array<int, array<string, mixed>>  $hasil
     */
    private function detectElbow(array $hasil): ?int
    {
        if (count($hasil) < 3) {
            return null;
        }

        $pertama = reset($hasil);
        $terakhir = end($hasil);

        $x1 = (float) $pertama['k'];
        $y1 = (float) $pertama['wcss'];
        $x2 = (float) $terakhir['k'];
        $y2 = (float) $terakhir['wcss'];

        $panjang = sqrt((($y2 - $y1) ** 2) + (($x2 - $x1) ** 2));

        if ($panjang <= 0.0) {
            return null;
        }

        $jarakTerjauh = -1.0;
        $elbow = null;

        foreach ($hasil as $baris) {
            $x0 = (float) $baris['k'];
            $y0 = (float) $baris['wcss'];

            $jarak = abs((($y2 - $y1) * $x0) - (($x2 - $x1) * $y0) + ($x2 * $y1) - ($y2 * $x1)) / $panjang;

            if ($jarak > $jarakTerjauh) {
                $jarakTerjauh = $jarak;
                $elbow = (int) $baris['k'];
            }
        }

        return $elbow;
    }

    /**
     * Nilai k dengan metrik tertinggi.
     *
     * @param  array<int, array<string, mixed>>  $hasil
     */
    private function argMax(array $hasil, string $metrik): ?int
    {
        $terbaik = null;
        foreach ($hasil as $baris) {
            if ($terbaik === null || $baris[$metrik] > $terbaik[$metrik]) {
                $terbaik = $baris;
            }
        }

        return $terbaik === null ? null : (int) $terbaik['k'];
    }

    /**
     * Nilai k dengan metrik terendah.
     *
     * @param  array<int, array<string, mixed>>  $hasil
     */
    private function argMin(array $hasil, string $metrik): ?int
    {
        $terbaik = null;
        foreach ($hasil as $baris) {
            if ($terbaik === null || $baris[$metrik] < $terbaik[$metrik]) {
                $terbaik = $baris;
            }
        }

        return $terbaik === null ? null : (int) $terbaik['k'];
    }

    /**
     * Ubah baris ternormalisasi berkunci menjadi matriks float biasa.
     *
     * @param  array<int, array<string, mixed>>  $normalized
     * @return array<int, array<int, float>>
     */
    private function toMatrix(array $normalized): array
    {
        return array_values(array_map(
            fn (array $row) => $this->extractFeatures($row),
            $normalized
        ));
    }

    /**
     * Kembalikan centroid ke skala asli tiap fitur.
     *
     * @param  array<int, array<int, float>>  $centroids
     * @param  array<string, array{min: float, max: float}>  $stats
     * @return array<int, array<string, float>>
     */
    private function denormalizeCentroids(array $centroids, array $stats): array
    {
        $hasil = [];

        foreach ($centroids as $index => $centroid) {
            $baris = [];
            foreach ($this->featureColumns as $i => $column) {
                $baris[$column] = round($this->normalizer->denormalize(
                    $centroid[$i] ?? 0.0,
                    $stats[$column]['min'],
                    $stats[$column]['max']
                ), 4);
            }
            $hasil[$index] = $baris;
        }

        return $hasil;
    }

    /**
     * Set random seed for reproducibility (matching sklearn random_state=42).
     */
    private function setRandomSeed(): void
    {
        mt_srand(self::RANDOM_SEED);
        srand(self::RANDOM_SEED);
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
     * Extract feature vector from data point (normalized values).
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
     * Inisialisasi centroid dengan algoritma K-Means++.
     *
     * Centroid pertama dipilih acak, sisanya dipilih dengan peluang sebanding
     * kuadrat jarak ke centroid terdekat sehingga cenderung tersebar merata.
     *
     * @param  array<int, array<int, float>>  $points
     * @return array<int, array<int, float>>
     */
    private function initializeKMeansPlusPlus(array $points, int $k): array
    {
        $n = count($points);
        $centroids = [$points[mt_rand(0, $n - 1)]];

        for ($i = 1; $i < $k; $i++) {
            $distances = [];
            $totalDistance = 0.0;

            foreach ($points as $j => $point) {
                $minDist = PHP_FLOAT_MAX;
                foreach ($centroids as $centroid) {
                    $minDist = min($minDist, $this->euclideanDistanceSquared($point, $centroid));
                }
                $distances[$j] = $minDist;
                $totalDistance += $minDist;
            }

            // Bila seluruh titik berimpit dengan centroid, ambil titik acak.
            if ($totalDistance <= 0.0) {
                $centroids[] = $points[mt_rand(0, $n - 1)];

                continue;
            }

            $random = (mt_rand() / mt_getrandmax()) * $totalDistance;
            $cumulative = 0.0;
            foreach ($distances as $j => $dist) {
                $cumulative += $dist;
                if ($cumulative >= $random) {
                    $centroids[] = $points[$j];
                    break;
                }
            }
        }

        return $centroids;
    }

    /**
     * Inisialisasi centroid secara acak (Forgy): ambil k titik data berbeda.
     *
     * Disediakan sebagai pembanding K-Means++ untuk keperluan analisis.
     *
     * @param  array<int, array<int, float>>  $points
     * @return array<int, array<int, float>>
     */
    private function initializeRandom(array $points, int $k): array
    {
        $n = count($points);
        $indeks = range(0, $n - 1);
        shuffle($indeks);

        $centroids = [];
        for ($i = 0; $i < $k; $i++) {
            // Bila k melebihi jumlah data, ulangi dari awal daftar indeks.
            $centroids[] = $points[$indeks[$i % $n]];
        }

        return $centroids;
    }

    /**
     * Tempatkan tiap titik ke centroid terdekat.
     *
     * @param  array<int, array<int, float>>  $points
     * @param  array<int, array<int, float>>  $centroids
     * @return array<int, int>
     */
    private function assignToClusters(array $points, array $centroids, int $k): array
    {
        $assignments = [];

        foreach ($points as $index => $point) {
            $minDist = PHP_FLOAT_MAX;
            $cluster = 0;

            for ($i = 0; $i < $k; $i++) {
                $dist = $this->euclideanDistanceSquared($point, $centroids[$i]);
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
     * Hitung ulang posisi centroid sebagai rata-rata anggota klasternya.
     *
     * Klaster yang kehilangan seluruh anggotanya mempertahankan posisi sebelumnya
     * agar tidak runtuh ke titik nol.
     *
     * @param  array<int, array<int, float>>  $points
     * @param  array<int, int>  $assignments
     * @param  array<int, array<int, float>>  $previousCentroids
     * @return array<int, array<int, float>>
     */
    private function recalculateCentroids(array $points, array $assignments, int $k, array $previousCentroids = []): array
    {
        // Dimensi diturunkan dari data agar method ini tetap murni dan tidak
        // terikat pada daftar fitur milik service.
        $numFeatures = $points === [] ? 0 : count(reset($points));
        $centroids = array_fill(0, $k, array_fill(0, $numFeatures, 0.0));
        $counts = array_fill(0, $k, 0);

        foreach ($points as $index => $point) {
            $cluster = $assignments[$index];

            for ($i = 0; $i < $numFeatures; $i++) {
                $centroids[$cluster][$i] += $point[$i];
            }
            $counts[$cluster]++;
        }

        for ($i = 0; $i < $k; $i++) {
            if ($counts[$i] > 0) {
                $centroids[$i] = array_map(fn (float $val) => $val / $counts[$i], $centroids[$i]);

                continue;
            }

            $centroids[$i] = $previousCentroids[$i] ?? $centroids[$i];
        }

        return $centroids;
    }

    /**
     * Calculate Euclidean distance between two points.
     */
    private function euclideanDistance(array $a, array $b): float
    {
        return sqrt($this->euclideanDistanceSquared($a, $b));
    }

    /**
     * Calculate squared Euclidean distance (faster for comparisons).
     */
    private function euclideanDistanceSquared(array $a, array $b): float
    {
        $sum = 0;
        for ($i = 0; $i < count($a); $i++) {
            $sum += pow($a[$i] - $b[$i], 2);
        }

        return $sum;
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
     * Hitung skor tiap centroid sebagai jumlah nilai ternormalisasi keempat variabel.
     *
     * Penjumlahan sengaja dilakukan pada skala ternormalisasi (masing-masing 0-1),
     * bukan pada skala asli. Pada skala asli NJOP bernilai puluhan hingga ratusan
     * sementara jumlah objek wisata dan fasilitas hanya satuan, sehingga NJOP akan
     * menentukan hampir seluruh urutan label dan tiga variabel lain praktis tidak
     * berpengaruh. Dengan skala ternormalisasi, keempat variabel berbobot setara.
     *
     * Rentang nilai: 0 (terendah di semua variabel) sampai 4 (tertinggi di semua variabel).
     *
     * @param  array<int, array<int, float>>  $normalizedCentroids
     * @return array<int, float>
     */
    private function calculateCentroidScores(array $normalizedCentroids): array
    {
        $skor = [];

        foreach ($normalizedCentroids as $clusterIndex => $centroid) {
            $skor[$clusterIndex] = array_sum(array_slice($centroid, 0, count($this->featureColumns)));
        }

        return $skor;
    }

    /**
     * Map clusters to potential levels based on centroid sum (like notebook).
     * Highest sum = Potensi Tinggi, Medium = Sedang, Lowest = Rendah
     */
    private function mapToPotentialLevels(array $centroidScores): array
    {
        // Urutkan klaster berdasarkan skor centroid, dari terkecil ke terbesar.
        $sorted = $centroidScores;
        asort($sorted);

        $keys = array_keys($sorted);
        $jumlahKlaster = count($keys);

        // Kolom `potensi` berupa enum tiga nilai, sehingga hanya k=2 dan k=3
        // yang dapat dipetakan tanpa kehilangan makna label.
        $skala = match ($jumlahKlaster) {
            2 => [ClusterResult::POTENSI_RENDAH, ClusterResult::POTENSI_TINGGI],
            3 => [ClusterResult::POTENSI_RENDAH, ClusterResult::POTENSI_SEDANG, ClusterResult::POTENSI_TINGGI],
            default => throw new InvalidArgumentException(
                "Pelabelan potensi hanya mendukung k=2 atau k=3, diminta k={$jumlahKlaster}. ".
                'Gunakan mode evaluasi (evaluateRangeOfK) untuk menjajaki nilai k lain tanpa menyimpan hasil.'
            ),
        };

        $mapping = [];
        foreach ($keys as $i => $clusterNum) {
            $mapping[$clusterNum] = $skala[$i];
        }

        return $mapping;
    }

    /**
     * Catat satu eksekusi clustering beserta metrik kualitasnya.
     *
     * @param  array<int, array<int, float>>  $centroids
     * @param  array<int, array<string, float>>  $centroidsOriginal
     * @param  array<string, array{min: float, max: float}>  $stats
     * @param  array<int, string>  $potentialMapping
     * @param  array<string, mixed>  $metrik
     */
    private function storeRun(
        int $k,
        int $maxIterations,
        string $initialization,
        int $nInit,
        int $iteration,
        bool $converged,
        array $centroids,
        array $centroidsOriginal,
        array $stats,
        array $potentialMapping,
        array $centroidScores,
        array $metrik,
    ): ClusteringRun {
        $run = ClusteringRun::create([
            'k' => $k,
            'max_iterations' => $maxIterations,
            'initialization' => $initialization,
            'n_init' => $nInit,
            'iteration_count' => $iteration,
            'converged' => $converged,
            'wcss' => $metrik['wcss'],
            'silhouette_score' => $metrik['silhouette'],
            'davies_bouldin_index' => $metrik['davies_bouldin'],
            'calinski_harabasz_index' => $metrik['calinski_harabasz'],
            'centroids' => $centroids,
            'centroids_original_scale' => $centroidsOriginal,
            'feature_stats' => $stats,
            'potensi_mapping' => $potentialMapping,
            'centroid_scores' => $centroidScores,
            'cluster_sizes' => $metrik['cluster_sizes'],
            'user_id' => auth()->id(),
        ]);

        $this->pruneRunHistory();

        return $run;
    }

    /**
     * Sisakan sejumlah run terakhir saja agar tabel riwayat tidak tumbuh tanpa batas.
     */
    private function pruneRunHistory(int $simpan = self::MAX_RUN_HISTORY): void
    {
        $idDipertahankan = ClusteringRun::query()
            ->latest('id')
            ->limit($simpan)
            ->pluck('id');

        ClusteringRun::query()->whereNotIn('id', $idDipertahankan)->delete();
    }

    /**
     * Store clustering results in database.
     */
    private function storeResults(Collection $data, array $normalized, array $assignments, array $potentialMapping, int $iteration, array $centroidScores, ?int $runId = null): void
    {
        // Clear existing results first
        ClusterResult::truncate();

        // Get stats for denormalization
        $stats = $this->normalizer->getStats($data->toArray(), $this->featureColumns);

        // Insert new results
        $records = [];
        foreach ($data as $index => $kelurahan) {
            $norm = $normalized[$index];
            $cluster = $assignments[$index];

            $records[] = [
                'kelurahan_id' => $kelurahan['id'],
                'clustering_run_id' => $runId,
                'cluster_number' => $cluster,
                'cluster_sum' => $centroidScores[$cluster] ?? 0,
                'potensi' => $potentialMapping[$cluster],
                // NJOP normalized and raw
                'njop_normalized' => $norm['njop_normalized'] ?? 0,
                'njop_raw' => $this->normalizer->denormalize(
                    $norm['njop_normalized'] ?? 0,
                    $stats['njop']['min'],
                    $stats['njop']['max']
                ),
                // WISATA COUNT - raw and normalized
                'wisata_count' => $kelurahan['wisata_count'],
                'wisata_count_normalized' => $norm['wisata_count_normalized'] ?? 0,
                // FASILITAS COUNT - raw and normalized
                'fasilitas_count' => $kelurahan['fasilitas_count'],
                'fasilitas_count_normalized' => $norm['fasilitas_count_normalized'] ?? 0,
                // PANJANG JALAN - raw and normalized
                'panjang_jalan_raw' => $this->normalizer->denormalize(
                    $norm['panjang_jalan_normalized'] ?? 0,
                    $stats['panjang_jalan']['min'],
                    $stats['panjang_jalan']['max']
                ),
                'panjang_jalan_normalized' => $norm['panjang_jalan_normalized'] ?? 0,
                // Metadata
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
