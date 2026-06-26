<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Clustering Potensi Investasi Pariwisata</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        h1 { font-size: 18px; text-align: center; margin-bottom: 5px; }
        h2 { font-size: 14px; margin-top: 20px; margin-bottom: 10px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        .subtitle { text-align: center; color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 10px; }
        th { background-color: #f5f5f5; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .tinggi { background-color: #fee2e2; }
        .sedang { background-color: #fef9c3; }
        .rendah { background-color: #dcfce7; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <h1>Laporan Hasil Clustering Potensi Investasi Pariwisata</h1>
    <p class="subtitle">Kota Tomohon - Generated: {{ $generatedAt }}</p>

    @foreach($kecamatans as $kecamatan)
        <h2>{{ $kecamatan->nama }}</h2>

        @php
            $kelurahans = $kecamatan->kelurahans->filter(fn($k) => $k->clusterResult);
        @endphp

        @if($kelurahans->isEmpty())
            <p>Tidak ada data clustering untuk kecamatan ini.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Kelurahan</th>
                        <th class="text-right">NJOP</th>
                        <th class="text-center">Wisata</th>
                        <th class="text-center">Fasilitas</th>
                        <th class="text-center">Jalan (KM)</th>
                        <th class="text-center">Potensi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kelurahans as $index => $kelurahan)
                        @php $cr = $kelurahan->clusterResult; @endphp
                        <tr class="{{ $cr->potensi }}">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $kelurahan->nama }}</td>
                            <td class="text-right">Rp {{ number_format($cr->njop_raw, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $cr->wisata_count }}</td>
                            <td class="text-center">{{ $cr->fasilitas_count }}</td>
                            <td class="text-center">{{ number_format($cr->panjang_jalan_raw, 2) }}</td>
                            <td class="text-center font-bold">{{ strtoupper($cr->potensi_label) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @php
                $tinggi = $kelurahans->where('clusterResult.potensi', 'tinggi')->count();
                $sedang = $kelurahans->where('clusterResult.potensi', 'sedang')->count();
                $rendah = $kelurahans->where('clusterResult.potensi', 'rendah')->count();
            @endphp

            <p class="font-bold">
                Rekapitulasi: Tinggi: {{ $tinggi }} | Sedang: {{ $sedang }} | Rendah: {{ $rendah }}
            </p>
        @endif
    @endforeach

    <div class="footer">
        <p>Dokumen ini generated secara otomatis oleh Sistem WebGIS Potensi Investasi Pariwisata Kota Tomohon</p>
    </div>
</body>
</html>