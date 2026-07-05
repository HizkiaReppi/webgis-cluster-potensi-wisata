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

@section('content')
<!-- Hero Section -->
<section class="hero-gradient relative overflow-hidden py-24 md:py-32">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-0 w-full h-full opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-[#2E7D32]/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-[#1565C0]/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full mb-6">
            <span class="w-2 h-2 bg-[#F9A825] rounded-full animate-pulse"></span>
            <span class="text-sm text-white/90 font-medium">Tim Kami</span>
        </div>

        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 font-['Poppins']">
            <span class="text-[#F9A825]">Kontributor</span> GITA
        </h1>
        <p class="text-xl text-white/80 max-w-3xl mx-auto">
            Meet the talented team behind GITA - Geographic Investment Tourism Analytics
        </p>
    </div>
</section>

<!-- Contributors Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Hizkia Reppi - Fullstack Developer & Data Analyst -->
            <div class="bg-gradient-to-br from-[#F8FAFC] to-white rounded-3xl p-8 border border-[#E5E7EB] relative overflow-hidden group hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                <div class="absolute top-0 right-0 w-40 h-40 bg-[#2E7D32]/5 rounded-full -mr-20 -mt-20 group-hover:scale-150 transition-transform duration-500"></div>

                <div class="relative">
                    <!-- Avatar -->
                    <div class="w-28 h-28 mx-auto mb-6 rounded-full bg-gradient-to-br from-[#2E7D32] to-[#1565C0] p-1">
                        <div class="w-full h-full rounded-full bg-[#F8FAFC] flex items-center justify-center">
                            <span class="text-3xl font-bold text-[#2E7D32]">HR</span>
                        </div>
                    </div>

                    <!-- Name -->
                    <h3 class="text-xl font-bold text-[#111827] text-center mb-1 font-['Poppins']">
                        Hizkia Reppi
                    </h3>

                    <!-- Role Badge -->
                    <div class="flex justify-center gap-2 flex-wrap mb-4">
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-[#E8F5E9] text-[#2E7D32] text-xs font-medium rounded-full">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                            </svg>
                            Fullstack Developer
                        </span>
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-[#E3F2FD] text-[#1565C0] text-xs font-medium rounded-full">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Data Analyst
                        </span>
                    </div>

                    <!-- Description -->
                    <p class="text-sm text-[#4B5563] text-center leading-relaxed">
                        Pengembang utama aplikasi GITA dengan keahlian dalam pengembangan web fullstack dan analisis data untuk menghasilkan insight investasi pariwisata yang akurat.
                    </p>

                    <!-- Skills -->
                    <div class="mt-6 pt-6 border-t border-[#E5E7EB]">
                        <div class="flex flex-wrap justify-center gap-2">
                            <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">Laravel</span>
                            <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">PHP</span>
                            <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">React.js</span>
                            <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">Data Analysis</span>
                            <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">GIS</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- William Taroreh - Data Engineer -->
            <div class="bg-gradient-to-br from-[#F8FAFC] to-white rounded-3xl p-8 border border-[#E5E7EB] relative overflow-hidden group hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                <div class="absolute top-0 right-0 w-40 h-40 bg-[#1565C0]/5 rounded-full -mr-20 -mt-20 group-hover:scale-150 transition-transform duration-500"></div>

                <div class="relative">
                    <!-- Avatar -->
                    <div class="w-28 h-28 mx-auto mb-6 rounded-full bg-gradient-to-br from-[#1565C0] to-[#2E7D32] p-1">
                        <div class="w-full h-full rounded-full bg-[#F8FAFC] flex items-center justify-center">
                            <span class="text-3xl font-bold text-[#1565C0]">WT</span>
                        </div>
                    </div>

                    <!-- Name -->
                    <h3 class="text-xl font-bold text-[#111827] text-center mb-1 font-['Poppins']">
                        William Taroreh
                    </h3>

                    <!-- Role Badge -->
                    <div class="flex justify-center gap-2 flex-wrap mb-4">
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-[#E3F2FD] text-[#1565C0] text-xs font-medium rounded-full">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                            </svg>
                            Data Engineer
                        </span>
                    </div>

                    <!-- Description -->
                    <p class="text-sm text-[#4B5563] text-center leading-relaxed">
                        Bertanggung jawab dalam perancangan pipeline data, pemrosesan dataset geospasial, dan implementasi algoritma K-Means Clustering untuk analisis potensi investasi.
                    </p>

                    <!-- Skills -->
                    <div class="mt-6 pt-6 border-t border-[#E5E7EB]">
                        <div class="flex flex-wrap justify-center gap-2">
                            <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">Python</span>
                            <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">SQL</span>
                            <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">Data Pipeline</span>
                            <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">K-Means</span>
                            <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">GeoJSON</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Analyst Support -->
            <div class="bg-gradient-to-br from-[#F8FAFC] to-white rounded-3xl p-8 border border-[#E5E7EB] relative overflow-hidden group hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                <div class="absolute top-0 right-0 w-40 h-40 bg-[#F9A825]/10 rounded-full -mr-20 -mt-20 group-hover:scale-150 transition-transform duration-500"></div>

                <div class="relative">
                    <!-- Avatar -->
                    <div class="w-28 h-28 mx-auto mb-6 rounded-full bg-gradient-to-br from-[#F9A825] to-[#2E7D32] p-1">
                        <div class="w-full h-full rounded-full bg-[#F8FAFC] flex items-center justify-center">
                            <span class="text-3xl font-bold text-[#F9A825]">DA</span>
                        </div>
                    </div>

                    <!-- Name -->
                    <h3 class="text-xl font-bold text-[#111827] text-center mb-1 font-['Poppins']">
                        [Nama Tim]
                    </h3>

                    <!-- Role Badge -->
                    <div class="flex justify-center gap-2 flex-wrap mb-4">
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-[#FFF8E1] text-[#F9A825] text-xs font-medium rounded-full">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Data Analyst Support
                        </span>
                    </div>

                    <!-- Description -->
                    <p class="text-sm text-[#4B5563] text-center leading-relaxed">
                        Tim pendukung dalam validasi data, analisis statistik, dan penyusunan laporan hasil clustering untuk memastikan akurasi dan konsistensi informasi.
                    </p>

                    <!-- Skills -->
                    <div class="mt-6 pt-6 border-t border-[#E5E7EB]">
                        <div class="flex flex-wrap justify-center gap-2">
                            <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">Statistics</span>
                            <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">Excel</span>
                            <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">Data Validation</span>
                            <span class="px-2 py-1 bg-[#F3F4F6] text-[#4B5563] text-xs rounded">Reporting</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Technology Stack -->
<section class="py-20 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-[#E8F5E9] text-[#2E7D32] text-sm font-semibold rounded-full mb-4">
                Teknologi
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-[#111827] mb-4 font-['Poppins']">
                Teknologi yang Digunakan
            </h2>
            <p class="text-[#4B5563] max-w-2xl mx-auto">
                GITA dibangun dengan stack teknologi modern untuk performa optimal dan pengalaman pengguna terbaik.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
            <!-- Laravel -->
            <div class="bg-white rounded-2xl p-4 text-center border border-[#E5E7EB] hover:border-[#2E7D32] transition-colors group">
                <div class="w-12 h-12 mx-auto mb-3 bg-[#FF2D20]/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-xl font-bold text-[#FF2D20]">L</span>
                </div>
                <p class="text-sm font-medium text-[#111827]">Laravel</p>
            </div>

            <!-- PHP -->
            <div class="bg-white rounded-2xl p-4 text-center border border-[#E5E7EB] hover:border-[#777BB4] transition-colors group">
                <div class="w-12 h-12 mx-auto mb-3 bg-[#777BB4]/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-xl font-bold text-[#777BB4]">PHP</span>
                </div>
                <p class="text-sm font-medium text-[#111827]">PHP 8.3</p>
            </div>

            <!-- Tailwind CSS -->
            <div class="bg-white rounded-2xl p-4 text-center border border-[#E5E7EB] hover:border-[#06B6D4] transition-colors group">
                <div class="w-12 h-12 mx-auto mb-3 bg-[#06B6D4]/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-xl font-bold text-[#06B6D4]">TW</span>
                </div>
                <p class="text-sm font-medium text-[#111827]">Tailwind</p>
            </div>

            <!-- Alpine.js -->
            <div class="bg-white rounded-2xl p-4 text-center border border-[#E5E7EB] hover:border-[#8B5CF6] transition-colors group">
                <div class="w-12 h-12 mx-auto mb-3 bg-[#8B5CF6]/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-xl font-bold text-[#8B5CF6]">A</span>
                </div>
                <p class="text-sm font-medium text-[#111827]">Alpine.js</p>
            </div>

            <!-- Leaflet -->
            <div class="bg-white rounded-2xl p-4 text-center border border-[#E5E7EB] hover:border-[#199D43] transition-colors group">
                <div class="w-12 h-12 mx-auto mb-3 bg-[#199D43]/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-xl font-bold text-[#199D43]">LF</span>
                </div>
                <p class="text-sm font-medium text-[#111827]">Leaflet</p>
            </div>

            <!-- MySQL -->
            <div class="bg-white rounded-2xl p-4 text-center border border-[#E5E7EB] hover:border-[#00758F] transition-colors group">
                <div class="w-12 h-12 mx-auto mb-3 bg-[#00758F]/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-xl font-bold text-[#00758F]">DB</span>
                </div>
                <p class="text-sm font-medium text-[#111827]">MySQL</p>
            </div>

            <!-- Python -->
            <div class="bg-white rounded-2xl p-4 text-center border border-[#E5E7EB] hover:border-[#3776AB] transition-colors group">
                <div class="w-12 h-12 mx-auto mb-3 bg-[#3776AB]/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-xl font-bold text-[#3776AB]">Py</span>
                </div>
                <p class="text-sm font-medium text-[#111827]">Python</p>
            </div>

            <!-- Excel -->
            <div class="bg-white rounded-2xl p-4 text-center border border-[#E5E7EB] hover:border-[#217346] transition-colors group">
                <div class="w-12 h-12 mx-auto mb-3 bg-[#217346]/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-xl font-bold text-[#217346]">XL</span>
                </div>
                <p class="text-sm font-medium text-[#111827]">Excel</p>
            </div>

            <!-- DomPDF -->
            <div class="bg-white rounded-2xl p-4 text-center border border-[#E5E7EB] hover:border-[#2E7D32] transition-colors group">
                <div class="w-12 h-12 mx-auto mb-3 bg-[#2E7D32]/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-xl font-bold text-[#2E7D32]">PDF</span>
                </div>
                <p class="text-sm font-medium text-[#111827]">DomPDF</p>
            </div>

            <!-- DataTables -->
            <div class="bg-white rounded-2xl p-4 text-center border border-[#E5E7EB] hover:border-[#1565C0] transition-colors group">
                <div class="w-12 h-12 mx-auto mb-3 bg-[#1565C0]/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-xl font-bold text-[#1565C0]">DT</span>
                </div>
                <p class="text-sm font-medium text-[#111827]">DataTables</p>
            </div>

            <!-- ApexCharts -->
            <div class="bg-white rounded-2xl p-4 text-center border border-[#E5E7EB] hover:border-[#F9A825] transition-colors group">
                <div class="w-12 h-12 mx-auto mb-3 bg-[#F9A825]/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-xl font-bold text-[#F9A825]">AC</span>
                </div>
                <p class="text-sm font-medium text-[#111827]">ApexCharts</p>
            </div>

            <!-- Git -->
            <div class="bg-white rounded-2xl p-4 text-center border border-[#E5E7EB] hover:border-[#F05032] transition-colors group">
                <div class="w-12 h-12 mx-auto mb-3 bg-[#F05032]/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-xl font-bold text-[#F05032]">Git</span>
                </div>
                <p class="text-sm font-medium text-[#111827]">Git</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-gradient-to-r from-[#1B5E20] via-[#2E7D32] to-[#1565C0] relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-0 w-full h-full opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-6 font-['Poppins']">
            Ingin Tahu Lebih Lanjut?
        </h2>
        <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto">
            Jelajahi platform GITA dan temukan potensi investasi pariwisata di Kota Tomohon.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('webgis') }}" class="inline-flex items-center justify-center gap-3 px-10 py-4 bg-white text-[#2E7D32] font-bold rounded-xl hover:bg-gray-100 transition-all hover:scale-105 hover:shadow-2xl group">
                <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7"></path>
                </svg>
                Buka WebGIS
            </a>
            <a href="{{ route('about') }}" class="inline-flex items-center justify-center gap-3 px-10 py-4 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white font-bold rounded-xl transition-all border border-white/20">
                Tentang GITA
            </a>
        </div>
    </div>
</section>
@endsection
