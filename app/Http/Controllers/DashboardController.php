<?php

namespace App\Http\Controllers;

use App\Models\ClusterResult;
use App\Models\FasilitasPendukung;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\Njop;
use App\Models\ObjekWisata;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Ekspresi SQL skor gabungan per kelurahan: jumlah keempat nilai ternormalisasi.
     * Dipakai untuk pemeringkatan karena `cluster_sum` bernilai sama bagi seluruh
     * anggota klaster yang sama.
     */
    private const SKOR_KELURAHAN = '(njop_normalized + wisata_count_normalized + fasilitas_count_normalized + panjang_jalan_normalized)';

    /**
     * Skor gabungan satu kelurahan pada skala ternormalisasi (0-4).
     */
    private function skorKelurahan(ClusterResult $result): float
    {
        return (float) $result->njop_normalized
            + (float) $result->wisata_count_normalized
            + (float) $result->fasilitas_count_normalized
            + (float) $result->panjang_jalan_normalized;
    }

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
            'total_njop' => Njop::count(),
            'total_cluster_tinggi' => ClusterResult::where('potensi', 'tinggi')->count(),
            'total_cluster_sedang' => ClusterResult::where('potensi', 'sedang')->count(),
            'total_cluster_rendah' => ClusterResult::where('potensi', 'rendah')->count(),
        ];

        // Peringkat kelurahan berpotensi tinggi.
        // Diurutkan memakai skor per kelurahan, bukan cluster_sum: cluster_sum bernilai
        // sama untuk seluruh anggota satu klaster sehingga urutannya tidak bermakna.
        $topKelurahan = ClusterResult::with(['kelurahan.kecamatan'])
            ->where('potensi', 'tinggi')
            ->orderByRaw(self::SKOR_KELURAHAN.' desc')
            ->take(5)
            ->get()
            ->map(fn ($r) => [
                'nama' => $r->kelurahan?->nama,
                'kecamatan' => $r->kelurahan?->kecamatan?->nama,
                'cluster_sum' => round($this->skorKelurahan($r), 2),
                'njop_normalized' => $r->njop_normalized,
            ]);

        return view('pages.dashboard.index', compact('statistics', 'topKelurahan'));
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
            'total_njop' => Njop::count(),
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
        // 1. Cluster distribution
        $clusterDistribution = [
            ['label' => 'Potensi Tinggi', 'count' => ClusterResult::where('potensi', 'tinggi')->count(), 'color' => '#ef4444'],
            ['label' => 'Potensi Sedang', 'count' => ClusterResult::where('potensi', 'sedang')->count(), 'color' => '#eab308'],
            ['label' => 'Potensi Rendah', 'count' => ClusterResult::where('potensi', 'rendah')->count(), 'color' => '#22c55e'],
        ];

        // 2. Objek wisata per kecamatan
        $wisatasPerKecamatan = [];
        $kecamatans = Kecamatan::with([
            'kelurahans.objekWisatas',
            'kelurahans.njops',
            'kelurahans.fasilitasPendukungs',
            'kelurahans.clusterResult',
        ])->get();
        foreach ($kecamatans as $kec) {
            $wisatasPerKecamatan[] = [
                'kecamatan' => $kec->nama,
                'count' => $kec->kelurahans->sum(fn ($kel) => $kel->objekWisatas->count()),
            ];
        }

        // 3. Fasilitas distribution by type
        $fasByType = FasilitasPendukung::selectRaw('jenis, COUNT(*) as count')
            ->groupBy('jenis')
            ->pluck('count', 'jenis')
            ->toArray();

        $fasilitasDistribution = [];
        foreach (FasilitasPendukung::jenisOptions() as $key => $label) {
            $fasilitasDistribution[] = [
                'jenis' => $label,
                'key' => $key,
                'count' => $fasByType[$key] ?? 0,
            ];
        }

        // 4. Average NJOP per kecamatan
        $njopPerKecamatan = [];
        foreach ($kecamatans as $kec) {
            $avgNjop = $kec->kelurahans
                ->map(fn ($kel) => $kel->njops->avg('nir') ?? 0)
                ->filter(fn ($v) => $v > 0)
                ->avg();

            $njopPerKecamatan[] = [
                'kecamatan' => $kec->nama,
                'avg_njop' => $avgNjop ? round($avgNjop / 1000000, 1) : 0, // dalam jutaan
            ];
        }

        // 5. Peringkat 10 kelurahan berdasarkan skor gabungan keempat variabel
        $topKelurahanByCluster = ClusterResult::with('kelurahan.kecamatan')
            ->orderByRaw(self::SKOR_KELURAHAN.' desc')
            ->take(10)
            ->get()
            ->map(fn ($r) => [
                'nama' => $r->kelurahan?->nama ?? 'Unknown',
                'kecamatan' => $r->kelurahan?->kecamatan?->nama ?? 'Unknown',
                'cluster_sum' => round($this->skorKelurahan($r), 2),
                'potensi' => $r->potensi,
                'njop' => round($r->njop_normalized * 100, 1),
                'wisata' => $r->wisata_count,
                'fasilitas' => $r->fasilitas_count,
            ]);

        // 6. Fasilitas per kecamatan
        $fasilitasPerKecamatan = [];
        foreach ($kecamatans as $kec) {
            $fasilitasPerKecamatan[] = [
                'kecamatan' => $kec->nama,
                'count' => $kec->kelurahans->sum(fn ($kel) => $kel->fasilitasPendukungs->count()),
            ];
        }

        // 7. Cluster by kecamatan
        $clusterByKecamatan = [];
        foreach ($kecamatans as $kec) {
            $clusters = $kec->kelurahans
                ->map(fn ($kel) => $kel->clusterResult?->potensi)
                ->filter()
                ->countBy();

            $clusterByKecamatan[] = [
                'kecamatan' => $kec->nama,
                'tinggi' => $clusters['tinggi'] ?? 0,
                'sedang' => $clusters['sedang'] ?? 0,
                'rendah' => $clusters['rendah'] ?? 0,
            ];
        }

        return response()->json([
            'cluster_distribution' => $clusterDistribution,
            'wisatas_per_kecamatan' => $wisatasPerKecamatan,
            'fasilitas_distribution' => $fasilitasDistribution,
            'njop_per_kecamatan' => $njopPerKecamatan,
            'top_kelurahan' => $topKelurahanByCluster,
            'fasilitas_per_kecamatan' => $fasilitasPerKecamatan,
            'cluster_by_kecamatan' => $clusterByKecamatan,
        ]);
    }
}
