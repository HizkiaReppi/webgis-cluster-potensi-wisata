<?php

namespace App\Console\Commands;

use App\Services\KMeansService;
use Illuminate\Console\Command;

class ClusteringRun extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clustering:run
                            {--k=3 : Jumlah cluster yang dibentuk}
                            {--max-iterations=100 : Batas maksimum iterasi}
                            {--initialization=kmeans++ : Metode inisialisasi centroid (kmeans++ atau random)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Jalankan ulang clustering K-Means dan simpan hasilnya ke tabel cluster_results';

    public function handle(KMeansService $kMeansService): int
    {
        $k = (int) $this->option('k');
        $maxIterations = (int) $this->option('max-iterations');
        $initialization = (string) $this->option('initialization');

        $this->info("Menjalankan K-Means dengan k={$k}, maksimum {$maxIterations} iterasi...");

        $result = $kMeansService->run($k, $maxIterations, $initialization);

        if (! $result['success']) {
            $this->error($result['message']);

            return self::FAILURE;
        }

        $this->info($result['message']);

        $distribusi = collect($result['clusters'])
            ->groupBy('potensi')
            ->map(fn ($rows) => $rows->count());

        $this->newLine();
        $this->table(
            ['Potensi', 'Jumlah Kelurahan'],
            $distribusi->map(fn (int $jumlah, string $potensi) => [ucfirst($potensi), $jumlah])->values()->all()
        );

        return self::SUCCESS;
    }
}
