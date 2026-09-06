<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Profil Investasi {{ $kelurahan->nama }}</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { margin: 0; color: #111827; font-size: 10px; line-height: 1.5; }
        .kop { border-bottom: 3px solid #2E7D32; padding-bottom: 10px; margin-bottom: 16px; }
        .kop h1 { margin: 0; font-size: 17px; color: #2E7D32; }
        .kop p { margin: 2px 0 0; font-size: 9px; color: #4B5563; }
        h2 { font-size: 12px; color: #111827; margin: 16px 0 6px; border-bottom: 1px solid #E5E7EB; padding-bottom: 3px; }
        h3 { font-size: 10px; margin: 10px 0 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { border: 1px solid #E5E7EB; padding: 5px 6px; text-align: left; font-size: 9px; }
        th { background: #F8FAFC; font-weight: bold; color: #4B5563; }
        .kanan { text-align: right; }
        .kartu { border: 1px solid #E5E7EB; border-radius: 4px; padding: 8px 10px; margin-bottom: 8px; }
        .badge { display: inline-block; padding: 2px 7px; border-radius: 8px; color: #fff; font-size: 9px; font-weight: bold; }
        .skor-besar { font-size: 26px; font-weight: bold; }
        ul { margin: 4px 0 8px; padding-left: 14px; }
        li { margin-bottom: 3px; font-size: 9px; }
        .catatan { background: #F8FAFC; padding: 8px 10px; border-radius: 4px; font-size: 8px; color: #9CA3AF; line-height: 1.5; }
        .kaki { margin-top: 14px; border-top: 1px solid #E5E7EB; padding-top: 6px; font-size: 8px; color: #9CA3AF; }
    </style>
</head>
<body>
@php
    $skor = $rekomendasi['skor'];
    $klaster = $rekomendasi['klaster'];
@endphp

<div class="kop">
    <h1>Profil Potensi Investasi &mdash; {{ $kelurahan->nama }}</h1>
    <p>
        Kecamatan {{ $rekomendasi['kelurahan']['kecamatan'] }}, Kota Tomohon, Sulawesi Utara<br>
        GITA &mdash; Geographic Investment Tourism Analytics &middot;
        Dicetak {{ $dicetakPada->translatedFormat('d F Y, H:i') }} WITA
    </p>
</div>

<table>
    <tr>
        <td style="width: 30%; vertical-align: middle;">
            <span class="skor-besar" style="color: {{ $skor['warna'] }}">{{ $skor['total'] }}</span>
            <span style="font-size: 11px; color: #9CA3AF;">/100</span><br>
            <strong style="color: {{ $skor['warna'] }}">Grade {{ $skor['grade'] }}</strong> &mdash; {{ $skor['label'] }}
        </td>
        <td style="vertical-align: middle;">
            <span class="badge" style="background: {{ $klaster['warna'] }}">Potensi {{ $klaster['label'] }}</span><br>
            Peringkat <strong>{{ $skor['peringkat'] }}</strong> dari {{ $skor['dari'] }} kelurahan
            &middot; persentil {{ $skor['persentil'] }}<br>
            Skor klaster {{ $skor['skor_klaster'] }} &middot; indeks komposit indikator {{ $skor['komposit_indikator'] }}
        </td>
    </tr>
</table>

<h2>Ringkasan Eksekutif</h2>
<p>{{ $rekomendasi['ringkasan'] }}</p>
<div class="kartu"><strong>Karakter klaster:</strong> {{ $klaster['karakter'] }}</div>

<h2>Profil Indikator</h2>
<table>
    <thead>
        <tr>
            <th>Indikator</th>
            <th class="kanan">Nilai</th>
            <th class="kanan">Skor</th>
            <th class="kanan">Peringkat</th>
            <th>Interpretasi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rekomendasi['indikator'] as $item)
            <tr>
                <td><strong>{{ $item['label'] }}</strong></td>
                <td class="kanan">{{ $item['nilai_format'] }}</td>
                <td class="kanan">{{ $item['skor'] }}</td>
                <td class="kanan">{{ $item['peringkat'] }}/{{ $item['dari'] }}</td>
                <td>{{ $item['interpretasi'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<h2>Rekomendasi Sektor Usaha</h2>
<table>
    <thead>
        <tr>
            <th>Sektor</th>
            <th class="kanan">Skor</th>
            <th>Kesesuaian</th>
            <th>Skala</th>
            <th class="kanan">Luas Tapak</th>
            <th class="kanan">Estimasi Lahan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rekomendasi['sektor'] as $sektor)
            <tr>
                <td><strong>{{ $sektor['nama'] }}</strong></td>
                <td class="kanan">{{ $sektor['skor'] }}</td>
                <td>{{ $sektor['kesesuaian'] }}</td>
                <td>{{ $sektor['skala_modal'] }}</td>
                <td class="kanan">{{ number_format($sektor['luas_tipikal'], 0, ',', '.') }} m&sup2;</td>
                <td class="kanan">{{ $sektor['estimasi_biaya_lahan'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@php $utama = $rekomendasi['sektor'][0] ?? null; @endphp
@if($utama && count($utama['alasan']))
    <h3>Dasar pertimbangan untuk {{ $utama['nama'] }}</h3>
    <ul>
        @foreach($utama['alasan'] as $alasan)
            <li>{{ $alasan }}</li>
        @endforeach
    </ul>
@endif

<h2>Kekuatan</h2>
<ul>@foreach($rekomendasi['kekuatan'] as $poin)<li>{{ $poin }}</li>@endforeach</ul>

<h2>Peluang &amp; Celah Pasar</h2>
<ul>@foreach($rekomendasi['peluang'] as $poin)<li>{{ $poin }}</li>@endforeach</ul>

<h2>Risiko &amp; Perhatian</h2>
<ul>@foreach($rekomendasi['risiko'] as $poin)<li>{{ $poin }}</li>@endforeach</ul>

<h2>Estimasi Biaya Lahan</h2>
<p>NIR rata-rata <strong>{{ $rekomendasi['biaya_lahan']['per_m2'] }}</strong> per meter persegi.</p>
<table>
    <thead><tr><th>Luas Tapak</th><th class="kanan">Estimasi Biaya Lahan</th></tr></thead>
    <tbody>
        @foreach($rekomendasi['biaya_lahan']['skenario'] as $skenario)
            <tr>
                <td>{{ $skenario['luas_label'] }}</td>
                <td class="kanan">{{ $skenario['total'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
<p style="font-size: 8px; color: #9CA3AF;">{{ $rekomendasi['biaya_lahan']['catatan'] }}</p>

<h2>Posisi Relatif</h2>
<table>
    <thead>
        <tr>
            <th>Variabel</th>
            <th class="kanan">Kelurahan Ini</th>
            <th class="kanan">Rata Kota</th>
            <th class="kanan">Selisih</th>
            <th class="kanan">Rata Kecamatan</th>
            <th class="kanan">Selisih</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rekomendasi['benchmark']['baris'] as $baris)
            <tr>
                <td>{{ $baris['label'] }}</td>
                <td class="kanan">{{ number_format($baris['nilai'], 2, ',', '.') }}</td>
                <td class="kanan">{{ number_format($baris['rata_kota'], 2, ',', '.') }}</td>
                <td class="kanan">{{ $baris['selisih_kota_persen'] >= 0 ? '+' : '' }}{{ $baris['selisih_kota_persen'] }}%</td>
                <td class="kanan">{{ number_format($baris['rata_kecamatan'], 2, ',', '.') }}</td>
                <td class="kanan">{{ $baris['selisih_kecamatan_persen'] >= 0 ? '+' : '' }}{{ $baris['selisih_kecamatan_persen'] }}%</td>
            </tr>
        @endforeach
    </tbody>
</table>

@if(count($rekomendasi['pembanding']))
    <h2>Kelurahan Berprofil Serupa</h2>
    <table>
        <thead><tr><th>Kelurahan</th><th>Kecamatan</th><th>Potensi</th><th class="kanan">Kemiripan</th></tr></thead>
        <tbody>
            @foreach($rekomendasi['pembanding'] as $pembanding)
                <tr>
                    <td>{{ $pembanding['nama'] }}</td>
                    <td>{{ $pembanding['kecamatan'] }}</td>
                    <td>{{ $pembanding['potensi_label'] }}</td>
                    <td class="kanan">{{ $pembanding['kemiripan'] }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<h2>Aset Terdata</h2>
<table>
    <tr>
        <td style="width: 50%; vertical-align: top;">
            <strong>Objek Wisata ({{ count($rekomendasi['aset']['wisata']) }})</strong>
            @if(count($rekomendasi['aset']['wisata']))
                <ul>
                    @foreach($rekomendasi['aset']['wisata'] as $wisata)
                        <li>{{ $wisata['nama'] }} &mdash; {{ $wisata['kategori'] }}</li>
                    @endforeach
                </ul>
            @else
                <p style="font-size: 9px; color: #9CA3AF;">Belum ada objek wisata terdata.</p>
            @endif
        </td>
        <td style="vertical-align: top;">
            <strong>Fasilitas Pendukung ({{ count($rekomendasi['aset']['fasilitas']) }})</strong>
            @if(count($rekomendasi['aset']['fasilitas']))
                <ul>
                    @foreach($rekomendasi['aset']['fasilitas'] as $fasilitas)
                        <li>{{ $fasilitas['nama'] }} &mdash; {{ $fasilitas['jenis_label'] }}</li>
                    @endforeach
                </ul>
            @else
                <p style="font-size: 9px; color: #9CA3AF;">Belum ada fasilitas pendukung terdata.</p>
            @endif
        </td>
    </tr>
</table>

<h2>Langkah Uji Kelayakan</h2>
<ul>@foreach($rekomendasi['langkah'] as $langkah)<li>{{ $langkah }}</li>@endforeach</ul>

<h2>Metodologi</h2>
<p>{{ $rekomendasi['metodologi']['ringkas'] }}</p>
<table>
    <thead><tr><th>Indikator</th><th class="kanan">Bobot</th></tr></thead>
    <tbody>
        @foreach($rekomendasi['metodologi']['bobot'] as $bobot)
            <tr>
                <td>{{ $bobot['label'] }}</td>
                <td class="kanan">{{ round($bobot['nilai'] * 100) }}%</td>
            </tr>
        @endforeach
    </tbody>
</table>
<p style="font-size: 8px; color: #9CA3AF;">{{ $rekomendasi['metodologi']['catatan'] }}</p>

<div class="catatan">
    Dokumen ini disusun otomatis dari data spasial GITA dan bersifat indikatif. Angka NJOP/NIR bersumber
    dari data zona nilai tanah, bukan harga transaksi pasar. Verifikasi lapangan, pengecekan kesesuaian
    RTRW Kota Tomohon, serta penilaian independen tetap diperlukan sebelum keputusan investasi diambil.
</div>

<div class="kaki">
    GITA &mdash; Geographic Investment Tourism Analytics &middot; Kota Tomohon &middot;
    {{ $dicetakPada->translatedFormat('d F Y H:i') }}
</div>

</body>
</html>
