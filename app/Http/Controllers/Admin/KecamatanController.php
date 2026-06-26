<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKecamatanRequest;
use App\Http\Requests\UpdateKecamatanRequest;
use App\Models\Kecamatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class KecamatanController extends Controller
{
    /**
     * Display a listing of kecamatan.
     */
    public function index(): View
    {
        return view('pages.admin.kecamatan.index');
    }

    /**
     * Get kecamatan data for DataTables.
     */
    public function data(): JsonResponse
    {
        $query = Kecamatan::withCount('kelurahans');

        return DataTables::of($query)
            ->addColumn('actions', fn (Kecamatan $kecamatan) => view('components.tables.actions', [
                'id' => $kecamatan->id,
                'resource' => 'kecamatan',
            ])->render())
            ->rawColumns(['actions'])
            ->make();
    }

    /**
     * Show the form for creating a new kecamatan.
     */
    public function create(): View
    {
        return view('pages.admin.kecamatan.create');
    }

    /**
     * Store a newly created kecamatan.
     */
    public function store(StoreKecamatanRequest $request): RedirectResponse
    {
        Kecamatan::create($request->validated());

        return redirect()->route('admin.kecamatan.index')
            ->with('success', 'Kecamatan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified kecamatan.
     */
    public function edit(Kecamatan $kecamatan): View
    {
        return view('pages.admin.kecamatan.edit', compact('kecamatan'));
    }

    /**
     * Update the specified kecamatan.
     */
    public function update(UpdateKecamatanRequest $request, Kecamatan $kecamatan): RedirectResponse
    {
        $kecamatan->update($request->validated());

        return redirect()->route('admin.kecamatan.index')
            ->with('success', 'Kecamatan berhasil diperbarui.');
    }

    /**
     * Remove the specified kecamatan.
     */
    public function destroy(Kecamatan $kecamatan): RedirectResponse
    {
        $kecamatan->delete();

        return redirect()->route('admin.kecamatan.index')
            ->with('success', 'Kecamatan berhasil dihapus.');
    }
}
