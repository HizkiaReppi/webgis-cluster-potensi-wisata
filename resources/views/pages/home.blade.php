@extends('layouts.public')

@section('title', 'Beranda')

@section('seo')
    <x-seo.head
        title="GITA - Geographic Investment Tourism Analytics"
        description="Platform WebGIS untuk analisis potensi investasi pariwisata Kota Tomohon menggunakan K-Means Clustering. Temukan kawasan strategis untuk investasi pariwisata di Sulawesi Utara."
        keywords="GITA, analisis investasi pariwisata, WebGIS Tomohon, K-Means Clustering, investasi wisata Sulawesi Utara, potensi wisata Tomohon, peta investasi pariwisata"
        :og-image="asset('images/logo.png')"
        og-type="website"
        twitter-card="summary_large_image"
    />
    <x-seo.schema />
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-gradient relative overflow-hidden">
    <!-- Decorative Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-0 w-full h-full">
            <!-- Grid Pattern -->
            <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>
        <!-- Floating Orbs -->
        <div class="absolute top-20 left-10 w-72 h-72 bg-[#2E7D32]/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-[#1565C0]/20 rounded-full blur-3xl animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-[#F9A825]/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32 lg:py-40">
        <div class="text-center max-w-4xl mx-auto">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full mb-8 border border-white/10 badge-glow">
                <span class="w-2 h-2 bg-[#2E7D32] rounded-full animate-pulse"></span>
                <span class="text-sm text-white/90 font-medium tracking-wide">🌍 Geographic Investment Tourism Analytics</span>
            </div>

            <!-- Heading -->
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight tracking-tight">
                Discover Tourism Investment<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#F9A825] via-white to-[#1565C0]">
                    Opportunities
                </span>
            </h1>

            <!-- Subheading -->
            <p class="text-lg md:text-xl text-white/80 max-w-3xl mx-auto mb-10 leading-relaxed">
                GITA membantu pemerintah, investor, akademisi, dan masyarakat mengeksplorasi potensi investasi pariwisata melalui WebGIS interaktif, analisis spasial, dan clustering berbasis data sehingga keputusan investasi dapat dilakukan secara lebih cepat, objektif, dan terarah.
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('webgis') }}" class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-[#2E7D32] hover:bg-[#1B5E20] text-white font-semibold rounded-xl transition-all hover:scale-105 hover:shadow-xl hover:shadow-[#2E7D32]/30 group">
                    <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                    </svg>
                    Explore Investment Map
                </a>
                <a href="{{ route('about') }}" class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white font-semibold rounded-xl transition-all border border-white/20 hover:border-white/30 group">
                    <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center border border-white/10 hover:bg-white/15 transition-colors">
                <div class="text-4xl md:text-5xl font-bold text-white mb-2 font-['Poppins']">{{ $stats['kecamatan'] }}</div>
                <div class="text-sm text-white/70 font-medium">Kecamatan</div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center border border-white/10 hover:bg-white/15 transition-colors">
                <div class="text-4xl md:text-5xl font-bold text-white mb-2 font-['Poppins']">{{ $stats['kelurahan'] }}</div>
                <div class="text-sm text-white/70 font-medium">Kelurahan</div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center border border-white/10 hover:bg-white/15 transition-colors">
                <div class="text-4xl md:text-5xl font-bold text-white mb-2 font-['Poppins']">{{ $stats['objek_wisata'] }}</div>
                <div class="text-sm text-white/70 font-medium">Tourism Destinations</div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center border border-white/10 hover:bg-white/15 transition-colors">
                <div class="text-4xl md:text-5xl font-bold text-white mb-2 font-['Poppins']">{{ $stats['fasilitas'] }}</div>
                <div class="text-sm text-white/70 font-medium">Supporting Facilities</div>
            </div>
        </div>
    </div>

    <!-- Wave Divider -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
            <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 85C1200 90 1320 90 1380 90L1440 90V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#F8FAFC"/>
        </svg>
    </div>
</section>

<!-- Trusted Spatial Information -->
<section class="py-20 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-1 bg-[#E8F5E9] text-[#2E7D32] text-sm font-semibold rounded-full mb-4">
                Trusted Spatial Information
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-[#111827] mb-4 font-['Poppins']">
                Data-Driven Investment Analysis
            </h2>
            <p class="text-[#4B5563] max-w-2xl mx-auto">
                Setiap kelurahan dievaluasi berdasarkan kombinasi beberapa indikator utama untuk menghasilkan klasifikasi tingkat potensi investasi.
            </p>
        </div>

        <!-- Indicators Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl p-6 border border-[#E5E7EB] hover:border-[#2E7D32] transition-colors group">
                <div class="w-12 h-12 bg-[#E8F5E9] rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-[#111827] mb-2">NJOP</h3>
                <p class="text-sm text-[#4B5563]">Nilai Jual Objek Pajak dari Perwali Kota Tomohon</p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-[#E5E7EB] hover:border-[#1565C0] transition-colors group">
                <div class="w-12 h-12 bg-[#E3F2FD] rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-[#1565C0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-[#111827] mb-2">Tourism Attractions</h3>
                <p class="text-sm text-[#4B5563]">Data objek wisata dari Dinas Pariwisata</p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-[#E5E7EB] hover:border-[#F9A825] transition-colors group">
                <div class="w-12 h-12 bg-[#FFF8E1] rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-[#F9A825]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 17V9"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-[#111827] mb-2">Supporting Facilities</h3>
                <p class="text-sm text-[#4B5563]">Hotel, restoran, cafe, guest house, homestay</p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-[#E5E7EB] hover:border-[#2E7D32] transition-colors group">
                <div class="w-12 h-12 bg-[#E8F5E9] rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-[#111827] mb-2">Road Accessibility</h3>
                <p class="text-sm text-[#4B5563]">Panjang dan kondisi jalan</p>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-1 bg-[#E3F2FD] text-[#1565C0] text-sm font-semibold rounded-full mb-4">
                Everything You Need
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-[#111827] mb-4 font-['Poppins']">
                Tourism Investment Analysis
            </h2>
            <p class="text-[#4B5563] max-w-2xl mx-auto">
                Platform analisis potensi pariwisata dengan fitur-fitur canggih untuk mendukung pengambilan keputusan investasi.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="card-hover bg-[#F8FAFC] rounded-2xl p-8 border border-[#E5E7EB]">
                <div class="w-14 h-14 bg-[#E8F5E9] rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-[#111827] mb-3 font-['Poppins']">Interactive WebGIS</h3>
                <p class="text-[#4B5563] text-sm leading-relaxed">
                    Eksplorasi seluruh wilayah melalui peta interaktif dengan layer objek wisata, fasilitas, dan batas wilayah.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="card-hover bg-[#F8FAFC] rounded-2xl p-8 border border-[#E5E7EB]">
                <div class="w-14 h-14 bg-[#E3F2FD] rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-[#1565C0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-[#111827] mb-3 font-['Poppins']">K-Means Clustering</h3>
                <p class="text-[#4B5563] text-sm leading-relaxed">
                    Pengelompokan wilayah berdasarkan karakteristik investasi menggunakan algoritma K-Means++ untuk hasil yang akurat.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="card-hover bg-[#F8FAFC] rounded-2xl p-8 border border-[#E5E7EB]">
                <div class="w-14 h-14 bg-[#FFF8E1] rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-[#F9A825]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-[#111827] mb-3 font-['Poppins']">Investment Analytics</h3>
                <p class="text-[#4B5563] text-sm leading-relaxed">
                    Analisis berbasis NJOP, fasilitas, jalan, dan objek wisata untuk hasil analisis yang komprehensif.
                </p>
            </div>

            <!-- Feature 4 -->
            <div class="card-hover bg-[#F8FAFC] rounded-2xl p-8 border border-[#E5E7EB]">
                <div class="w-14 h-14 bg-[#E8F5E9] rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-[#111827] mb-3 font-['Poppins']">Tourism Database</h3>
                <p class="text-[#4B5563] text-sm leading-relaxed">
                    Seluruh data wisata terintegrasi dengan informasi lengkap tentang lokasi, kategori, dan fasilitas pendukung.
                </p>
            </div>

            <!-- Feature 5 -->
            <div class="card-hover bg-[#F8FAFC] rounded-2xl p-8 border border-[#E5E7EB]">
                <div class="w-14 h-14 bg-[#E3F2FD] rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-[#1565C0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 21h18M9 7h1m-1 4h1m4-4h1m-1 4h1"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-[#111827] mb-3 font-['Poppins']">Infrastructure Information</h3>
                <p class="text-[#4B5563] text-sm leading-relaxed">
                    Informasi fasilitas pendukung lengkap untuk analisis potensi investasi yang menyeluruh.
                </p>
            </div>

            <!-- Feature 6 -->
            <div class="card-hover bg-[#F8FAFC] rounded-2xl p-8 border border-[#E5E7EB]">
                <div class="w-14 h-14 bg-[#FFF8E1] rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-[#F9A825]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-[#111827] mb-3 font-['Poppins']">Export Reports</h3>
                <p class="text-[#4B5563] text-sm leading-relaxed">
                    Unduh laporan dalam format PDF maupun Excel untuk keperluan dokumentasi dan presentasi.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-20 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-1 bg-[#FFF8E1] text-[#F9A825] text-sm font-semibold rounded-full mb-4">
                How It Works
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-[#111827] mb-4 font-['Poppins']">
                Proses Analisis Clustering
            </h2>
            <p class="text-[#4B5563] max-w-2xl mx-auto">
                Pendekatan ilmiah untuk menghasilkan analisis potensi investasi yang akurat dan dapat dipertanggungjawabkan.
            </p>
        </div>

        <div class="grid md:grid-cols-5 gap-4 md:gap-8">
            <!-- Step 1 -->
            <div class="text-center group">
                <div class="relative">
                    <div class="w-16 h-16 bg-[#E8F5E9] rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 group-hover:bg-[#2E7D32] transition-all duration-300">
                        <svg class="w-7 h-7 text-[#2E7D32] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                        </svg>
                    </div>
                    <span class="absolute -top-2 -right-2 w-6 h-6 bg-[#2E7D32] text-white text-xs font-bold rounded-full flex items-center justify-center">1</span>
                </div>
                <h3 class="font-semibold text-[#111827] mb-2">Collect Data</h3>
                <p class="text-xs text-[#4B5563]">Pengumpulan data dari berbagai sumber</p>
            </div>

            <!-- Step 2 -->
            <div class="text-center group">
                <div class="relative">
                    <div class="w-16 h-16 bg-[#E3F2FD] rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 group-hover:bg-[#1565C0] transition-all duration-300">
                        <svg class="w-7 h-7 text-[#1565C0] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                        </svg>
                    </div>
                    <span class="absolute -top-2 -right-2 w-6 h-6 bg-[#1565C0] text-white text-xs font-bold rounded-full flex items-center justify-center">2</span>
                </div>
                <h3 class="font-semibold text-[#111827] mb-2">Spatial Processing</h3>
                <p class="text-xs text-[#4B5563]">Normalisasi data dengan Min-Max scaling</p>
            </div>

            <!-- Step 3 -->
            <div class="text-center group">
                <div class="relative">
                    <div class="w-16 h-16 bg-[#FFF8E1] rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 group-hover:bg-[#F9A825] transition-all duration-300">
                        <svg class="w-7 h-7 text-[#F9A825] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <span class="absolute -top-2 -right-2 w-6 h-6 bg-[#F9A825] text-white text-xs font-bold rounded-full flex items-center justify-center">3</span>
                </div>
                <h3 class="font-semibold text-[#111827] mb-2">K-Means Analysis</h3>
                <p class="text-xs text-[#4B5563]">Iterasi K-Means++ untuk clustering</p>
            </div>

            <!-- Step 4 -->
            <div class="text-center group">
                <div class="relative">
                    <div class="w-16 h-16 bg-[#E8F5E9] rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 group-hover:bg-[#2E7D32] transition-all duration-300">
                        <svg class="w-7 h-7 text-[#2E7D32] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7"></path>
                        </svg>
                    </div>
                    <span class="absolute -top-2 -right-2 w-6 h-6 bg-[#2E7D32] text-white text-xs font-bold rounded-full flex items-center justify-center">4</span>
                </div>
                <h3 class="font-semibold text-[#111827] mb-2">Visualization</h3>
                <p class="text-xs text-[#4B5563]">Visualisasi interaktif di WebGIS</p>
            </div>

            <!-- Step 5 -->
            <div class="text-center group">
                <div class="relative">
                    <div class="w-16 h-16 bg-[#E3F2FD] rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 group-hover:bg-[#1565C0] transition-all duration-300">
                        <svg class="w-7 h-7 text-[#1565C0] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="absolute -top-2 -right-2 w-6 h-6 bg-[#1565C0] text-white text-xs font-bold rounded-full flex items-center justify-center">5</span>
                </div>
                <h3 class="font-semibold text-[#111827] mb-2">Recommendation</h3>
                <p class="text-xs text-[#4B5563]">Rekomendasi investasi berbasis data</p>
            </div>
        </div>
    </div>
</section>

<!-- Investment Clusters -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-1 bg-[#FFEBEE] text-[#E53935] text-sm font-semibold rounded-full mb-4">
                Investment Categories
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-[#111827] mb-4 font-['Poppins']">
                Three Investment Clusters
            </h2>
            <p class="text-[#4B5563] max-w-2xl mx-auto">
                Setiap cluster menunjukkan tingkat potensi investasi yang berbeda berdasarkan analisis multi-variabel.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- High Potential -->
            <div class="bg-gradient-to-br from-[#FFEBEE] to-white rounded-3xl p-8 border border-[#FFCDD2] relative overflow-hidden group hover:shadow-xl transition-shadow">
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#E53935]/5 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative">
                    <div class="w-16 h-16 bg-[#E53935] rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#E53935] text-white text-xs font-semibold rounded-full mb-4">
                        <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                        High Potential
                    </div>
                    <h3 class="text-2xl font-bold text-[#111827] mb-3 font-['Poppins']">Potensi Tinggi</h3>
                    <p class="text-[#4B5563] mb-6">
                        Suitable for immediate investment. Wilayah dengan karakteristik terbaik untuk pengembangan pariwisata.
                    </p>
                    <div class="flex items-center gap-2 text-[#E53935] font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Cluster Merah
                    </div>
                </div>
            </div>

            <!-- Medium Potential -->
            <div class="bg-gradient-to-br from-[#FFF8E1] to-white rounded-3xl p-8 border border-[#FFE082] relative overflow-hidden group hover:shadow-xl transition-shadow">
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#F9A825]/5 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative">
                    <div class="w-16 h-16 bg-[#F9A825] rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14"></path>
                        </svg>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#F9A825] text-white text-xs font-semibold rounded-full mb-4">
                        <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                        Medium Potential
                    </div>
                    <h3 class="text-2xl font-bold text-[#111827] mb-3 font-['Poppins']">Potensi Sedang</h3>
                    <p class="text-[#4B5563] mb-6">
                        Promising with strategic development. Perlu pengembangan infrastruktur untuk meningkatkan potensi.
                    </p>
                    <div class="flex items-center gap-2 text-[#F9A825] font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Cluster Kuning
                    </div>
                </div>
            </div>

            <!-- Low Potential -->
            <div class="bg-gradient-to-br from-[#E8F5E9] to-white rounded-3xl p-8 border border-[#C8E6C9] relative overflow-hidden group hover:shadow-xl transition-shadow">
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#2E7D32]/5 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative">
                    <div class="w-16 h-16 bg-[#2E7D32] rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                        </svg>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#2E7D32] text-white text-xs font-semibold rounded-full mb-4">
                        <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                        Low Potential
                    </div>
                    <h3 class="text-2xl font-bold text-[#111827] mb-3 font-['Poppins']">Potensi Rendah</h3>
                    <p class="text-[#4B5563] mb-6">
                        Future development opportunities. Potensi untuk dikembangkan dengan investasi jangka panjang.
                    </p>
                    <div class="flex items-center gap-2 text-[#2E7D32] font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Cluster Hijau
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-[#1B5E20] via-[#2E7D32] to-[#1565C0] relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-0 w-full h-full opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-6 font-['Poppins']">
            Ready to Explore Investment Opportunities?
        </h2>
        <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto">
            Temukan kawasan strategis untuk investasi pariwisata melalui analisis spasial yang didukung teknologi WebGIS dan data yang terintegrasi.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('webgis') }}" class="inline-flex items-center justify-center gap-3 px-10 py-4 bg-white text-[#2E7D32] font-bold rounded-xl hover:bg-gray-100 transition-all hover:scale-105 hover:shadow-2xl group">
                <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7"></path>
                </svg>
                Explore WebGIS
            </a>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-3 px-10 py-4 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white font-bold rounded-xl transition-all border border-white/20">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>
@endsection
