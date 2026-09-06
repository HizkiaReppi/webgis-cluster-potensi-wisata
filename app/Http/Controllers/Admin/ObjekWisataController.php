<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreObjekWisataRequest;
use App\Http\Requests\UpdateObjekWisataRequest;
use App\Models\Kelurahan;
use App\Models\ObjekWisata;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ObjekWisataController extends Controller
{
    /**
     * Display a listing of objek wisata.
     */
    public function index(): View
    {
        return view('pages.admin.objek-wisata.index', [
            'kelurahans' => Kelurahan::with('kecamatan')->orderBy('nama')->get(),
            'opsiKategori' => ObjekWisata::query()->select('kategori')->distinct()->whereNotNull('kategori')->orderBy('kategori')->pluck('kategori')->all(),
        ]);
    }

    /**
     * Get objek wisata data for DataTables.
     */
    public function data(Request $request): JsonResponse
    {
        $query = ObjekWisata::with('kelurahan.kecamatan');

        // Penyaring dari dropdown di halaman daftar.
        $query->when(
            $request->filled('kelurahan_id'),
            fn ($q) => $q->where('kelurahan_id', $request->input('kelurahan_id'))
        );

        $query->when(
            $request->filled('kategori'),
            fn ($q) => $q->where('kategori', $request->input('kategori'))
        );

        return DataTables::of($query)
            ->addColumn('kelurahan', fn (ObjekWisata $ow) => $ow->kelurahan?->nama.', '.$ow->kelurahan?->kecamatan?->nama)
            ->addColumn('kategori_label', fn (ObjekWisata $ow) => $ow->kategori_label)
            ->filterColumn('kelurahan', fn ($query, string $keyword) => $query->whereHas(
                'kelurahan',
                fn ($kel) => $kel->where('nama', 'like', "%{$keyword}%")
                    ->orWhereHas('kecamatan', fn ($kec) => $kec->where('nama', 'like', "%{$keyword}%"))
            ))
            ->filterColumn('kategori', fn ($query, string $keyword) => $query->where('kategori', 'like', "%{$keyword}%"))
            ->addColumn('actions', fn (ObjekWisata $ow) => view('components.tables.actions', [
                'id' => $ow->id,
                'resource' => 'objek-wisata',
            ])->render())
            ->rawColumns(['actions'])
            ->make();
    }

    /**
     * Show the form for creating a new objek wisata.
     */
    public function create(): View
    {
        $kelurahans = Kelurahan::with('kecamatan')
            ->orderBy('nama')
            ->get()
            ->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama.' ('.$k->kecamatan?->nama.')']);

        return view('pages.admin.objek-wisata.create', compact('kelurahans'));
    }

    /**
     * Store a newly created objek wisata.
     */
    public function store(StoreObjekWisataRequest $request): RedirectResponse
    {
        ObjekWisata::create($request->validated());

        return redirect()->route('admin.objek-wisata.index')
            ->with('success', 'Objek wisata berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified objek wisata.
     */
    public function edit(ObjekWisata $objekWisata): View
    {
        $kelurahans = Kelurahan::with('kecamatan')
            ->orderBy('nama')
            ->get()
            ->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama.' ('.$k->kecamatan?->nama.')']);

        return view('pages.admin.objek-wisata.edit', compact('objekWisata', 'kelurahans'));
    }

    /**
     * Update the specified objek wisata.
     */
    public function update(UpdateObjekWisataRequest $request, ObjekWisata $objekWisata): RedirectResponse
    {
        $objekWisata->update($request->validated());

        return redirect()->route('admin.objek-wisata.index')
            ->with('success', 'Objek wisata berhasil diperbarui.');
    }

    /**
     * Remove the specified objek wisata.
     */
    public function destroy(ObjekWisata $objekWisata): RedirectResponse
    {
        $objekWisata->delete();

        return redirect()->route('admin.objek-wisata.index')
            ->with('success', 'Objek wisata berhasil dihapus.');
    }
}
