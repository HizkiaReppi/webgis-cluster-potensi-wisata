<?php

namespace App\Http\Controllers;

use App\Http\Requests\RunClusteringRequest;
use App\Models\ClusteringRun;
use App\Models\ClusterResult;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Services\KMeansService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KMeansController extends Controller
{
    public function __construct(
        private KMeansService $kMeansService
    ) {}

    /**
     * Display clustering page.
     */
    public function index(): View
    {
        $statistics = $this->kMeansService->getStatistics();
        $hasClusterResults = ClusterResult::exists();
        $runTerakhir = ClusteringRun::latest('id')->first();

        return view('pages.clustering.index', [
            'statistics' => $statistics,
            'hasClusterResults' => $hasClusterResults,
            'kecamatans' => Kecamatan::orderBy('nama')->get(['id', 'nama']),
            'runTerakhir' => $runTerakhir,
            'riwayatRun' => ClusteringRun::latest('id')->limit(10)->get(),
            'featureLabels' => $this->featureLabels(),
        ]);
    }

    /**
     * Label ramah-baca untuk tiap fitur clustering.
     *
     * @return array<string, string>
     */
    private function featureLabels(): array
    {
        return [
            'njop' => 'NJOP / NIR',
            'wisata_count' => 'Objek Wisata',
            'fasilitas_count' => 'Fasilitas Pendukung',
            'panjang_jalan' => 'Panjang Jalan (km)',
        ];
    }

    /**
     * Evaluasi beberapa nilai k tanpa menyimpan hasil (Elbow Method & Silhouette).
     */
    public function evaluasi(Request $request): JsonResponse
    {
        $kMin = max(2, (int) $request->input('k_min', 2));
        $kMax = min(10, (int) $request->input('k_max', 10));

        return response()->json(
            $this->kMeansService->evaluateRangeOfK($kMin, $kMax)
        );
    }

    /**
     * Data titik kelurahan untuk scatter plot, beserta centroid run terakhir.
     */
    public function scatter(): JsonResponse
    {
        $run = ClusteringRun::latest('id')->first();

        $titik = ClusterResult::with('kelurahan.kecamatan')->get()->map(fn (ClusterResult $cr) => [
            'nama' => $cr->kelurahan?->nama,
            'kecamatan' => $cr->kelurahan?->kecamatan?->nama,
            'cluster' => $cr->cluster_number,
            'potensi' => $cr->potensi,
            'warna' => $cr->cluster_color,
            'njop' => (float) $cr->njop_raw,
            'wisata_count' => (int) $cr->wisata_count,
            'fasilitas_count' => (int) $cr->fasilitas_count,
            'panjang_jalan' => (float) $cr->panjang_jalan_raw,
        ]);

        return response()->json([
            'titik' => $titik,
            'centroids' => $run?->centroids_original_scale ?? [],
            'potensi_mapping' => $run?->potensi_mapping ?? [],
            'fitur' => $this->featureLabels(),
        ]);
    }

    /**
     * Run clustering algorithm.
     */
    public function run(RunClusteringRequest $request): RedirectResponse
    {
        $result = $this->kMeansService->run(
            k: (int) $request->validated('k', 3),
            maxIterations: (int) $request->validated('max_iterations', 100),
            initialization: $request->validated('initialization', 'kmeans++'),
            nInit: (int) $request->validated('n_init', KMeansService::DEFAULT_N_INIT)
        );

        if ($result['success']) {
            return redirect()->back()->with('success', $result['message']);
        }

        return redirect()->back()->with('error', $result['message']);
    }

    /**
     * Get clustering results as JSON (for API/DataTables).
     */
    public function results(Request $request): JsonResponse
    {
        $query = ClusterResult::with('kelurahan.kecamatan');

        // Filter by kecamatan
        if ($request->filled('kecamatan_id')) {
            $query->whereHas('kelurahan', fn ($q) => $q->where('kecamatan_id', $request->kecamatan_id));
        }

        // Filter by potensi
        if ($request->filled('potensi')) {
            $query->where('potensi', $request->potensi);
        }

        // Search by nama kelurahan / kecamatan.
        // DataTables mengirim kata kunci sebagai search[value], bukan search.
        $searchValue = $request->input('search.value') ?? $request->input('search');

        if (is_string($searchValue) && $searchValue !== '') {
            $query->whereHas('kelurahan', fn ($q) => $q
                ->where('nama', 'like', '%'.$searchValue.'%')
                ->orWhereHas('kecamatan', fn ($kec) => $kec->where('nama', 'like', '%'.$searchValue.'%'))
            );
        }

        $recordsTotal = ClusterResult::count();
        $recordsFiltered = $query->count();

        $this->applySorting($query, $request);

        // DataTables server-side pagination
        $start = (int) $request->start;
        $length = (int) $request->length;

        if ($length > 0) {
            $query->skip($start)->take($length);
        }

        $results = $query->get();

        return response()->json([
            'draw' => (int) $request->draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $results->map(fn (ClusterResult $cr) => [
                'id' => $cr->id,
                'kelurahan' => $cr->kelurahan?->nama,
                'kecamatan' => $cr->kelurahan?->kecamatan?->nama,
                'njop' => $cr->njop_raw,
                'njop_raw' => $cr->njop_raw,
                'wisata_count' => $cr->wisata_count,
                'fasilitas_count' => $cr->fasilitas_count,
                'panjang_jalan' => $cr->panjang_jalan_raw,
                'cluster' => $cr->cluster_number,
                'potensi' => $cr->potensi,
                'potensi_label' => $cr->potensi_label,
                'color' => $cr->cluster_color,
            ]),
        ]);
    }

    /**
     * Terapkan pengurutan server-side dari DataTables.
     *
     * Kolom relasi diurutkan lewat subquery agar tidak perlu join manual.
     *
     * @param  Builder<ClusterResult>  $query
     */
    private function applySorting(Builder $query, Request $request): void
    {
        $sortableColumns = [
            'njop' => 'njop_raw',
            'njop_raw' => 'njop_raw',
            'wisata_count' => 'wisata_count',
            'fasilitas_count' => 'fasilitas_count',
            'panjang_jalan' => 'panjang_jalan_raw',
            'cluster' => 'cluster_number',
            'potensi' => 'potensi',
        ];

        $orderColumnIndex = $request->input('order.0.column');
        $direction = $request->input('order.0.dir') === 'desc' ? 'desc' : 'asc';
        $columnName = $request->input("columns.{$orderColumnIndex}.name");

        if ($columnName === 'kelurahan') {
            $query->orderBy(
                Kelurahan::select('nama')->whereColumn('kelurahans.id', 'cluster_results.kelurahan_id'),
                $direction
            );

            return;
        }

        if ($columnName === 'kecamatan') {
            $query->orderBy(
                Kelurahan::select('kecamatans.nama')
                    ->join('kecamatans', 'kecamatans.id', '=', 'kelurahans.kecamatan_id')
                    ->whereColumn('kelurahans.id', 'cluster_results.kelurahan_id'),
                $direction
            );

            return;
        }

        if (isset($sortableColumns[$columnName])) {
            $query->orderBy($sortableColumns[$columnName], $direction);

            return;
        }

        $query->orderBy('cluster_number', 'asc');
    }

    /**
     * Get clustering statistics.
     */
    public function statistics(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->kMeansService->getStatistics(),
        ]);
    }

    /**
     * Clear clustering results.
     */
    public function clear(): RedirectResponse
    {
        ClusterResult::truncate();

        return redirect()->back()->with('success', 'Hasil clustering berhasil dihapus.');
    }
}
