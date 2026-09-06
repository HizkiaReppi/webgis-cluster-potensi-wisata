<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNjopRequest;
use App\Http\Requests\UpdateNjopRequest;
use App\Imports\NjopImport;
use App\Models\Kelurahan;
use App\Models\Njop;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class NjopController extends Controller
{
    /**
     * Display a listing of NJOP.
     */
    public function index(): View
    {
        return view('pages.admin.njop.index', [
            'kelurahans' => Kelurahan::with('kecamatan')->orderBy('nama')->get(),
            'opsiZona' => Njop::query()->select('zona')->distinct()->whereNotNull('zona')->orderBy('zona')->pluck('zona')->all(),
        ]);
    }

    /**
     * Get NJOP data for DataTables.
     */
    public function data(Request $request): JsonResponse
    {
        $query = Njop::with('kelurahan.kecamatan');

        // Penyaring dari dropdown di halaman daftar.
        $query->when(
            $request->filled('kelurahan_id'),
            fn ($q) => $q->where('kelurahan_id', $request->input('kelurahan_id'))
        );

        $query->when(
            $request->filled('zona'),
            fn ($q) => $q->where('zona', $request->input('zona'))
        );

        return DataTables::of($query)
            ->addColumn('kelurahan', fn (Njop $njop) => $njop->kelurahan?->nama.', '.$njop->kelurahan?->kecamatan?->nama)
            ->addColumn('formatted_nir', fn (Njop $njop) => $njop->formatted_nir)
            ->filterColumn('kelurahan', fn ($query, string $keyword) => $query->whereHas(
                'kelurahan',
                fn ($kel) => $kel->where('nama', 'like', "%{$keyword}%")
                    ->orWhereHas('kecamatan', fn ($kec) => $kec->where('nama', 'like', "%{$keyword}%"))
            ))
            ->addColumn('actions', fn (Njop $njop) => view('components.tables.actions', [
                'id' => $njop->id,
                'resource' => 'njop',
            ])->render())
            ->rawColumns(['actions'])
            ->make();
    }

    /**
     * Show the form for creating a new NJOP.
     */
    public function create(): View
    {
        $kelurahans = Kelurahan::with('kecamatan')
            ->orderBy('nama')
            ->get()
            ->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama.' ('.$k->kecamatan?->nama.')']);

        return view('pages.admin.njop.create', compact('kelurahans'));
    }

    /**
     * Store a newly created NJOP.
     */
    public function store(StoreNjopRequest $request): RedirectResponse
    {
        Njop::create($request->validated());

        return redirect()->route('admin.njop.index')
            ->with('success', 'Data NJOP berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified NJOP.
     */
    public function edit(Njop $njop): View
    {
        $kelurahans = Kelurahan::with('kecamatan')
            ->orderBy('nama')
            ->get()
            ->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama.' ('.$k->kecamatan?->nama.')']);

        return view('pages.admin.njop.edit', compact('njop', 'kelurahans'));
    }

    /**
     * Update the specified NJOP.
     */
    public function update(UpdateNjopRequest $request, Njop $njop): RedirectResponse
    {
        $njop->update($request->validated());

        return redirect()->route('admin.njop.index')
            ->with('success', 'Data NJOP berhasil diperbarui.');
    }

    /**
     * Remove the specified NJOP.
     */
    public function destroy(Njop $njop): RedirectResponse
    {
        $njop->delete();

        return redirect()->route('admin.njop.index')
            ->with('success', 'Data NJOP berhasil dihapus.');
    }

    /**
     * Show import form.
     */
    public function importForm(): View
    {
        return view('pages.admin.njop.import');
    }

    /**
     * Import NJOP from Excel.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        try {
            Excel::import(new NjopImport, $request->file('file'));

            return redirect()->route('admin.njop.index')
                ->with('success', 'Data NJOP berhasil diimport.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal import data: '.$e->getMessage());
        }
    }
}
