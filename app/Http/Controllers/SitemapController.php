<?php

namespace App\Http\Controllers;

use App\Models\Kelurahan;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Susun sitemap.xml secara dinamis, termasuk seluruh halaman profil kelurahan.
     */
    public function index(): Response
    {
        $halamanStatis = [
            ['rute' => 'home', 'ubah' => 'weekly', 'prioritas' => '1.0'],
            ['rute' => 'webgis', 'ubah' => 'weekly', 'prioritas' => '0.9'],
            ['rute' => 'kelurahan.peringkat', 'ubah' => 'weekly', 'prioritas' => '0.9'],
            ['rute' => 'kelurahan.bandingkan', 'ubah' => 'monthly', 'prioritas' => '0.7'],
            ['rute' => 'about', 'ubah' => 'monthly', 'prioritas' => '0.8'],
            ['rute' => 'contact', 'ubah' => 'monthly', 'prioritas' => '0.7'],
            ['rute' => 'contributors', 'ubah' => 'yearly', 'prioritas' => '0.5'],
            ['rute' => 'privacy-policy', 'ubah' => 'yearly', 'prioritas' => '0.3'],
            ['rute' => 'terms-of-service', 'ubah' => 'yearly', 'prioritas' => '0.3'],
        ];

        $entri = [];

        foreach ($halamanStatis as $halaman) {
            $entri[] = [
                'loc' => route($halaman['rute']),
                'lastmod' => now()->toDateString(),
                'changefreq' => $halaman['ubah'],
                'priority' => $halaman['prioritas'],
            ];
        }

        Kelurahan::query()
            ->select(['slug', 'updated_at'])
            ->whereNotNull('slug')
            ->orderBy('nama')
            ->each(function (Kelurahan $kelurahan) use (&$entri) {
                $entri[] = [
                    'loc' => route('kelurahan.show', $kelurahan->slug),
                    'lastmod' => ($kelurahan->updated_at ?? now())->toDateString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                ];
            });

        return response()
            ->view('sitemap', ['entri' => $entri])
            ->header('Content-Type', 'application/xml');
    }
}
