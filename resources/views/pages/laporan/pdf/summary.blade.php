<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ringkasan Potensi Investasi Pariwisata</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        h1 { font-size: 18px; text-align: center; margin-bottom: 5px; }
        h2 { font-size: 14px; margin-top: 20px; margin-bottom: 10px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        .subtitle { text-align: center; color: #666; margin-bottom: 20px; }
        .stats-grid { display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px; }
        .stat-box { border: 1px solid #ddd; padding: 15px; border-radius: 5px; width: 150px; text-align: center; }
        .stat-value { font-size: 24px; font-weight: bold; color: #2563eb; }
        .stat-label { font-size: 10px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; font-size: 10px; }
        th { background-color: #f5f5f5; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <h1>Ringkasan Potensi Investasi Pariwisata</h1>
    <p class="subtitle">Kota Tomohon - Generated: {{ $generatedAt }}</p>

    @php
        $totalKelurahan = $kecamatans->sum(fn($k) => $k->kelurahans->count());
        $totalWisata = $kecamatans->sum(fn($k) => $k->kelurahans->sum(fn($kl) => $kl->objekWisatas->count()));
        $totalFasilitas = $kecamatans->sum(fn($k) => $k->kelurahans->sum(fn($kl) => $kl->fasilitasPendukungs->count()));
        $totalCluster = $kecamatans->sum(fn($k) => $k->kelurahans->filter(fn($kl) => $kl->clusterResult)->count());
    @endphp

    <div class="stats-grid">
        <div class="stat-box">
            <div class="stat-value">{{ $kecamatans->count() }}</div>
            <div class="stat-label">Kecamatan</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $totalKelurahan }}</div>
            <div class="stat-label">Kelurahan</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $totalWisata }}</div>
            <div class="stat-label">Objek Wisata</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $totalFasilitas }}</div>
            <div class="stat-label">Fasilitas</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $totalCluster }}</div>
            <div class="stat-label">Sudah di-Cluster</div>
        </div>
    </div>

    <h2>Rekapitulasi per Kecamatan</h2>
    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Kecamatan</th>
                <th class="text-center">Kelurahan</th>
                <th class="text-center">Wisata</th>
                <th class="text-center">Fasilitas</th>
                <th class="text-center">Di-Cluster</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kecamatans as $index => $kecamatan)
                @php
                    $clustered = $kecamatan->kelurahans->filter(fn($k) => $k->clusterResult)->count();
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $kecamatan->nama }}</td>
                    <td class="text-center">{{ $kecamatan->kelurahans->count() }}</td>
                    <td class="text-center">{{ $kecamatan->kelurahans->sum(fn($k) => $k->objekWisatas->count()) }}</td>
                    <td class="text-center">{{ $kecamatan->kelurahans->sum(fn($k) => $k->fasilitasPendukungs->count()) }}</td>
                    <td class="text-center">{{ $clustered }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="font-bold">
                <td class="text-center" colspan="2">TOTAL</td>
                <td class="text-center">{{ $totalKelurahan }}</td>
                <td class="text-center">{{ $totalWisata }}</td>
                <td class="text-center">{{ $totalFasilitas }}</td>
                <td class="text-center">{{ $totalCluster }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dokumen ini generated secara otomatis oleh Sistem WebGIS Potensi Investasi Pariwisata Kota Tomohon</p>
    </div>
</body>
</html>