<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFasilitasPendukungRequest;
use App\Http\Requests\UpdateFasilitasPendukungRequest;
use App\Models\FasilitasPendukung;
use App\Models\Kelurahan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class FasilitasPendukungController extends Controller
{
    /**
     * Display a listing of fasilitas pendukung.
     */
    public function index(): View
    {
        return view('pages.admin.fasilitas-pendukung.index', [
            'kelurahans' => Kelurahan::with('kecamatan')->orderBy('nama')->get(),
            'opsiJenis' => array_keys(FasilitasPendukung::jenisOptions()),
        ]);
    }

    /**
     * Get fasilitas pendukung data for DataTables.
     */
    public function data(Request $request): JsonResponse
    {
        $query = FasilitasPendukung::with('kelurahan.kecamatan');

        // Penyaring dari dropdown di halaman daftar.
        $query->when(
            $request->filled('kelurahan_id'),
            fn ($q) => $q->where('kelurahan_id', $request->input('kelurahan_id'))
        );

        $query->when(
            $request->filled('jenis'),
            fn ($q) => $q->where('jenis', $request->input('jenis'))
        );

        return DataTables::of($query)
            ->addColumn('kelurahan', fn (FasilitasPendukung $fp) => $fp->kelurahan?->nama.', '.$fp->kelurahan?->kecamatan?->nama)
            ->addColumn('jenis_label', fn (FasilitasPendukung $fp) => $fp->jenis_label)
            ->addColumn('icon', fn (FasilitasPendukung $fp) => $fp->icon)
            ->filterColumn('kelurahan', fn ($query, string $keyword) => $query->whereHas(
                'kelurahan',
                fn ($kel) => $kel->where('nama', 'like', "%{$keyword}%")
                    ->orWhereHas('kecamatan', fn ($kec) => $kec->where('nama', 'like', "%{$keyword}%"))
            ))
            ->filterColumn('jenis', fn ($query, string $keyword) => $query->where('jenis', 'like', "%{$keyword}%"))
            ->addColumn('actions', fn (FasilitasPendukung $fp) => view('components.tables.actions', [
                'id' => $fp->id,
                'resource' => 'fasilitas-pendukung',
            ])->render())
            ->rawColumns(['actions'])
            ->make();
    }

    /**
     * Show the form for creating a new fasilitas pendukung.
     */
    public function create(): View
    {
        $kelurahans = Kelurahan::with('kecamatan')
            ->orderBy('nama')
            ->get()
            ->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama.' ('.$k->kecamatan?->nama.')']);

        return view('pages.admin.fasilitas-pendukung.create', compact('kelurahans'));
    }

    /**
     * Store a newly created fasilitas pendukung.
     */
    public function store(StoreFasilitasPendukungRequest $request): RedirectResponse
    {
        FasilitasPendukung::create($request->validated());

        return redirect()->route('admin.fasilitas-pendukung.index')
            ->with('success', 'Fasilitas pendukung berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified fasilitas pendukung.
     */
    public function edit(FasilitasPendukung $fasilitasPendukung): View
    {
        $kelurahans = Kelurahan::with('kecamatan')
            ->orderBy('nama')
            ->get()
            ->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama.' ('.$k->kecamatan?->nama.')']);

        return view('pages.admin.fasilitas-pendukung.edit', compact('fasilitasPendukung', 'kelurahans'));
    }

    /**
     * Update the specified fasilitas pendukung.
     */
    public function update(UpdateFasilitasPendukungRequest $request, FasilitasPendukung $fasilitasPendukung): RedirectResponse
    {
        $fasilitasPendukung->update($request->validated());

        return redirect()->route('admin.fasilitas-pendukung.index')
            ->with('success', 'Fasilitas pendukung berhasil diperbarui.');
    }

    /**
     * Remove the specified fasilitas pendukung.
     */
    public function destroy(FasilitasPendukung $fasilitasPendukung): RedirectResponse
    {
        $fasilitasPendukung->delete();

        return redirect()->route('admin.fasilitas-pendukung.index')
            ->with('success', 'Fasilitas pendukung berhasil dihapus.');
    }
}
