<?php

namespace App\Http\Controllers;

use App\Http\Requests\RunClusteringRequest;
use App\Models\ClusterResult;
use App\Services\KMeansService;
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

        return view('pages.clustering.index', [
            'statistics' => $statistics,
            'hasClusterResults' => $hasClusterResults,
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
            initialization: $request->validated('initialization', 'kmeans++')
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

        // Search by nama kelurahan
        $searchValue = $request->input('search');
        if ($searchValue && is_string($searchValue)) {
            $query->whereHas('kelurahan', fn ($q) => $q->where('nama', 'like', '%'.$searchValue.'%'));
        }

        $recordsTotal = ClusterResult::count();
        $recordsFiltered = $query->count();

        // DataTables server-side pagination
        $start = (int) $request->start;
        $length = (int) $request->length;

        if ($length > 0) {
            $query->skip($start)->take($length);
        }

        $results = $query->orderBy('cluster_number', 'asc')->get();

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
