<?php

namespace App\Http\Controllers;

use App\Models\Kelurahan;
use App\Services\InvestmentRecommendationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class KelurahanProfileController extends Controller
{
    /**
     * Jumlah maksimum kelurahan yang dapat dibandingkan sekaligus.
     */
    private const MAKS_PEMBANDING = 4;

    public function __construct(
        private InvestmentRecommendationService $recommendations
    ) {}

    /**
     * Halaman profil investasi satu kelurahan (publik, dapat diindeks).
     */
    public function show(Kelurahan $kelurahan): View
    {
        return view('pages.kelurahan.show', [
            'kelurahan' => $kelurahan,
            'rekomendasi' => $this->recommendations->forKelurahan($kelurahan),
        ]);
    }

    /**
     * Unduh profil investasi kelurahan sebagai PDF.
     */
    public function pdf(Kelurahan $kelurahan): Response
    {
        $rekomendasi = $this->recommendations->forKelurahan($kelurahan);

        $pdf = Pdf::loadView('pages.kelurahan.pdf', [
            'kelurahan' => $kelurahan,
            'rekomendasi' => $rekomendasi,
            'dicetakPada' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('profil-investasi-'.$kelurahan->slug.'-'.now()->format('Y-m-d').'.pdf');
    }

    /**
     * Halaman peringkat seluruh kelurahan.
     */
    public function peringkat(): View
    {
        return view('pages.kelurahan.peringkat', [
            'peringkat' => $this->recommendations->rankAll(),
        ]);
    }

    /**
     * Bandingkan dua sampai empat kelurahan berdampingan.
     */
    public function bandingkan(Request $request): View
    {
        $slugTerpilih = collect(explode(',', (string) $request->query('kelurahan', '')))
            ->map(fn (string $slug) => trim($slug))
            ->filter()
            ->unique()
            ->take(self::MAKS_PEMBANDING)
            ->values();

        $population = $this->recommendations->buildPopulation();

        $terpilih = Kelurahan::whereIn('slug', $slugTerpilih)
            ->get()
            ->sortBy(fn (Kelurahan $kelurahan) => $slugTerpilih->search($kelurahan->slug))
            ->map(fn (Kelurahan $kelurahan) => $this->recommendations->forKelurahan($kelurahan))
            ->values()
            ->all();

        return view('pages.kelurahan.bandingkan', [
            'terpilih' => $terpilih,
            'daftarKelurahan' => collect($population)
                ->map(fn (array $baris) => [
                    'slug' => $baris['slug'],
                    'nama' => $baris['nama'],
                    'kecamatan' => $baris['kecamatan'],
                ])
                ->sortBy('nama')
                ->values()
                ->all(),
            'maksimum' => self::MAKS_PEMBANDING,
        ]);
    }
}
