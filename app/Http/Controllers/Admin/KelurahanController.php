<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKelurahanRequest;
use App\Http\Requests\UpdateKelurahanRequest;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class KelurahanController extends Controller
{
    /**
     * Display a listing of kelurahan.
     */
    public function index(): View
    {
        return view('pages.admin.kelurahan.index');
    }

    /**
     * Get kelurahan data for DataTables.
     */
    public function data(): JsonResponse
    {
        $query = Kelurahan::with('kecamatan');

        return DataTables::of($query)
            ->addColumn('kecamatan', fn (Kelurahan $kelurahan) => $kelurahan->kecamatan?->nama)
            ->addColumn('actions', fn (Kelurahan $kelurahan) => view('components.tables.actions', [
                'id' => $kelurahan->id,
                'resource' => 'kelurahan',
            ])->render())
            ->rawColumns(['actions'])
            ->make();
    }

    /**
     * Show the form for creating a new kelurahan.
     */
    public function create(): View
    {
        $kecamatans = Kecamatan::orderBy('nama')->get();

        return view('pages.admin.kelurahan.create', compact('kecamatans'));
    }

    /**
     * Store a newly created kelurahan.
     */
    public function store(StoreKelurahanRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Handle GeoJSON polygon
        if (! empty($data['polygon_geojson']) && is_string($data['polygon_geojson'])) {
            $data['polygon_geojson'] = json_decode($data['polygon_geojson'], true);
        }

        Kelurahan::create($data);

        return redirect()->route('admin.kelurahan.index')
            ->with('success', 'Kelurahan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified kelurahan.
     */
    public function edit(Kelurahan $kelurahan): View
    {
        $kecamatans = Kecamatan::orderBy('nama')->get();

        return view('pages.admin.kelurahan.edit', compact('kelurahan', 'kecamatans'));
    }

    /**
     * Update the specified kelurahan.
     */
    public function update(UpdateKelurahanRequest $request, Kelurahan $kelurahan): RedirectResponse
    {
        $data = $request->validated();

        // Handle GeoJSON polygon
        if (! empty($data['polygon_geojson']) && is_string($data['polygon_geojson'])) {
            $data['polygon_geojson'] = json_decode($data['polygon_geojson'], true);
        }

        $kelurahan->update($data);

        return redirect()->route('admin.kelurahan.index')
            ->with('success', 'Kelurahan berhasil diperbarui.');
    }

    /**
     * Remove the specified kelurahan.
     */
    public function destroy(Kelurahan $kelurahan): RedirectResponse
    {
        $kelurahan->delete();

        return redirect()->route('admin.kelurahan.index')
            ->with('success', 'Kelurahan berhasil dihapus.');
    }
}
