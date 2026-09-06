@extends('layouts.public')

@section('title', 'Kontributor')

@section('seo')
    <x-seo.head
        title="Kontributor - GITA Geographic Investment Tourism Analytics"
        description="Tim pengembang GITA - Platform WebGIS untuk analisis potensi investasi pariwisata Kota Tomohon menggunakan K-Means Clustering."
        keywords="kontributor GITA, tim pengembang, Geographic Investment Tourism Analytics, WebGIS Tomohon"
        :og-image="asset('images/logo.png')"
        og-type="website"
        twitter-card="summary_large_image"
    />
    <x-seo.schema />
@endsection

@php
    /**
     * Data kontributor & konten halaman.
     *
     * Catatan: idealnya blok ini dipindahkan ke `config/gita.php` lalu di-inject
     * lewat Controller (`view('kontributor', ['team' => config('gita.team')])`),
     * atau ke sebuah View Composer. Ditulis di sini agar file tetap self-contained.
     */
    $lead = [
        'name'      => 'Hizkia Jefren Reppi',
        'initials'  => 'HR',
        'photo'     => null, // contoh: asset('images/team/hizkia.jpg')
        'title'     => 'Ketua Tim',
        'email'     => 'hizkiareppi@gmail.com',
        'roles'     => ['Fullstack Developer', 'Data Analyst'],
        'bio'       => 'Memimpin arah teknis GITA dari perancangan arsitektur aplikasi sampai penyajian hasil clustering. Menjembatani sisi rekayasa perangkat lunak dan analisis data agar setiap angka yang tampil di peta bisa dipertanggungjawabkan.',
        'focus'     => [
            'Arsitektur aplikasi & basis data',
            'Integrasi WebGIS dan visualisasi hasil clustering',
            'Koordinasi tim dan kendali mutu data',
        ],
        'skills'    => ['Laravel', 'PHP', 'Data Analysis', 'GIS', 'Python', 'SQL', 'K-Means', 'GeoJSON'],
        'links'     => [
            'github'   => 'https://github.com/hizkiareppi',
            'linkedin' => null,
        ],
    ];

    $members = [
        [
            'name'     => 'William Taroreh',
            'initials' => 'WT',
            'photo'    => null,
            'title'    => 'Data Engineer',
            'email'    => 'williamtaroreh@gmail.com',
            'bio'      => 'Menyiapkan pipeline data dan memproses dataset geospasial, termasuk implementasi algoritma K-Means Clustering untuk memetakan potensi investasi.',
            'focus'    => [
                'Pipeline dan transformasi data',
                'Pemrosesan dataset geospasial',
                'Implementasi K-Means Clustering',
            ],
            'skills'   => ['Python', 'SQL', 'Data Pipeline', 'K-Means', 'GeoJSON'],
            'accent'   => '#1565C0',
            'tint'     => '#E3F2FD',
        ],
        [
            'name'     => 'Nelsi Timang',
            'initials' => 'NT',
            'photo'    => null,
            'title'    => 'Data Analyst Support',
            'email'    => 'nelsitimang@gmail.com',
            'bio'      => 'Memvalidasi data lapangan, menjalankan analisis statistik, dan menyusun laporan hasil clustering agar informasi yang dipublikasikan konsisten dan akurat.',
            'focus'    => [
                'Validasi dan pembersihan data',
                'Analisis statistik deskriptif',
                'Penyusunan laporan hasil',
            ],
            'skills'   => ['Statistics', 'Excel', 'Data Validation', 'Reporting'],
            'accent'   => '#F9A825',
            'tint'     => '#FFF8E1',
        ],
    ];

    $stages = [
        [
            'title' => 'Pengumpulan data',
            'desc'  => 'Pendataan objek wisata, fasilitas pendukung, dan aksesibilitas di Kota Tomohon dari survei lapangan serta data instansi terkait.',
            'meta'  => 'Survei & data sekunder',
        ],
        [
            'title' => 'Pembersihan & validasi',
            'desc'  => 'Penyeragaman format, pengecekan duplikasi, dan verifikasi koordinat agar setiap titik benar-benar berada pada lokasi yang dimaksud.',
            'meta'  => 'Preprocessing',
        ],
        [
            'title' => 'Clustering K-Means',
            'desc'  => 'Normalisasi variabel, penentuan jumlah cluster optimal, lalu pengelompokan lokasi berdasarkan tingkat potensi investasinya.',
            'meta'  => 'Analisis',
        ],
        [
            'title' => 'Pembangunan WebGIS',
            'desc'  => 'Hasil analisis dituangkan ke peta interaktif berbasis Leaflet lengkap dengan filter, dasbor ringkasan, dan ekspor laporan.',
            'meta'  => 'Pengembangan',
        ],
        [
            'title' => 'Pengujian & rilis',
            'desc'  => 'Uji fungsional, pemeriksaan ulang hasil clustering bersama tim, dan publikasi platform untuk digunakan masyarakat maupun investor.',
            'meta'  => 'Rilis publik',
        ],
    ];

    $acknowledgements = [
        [
            'title' => 'Dosen pembimbing',
            'desc'  => 'Arahan metodologi penelitian, penentuan variabel analisis, dan telaah hasil clustering.',
        ],
        [
            'title' => 'Dinas Pariwisata Kota Tomohon',
            'desc'  => 'Dukungan data objek wisata dan gambaran kondisi pariwisata daerah.',
        ],
        [
            'title' => 'Universitas Negeri Manado',
            'desc'  => 'Ruang akademik dan fasilitas yang menopang jalannya penelitian hingga selesai.',
        ],
    ];

    $teamEmail = 'gita@tomohon.go.id';
@endphp

@section('content')
<style>
    .gita-grid-overlay {
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }

    @media (prefers-reduced-motion: reduce) {
        .gita-motion,
        .gita-motion * {
            animation: none !important;
            transition: none !important;
            transform: none !important;
        }
    }
</style>

<!-- Hero -->
<section class="hero-gradient relative overflow-hidden py-24 md:py-32">
    <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="gita-grid-overlay absolute inset-0 opacity-[0.03]"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-[#2E7D32]/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-[#1565C0]/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full mb-6">
            <span class="w-2 h-2 bg-[#F9A825] rounded-full"></span>
            <span class="text-sm text-white/90 font-medium">Tim Kami</span>
        </div>

        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 font-['Poppins'] tracking-tight">
            Orang di balik GITA
        </h1>
        <p class="text-lg md:text-xl text-white/80 max-w-2xl mx-auto leading-relaxed">
            Tiga kontributor yang menyusun data, menjalankan analisis, dan membangun peta potensi investasi pariwisata Kota Tomohon.
        </p>

        <dl class="mt-12 grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-3xl mx-auto">
            @foreach ([
                ['3', 'Kontributor'],
                ['5', 'Tahap pengerjaan'],
                ['K-Means', 'Metode analisis'],
                ['Tomohon', 'Wilayah kajian'],
            ] as [$value, $label])
                <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl px-4 py-5">
                    <dt class="sr-only">{{ $label }}</dt>
                    <dd class="text-2xl font-bold text-white font-['Poppins'] leading-none">{{ $value }}</dd>
                    <dd class="mt-2 text-xs text-white/70">{{ $label }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>

<!-- Ketua tim -->
<section class="py-20 bg-white" aria-labelledby="tim-inti">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12">
            <h2 id="tim-inti" class="text-3xl md:text-4xl font-bold text-[#111827] mb-3 font-['Poppins']">Tim inti</h2>
            <p class="text-[#4B5563] leading-relaxed">
                Setiap kontributor memegang bagian yang berbeda, dari penyiapan data mentah sampai tampilan akhir di peta.
            </p>
        </div>

        <!-- Kartu ketua tim -->
        <article
            class="gita-motion relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#1B5E20] via-[#2E7D32] to-[#1565C0] p-px mb-8"
        >
            <div class="rounded-[calc(1.5rem-1px)] bg-white p-8 md:p-10">
                <div class="grid lg:grid-cols-[auto_1fr] gap-8 lg:gap-10 items-start">
                    <!-- Avatar + identitas -->
                    <div class="flex flex-col items-center text-center lg:w-56">
                        <div class="relative">
                            <div class="w-32 h-32 rounded-full bg-gradient-to-br from-[#2E7D32] to-[#1565C0] p-1">
                                <div class="w-full h-full rounded-full bg-[#F8FAFC] overflow-hidden flex items-center justify-center">
                                    @if ($lead['photo'])
                                        <img src="{{ $lead['photo'] }}" alt="Foto {{ $lead['name'] }}" class="w-full h-full object-cover" loading="lazy">
                                    @else
                                        <span class="text-4xl font-bold text-[#2E7D32] font-['Poppins']">{{ $lead['initials'] }}</span>
                                    @endif
                                </div>
                            </div>
                            <span class="absolute -bottom-2 left-1/2 -translate-x-1/2 inline-flex items-center gap-1 px-3 py-1 bg-[#F9A825] text-[#111827] text-xs font-semibold rounded-full shadow-md whitespace-nowrap">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="M2.5 5.5l3.2 2.6L10 3l4.3 5.1 3.2-2.6-1.3 8.9H3.8L2.5 5.5zM3.8 16.5h12.4v1.2H3.8v-1.2z"/>
                                </svg>
                                {{ $lead['title'] }}
                            </span>
                        </div>

                        <h3 class="mt-8 text-xl font-bold text-[#111827] font-['Poppins']">{{ $lead['name'] }}</h3>

                        <div class="mt-3 flex flex-wrap justify-center gap-2">
                            @foreach ($lead['roles'] as $role)
                                <span class="px-3 py-1 bg-[#E8F5E9] text-[#2E7D32] text-xs font-medium rounded-full">{{ $role }}</span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Detail -->
                    <div>
                        <p class="text-[#4B5563] leading-relaxed">{{ $lead['bio'] }}</p>

                        <ul class="mt-6 grid sm:grid-cols-2 gap-x-6 gap-y-3">
                            @foreach ($lead['focus'] as $focus)
                                <li class="flex items-start gap-2 text-sm text-[#374151]">
                                    <svg class="w-4 h-4 mt-0.5 shrink-0 text-[#2E7D32]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ $focus }}
                                </li>
                            @endforeach
                        </ul>

                        <!-- Email -->
                        <div
                            class="mt-8 flex flex-col sm:flex-row sm:items-center gap-3 p-4 rounded-2xl bg-[#F8FAFC] border border-[#E5E7EB]"
                            x-data="{ copied: false, copy() { navigator.clipboard?.writeText('{{ $lead['email'] }}').then(() => { this.copied = true; setTimeout(() => this.copied = false, 2000); }); } }"
                        >
                            <span class="w-10 h-10 shrink-0 rounded-xl bg-[#E8F5E9] text-[#2E7D32] flex items-center justify-center" aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </span>

                            <a href="mailto:{{ $lead['email'] }}"
                               class="flex-1 text-sm font-medium text-[#111827] hover:text-[#2E7D32] break-all rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-[#2E7D32] focus-visible:ring-offset-2">
                                {{ $lead['email'] }}
                            </a>

                            <button type="button" @click="copy()"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium rounded-xl bg-white border border-[#E5E7EB] text-[#4B5563] hover:border-[#2E7D32] hover:text-[#2E7D32] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#2E7D32] focus-visible:ring-offset-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                <span x-text="copied ? 'Tersalin' : 'Salin email'">Salin email</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </article>

        <!-- Anggota tim -->
        <div class="grid md:grid-cols-2 gap-8">
            @foreach ($members as $member)
                <article class="gita-motion bg-white rounded-3xl p-8 border border-[#E5E7EB] hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-start gap-5">
                        <div class="w-20 h-20 shrink-0 rounded-2xl p-1" style="background-color: {{ $member['tint'] }};">
                            <div class="w-full h-full rounded-xl bg-white overflow-hidden flex items-center justify-center">
                                @if ($member['photo'])
                                    <img src="{{ $member['photo'] }}" alt="Foto {{ $member['name'] }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <span class="text-2xl font-bold font-['Poppins']" style="color: {{ $member['accent'] }};">{{ $member['initials'] }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-[#111827] font-['Poppins']">{{ $member['name'] }}</h3>
                            <span class="mt-2 inline-flex px-3 py-1 text-xs font-medium rounded-full"
                                  style="background-color: {{ $member['tint'] }}; color: {{ $member['accent'] }};">
                                {{ $member['title'] }}
                            </span>
                        </div>
                    </div>

                    <p class="mt-6 text-sm text-[#4B5563] leading-relaxed">{{ $member['bio'] }}</p>

                    <ul class="mt-5 space-y-2">
                        @foreach ($member['focus'] as $focus)
                            <li class="flex items-start gap-2 text-sm text-[#374151]">
                                <svg class="w-4 h-4 mt-0.5 shrink-0" style="color: {{ $member['accent'] }};" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                {{ $focus }}
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-6 pt-6 border-t border-[#E5E7EB]">
                        <div class="flex flex-wrap gap-2">
                            @foreach ($member['skills'] as $skill)
                                <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div
                        class="mt-6 flex items-center gap-3"
                        x-data="{ copied: false, copy() { navigator.clipboard?.writeText('{{ $member['email'] }}').then(() => { this.copied = true; setTimeout(() => this.copied = false, 2000); }); } }"
                    >
                        <a href="mailto:{{ $member['email'] }}"
                           class="flex-1 inline-flex items-center gap-2 text-sm text-[#4B5563] hover:text-[#111827] break-all rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2"
                           style="--tw-ring-color: {{ $member['accent'] }};">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            {{ $member['email'] }}
                        </a>

                        <button type="button" @click="copy()"
                                :aria-label="copied ? 'Email tersalin' : 'Salin email {{ $member['name'] }}'"
                                class="w-9 h-9 shrink-0 inline-flex items-center justify-center rounded-lg border border-[#E5E7EB] text-[#4B5563] hover:text-[#111827] hover:border-[#9CA3AF] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2">
                            <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <svg x-show="copied" x-cloak class="w-4 h-4 text-[#2E7D32]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- Tahapan pengerjaan -->
<section class="py-20 bg-[#F8FAFC]" aria-labelledby="tahapan">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12">
            <h2 id="tahapan" class="text-3xl md:text-4xl font-bold text-[#111827] mb-3 font-['Poppins']">Cara GITA dibangun</h2>
            <p class="text-[#4B5563] leading-relaxed">
                Lima tahap yang dikerjakan berurutan, dari data mentah di lapangan sampai peta yang bisa dibuka siapa saja.
            </p>
        </div>

        <ol class="relative border-l-2 border-[#E5E7EB] ml-4 space-y-10">
            @foreach ($stages as $index => $stage)
                <li class="relative pl-8 md:pl-10">
                    <span class="absolute -left-[1.0625rem] top-0 w-8 h-8 rounded-full bg-white border-2 border-[#2E7D32] text-[#2E7D32] text-sm font-bold flex items-center justify-center font-['Poppins']">
                        {{ $index + 1 }}
                    </span>
                    <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                        <h3 class="text-lg font-bold text-[#111827] font-['Poppins']">{{ $stage['title'] }}</h3>
                        <span class="text-xs text-[#6B7280]">{{ $stage['meta'] }}</span>
                    </div>
                    <p class="mt-2 text-sm text-[#4B5563] leading-relaxed max-w-2xl">{{ $stage['desc'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<!-- Apresiasi -->
<section class="py-20 bg-white" aria-labelledby="apresiasi">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12">
            <h2 id="apresiasi" class="text-3xl md:text-4xl font-bold text-[#111827] mb-3 font-['Poppins']">Terima kasih</h2>
            <p class="text-[#4B5563] leading-relaxed">
                GITA tidak berdiri sendiri. Berikut pihak yang membuka jalan, memberi data, dan mengoreksi arah penelitian.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach ($acknowledgements as $item)
                <div class="p-6 rounded-2xl bg-[#F8FAFC] border border-[#E5E7EB]">
                    <h3 class="text-base font-semibold text-[#111827] font-['Poppins']">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-sm text-[#4B5563] leading-relaxed">{{ $item['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Kontak tim -->
<section class="py-20 bg-[#F8FAFC]" aria-labelledby="kontak">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-white border border-[#E5E7EB] p-8 md:p-12">
            <div class="grid md:grid-cols-2 gap-10 items-center">
                <div>
                    <h2 id="kontak" class="text-2xl md:text-3xl font-bold text-[#111827] mb-3 font-['Poppins']">Punya data atau masukan?</h2>
                    <p class="text-[#4B5563] leading-relaxed">
                        Kami terbuka untuk koreksi data lokasi, usulan variabel analisis, maupun kerja sama penelitian.
                        Kirim pesan ke alamat tim, atau hubungi langsung kontributor yang paling sesuai.
                    </p>
                </div>

                <div class="space-y-3">
                    <a href="mailto:{{ $teamEmail }}"
                       class="flex items-center gap-4 p-4 rounded-2xl border border-[#E5E7EB] hover:border-[#2E7D32] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#2E7D32] focus-visible:ring-offset-2">
                        <span class="w-10 h-10 shrink-0 rounded-xl bg-[#E8F5E9] text-[#2E7D32] flex items-center justify-center" aria-hidden="true">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-[#111827]">Email tim</span>
                            <span class="block text-sm text-[#4B5563] break-all">{{ $teamEmail }}</span>
                        </span>
                    </a>

                    <div class="flex items-center gap-4 p-4 rounded-2xl border border-[#E5E7EB]">
                        <span class="w-10 h-10 shrink-0 rounded-xl bg-[#E3F2FD] text-[#1565C0] flex items-center justify-center" aria-hidden="true">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-[#111827]">Lokasi</span>
                            <span class="block text-sm text-[#4B5563]">Universitas Negeri Manado, Sulawesi Utara</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-gradient-to-r from-[#1B5E20] via-[#2E7D32] to-[#1565C0] relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="gita-grid-overlay absolute inset-0 opacity-10"></div>
    </div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-6 font-['Poppins']">
            Lihat hasilnya di peta
        </h2>
        <p class="text-lg text-white/90 mb-10 max-w-2xl mx-auto leading-relaxed">
            Telusuri sebaran potensi investasi pariwisata Kota Tomohon berdasarkan hasil clustering yang dikerjakan tim ini.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('webgis') }}"
               class="inline-flex items-center justify-center gap-3 px-10 py-4 bg-white text-[#2E7D32] font-bold rounded-xl hover:bg-gray-100 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#2E7D32]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7"/>
                </svg>
                Buka WebGIS
            </a>
            <a href="{{ route('about') }}"
               class="inline-flex items-center justify-center gap-3 px-10 py-4 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white font-bold rounded-xl transition-colors border border-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#2E7D32]">
                Tentang GITA
            </a>
        </div>
    </div>
</section>
@endsection
