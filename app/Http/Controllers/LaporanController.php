<?php

namespace App\Http\Controllers;

use App\Exports\ClusteringExport;
use App\Exports\FasilitasExport;
use App\Exports\KelurahanExport;
use App\Exports\NjopExport;
use App\Exports\ObjekWisataExport;
use App\Models\Kecamatan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    /**
     * Display laporan page.
     */
    public function index(): View
    {
        return view('pages.laporan.index');
    }

    /**
     * Export clustering results to Excel.
     */
    public function exportClustering(): BinaryFileResponse
    {
        return (new ClusteringExport)->download('hasil-clustering-'.date('Y-m-d').'.xlsx');
    }

    /**
     * Export kelurahan data to Excel.
     */
    public function exportKelurahan(): BinaryFileResponse
    {
        return (new KelurahanExport)->download('data-kelurahan-'.date('Y-m-d').'.xlsx');
    }

    /**
     * Export objek wisata to Excel.
     */
    public function exportObjekWisata(): BinaryFileResponse
    {
        return (new ObjekWisataExport)->download('data-objek-wisata-'.date('Y-m-d').'.xlsx');
    }

    /**
     * Export fasilitas to Excel.
     */
    public function exportFasilitas(): BinaryFileResponse
    {
        return (new FasilitasExport)->download('data-fasilitas-'.date('Y-m-d').'.xlsx');
    }

    /**
     * Export NJOP to Excel.
     */
    public function exportNjop(): BinaryFileResponse
    {
        return (new NjopExport)->download('data-njop-'.date('Y-m-d').'.xlsx');
    }

    /**
     * Generate PDF report for clustering results.
     */
    public function pdfClustering(): StreamedResponse
    {
        $kecamatans = Kecamatan::with(['kelurahans.clusterResult'])->get();

        $pdf = Pdf::loadView('pages.laporan.pdf.clustering', [
            'kecamatans' => $kecamatans,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ]);

        return $pdf->download('laporan-clustering-'.date('Y-m-d').'.pdf');
    }

    /**
     * Generate PDF summary report.
     */
    public function pdfSummary(): StreamedResponse
    {
        $kecamatans = Kecamatan::with(['kelurahans.clusterResult', 'kelurahans.objekWisatas', 'kelurahans.fasilitasPendukungs'])->get();

        $pdf = Pdf::loadView('pages.laporan.pdf.summary', [
            'kecamatans' => $kecamatans,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ]);

        return $pdf->download('ringkasan-potensi-'.date('Y-m-d').'.pdf');
    }
}
