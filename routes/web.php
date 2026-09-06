<?php

use App\Http\Controllers\Admin\AksesibilitasController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\FasilitasPendukungController;
use App\Http\Controllers\Admin\KecamatanController;
use App\Http\Controllers\Admin\KelurahanController;
use App\Http\Controllers\Admin\NjopController;
use App\Http\Controllers\Admin\ObjekWisataController;
use App\Http\Controllers\Api\WebGISApiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KelurahanProfileController;
use App\Http\Controllers\KMeansController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WebGISController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (No Authentication Required)
|--------------------------------------------------------------------------
*/

// Landing / Home - Public Landing Page
Route::get('/', [PublicController::class, 'home'])->name('home');

// About Page
Route::get('/about', [PublicController::class, 'about'])->name('about');

// Contact Page
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'submitContact'])
    ->middleware('throttle:5,60')
    ->name('contact.submit');

// Contributors Page
Route::get('/contributors', [PublicController::class, 'contributors'])->name('contributors');

// Legal Pages
Route::get('/privacy-policy', [PublicController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms-of-service', [PublicController::class, 'termsOfService'])->name('terms-of-service');

// WebGIS - Public access
Route::get('/webgis', [WebGISController::class, 'index'])->name('webgis');

// Sitemap dinamis (mencakup seluruh halaman profil kelurahan)
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Profil investasi per kelurahan - publik & dapat diindeks mesin pencari
Route::get('/peringkat', [KelurahanProfileController::class, 'peringkat'])->name('kelurahan.peringkat');
Route::get('/bandingkan', [KelurahanProfileController::class, 'bandingkan'])->name('kelurahan.bandingkan');
// Binding slug hanya di sini; route admin dan API WebGIS tetap memakai id.
Route::get('/kelurahan/{kelurahan:slug}', [KelurahanProfileController::class, 'show'])->name('kelurahan.show');
Route::get('/kelurahan/{kelurahan:slug}/pdf', [KelurahanProfileController::class, 'pdf'])->name('kelurahan.pdf');

// API for WebGIS
Route::prefix('api/webgis')->group(function () {
    Route::get('/kelurahans', [WebGISApiController::class, 'kelurahans']);
    Route::get('/kecamatans', [WebGISApiController::class, 'kecamatans']);
    Route::get('/objek-wisatas', [WebGISApiController::class, 'objekWisatas']);
    Route::get('/fasilitas-pendukungs', [WebGISApiController::class, 'fasilitasPendukungs']);
    Route::get('/clustering-results', [WebGISApiController::class, 'clusteringResults']);
    Route::get('/rekomendasi/{kelurahan}', [WebGISApiController::class, 'rekomendasi'])->name('webgis.rekomendasi');
});

// Clustering Results - Public API for DataTables
Route::get('/clustering/results', [KMeansController::class, 'results'])->name('clustering.results');

/*
|--------------------------------------------------------------------------
| Authentication Routes (Custom Views)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', fn () => view('auth.login'))->name('login');

    // Forgot Password
    Route::get('/forgot-password', fn () => view('auth.forgot-password'))->name('password.request');

    // Reset Password
    Route::get('/reset-password/{token}', fn ($token) => view('auth.reset-password', ['request' => app('request')->merge(['token' => $token])]))
        ->name('password.reset');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData'])->name('dashboard.chart-data');

    // K-Means Clustering - read-only untuk semua user terautentikasi
    Route::prefix('clustering')->name('clustering.')->group(function () {
        Route::get('/', [KMeansController::class, 'index'])->name('index');
        Route::get('/statistics', [KMeansController::class, 'statistics'])->name('statistics');
        Route::get('/evaluasi', [KMeansController::class, 'evaluasi'])->name('evaluasi');
        Route::get('/scatter', [KMeansController::class, 'scatter'])->name('scatter');
        Route::get('/cara-kerja', fn () => view('pages.clustering.cara-kerja'))->name('cara-kerja');

        // Menjalankan & menghapus hasil clustering hanya boleh admin.
        Route::middleware('role:admin')->group(function () {
            Route::post('/run', [KMeansController::class, 'run'])->name('run');
            Route::delete('/clear', [KMeansController::class, 'clear'])->name('clear');
        });
    });

    // Laporan / Reports
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');

        // Excel exports
        Route::get('/export/clustering', [LaporanController::class, 'exportClustering'])->name('export.clustering');
        Route::get('/export/kelurahan', [LaporanController::class, 'exportKelurahan'])->name('export.kelurahan');
        Route::get('/export/objek-wisata', [LaporanController::class, 'exportObjekWisata'])->name('export.objek-wisata');
        Route::get('/export/fasilitas', [LaporanController::class, 'exportFasilitas'])->name('export.fasilitas');
        Route::get('/export/njop', [LaporanController::class, 'exportNjop'])->name('export.njop');

        // PDF exports
        Route::get('/pdf/clustering', [LaporanController::class, 'pdfClustering'])->name('pdf.clustering');
        Route::get('/pdf/summary', [LaporanController::class, 'pdfSummary'])->name('pdf.summary');
    });

    /*
    |--------------------------------------------------------------------------
    | Admin Routes (Role: admin)
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        // Kecamatan
        Route::get('/kecamatan', [KecamatanController::class, 'index'])->name('kecamatan.index');
        Route::get('/kecamatan/data', [KecamatanController::class, 'data'])->name('kecamatan.data');
        Route::get('/kecamatan/create', [KecamatanController::class, 'create'])->name('kecamatan.create');
        Route::post('/kecamatan', [KecamatanController::class, 'store'])->name('kecamatan.store');
        Route::get('/kecamatan/{kecamatan}/edit', [KecamatanController::class, 'edit'])->name('kecamatan.edit');
        Route::put('/kecamatan/{kecamatan}', [KecamatanController::class, 'update'])->name('kecamatan.update');
        Route::delete('/kecamatan/{kecamatan}', [KecamatanController::class, 'destroy'])->name('kecamatan.destroy');

        // Kelurahan
        Route::get('/kelurahan', [KelurahanController::class, 'index'])->name('kelurahan.index');
        Route::get('/kelurahan/data', [KelurahanController::class, 'data'])->name('kelurahan.data');
        Route::get('/kelurahan/create', [KelurahanController::class, 'create'])->name('kelurahan.create');
        Route::post('/kelurahan', [KelurahanController::class, 'store'])->name('kelurahan.store');
        Route::get('/kelurahan/{kelurahan}/edit', [KelurahanController::class, 'edit'])->name('kelurahan.edit');
        Route::put('/kelurahan/{kelurahan}', [KelurahanController::class, 'update'])->name('kelurahan.update');
        Route::delete('/kelurahan/{kelurahan}', [KelurahanController::class, 'destroy'])->name('kelurahan.destroy');

        // Objek Wisata
        Route::get('/objek-wisata', [ObjekWisataController::class, 'index'])->name('objek-wisata.index');
        Route::get('/objek-wisata/data', [ObjekWisataController::class, 'data'])->name('objek-wisata.data');
        Route::get('/objek-wisata/create', [ObjekWisataController::class, 'create'])->name('objek-wisata.create');
        Route::post('/objek-wisata', [ObjekWisataController::class, 'store'])->name('objek-wisata.store');
        Route::get('/objek-wisata/{objekWisata}/edit', [ObjekWisataController::class, 'edit'])->name('objek-wisata.edit');
        Route::put('/objek-wisata/{objekWisata}', [ObjekWisataController::class, 'update'])->name('objek-wisata.update');
        Route::delete('/objek-wisata/{objekWisata}', [ObjekWisataController::class, 'destroy'])->name('objek-wisata.destroy');

        // NJOP
        Route::get('/njop', [NjopController::class, 'index'])->name('njop.index');
        Route::get('/njop/data', [NjopController::class, 'data'])->name('njop.data');
        Route::get('/njop/create', [NjopController::class, 'create'])->name('njop.create');
        Route::post('/njop', [NjopController::class, 'store'])->name('njop.store');
        Route::get('/njop/{njop}/edit', [NjopController::class, 'edit'])->name('njop.edit');
        Route::put('/njop/{njop}', [NjopController::class, 'update'])->name('njop.update');
        Route::delete('/njop/{njop}', [NjopController::class, 'destroy'])->name('njop.destroy');
        Route::get('/njop/import/form', [NjopController::class, 'importForm'])->name('njop.import.form');
        Route::post('/njop/import', [NjopController::class, 'import'])->name('njop.import');

        // Fasilitas Pendukung
        Route::get('/fasilitas-pendukung', [FasilitasPendukungController::class, 'index'])->name('fasilitas-pendukung.index');
        Route::get('/fasilitas-pendukung/data', [FasilitasPendukungController::class, 'data'])->name('fasilitas-pendukung.data');
        Route::get('/fasilitas-pendukung/create', [FasilitasPendukungController::class, 'create'])->name('fasilitas-pendukung.create');
        Route::post('/fasilitas-pendukung', [FasilitasPendukungController::class, 'store'])->name('fasilitas-pendukung.store');
        Route::get('/fasilitas-pendukung/{fasilitasPendukung}/edit', [FasilitasPendukungController::class, 'edit'])->name('fasilitas-pendukung.edit');
        Route::put('/fasilitas-pendukung/{fasilitasPendukung}', [FasilitasPendukungController::class, 'update'])->name('fasilitas-pendukung.update');
        Route::delete('/fasilitas-pendukung/{fasilitasPendukung}', [FasilitasPendukungController::class, 'destroy'])->name('fasilitas-pendukung.destroy');

        // Pesan Kontak
        Route::get('/pesan', [ContactMessageController::class, 'index'])->name('contact-message.index');
        Route::get('/pesan/data', [ContactMessageController::class, 'data'])->name('contact-message.data');
        Route::get('/pesan/{contactMessage}', [ContactMessageController::class, 'show'])->name('contact-message.show');
        Route::delete('/pesan/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('contact-message.destroy');

        // Aksesibilitas
        Route::get('/aksesibilitas', [AksesibilitasController::class, 'index'])->name('aksesibilitas.index');
        Route::get('/aksesibilitas/data', [AksesibilitasController::class, 'data'])->name('aksesibilitas.data');
        Route::get('/aksesibilitas/create', [AksesibilitasController::class, 'create'])->name('aksesibilitas.create');
        Route::post('/aksesibilitas', [AksesibilitasController::class, 'store'])->name('aksesibilitas.store');
        Route::get('/aksesibilitas/{aksesibilitas}/edit', [AksesibilitasController::class, 'edit'])->name('aksesibilitas.edit');
        Route::put('/aksesibilitas/{aksesibilitas}', [AksesibilitasController::class, 'update'])->name('aksesibilitas.update');
        Route::delete('/aksesibilitas/{aksesibilitas}', [AksesibilitasController::class, 'destroy'])->name('aksesibilitas.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', fn () => view('pages.profile'))->name('profile');
});
