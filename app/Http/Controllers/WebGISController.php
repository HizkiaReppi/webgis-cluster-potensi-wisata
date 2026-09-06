<?php

namespace App\Http\Controllers;

use App\Models\ClusterResult;
use App\Models\Kelurahan;
use Illuminate\View\View;

class WebGISController extends Controller
{
    /**
     * Display WebGIS page.
     */
    public function index(): View
    {
        $hasClusterResults = ClusterResult::exists();

        $clusterResults = ClusterResult::with('kelurahan')
            ->get()
            ->map(fn ($result) => [
                'kelurahan' => $result->kelurahan?->nama,
                'cluster' => $result->cluster_number,
                'potensi' => $result->potensi,
            ])
            ->toArray();

        // Get feature details for each kelurahan
        $kelurahans = Kelurahan::with(['njops', 'objekWisatas', 'fasilitasPendukungs', 'aksesibilitas', 'kecamatan'])
            ->get();

        $featureDetails = $kelurahans->map(fn ($kel) => [
            'id' => $kel->id,
            'slug' => $kel->slug,
            'kelurahan' => $kel->nama,
            'kecamatan' => $kel->kecamatan?->nama,
            'njop' => $kel->njops->avg('nir'),
            'wisata_count' => $kel->objekWisatas->count(),
            'fasilitas_count' => $kel->fasilitasPendukungs->count(),
            'panjang_jalan' => $kel->aksesibilitas?->panjang_jalan_km,
        ])->toArray();

        return view('pages.webgis.index', [
            'hasClusterResults' => $hasClusterResults,
            'clusterResults' => $clusterResults,
            'featureDetails' => $featureDetails,
        ]);
    }
}
