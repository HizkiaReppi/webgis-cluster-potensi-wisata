<?php

namespace App\Http\Controllers;

use App\Models\ClusterResult;
use App\Models\Kecamatan;
use Illuminate\View\View;

class WebGISController extends Controller
{
    /**
     * Display WebGIS page.
     */
    public function index(): View
    {
        $hasClusterResults = ClusterResult::exists();
        $kecamatans = Kecamatan::with('kelurahans')->get();

        return view('pages.webgis.index', [
            'hasClusterResults' => $hasClusterResults,
            'kecamatans' => $kecamatans,
        ]);
    }
}
