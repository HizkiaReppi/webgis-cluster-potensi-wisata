<?php

namespace App\Http\Controllers;

use App\Models\ClusterResult;
use App\Models\FasilitasPendukung;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\ObjekWisata;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display dashboard page.
     */
    public function index(): View
    {
        $statistics = [
            'total_kecamatan' => Kecamatan::count(),
            'total_kelurahan' => Kelurahan::count(),
            'total_objek_wisata' => ObjekWisata::count(),
            'total_fasilitas' => FasilitasPendukung::count(),
            'total_cluster_tinggi' => ClusterResult::where('potensi', 'tinggi')->count(),
            'total_cluster_sedang' => ClusterResult::where('potensi', 'sedang')->count(),
            'total_cluster_rendah' => ClusterResult::where('potensi', 'rendah')->count(),
        ];

        return view('pages.dashboard.index', compact('statistics'));
    }

    /**
     * Get dashboard statistics as JSON.
     */
    public function statistics(): JsonResponse
    {
        $statistics = [
            'total_kecamatan' => Kecamatan::count(),
            'total_kelurahan' => Kelurahan::count(),
            'total_objek_wisata' => ObjekWisata::count(),
            'total_fasilitas' => FasilitasPendukung::count(),
            'total_cluster_tinggi' => ClusterResult::where('potensi', 'tinggi')->count(),
            'total_cluster_sedang' => ClusterResult::where('potensi', 'sedang')->count(),
            'total_cluster_rendah' => ClusterResult::where('potensi', 'rendah')->count(),
        ];

        return response()->json($statistics);
    }

    /**
     * Get chart data for dashboard.
     */
    public function chartData(): JsonResponse
    {
        // Objek wisata per kecamatan
        $wisatasPerKecamatan = Kecamatan::withCount('kelurahans.objekWisatas')
            ->get()
            ->map(fn ($k) => [
                'kecamatan' => $k->nama,
                'count' => $k->kelurahans_objek_wisatas_count,
            ]);

        // Cluster distribution
        $clusterDistribution = [
            ['label' => 'Potensi Tinggi', 'count' => ClusterResult::where('potensi', 'tinggi')->count(), 'color' => '#ef4444'],
            ['label' => 'Potensi Sedang', 'count' => ClusterResult::where('potensi', 'sedang')->count(), 'color' => '#eab308'],
            ['label' => 'Potensi Rendah', 'count' => ClusterResult::where('potensi', 'rendah')->count(), 'color' => '#22c55e'],
        ];

        // Fasilitas distribution by type
        $fasilitasByType = FasilitasPendukung::selectRaw('jenis, COUNT(*) as count')
            ->groupBy('jenis')
            ->pluck('count', 'jenis')
            ->toArray();

        $fasilitasDistribution = [];
        foreach (FasilitasPendukung::jenisOptions() as $key => $label) {
            $fasilitasDistribution[] = [
                'jenis' => $label,
                'count' => $fasilitasByType[$key] ?? 0,
            ];
        }

        // Perbandingan kelurahan by cluster
        $kelurahanByCluster = ClusterResult::selectRaw('potensi, COUNT(*) as count')
            ->groupBy('potensi')
            ->pluck('count', 'potensi')
            ->toArray();

        return response()->json([
            'wisatas_per_kecamatan' => $wisatasPerKecamatan,
            'cluster_distribution' => $clusterDistribution,
            'fasilitas_distribution' => $fasilitasDistribution,
            'kelurahan_by_cluster' => $kelurahanByCluster,
        ]);
    }
}
