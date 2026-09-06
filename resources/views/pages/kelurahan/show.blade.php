@extends('layouts.public')

@section('seo')
    @php
        $skor = $rekomendasi['skor'];
        $klaster = $rekomendasi['klaster'];
        $sektorTeratas = $rekomendasi['sektor'][0]['nama'] ?? 'pariwisata';
        $deskripsiSeo = "Profil potensi investasi {$kelurahan->nama}, Kecamatan {$rekomendasi['kelurahan']['kecamatan']}, Kota Tomohon. "
            ."Skor kelayakan {$skor['total']}/100, peringkat {$skor['peringkat']} dari {$skor['dari']} kelurahan. "
            ."Sektor paling sesuai: {$sektorTeratas}.";
    @endphp

    <x-seo.head
        :title="'Potensi Investasi ' . $kelurahan->nama . ' - Kota Tomohon'"
        :description="$deskripsiSeo"
        :keywords="'investasi ' . $kelurahan->nama . ', potensi wisata ' . $kelurahan->nama . ', NJOP ' . $kelurahan->nama . ', peluang usaha Tomohon, ' . $rekomendasi['kelurahan']['kecamatan']"
        :og-image="asset('images/logo.png')"
        og-type="article"
        twitter-card="summary_large_image"
    />
    <x-seo.schema />

    {{-- Data terstruktur khusus halaman ini. Array disusun di dalam blok PHP
         karena kunci berawalan tanda at akan ditafsirkan Blade sebagai directive
         bila ditulis langsung di dalam template. --}}
    @php
        $dataTerstruktur = [
            '@context' => 'https://schema.org',
            '@type' => 'Place',
            'name' => $kelurahan->nama,
            'description' => $deskripsiSeo,
            'url' => route('kelurahan.show', $kelurahan),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $kelurahan->nama,
                'addressRegion' => 'Kota Tomohon, Sulawesi Utara',
                'addressCountry' => 'ID',
            ],
            'containedInPlace' => [
                '@type' => 'AdministrativeArea',
                'name' => 'Kecamatan ' . $rekomendasi['kelurahan']['kecamatan'],
            ],
        ];

        if ($kelurahan->latitude && $kelurahan->longitude) {
            $dataTerstruktur['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) $kelurahan->latitude,
                'longitude' => (float) $kelurahan->longitude,
            ];
        }
    @endphp

    <script type="application/ld+json">
        {!! json_encode($dataTerstruktur, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>

@endsection

@section('content')
    @php
        $skor = $rekomendasi['skor'];
        $klaster = $rekomendasi['klaster'];
    @endphp

    {{-- Hero --}}
    <section class="border-b border-[#E5E7EB] bg-[#F8FAFC]">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
            <nav class="mb-4 flex flex-wrap items-center gap-1.5 text-xs text-[#9CA3AF]" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[#2E7D32]">Beranda</a>
                <span>/</span>
                <a href="{{ route('kelurahan.peringkat') }}" class="hover:text-[#2E7D32]">Peringkat Kelurahan</a>
                <span>/</span>
                <span class="font-medium text-[#4B5563]">{{ $kelurahan->nama }}</span>
            </nav>

            <div class="flex flex-wrap items-start justify-between gap-6">
                <div class="min-w-0 flex-1">
                    <div class="mb-2 flex flex-wrap items-center gap-2">
                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold text-white"
                              style="background: {{ $klaster['warna'] }}">
                            Potensi {{ $klaster['label'] }}
                        </span>
                        <span class="rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-[#4B5563] ring-1 ring-[#E5E7EB]">
                            Peringkat {{ $skor['peringkat'] }} dari {{ $skor['dari'] }}
                        </span>
                    </div>

                    <h1 class="font-poppins text-3xl font-bold text-[#111827] sm:text-4xl">{{ $kelurahan->nama }}</h1>
                    <p class="mt-1 text-[#4B5563]">
                        Kecamatan {{ $rekomendasi['kelurahan']['kecamatan'] }} &middot; Kota Tomohon
                    </p>

                    <p class="mt-4 max-w-3xl leading-relaxed text-[#4B5563]">{{ $rekomendasi['ringkasan'] }}</p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <a href="{{ route('kelurahan.pdf', $kelurahan) }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-[#2E7D32] px-4 py-2.5 text-sm font-semibold text-white transition-all hover:bg-[#1B5E20] hover:shadow-lg">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Unduh Profil PDF
                        </a>
                        <a href="{{ route('webgis') }}"
                           class="inline-flex items-center gap-2 rounded-xl border border-[#E5E7EB] bg-white px-4 py-2.5 text-sm font-semibold text-[#111827] transition-all hover:bg-[#F8FAFC]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                            </svg>
                            Lihat di Peta
                        </a>
                    </div>
                </div>

                {{-- Cincin skor --}}
                <div class="flex shrink-0 flex-col items-center rounded-2xl border border-[#E5E7EB] bg-white p-6">
                    <div class="relative h-28 w-28">
                        <div class="h-28 w-28 rounded-full"
                             style="background: conic-gradient({{ $skor['warna'] }} {{ $skor['total'] * 3.6 }}deg, #F1F5F9 0deg)"></div>
                        <div class="absolute inset-[9px] flex flex-col items-center justify-center rounded-full bg-white">
                            <span class="font-mono text-2xl font-bold" style="color: {{ $skor['warna'] }}">{{ $skor['total'] }}</span>
                            <span class="text-[9px] tracking-wider text-[#9CA3AF] uppercase">dari 100</span>
                        </div>
                    </div>
                    <p class="mt-3 text-lg font-bold" style="color: {{ $skor['warna'] }}">Grade {{ $skor['grade'] }}</p>
                    <p class="text-sm font-medium text-[#4B5563]">{{ $skor['label'] }}</p>
                    <p class="mt-1 text-xs text-[#9CA3AF]">Persentil {{ $skor['persentil'] }}</p>
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="space-y-8 lg:col-span-2">

                {{-- Indikator --}}
                <section>
                    <h2 class="font-poppins mb-4 text-xl font-bold text-[#111827]">Profil Indikator</h2>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach($rekomendasi['indikator'] as $item)
                            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4">
                                <div class="flex items-baseline justify-between gap-2">
                                    <h3 class="text-sm font-semibold text-[#111827]">{{ $item['label'] }}</h3>
                                    <span class="font-mono text-sm font-bold" style="color: {{ $item['warna'] }}">{{ $item['skor'] }}</span>
                                </div>
                                <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-[#F1F5F9]">
                                    <div class="h-full rounded-full" style="width: {{ $item['skor'] }}%; background: {{ $item['warna'] }}"></div>
                                </div>
                                <div class="mt-2 flex items-center justify-between text-xs">
                                    <span class="font-medium text-[#4B5563]">{{ $item['nilai_format'] }}</span>
                                    <span class="text-[#9CA3AF]">#{{ $item['peringkat'] }} dari {{ $item['dari'] }}</span>
                                </div>
                                <p class="mt-2 text-xs leading-relaxed text-[#9CA3AF]">{{ $item['interpretasi'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Sektor --}}
                <section>
                    <h2 class="font-poppins mb-1 text-xl font-bold text-[#111827]">Rekomendasi Sektor Usaha</h2>
                    <p class="mb-4 text-sm text-[#4B5563]">
                        Skor kesesuaian dihitung dari bobot tiap indikator terhadap kebutuhan khas sektor,
                        lalu disesuaikan dengan komposisi aset nyata di kelurahan ini.
                    </p>

                    <div class="space-y-3">
                        @foreach($rekomendasi['sektor'] as $i => $sektor)
                            <div class="rounded-2xl border p-4 {{ $i === 0 ? 'border-[#2E7D32] bg-[#E8F5E9]/40' : 'border-[#E5E7EB] bg-white' }}">
                                <div class="flex items-start gap-3">
                                    <span class="text-2xl leading-none">{{ $sektor['ikon'] }}</span>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="font-semibold text-[#111827]">{{ $sektor['nama'] }}</h3>
                                            @if($i === 0)
                                                <span class="rounded bg-[#2E7D32] px-1.5 py-0.5 text-[9px] font-bold tracking-wide text-white uppercase">Pilihan Utama</span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 text-sm text-[#4B5563]">{{ $sektor['ringkas'] }}</p>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <div class="font-mono text-xl leading-none font-bold" style="color: {{ $sektor['warna'] }}">{{ $sektor['skor'] }}</div>
                                        <div class="text-[10px] text-[#9CA3AF]">/100</div>
                                    </div>
                                </div>

                                <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-[#F1F5F9]">
                                    <div class="h-full rounded-full" style="width: {{ $sektor['skor'] }}%; background: {{ $sektor['warna'] }}"></div>
                                </div>

                                <div class="mt-3 grid grid-cols-2 gap-2 text-xs sm:grid-cols-4">
                                    <div class="rounded-lg bg-[#F8FAFC] px-2 py-1.5">
                                        <span class="block text-[#9CA3AF]">Kesesuaian</span>
                                        <span class="font-semibold" style="color: {{ $sektor['warna'] }}">{{ $sektor['kesesuaian'] }}</span>
                                    </div>
                                    <div class="rounded-lg bg-[#F8FAFC] px-2 py-1.5">
                                        <span class="block text-[#9CA3AF]">Skala modal</span>
                                        <span class="font-semibold text-[#111827]">{{ $sektor['skala_modal'] }}</span>
                                    </div>
                                    <div class="rounded-lg bg-[#F8FAFC] px-2 py-1.5">
                                        <span class="block text-[#9CA3AF]">Luas tapak</span>
                                        <span class="font-semibold text-[#111827]">{{ number_format($sektor['luas_tipikal'], 0, ',', '.') }} m²</span>
                                    </div>
                                    <div class="rounded-lg bg-[#F8FAFC] px-2 py-1.5">
                                        <span class="block text-[#9CA3AF]">Biaya lahan</span>
                                        <span class="font-semibold text-[#111827]">{{ $sektor['estimasi_biaya_lahan'] }}</span>
                                    </div>
                                </div>

                                @if(count($sektor['alasan']))
                                    <ul class="mt-3 space-y-1 border-t border-[#E5E7EB] pt-3">
                                        @foreach($sektor['alasan'] as $alasan)
                                            <li class="flex gap-2 text-xs leading-relaxed text-[#4B5563]">
                                                <span class="mt-1.5 h-1 w-1 shrink-0 rounded-full" style="background: {{ $sektor['warna'] }}"></span>
                                                <span>{{ $alasan }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Kekuatan / Peluang / Risiko --}}
                <section class="grid grid-cols-1 gap-4">
                    @foreach([
                        ['judul' => 'Kekuatan', 'poin' => $rekomendasi['kekuatan'], 'warna' => '#2E7D32'],
                        ['judul' => 'Peluang & Celah Pasar', 'poin' => $rekomendasi['peluang'], 'warna' => '#1565C0'],
                        ['judul' => 'Risiko & Perhatian', 'poin' => $rekomendasi['risiko'], 'warna' => '#FB8C00'],
                    ] as $blok)
                        <div class="rounded-2xl border border-[#E5E7EB] bg-white p-5">
                            <h3 class="flex items-center gap-2 font-semibold" style="color: {{ $blok['warna'] }}">
                                <span class="h-2 w-2 rounded-full" style="background: {{ $blok['warna'] }}"></span>
                                {{ $blok['judul'] }}
                            </h3>
                            <ul class="mt-3 space-y-2">
                                @foreach($blok['poin'] as $poin)
                                    <li class="flex gap-2 text-sm leading-relaxed text-[#4B5563]">
                                        <span class="mt-2 h-1 w-1 shrink-0 rounded-full" style="background: {{ $blok['warna'] }}"></span>
                                        <span>{{ $poin }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </section>

                {{-- Langkah --}}
                <section class="rounded-2xl border border-[#E5E7EB] bg-white p-5">
                    <h3 class="font-poppins font-semibold text-[#111827]">Langkah Uji Kelayakan</h3>
                    <ol class="mt-3 space-y-2">
                        @foreach($rekomendasi['langkah'] as $i => $langkah)
                            <li class="flex gap-3 text-sm leading-relaxed text-[#4B5563]">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E8F5E9] text-[10px] font-bold text-[#2E7D32]">{{ $i + 1 }}</span>
                                <span>{{ $langkah }}</span>
                            </li>
                        @endforeach
                    </ol>
                </section>
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-6">
                {{-- Peta mini --}}
                <div class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white">
                    <div id="peta-kelurahan" class="h-56 w-full"></div>
                    <div class="p-4">
                        <h3 class="text-sm font-semibold text-[#111827]">Lokasi</h3>
                        <p class="mt-0.5 text-xs text-[#9CA3AF]">
                            Kecamatan {{ $rekomendasi['kelurahan']['kecamatan'] }}, Kota Tomohon
                        </p>
                    </div>
                </div>

                {{-- Karakter klaster --}}
                <div class="rounded-2xl border p-5" style="border-color: {{ $klaster['warna'] }}33; background: {{ $klaster['warna'] }}0d">
                    <h3 class="flex items-center gap-2 text-sm font-bold text-[#111827]">
                        <span class="h-2.5 w-2.5 rounded-full" style="background: {{ $klaster['warna'] }}"></span>
                        Klaster {{ $klaster['label'] }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#4B5563]">{{ $klaster['karakter'] }}</p>
                </div>

                {{-- Biaya lahan --}}
                <div class="rounded-2xl border border-[#E5E7EB] bg-white p-5">
                    <h3 class="text-sm font-semibold text-[#111827]">Estimasi Biaya Lahan</h3>
                    <p class="mt-1 text-xs text-[#4B5563]">
                        NIR rata-rata <span class="font-mono font-semibold">{{ $rekomendasi['biaya_lahan']['per_m2'] }}</span> per m²
                    </p>
                    <div class="mt-3 divide-y divide-[#E5E7EB] overflow-hidden rounded-lg border border-[#E5E7EB]">
                        @foreach($rekomendasi['biaya_lahan']['skenario'] as $skenario)
                            <div class="flex justify-between px-3 py-2 text-xs">
                                <span class="text-[#4B5563]">{{ $skenario['luas_label'] }}</span>
                                <span class="font-mono font-semibold text-[#111827]">{{ $skenario['total'] }}</span>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-2 text-[10px] leading-relaxed text-[#9CA3AF]">{{ $rekomendasi['biaya_lahan']['catatan'] }}</p>
                </div>

                {{-- Benchmark --}}
                <div class="rounded-2xl border border-[#E5E7EB] bg-white p-5">
                    <h3 class="text-sm font-semibold text-[#111827]">Posisi Relatif</h3>
                    <div class="mt-3 space-y-2">
                        @foreach($rekomendasi['benchmark']['baris'] as $baris)
                            <div class="rounded-lg bg-[#F8FAFC] px-3 py-2">
                                <div class="flex items-baseline justify-between">
                                    <span class="text-xs font-semibold text-[#111827]">{{ $baris['label'] }}</span>
                                    <span class="font-mono text-xs font-bold text-[#111827]">{{ number_format($baris['nilai'], 2, ',', '.') }}</span>
                                </div>
                                <div class="mt-1 flex justify-between text-[10px] text-[#9CA3AF]">
                                    <span>Rata kota {{ number_format($baris['rata_kota'], 2, ',', '.') }}</span>
                                    <span class="font-semibold {{ $baris['selisih_kota_persen'] >= 0 ? 'text-[#2E7D32]' : 'text-[#E53935]' }}">
                                        {{ $baris['selisih_kota_persen'] >= 0 ? '+' : '' }}{{ $baris['selisih_kota_persen'] }}%
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Kelurahan serupa (tautan internal untuk SEO) --}}
                @if(count($rekomendasi['pembanding']))
                    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-5">
                        <h3 class="text-sm font-semibold text-[#111827]">Kelurahan Berprofil Serupa</h3>
                        <div class="mt-3 space-y-2">
                            @foreach($rekomendasi['pembanding'] as $pembanding)
                                    @if($pembanding['slug'])
                                    <a href="{{ route('kelurahan.show', $pembanding['slug']) }}"
                                       class="flex items-center gap-2 rounded-lg border border-[#E5E7EB] px-3 py-2 transition-colors hover:bg-[#F8FAFC]">
                                        <span class="min-w-0 flex-1">
                                            <span class="block truncate text-xs font-semibold text-[#111827]">{{ $pembanding['nama'] }}</span>
                                            <span class="text-[10px] text-[#9CA3AF]">{{ $pembanding['kecamatan'] }} &middot; Potensi {{ $pembanding['potensi_label'] }}</span>
                                        </span>
                                        <span class="font-mono text-xs font-bold text-[#1565C0]">{{ $pembanding['kemiripan'] }}%</span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Aset --}}
                <div class="rounded-2xl border border-[#E5E7EB] bg-white p-5">
                    <h3 class="text-sm font-semibold text-[#111827]">
                        Objek Wisata ({{ count($rekomendasi['aset']['wisata']) }})
                    </h3>
                    @if(count($rekomendasi['aset']['wisata']))
                        <ul class="mt-3 space-y-1.5">
                            @foreach($rekomendasi['aset']['wisata'] as $wisata)
                                <li class="flex items-center gap-2 text-xs">
                                    <span class="h-6 w-6 shrink-0 rounded-full bg-[#E8F5E9] text-center leading-6 font-bold text-[#2E7D32]">
                                        {{ strtoupper(substr($wisata['kategori'] ?? '?', 0, 1)) }}
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate font-semibold text-[#111827]">{{ $wisata['nama'] }}</span>
                                        <span class="text-[10px] text-[#9CA3AF]">{{ $wisata['kategori'] }}</span>
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-2 text-xs text-[#9CA3AF]">Belum ada objek wisata terdata.</p>
                    @endif

                    <h3 class="mt-5 text-sm font-semibold text-[#111827]">
                        Fasilitas Pendukung ({{ count($rekomendasi['aset']['fasilitas']) }})
                    </h3>
                    @if(count($rekomendasi['aset']['fasilitas']))
                        <ul class="mt-3 space-y-1.5">
                            @foreach($rekomendasi['aset']['fasilitas'] as $fasilitas)
                                <li class="flex items-center gap-2 text-xs">
                                    <span class="text-base">{{ $fasilitas['ikon'] }}</span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate font-semibold text-[#111827]">{{ $fasilitas['nama'] }}</span>
                                        <span class="text-[10px] text-[#9CA3AF]">{{ $fasilitas['jenis_label'] }}</span>
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-2 text-xs text-[#9CA3AF]">Belum ada fasilitas pendukung terdata.</p>
                    @endif
                </div>

                {{-- Metodologi --}}
                <div class="rounded-2xl bg-[#F8FAFC] p-5">
                    <h3 class="text-sm font-semibold text-[#111827]">Metodologi</h3>
                    <p class="mt-2 text-xs leading-relaxed text-[#4B5563]">{{ $rekomendasi['metodologi']['ringkas'] }}</p>
                    <div class="mt-2 flex flex-wrap gap-1">
                        @foreach($rekomendasi['metodologi']['bobot'] as $bobot)
                            <span class="rounded bg-white px-1.5 py-0.5 text-[10px] text-[#4B5563]">
                                {{ $bobot['label'] }} {{ round($bobot['nilai'] * 100) }}%
                            </span>
                        @endforeach
                    </div>
                    <p class="mt-2 text-[10px] leading-relaxed text-[#9CA3AF]">{{ $rekomendasi['metodologi']['catatan'] }}</p>
                </div>
            </aside>
        </div>

        <p class="mt-8 rounded-xl bg-[#F8FAFC] p-4 text-xs leading-relaxed text-[#9CA3AF]">
            Rekomendasi pada halaman ini bersifat indikatif dan disusun dari data spasial GITA.
            Verifikasi lapangan, pengecekan kesesuaian tata ruang, dan penilaian independen tetap
            diperlukan sebelum keputusan investasi diambil.
        </p>
    </div>
@endsection

@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const wadah = document.getElementById('peta-kelurahan');
            if (!wadah || typeof L === 'undefined') return;

            const poligon = @json($kelurahan->polygon_geojson);
            const warna = @json($klaster['warna']);
            const pusat = [{{ $kelurahan->latitude ?? 1.34 }}, {{ $kelurahan->longitude ?? 124.83 }}];

            const peta = L.map('peta-kelurahan', { zoomControl: false, scrollWheelZoom: false }).setView(pusat, 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(peta);

            if (poligon) {
                const lapisan = L.geoJSON(poligon, {
                    style: { fillColor: warna, fillOpacity: 0.35, color: warna, weight: 2 },
                }).addTo(peta);
                peta.fitBounds(lapisan.getBounds(), { padding: [20, 20] });
            } else {
                L.marker(pusat).addTo(peta);
            }
        });
    </script>
@endpush
