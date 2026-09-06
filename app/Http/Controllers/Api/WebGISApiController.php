<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClusterResult;
use App\Models\FasilitasPendukung;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\ObjekWisata;
use App\Services\InvestmentRecommendationService;
use Illuminate\Http\JsonResponse;

class WebGISApiController extends Controller
{
    public function __construct(
        private InvestmentRecommendationService $recommendations
    ) {}

    /**
     * Get all kelurahan with GeoJSON for map display.
     */
    public function kelurahans(): JsonResponse
    {
        $kelurahans = Kelurahan::with(['kecamatan', 'clusterResult'])
            ->whereNotNull('polygon_geojson')
            ->get();

        $features = $kelurahans->map(function (Kelurahan $kelurahan) {
            $cluster = $kelurahan->clusterResult;
            $color = $cluster?->cluster_color ?? '#6b7280';

            return [
                'type' => 'Feature',
                'properties' => [
                    'id' => $kelurahan->id,
                    'nama' => $kelurahan->nama,
                    'kecamatan' => $kelurahan->kecamatan?->nama,
                    'latitude' => $kelurahan->latitude,
                    'longitude' => $kelurahan->longitude,
                    'cluster' => $cluster?->cluster_number,
                    'potensi' => $cluster?->potensi,
                    'potensi_label' => $cluster?->potensi_label,
                    'color' => $color,
                    'njop' => $cluster?->njop_raw,
                    'wisata_count' => $cluster?->wisata_count,
                    'fasilitas_count' => $cluster?->fasilitas_count,
                    'panjang_jalan' => $cluster?->panjang_jalan_raw,
                ],
                'geometry' => $kelurahan->polygon_geojson,
            ];
        });

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }

    /**
     * Get all kecamatan boundaries.
     */
    public function kecamatans(): JsonResponse
    {
        $kecamatans = Kecamatan::with('kelurahans')->get();

        $features = $kecamatans->map(function (Kecamatan $kecamatan) {
            // Merge all kelurahan polygons into one
            $allCoordinates = [];
            foreach ($kecamatan->kelurahans as $kelurahan) {
                if ($kelurahan->polygon_geojson && isset($kelurahan->polygon_geojson['coordinates'])) {
                    $allCoordinates = array_merge($allCoordinates, $kelurahan->polygon_geojson['coordinates']);
                }
            }

            return [
                'type' => 'Feature',
                'properties' => [
                    'id' => $kecamatan->id,
                    'nama' => $kecamatan->nama,
                    'kelurahan_count' => $kecamatan->kelurahans->count(),
                ],
                'geometry' => [
                    'type' => 'GeometryCollection',
                    'geometries' => $kecamatan->kelurahans
                        ->whereNotNull('polygon_geojson')
                        ->pluck('polygon_geojson')
                        ->toArray(),
                ],
            ];
        });

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }

    /**
     * Get all objek wisata markers.
     */
    public function objekWisatas(): JsonResponse
    {
        $wisatas = ObjekWisata::with('kelurahan.kecamatan')->get();

        $markers = $wisatas->map(function (ObjekWisata $wisata) {
            return [
                'id' => $wisata->id,
                'nama' => $wisata->nama,
                'kategori' => $wisata->kategori,
                'kategori_label' => $wisata->kategori_label,
                'latitude' => $wisata->latitude,
                'longitude' => $wisata->longitude,
                'deskripsi' => $wisata->deskripsi,
                'kelurahan' => $wisata->kelurahan?->nama,
                'kecamatan' => $wisata->kelurahan?->kecamatan?->nama,
            ];
        });

        return response()->json($markers);
    }

    /**
     * Get all fasilitas pendukung markers.
     */
    public function fasilitasPendukungs(): JsonResponse
    {
        $fasilitas = FasilitasPendukung::with('kelurahan.kecamatan')->get();

        $markers = $fasilitas->map(function (FasilitasPendukung $fas) {
            return [
                'id' => $fas->id,
                'nama' => $fas->nama,
                'jenis' => $fas->jenis,
                'jenis_label' => $fas->jenis_label,
                'icon' => $fas->icon,
                'latitude' => $fas->latitude,
                'longitude' => $fas->longitude,
                'alamat' => $fas->alamat,
                'kontak' => $fas->kontak,
                'kelurahan' => $fas->kelurahan?->nama,
                'kecamatan' => $fas->kelurahan?->kecamatan?->nama,
            ];
        });

        return response()->json($markers);
    }

    /**
     * Get clustering results for map overlay.
     */
    public function clusteringResults(): JsonResponse
    {
        $results = ClusterResult::with('kelurahan.kecamatan')->get();

        return response()->json($results->map(fn (ClusterResult $cr) => [
            'kelurahan_id' => $cr->kelurahan_id,
            'nama' => $cr->kelurahan?->nama,
            'kecamatan' => $cr->kelurahan?->kecamatan?->nama,
            'cluster' => $cr->cluster_number,
            'potensi' => $cr->potensi,
            'color' => $cr->cluster_color,
            'njop' => $cr->njop_raw,
            'wisata_count' => $cr->wisata_count,
            'fasilitas_count' => $cr->fasilitas_count,
            'panjang_jalan' => $cr->panjang_jalan_raw,
        ]));
    }

    /**
     * Get investment recommendation for a single kelurahan.
     */
    public function rekomendasi(Kelurahan $kelurahan): JsonResponse
    {
        return response()->json(
            $this->recommendations->forKelurahan($kelurahan)
        );
    }
}
