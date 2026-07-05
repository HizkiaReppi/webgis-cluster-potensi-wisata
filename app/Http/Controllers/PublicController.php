<?php

namespace App\Http\Controllers;

use App\Models\ClusterResult;
use App\Models\FasilitasPendukung;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\ObjekWisata;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $stats = [
            'kecamatan' => Kecamatan::count(),
            'kelurahan' => Kelurahan::count(),
            'objek_wisata' => ObjekWisata::count(),
            'fasilitas' => FasilitasPendukung::count(),
            'has_clustering' => ClusterResult::exists(),
        ];

        $recentClusterResults = ClusterResult::with(['kelurahan.kecamatan'])
            ->latest()
            ->take(6)
            ->get();

        return view('pages.home', [
            'stats' => $stats,
            'recentClusterResults' => $recentClusterResults,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contributors(): View
    {
        return view('pages.contributors');
    }

    public function privacyPolicy(): View
    {
        return view('pages.privacy-policy');
    }

    public function termsOfService(): View
    {
        return view('pages.terms-of-service');
    }

    public function submitContact(): RedirectResponse
    {
        // In production, you would send email or store in database
        // For now, just redirect back with success message
        return redirect()->back()->with('success', 'Terima kasih! Pesan Anda telah diterima. Kami akan segera menghubungi Anda.');
    }
}
