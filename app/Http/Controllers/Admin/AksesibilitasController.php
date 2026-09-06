<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAksesibilitasRequest;
use App\Http\Requests\UpdateAksesibilitasRequest;
use App\Models\Aksesibilitas;
use App\Models\Kelurahan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class AksesibilitasController extends Controller
{
    /**
     * Display a listing of aksesibilitas.
     */
    public function index(): View
    {
        return view('pages.admin.aksesibilitas.index', [
            'kelurahans' => Kelurahan::with('kecamatan')->orderBy('nama')->get(),
            'opsiKondisi' => array_keys(Aksesibilitas::kondisiOptions()),
        ]);
    }

    /**
     * Get aksesibilitas data for DataTables.
     */
    public function data(Request $request): JsonResponse
    {
        $query = Aksesibilitas::with('kelurahan.kecamatan');

        // Penyaring dari dropdown di halaman daftar.
        $query->when(
            $request->filled('kelurahan_id'),
            fn ($q) => $q->where('kelurahan_id', $request->input('kelurahan_id'))
        );

        $query->when(
            $request->filled('kondisi'),
            fn ($q) => $q->where('kondisi', $request->input('kondisi'))
        );

        return DataTables::of($query)
            ->addColumn('kelurahan', fn (Aksesibilitas $a) => $a->kelurahan?->nama.', '.$a->kelurahan?->kecamatan?->nama)
            ->addColumn('kondisi_label', fn (Aksesibilitas $a) => $a->kondisi_label)
            ->filterColumn('kelurahan', fn ($query, string $keyword) => $query->whereHas(
                'kelurahan',
                fn ($kel) => $kel->where('nama', 'like', "%{$keyword}%")
                    ->orWhereHas('kecamatan', fn ($kec) => $kec->where('nama', 'like', "%{$keyword}%"))
            ))
            ->filterColumn('kondisi', fn ($query, string $keyword) => $query->where('kondisi', 'like', "%{$keyword}%"))
            ->addColumn('actions', fn (Aksesibilitas $a) => view('components.tables.actions', [
                'id' => $a->id,
                'resource' => 'aksesibilitas',
            ])->render())
            ->rawColumns(['actions'])
            ->make();
    }

    /**
     * Show the form for creating a new aksesibilitas.
     */
    public function create(): View
    {
        $kelurahans = Kelurahan::with('kecamatan')
            ->whereDoesntHave('aksesibilitas')
            ->orderBy('nama')
            ->get()
            ->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama.' ('.$k->kecamatan?->nama.')']);

        return view('pages.admin.aksesibilitas.create', compact('kelurahans'));
    }

    /**
     * Store a newly created aksesibilitas.
     */
    public function store(StoreAksesibilitasRequest $request): RedirectResponse
    {
        Aksesibilitas::create($request->validated());

        return redirect()->route('admin.aksesibilitas.index')
            ->with('success', 'Data aksesibilitas berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified aksesibilitas.
     */
    public function edit(Aksesibilitas $aksesibilitas): View
    {
        $kelurahans = Kelurahan::with('kecamatan')
            ->orderBy('nama')
            ->get()
            ->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama.' ('.$k->kecamatan?->nama.')']);

        return view('pages.admin.aksesibilitas.edit', compact('aksesibilitas', 'kelurahans'));
    }

    /**
     * Update the specified aksesibilitas.
     */
    public function update(UpdateAksesibilitasRequest $request, Aksesibilitas $aksesibilitas): RedirectResponse
    {
        $aksesibilitas->update($request->validated());

        return redirect()->route('admin.aksesibilitas.index')
            ->with('success', 'Data aksesibilitas berhasil diperbarui.');
    }

    /**
     * Remove the specified aksesibilitas.
     */
    public function destroy(Aksesibilitas $aksesibilitas): RedirectResponse
    {
        $aksesibilitas->delete();

        return redirect()->route('admin.aksesibilitas.index')
            ->with('success', 'Data aksesibilitas berhasil dihapus.');
    }
}
