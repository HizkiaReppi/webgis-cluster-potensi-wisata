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
<section class="hero-gradient relative min-h-screen flex items-center overflow-hidden">
    <!-- Animated Particle Background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none" x-data="heroParticles()">
        <!-- Grid Pattern -->
        <div class="absolute inset-0 opacity-[0.02]" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

        <!-- Floating Orbs -->
        <div class="absolute top-20 left-10 w-80 h-80 bg-[#2E7D32]/15 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-32 right-10 w-[500px] h-[500px] bg-[#1565C0]/15 rounded-full blur-3xl animate-float" style="animation-delay: 3s;"></div>
        <div class="absolute top-1/3 right-1/4 w-64 h-64 bg-[#F9A825]/10 rounded-full blur-3xl animate-float" style="animation-delay: 1.5s;"></div>

        <!-- Animated Particles -->
        <template x-for="particle in particles" :key="particle.id">
            <div class="absolute w-2 h-2 rounded-full animate-particle opacity-60"
                 :style="`left: ${particle.x}%; top: ${particle.y}%; background: ${particle.color}; animation-delay: ${particle.delay}s; animation-duration: ${particle.duration}s;`">
            </div>
        </template>

        <!-- Geometric Shapes -->
        <div class="absolute top-1/4 left-[15%] w-16 h-16 border border-white/10 rounded-2xl rotate-12 animate-float" style="animation-delay: 0.5s;"></div>
        <div class="absolute top-2/3 left-[10%] w-8 h-8 border border-[#F9A825]/20 rounded-full animate-float" style="animation-delay: 1s;"></div>
        <div class="absolute top-1/3 right-[20%] w-12 h-12 border border-white/10 rotate-45 animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-1/3 right-[15%] w-6 h-6 bg-[#1565C0]/20 rounded-lg rotate-12 animate-float" style="animation-delay: 1.5s;"></div>
        <div class="absolute top-[60%] left-[25%] w-4 h-4 bg-[#2E7D32]/20 rounded-full animate-float" style="animation-delay: 2.5s;"></div>

        <!-- Glowing Line Accents -->
        <div class="absolute top-1/4 right-0 w-px h-32 bg-gradient-to-b from-transparent via-[#F9A825]/30 to-transparent animate-float" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-1/4 left-0 w-px h-48 bg-gradient-to-b from-transparent via-[#2E7D32]/30 to-transparent animate-float" style="animation-delay: 2s;"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-24">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <!-- Left Content -->
            <div class="text-center lg:text-left">
                <!-- Animated Badge -->
                <div class="inline-flex items-center gap-2 px-5 py-2.5 bg-white/10 backdrop-blur-md rounded-full mb-8 border border-white/20 shadow-lg animate-fade-in hover:bg-white/15 transition-colors group cursor-pointer">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#2E7D32] opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-[#2E7D32]"></span>
                    </span>
                    <span class="text-sm text-white/90 font-medium tracking-wide group-hover:text-white transition-colors">🌍 Geographic Investment Tourism Analytics</span>
                </div>

                <!-- Main Heading with Animation -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold text-white mb-8 leading-[1.1] tracking-tight animate-slide-up">
                    Temukan<br>
                    <span class="relative inline-block">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#F9A825] via-yellow-200 to-[#F9A825] animate-gradient">
                            Potensi
                        </span>
                        <svg class="absolute -bottom-2 left-0 w-full h-3" viewBox="0 0 200 12" preserveAspectRatio="none">
                            <path d="M0 9c50-7 100-7 150-2s50 3 50 3" stroke="#F9A825" stroke-width="3" fill="none" stroke-linecap="round" class="animate-draw-line"/>
                        </svg>
                    </span>
                    <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#1565C0] via-blue-200 to-[#1565C0]">
                        Investasi Pariwisata
                    </span>
                </h1>

                <!-- Subheading with Typing Effect -->
                <p class="text-lg md:text-xl text-white/75 max-w-xl mx-auto lg:mx-0 mb-10 leading-relaxed animate-slide-up" style="animation-delay: 0.15s;" x-data="{ shown: false }" x-init="setTimeout(() => shown = true, 500)">
                    <span x-show="shown" x-transition>
                        Platform analisis berbasis data untuk mengidentifikasi kawasan strategis investasi pariwisata menggunakan <span class="text-[#F9A825] font-semibold">WebGIS</span> dan <span class="text-[#F9A825] font-semibold">K-Means Clustering</span>.
                    </span>
                </p>

                <!-- CTA Buttons with Enhanced Effects -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start animate-slide-up" style="animation-delay: 0.3s;">
                    <a href="{{ route('webgis') }}"
                       class="group relative inline-flex items-center justify-center gap-3 px-8 py-5 bg-[#2E7D32] text-white font-bold rounded-2xl overflow-hidden transition-all duration-500 hover:shadow-2xl hover:shadow-[#2E7D32]/50 hover:scale-105 hover:-translate-y-1"
                       @mouseenter="$el.querySelector('.btn-glow').style.opacity = '1'"
                       @mouseleave="$el.querySelector('.btn-glow').style.opacity = '0'">
                        <!-- Shimmer Effect -->
                        <span class="btn-glow absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/30 to-transparent -translate-x-full transition-all duration-1000 opacity-0"></span>
                        <!-- Icon -->
                        <span class="relative z-10 w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white/30 transition-colors">
                            <svg class="w-6 h-6 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                            </svg>
                        </span>
                        <span class="relative z-10 flex flex-col items-start">
                            <span class="text-sm text-white/80">Mulai Eksplorasi</span>
                            <span class="font-bold">Jelajahi Peta</span>
                        </span>
                        <!-- Arrow -->
                        <svg class="relative z-10 w-5 h-5 transition-all group-hover:translate-x-1 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                    <a href="{{ route('about') }}"
                       class="group relative inline-flex items-center justify-center gap-3 px-6 py-5 bg-white/5 hover:bg-white/10 backdrop-blur-md text-white font-semibold rounded-2xl transition-all duration-300 border border-white/20 hover:border-white/30 hover:shadow-lg hover:scale-105 hover:-translate-y-1">
                        <span class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center group-hover:bg-white/20 transition-colors">
                            <svg class="w-5 h-5 transition-transform group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </span>
                        <span>Pelajari Lebih Lanjut</span>
                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Trust Badges -->
                <div class="mt-10 flex flex-wrap items-center gap-6 justify-center lg:justify-start animate-slide-up" style="animation-delay: 0.45s;">
                    <div class="flex items-center gap-2 text-white/60 text-sm">
                        <svg class="w-5 h-5 text-[#2E7D32]" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        Data Terverifikasi
                    </div>
                    <div class="flex items-center gap-2 text-white/60 text-sm">
                        <svg class="w-5 h-5 text-[#1565C0]" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"></path>
                        </svg>
                        Real-time Analysis
                    </div>
                    <div class="flex items-center gap-2 text-white/60 text-sm">
                        <svg class="w-5 h-5 text-[#F9A825]" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                        </svg>
                        K-Means++ Algorithm
                    </div>
                </div>
            </div>

            <!-- Right Content - Visual Elements -->
            <div class="relative hidden lg:block animate-slide-up" style="animation-delay: 0.2s;">
                <!-- Main Map Preview Card -->
                <div class="relative">
                    <!-- Glow Effect -->
                    <div class="absolute -inset-4 bg-gradient-to-r from-[#2E7D32]/20 via-[#1565C0]/20 to-[#F9A825]/20 rounded-3xl blur-xl"></div>

                    <!-- Card Container -->
                    <div class="relative bg-white/10 backdrop-blur-xl rounded-3xl border border-white/20 overflow-hidden shadow-2xl">
                        <!-- Card Header -->
                        <div class="flex items-center justify-between px-6 py-4 bg-white/5 border-b border-white/10">
                            <div class="flex items-center gap-3">
                                <div class="flex gap-1.5">
                                    <span class="w-3 h-3 rounded-full bg-red-400"></span>
                                    <span class="w-3 h-3 rounded-full bg-yellow-400"></span>
                                    <span class="w-3 h-3 rounded-full bg-green-400"></span>
                                </div>
                                <span class="text-white/60 text-sm font-medium">GITA WebGIS Preview</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-[#2E7D32] animate-pulse"></span>
                                <span class="text-white/60 text-xs">Live</span>
                            </div>
                        </div>

                        <!-- Map Preview -->
                        <div class="relative h-[400px] bg-gradient-to-br from-[#1a4d1a] to-[#0d2818] overflow-hidden">
                            <!-- Grid Lines -->
                            <svg class="absolute inset-0 w-full h-full opacity-20">
                                <defs>
                                    <pattern id="mapGrid" width="40" height="40" patternUnits="userSpaceOnUse">
                                        <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5"/>
                                    </pattern>
                                </defs>
                                <rect width="100%" height="100%" fill="url(#mapGrid)"/>
                            </svg>

                            <!-- Animated Cluster Zones -->
                            <div class="absolute top-[20%] left-[15%] w-32 h-32 bg-red-500/30 rounded-full blur-xl animate-pulse"></div>
                            <div class="absolute top-[45%] right-[20%] w-40 h-40 bg-yellow-500/30 rounded-full blur-xl animate-pulse" style="animation-delay: 1s;"></div>
                            <div class="absolute bottom-[25%] left-[35%] w-36 h-36 bg-green-500/30 rounded-full blur-xl animate-pulse" style="animation-delay: 2s;"></div>

                            <!-- Floating Map Markers -->
                            <div class="absolute top-[25%] left-[30%] w-10 h-10 bg-emerald-500 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-lg border-2 border-white animate-bounce cursor-pointer hover:scale-125 transition-transform" style="animation-duration: 2s;">
                                A
                            </div>
                            <div class="absolute top-[30%] right-[25%] w-10 h-10 bg-amber-500 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-lg border-2 border-white animate-bounce cursor-pointer hover:scale-125 transition-transform" style="animation-duration: 2.5s;">
                                B
                            </div>
                            <div class="absolute top-[55%] left-[45%] w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-lg border-2 border-white animate-bounce cursor-pointer hover:scale-125 transition-transform" style="animation-duration: 3s;">
                                U
                            </div>
                            <div class="absolute bottom-[35%] right-[35%] w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-lg border-2 border-white animate-bounce cursor-pointer hover:scale-125 transition-transform" style="animation-delay: 1s; animation-duration: 2.8s;">
                                R
                            </div>
                            <div class="absolute bottom-[30%] left-[25%] w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-lg border-2 border-white animate-bounce cursor-pointer hover:scale-125 transition-transform" style="animation-delay: 1.5s; animation-duration: 3.2s;">
                                H
                            </div>
                            <div class="absolute top-[40%] left-[20%] w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-lg border-2 border-white animate-bounce cursor-pointer hover:scale-125 transition-transform" style="animation-delay: 0.5s; animation-duration: 2.2s;">
                                R
                            </div>

                            <!-- Cluster Labels -->
                            <div class="absolute top-[15%] left-[10%] px-3 py-1 bg-red-500/80 backdrop-blur-sm rounded-full text-white text-xs font-bold shadow-lg">
                                Cluster Tinggi
                            </div>
                            <div class="absolute top-[50%] right-[15%] px-3 py-1 bg-yellow-500/80 backdrop-blur-sm rounded-full text-white text-xs font-bold shadow-lg">
                                Cluster Sedang
                            </div>
                            <div class="absolute bottom-[15%] left-[40%] px-3 py-1 bg-green-500/80 backdrop-blur-sm rounded-full text-white text-xs font-bold shadow-lg">
                                Cluster Rendah
                            </div>

                            <!-- Legend Overlay -->
                            <div class="absolute bottom-4 left-4 bg-black/50 backdrop-blur-md rounded-xl p-3 border border-white/10">
                                <div class="text-white/60 text-[10px] font-semibold mb-2">LEGENDA</div>
                                <div class="flex flex-wrap gap-2">
                                    <div class="flex items-center gap-1">
                                        <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                                        <span class="text-white/80 text-[9px]">Alam</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                                        <span class="text-white/80 text-[9px]">Budaya</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                                        <span class="text-white/80 text-[9px]">Buatan</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="w-3 h-3 rounded-full bg-purple-500"></span>
                                        <span class="text-white/80 text-[9px]">Religious</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="px-6 py-4 bg-white/5 border-t border-white/10">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="text-center">
                                        <div class="text-white font-bold text-lg">{{ $stats['kecamatan'] }}</div>
                                        <div class="text-white/50 text-xs">Kecamatan</div>
                                    </div>
                                    <div class="w-px h-8 bg-white/20"></div>
                                    <div class="text-center">
                                        <div class="text-white font-bold text-lg">{{ $stats['kelurahan'] }}</div>
                                        <div class="text-white/50 text-xs">Kelurahan</div>
                                    </div>
                                    <div class="w-px h-8 bg-white/20"></div>
                                    <div class="text-center">
                                        <div class="text-white font-bold text-lg">{{ $stats['objek_wisata'] }}</div>
                                        <div class="text-white/50 text-xs">Wisata</div>
                                    </div>
                                </div>
                                <a href="{{ route('webgis') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#2E7D32] hover:bg-[#1B5E20] text-white text-sm font-semibold rounded-lg transition-all hover:scale-105">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    Open Map
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Stats Cards -->
                    <div class="absolute -top-4 -right-4 bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 shadow-xl animate-float" style="animation-delay: 0.5s;">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-[#2E7D32] rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-white font-bold text-xl">K-Means++</div>
                                <div class="text-white/60 text-xs">Clustering Algorithm</div>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -bottom-4 -left-4 bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 shadow-xl animate-float" style="animation-delay: 1s;">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-[#1565C0] rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-white font-bold text-xl">WebGIS</div>
                                <div class="text-white/60 text-xs">Interactive Map</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards Row -->
        <div class="mt-16 lg:mt-24 grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 animate-slide-up" style="animation-delay: 0.5s;">
            <div class="group relative bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/20 hover:bg-white/15 transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:shadow-black/10 cursor-default overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-[#2E7D32]/10 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute -top-6 -right-6 w-20 h-20 bg-[#2E7D32]/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-[#2E7D32]/20 rounded-xl flex items-center justify-center group-hover:bg-[#2E7D32]/30 transition-colors">
                            <svg class="w-5 h-5 text-[#2E7D32]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span class="text-white/50 text-xs font-medium">WILAYAH</span>
                    </div>
                    <div class="text-3xl md:text-4xl font-bold text-white mb-1">{{ $stats['kecamatan'] }}</div>
                    <div class="text-white/60 text-sm">Kecamatan</div>
                </div>
            </div>
            <div class="group relative bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/20 hover:bg-white/15 transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:shadow-black/10 cursor-default overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-[#1565C0]/10 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute -top-6 -right-6 w-20 h-20 bg-[#1565C0]/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-[#1565C0]/20 rounded-xl flex items-center justify-center group-hover:bg-[#1565C0]/30 transition-colors">
                            <svg class="w-5 h-5 text-[#1565C0]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span class="text-white/50 text-xs font-medium">ADMINISTRASI</span>
                    </div>
                    <div class="text-3xl md:text-4xl font-bold text-white mb-1">{{ $stats['kelurahan'] }}</div>
                    <div class="text-white/60 text-sm">Kelurahan</div>
                </div>
            </div>
            <div class="group relative bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/20 hover:bg-white/15 transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:shadow-black/10 cursor-default overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-[#F9A825]/10 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute -top-6 -right-6 w-20 h-20 bg-[#F9A825]/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-[#F9A825]/20 rounded-xl flex items-center justify-center group-hover:bg-[#F9A825]/30 transition-colors">
                            <svg class="w-5 h-5 text-[#F9A825]" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"></path>
                            </svg>
                        </div>
                        <span class="text-white/50 text-xs font-medium">DESTINASI</span>
                    </div>
                    <div class="text-3xl md:text-4xl font-bold text-white mb-1">{{ $stats['objek_wisata'] }}</div>
                    <div class="text-white/60 text-sm">Objek Wisata</div>
                </div>
            </div>
            <div class="group relative bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/20 hover:bg-white/15 transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:shadow-black/10 cursor-default overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-[#2E7D32]/10 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute -top-6 -right-6 w-20 h-20 bg-[#2E7D32]/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-[#2E7D32]/20 rounded-xl flex items-center justify-center group-hover:bg-[#2E7D32]/30 transition-colors">
                            <svg class="w-5 h-5 text-[#2E7D32]" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                        </div>
                        <span class="text-white/50 text-xs font-medium">PENDUKUNG</span>
                    </div>
                    <div class="text-3xl md:text-4xl font-bold text-white mb-1">{{ $stats['fasilitas'] }}</div>
                    <div class="text-white/60 text-sm">Fasilitas</div>
                </div>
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

<!-- Hero Particles Alpine Component -->
<script>
    function heroParticles() {
        return {
            particles: [],
            init() {
                const colors = ['#2E7D32', '#1565C0', '#F9A825', '#ffffff'];
                for (let i = 0; i < 30; i++) {
                    this.particles.push({
                        id: i,
                        x: Math.random() * 100,
                        y: Math.random() * 100,
                        color: colors[Math.floor(Math.random() * colors.length)],
                        delay: Math.random() * 5,
                        duration: 10 + Math.random() * 20,
                    });
                }
            }
        }
    }
</script>

<style>
    @keyframes particle {
        0%, 100% {
            transform: translateY(0) translateX(0);
            opacity: 0.6;
        }
        25% {
            transform: translateY(-20px) translateX(10px);
            opacity: 0.8;
        }
        50% {
            transform: translateY(-10px) translateX(-10px);
            opacity: 0.4;
        }
        75% {
            transform: translateY(-30px) translateX(5px);
            opacity: 0.7;
        }
    }
    .animate-particle {
        animation: particle 10s ease-in-out infinite;
    }
    @keyframes gradient {
        0%, 100% {
            background-size: 200% 200%;
            background-position: left center;
        }
        50% {
            background-size: 200% 200%;
            background-position: right center;
        }
    }
    .animate-gradient {
        animation: gradient 5s ease infinite;
    }
    @keyframes draw-line {
        from {
            stroke-dasharray: 200;
            stroke-dashoffset: 200;
        }
        to {
            stroke-dasharray: 200;
            stroke-dashoffset: 0;
        }
    }
    .animate-draw-line {
        animation: draw-line 2s ease forwards;
    }
</style>

<!-- Why Choose Us -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="inline-block px-4 py-1 bg-[#E8F5E9] text-[#2E7D32] text-sm font-semibold rounded-full mb-4">
                    Mengapa GITA?
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-[#111827] mb-6 font-['Poppins'] leading-tight">
                    Keputusan Investasi yang<br>
                    <span class="text-[#2E7D32]">Lebih Cerdas</span> & <span class="text-[#1565C0]">Terukur</span>
                </h2>
                <p class="text-[#4B5563] text-lg mb-8 leading-relaxed">
                    Dengan pendekatan berbasis data dan teknologi WebGIS modern, GITA memberikan insights yang actionable bagi para pengambil keputusan.
                </p>
                <div class="space-y-4">
                    <div class="flex items-start gap-4 p-4 rounded-xl bg-[#F8FAFC] hover:bg-[#E8F5E9]/30 transition-colors group">
                        <div class="w-12 h-12 bg-[#E8F5E9] group-hover:bg-[#2E7D32] rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                            <svg class="w-6 h-6 text-[#2E7D32] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-[#111827] mb-1">Data Terverifikasi</h4>
                            <p class="text-sm text-[#4B5563]">Data dari sumber resmi pemerintah kota Tomohon dan Dinas Pariwisata</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 rounded-xl bg-[#F8FAFC] hover:bg-[#E3F2FD]/30 transition-colors group">
                        <div class="w-12 h-12 bg-[#E3F2FD] group-hover:bg-[#1565C0] rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                            <svg class="w-6 h-6 text-[#1565C0] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-[#111827] mb-1">Analisis Real-Time</h4>
                            <p class="text-sm text-[#4B5563]">Update data dan visualisasi secara otomatis saat data berubah</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF8E1]/30 transition-colors group">
                        <div class="w-12 h-12 bg-[#FFF8E1] group-hover:bg-[#F9A825] rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                            <svg class="w-6 h-6 text-[#F9A825] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-[#111827] mb-1">Metodologi Ilmiah</h4>
                            <p class="text-sm text-[#4B5563]">K-Means++ clustering dengan validasi statistik untuk hasil yang akurat</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <!-- Main Card -->
                <div class="relative bg-gradient-to-br from-[#2E7D32] to-[#1565C0] rounded-3xl p-8 text-white">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.05%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50 rounded-3xl"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>
                                    <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>
                                </svg>
                            </div>
                            <span class="text-lg font-semibold">Coverage Area</span>
                        </div>
                        <div class="grid grid-cols-2 gap-6 mb-6">
                            <div class="text-center p-4 bg-white/10 rounded-2xl backdrop-blur-sm">
                                <div class="text-4xl font-bold mb-1">5</div>
                                <div class="text-sm text-white/70">Kecamatan</div>
                            </div>
                            <div class="text-center p-4 bg-white/10 rounded-2xl backdrop-blur-sm">
                                <div class="text-4xl font-bold mb-1">47</div>
                                <div class="text-sm text-white/70">Kelurahan</div>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-white/10 rounded-xl backdrop-blur-sm">
                                <span class="text-sm">Total Objek Wisata</span>
                                <span class="font-bold">{{ $stats['objek_wisata'] }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-white/10 rounded-xl backdrop-blur-sm">
                                <span class="text-sm">Total Fasilitas</span>
                                <span class="font-bold">{{ $stats['fasilitas'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Floating Badge -->
                <div class="absolute -top-4 -right-4 bg-[#F9A825] text-white px-4 py-2 rounded-full font-bold shadow-lg animate-bounce" style="animation-duration: 3s;">
                    Data Updated!
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Indicators Section -->
<section class="py-20 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-flex items-center gap-2 px-4 py-1 bg-[#E8F5E9] text-[#2E7D32] text-sm font-semibold rounded-full mb-4">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Trusted Spatial Information
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-[#111827] mb-4 font-['Poppins']">
                Data-Driven Investment Analysis
            </h2>
            <p class="text-[#4B5563] max-w-2xl mx-auto text-lg">
                Setiap kelurahan dievaluasi berdasarkan kombinasi beberapa indikator utama untuk menghasilkan klasifikasi tingkat potensi investasi.
            </p>
        </div>

        <!-- Indicators Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="group relative bg-white rounded-2xl p-6 border border-[#E5E7EB] hover:shadow-xl hover:shadow-[#2E7D32]/10 transition-all duration-300 hover:-translate-y-1">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#2E7D32] to-[#1565C0] rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="w-14 h-14 bg-[#E8F5E9] group-hover:bg-[#2E7D32] rounded-2xl flex items-center justify-center mb-5 transition-colors">
                    <svg class="w-7 h-7 text-[#2E7D32] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-[#111827] mb-2 font-['Poppins']">NJOP</h3>
                <p class="text-sm text-[#4B5563] leading-relaxed">Nilai Jual Objek Pajak dari Perwali Kota Tomohon sebagai indikator ekonomi wilayah</p>
            </div>

            <div class="group relative bg-white rounded-2xl p-6 border border-[#E5E7EB] hover:shadow-xl hover:shadow-[#1565C0]/10 transition-all duration-300 hover:-translate-y-1">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#1565C0] to-[#2E7D32] rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="w-14 h-14 bg-[#E3F2FD] group-hover:bg-[#1565C0] rounded-2xl flex items-center justify-center mb-5 transition-colors">
                    <svg class="w-7 h-7 text-[#1565C0] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-[#111827] mb-2 font-['Poppins']">Tourism Attractions</h3>
                <p class="text-sm text-[#4B5563] leading-relaxed">Data objek wisata dari Dinas Pariwisata dengan kategorisasi lengkap</p>
            </div>

            <div class="group relative bg-white rounded-2xl p-6 border border-[#E5E7EB] hover:shadow-xl hover:shadow-[#F9A825]/10 transition-all duration-300 hover:-translate-y-1">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#F9A825] to-[#E53935] rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="w-14 h-14 bg-[#FFF8E1] group-hover:bg-[#F9A825] rounded-2xl flex items-center justify-center mb-5 transition-colors">
                    <svg class="w-7 h-7 text-[#F9A825] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-[#111827] mb-2 font-['Poppins']">Supporting Facilities</h3>
                <p class="text-sm text-[#4B5563] leading-relaxed">Hotel, restoran, cafe, guest house, dan homestay di sekitar lokasi wisata</p>
            </div>

            <div class="group relative bg-white rounded-2xl p-6 border border-[#E5E7EB] hover:shadow-xl hover:shadow-[#2E7D32]/10 transition-all duration-300 hover:-translate-y-1">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#2E7D32] to-[#1565C0] rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="w-14 h-14 bg-[#E8F5E9] group-hover:bg-[#2E7D32] rounded-2xl flex items-center justify-center mb-5 transition-colors">
                    <svg class="w-7 h-7 text-[#2E7D32] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-[#111827] mb-2 font-['Poppins']">Road Accessibility</h3>
                <p class="text-sm text-[#4B5563] leading-relaxed">Panjang dan kondisi jalan untuk aksesibilitas wisata</p>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-flex items-center gap-2 px-4 py-1 bg-[#E3F2FD] text-[#1565C0] text-sm font-semibold rounded-full mb-4">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                </svg>
                Everything You Need
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-[#111827] mb-4 font-['Poppins']">
                Tourism Investment Analysis
            </h2>
            <p class="text-[#4B5563] max-w-2xl mx-auto text-lg">
                Platform analisis potensi pariwisata dengan fitur-fitur canggih untuk mendukung pengambilan keputusan investasi.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="group relative bg-gradient-to-br from-[#F8FAFC] to-white rounded-2xl p-8 border border-[#E5E7EB] hover:border-[#2E7D32] transition-all duration-300 hover:shadow-xl hover:shadow-[#2E7D32]/10 hover:-translate-y-1">
                <div class="absolute inset-x-0 top-0 h-1 bg-[#2E7D32] rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="w-16 h-16 bg-[#E8F5E9] group-hover:bg-[#2E7D32] rounded-2xl flex items-center justify-center mb-6 transition-colors">
                    <svg class="w-8 h-8 text-[#2E7D32] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-[#111827] mb-3 font-['Poppins']">Interactive WebGIS</h3>
                <p class="text-[#4B5563] leading-relaxed">
                    Eksplorasi seluruh wilayah melalui peta interaktif dengan layer objek wisata, fasilitas, dan batas wilayah.
                </p>
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <a href="{{ route('webgis') }}" class="inline-flex items-center gap-2 text-[#2E7D32] font-medium text-sm group-hover:gap-3 transition-all">
                        Explore Map
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="group relative bg-gradient-to-br from-[#F8FAFC] to-white rounded-2xl p-8 border border-[#E5E7EB] hover:border-[#1565C0] transition-all duration-300 hover:shadow-xl hover:shadow-[#1565C0]/10 hover:-translate-y-1">
                <div class="absolute inset-x-0 top-0 h-1 bg-[#1565C0] rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="w-16 h-16 bg-[#E3F2FD] group-hover:bg-[#1565C0] rounded-2xl flex items-center justify-center mb-6 transition-colors">
                    <svg class="w-8 h-8 text-[#1565C0] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-[#111827] mb-3 font-['Poppins']">K-Means Clustering</h3>
                <p class="text-[#4B5563] leading-relaxed">
                    Pengelompokan wilayah berdasarkan karakteristik investasi menggunakan algoritma K-Means++ untuk hasil yang akurat.
                </p>
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-[#1565C0] font-medium text-sm group-hover:gap-3 transition-all">
                        Learn More
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="group relative bg-gradient-to-br from-[#F8FAFC] to-white rounded-2xl p-8 border border-[#E5E7EB] hover:border-[#F9A825] transition-all duration-300 hover:shadow-xl hover:shadow-[#F9A825]/10 hover:-translate-y-1">
                <div class="absolute inset-x-0 top-0 h-1 bg-[#F9A825] rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="w-16 h-16 bg-[#FFF8E1] group-hover:bg-[#F9A825] rounded-2xl flex items-center justify-center mb-6 transition-colors">
                    <svg class="w-8 h-8 text-[#F9A825] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-[#111827] mb-3 font-['Poppins']">Investment Analytics</h3>
                <p class="text-[#4B5563] leading-relaxed">
                    Analisis berbasis NJOP, fasilitas, jalan, dan objek wisata untuk hasil analisis yang komprehensif.
                </p>
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <span class="inline-flex items-center gap-2 text-[#F9A825] font-medium text-sm">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        Data-Driven
                    </span>
                </div>
            </div>

            <!-- Feature 4 -->
            <div class="group relative bg-gradient-to-br from-[#F8FAFC] to-white rounded-2xl p-8 border border-[#E5E7EB] hover:border-[#2E7D32] transition-all duration-300 hover:shadow-xl hover:shadow-[#2E7D32]/10 hover:-translate-y-1">
                <div class="absolute inset-x-0 top-0 h-1 bg-[#2E7D32] rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="w-16 h-16 bg-[#E8F5E9] group-hover:bg-[#2E7D32] rounded-2xl flex items-center justify-center mb-6 transition-colors">
                    <svg class="w-8 h-8 text-[#2E7D32] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-[#111827] mb-3 font-['Poppins']">Tourism Database</h3>
                <p class="text-[#4B5563] leading-relaxed">
                    Seluruh data wisata terintegrasi dengan informasi lengkap tentang lokasi, kategori, dan fasilitas pendukung.
                </p>
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <span class="inline-flex items-center gap-2 text-[#2E7D32] font-medium text-sm">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $stats['objek_wisata'] }} Destinations
                    </span>
                </div>
            </div>

            <!-- Feature 5 -->
            <div class="group relative bg-gradient-to-br from-[#F8FAFC] to-white rounded-2xl p-8 border border-[#E5E7EB] hover:border-[#1565C0] transition-all duration-300 hover:shadow-xl hover:shadow-[#1565C0]/10 hover:-translate-y-1">
                <div class="absolute inset-x-0 top-0 h-1 bg-[#1565C0] rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="w-16 h-16 bg-[#E3F2FD] group-hover:bg-[#1565C0] rounded-2xl flex items-center justify-center mb-6 transition-colors">
                    <svg class="w-8 h-8 text-[#1565C0] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 21h18M9 7h1m-1 4h1m4-4h1m-1 4h1"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-[#111827] mb-3 font-['Poppins']">Infrastructure Info</h3>
                <p class="text-[#4B5563] leading-relaxed">
                    Informasi fasilitas pendukung lengkap untuk analisis potensi investasi yang menyeluruh.
                </p>
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <span class="inline-flex items-center gap-2 text-[#1565C0] font-medium text-sm">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $stats['fasilitas'] }} Facilities
                    </span>
                </div>
            </div>

            <!-- Feature 6 -->
            <div class="group relative bg-gradient-to-br from-[#F8FAFC] to-white rounded-2xl p-8 border border-[#E5E7EB] hover:border-[#F9A825] transition-all duration-300 hover:shadow-xl hover:shadow-[#F9A825]/10 hover:-translate-y-1">
                <div class="absolute inset-x-0 top-0 h-1 bg-[#F9A825] rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="w-16 h-16 bg-[#FFF8E1] group-hover:bg-[#F9A825] rounded-2xl flex items-center justify-center mb-6 transition-colors">
                    <svg class="w-8 h-8 text-[#F9A825] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-[#111827] mb-3 font-['Poppins']">Export Reports</h3>
                <p class="text-[#4B5563] leading-relaxed">
                    Unduh laporan dalam format PDF maupun Excel untuk keperluan dokumentasi dan presentasi.
                </p>
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <span class="inline-flex items-center gap-2 text-[#F9A825] font-medium text-sm">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                        PDF & Excel
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-20 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-flex items-center gap-2 px-4 py-1 bg-[#FFF8E1] text-[#F9A825] text-sm font-semibold rounded-full mb-4">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                </svg>
                How It Works
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-[#111827] mb-4 font-['Poppins']">
                Proses Analisis Clustering
            </h2>
            <p class="text-[#4B5563] max-w-2xl mx-auto text-lg">
                Pendekatan ilmiah untuk menghasilkan analisis potensi investasi yang akurat dan dapat dipertanggungjawabkan.
            </p>
        </div>

        <div class="relative">
            <!-- Connection Line -->
            <div class="hidden lg:block absolute top-16 left-[10%] right-[10%] h-1 bg-gradient-to-r from-[#2E7D32] via-[#1565C0] to-[#F9A825] rounded-full"></div>

            <div class="grid md:grid-cols-3 lg:grid-cols-5 gap-6 md:gap-8">
                <!-- Step 1 -->
                <div class="text-center group">
                    <div class="relative inline-block">
                        <div class="w-20 h-20 bg-gradient-to-br from-[#E8F5E9] to-[#C8E6C9] rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:from-[#2E7D32] group-hover:to-[#1B5E20] transition-all duration-300 group-hover:scale-110 shadow-lg">
                            <svg class="w-9 h-9 text-[#2E7D32] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                            </svg>
                        </div>
                        <span class="absolute -top-3 -right-3 w-8 h-8 bg-[#2E7D32] text-white text-sm font-bold rounded-full flex items-center justify-center shadow-lg">1</span>
                    </div>
                    <h3 class="font-bold text-[#111827] mb-2 text-lg">Collect Data</h3>
                    <p class="text-sm text-[#4B5563]">Pengumpulan data dari berbagai sumber resmi</p>
                </div>

                <!-- Step 2 -->
                <div class="text-center group">
                    <div class="relative inline-block">
                        <div class="w-20 h-20 bg-gradient-to-br from-[#E3F2FD] to-[#BBDEFB] rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:from-[#1565C0] group-hover:to-[#0D47A1] transition-all duration-300 group-hover:scale-110 shadow-lg">
                            <svg class="w-9 h-9 text-[#1565C0] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                            </svg>
                        </div>
                        <span class="absolute -top-3 -right-3 w-8 h-8 bg-[#1565C0] text-white text-sm font-bold rounded-full flex items-center justify-center shadow-lg">2</span>
                    </div>
                    <h3 class="font-bold text-[#111827] mb-2 text-lg">Processing</h3>
                    <p class="text-sm text-[#4B5563]">Normalisasi data dengan Min-Max scaling</p>
                </div>

                <!-- Step 3 -->
                <div class="text-center group">
                    <div class="relative inline-block">
                        <div class="w-20 h-20 bg-gradient-to-br from-[#FFF8E1] to-[#FFE082] rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:from-[#F9A825] group-hover:to-[#F57F17] transition-all duration-300 group-hover:scale-110 shadow-lg">
                            <svg class="w-9 h-9 text-[#F9A825] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <span class="absolute -top-3 -right-3 w-8 h-8 bg-[#F9A825] text-white text-sm font-bold rounded-full flex items-center justify-center shadow-lg">3</span>
                    </div>
                    <h3 class="font-bold text-[#111827] mb-2 text-lg">K-Means</h3>
                    <p class="text-sm text-[#4B5563]">Iterasi K-Means++ untuk clustering</p>
                </div>

                <!-- Step 4 -->
                <div class="text-center group">
                    <div class="relative inline-block">
                        <div class="w-20 h-20 bg-gradient-to-br from-[#E8F5E9] to-[#C8E6C9] rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:from-[#2E7D32] group-hover:to-[#1B5E20] transition-all duration-300 group-hover:scale-110 shadow-lg">
                            <svg class="w-9 h-9 text-[#2E7D32] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7"></path>
                            </svg>
                        </div>
                        <span class="absolute -top-3 -right-3 w-8 h-8 bg-[#2E7D32] text-white text-sm font-bold rounded-full flex items-center justify-center shadow-lg">4</span>
                    </div>
                    <h3 class="font-bold text-[#111827] mb-2 text-lg">Visualization</h3>
                    <p class="text-sm text-[#4B5563]">Visualisasi interaktif di WebGIS</p>
                </div>

                <!-- Step 5 -->
                <div class="text-center group">
                    <div class="relative inline-block">
                        <div class="w-20 h-20 bg-gradient-to-br from-[#E3F2FD] to-[#BBDEFB] rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:from-[#1565C0] group-hover:to-[#0D47A1] transition-all duration-300 group-hover:scale-110 shadow-lg">
                            <svg class="w-9 h-9 text-[#1565C0] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="absolute -top-3 -right-3 w-8 h-8 bg-[#1565C0] text-white text-sm font-bold rounded-full flex items-center justify-center shadow-lg">5</span>
                    </div>
                    <h3 class="font-bold text-[#111827] mb-2 text-lg">Insight</h3>
                    <p class="text-sm text-[#4B5563]">Rekomendasi investasi berbasis data</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Investment Clusters -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-flex items-center gap-2 px-4 py-1 bg-[#FFEBEE] text-[#E53935] text-sm font-semibold rounded-full mb-4">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>
                    <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>
                </svg>
                Investment Categories
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-[#111827] mb-4 font-['Poppins']">
                Three Investment Clusters
            </h2>
            <p class="text-[#4B5563] max-w-2xl mx-auto text-lg">
                Setiap cluster menunjukkan tingkat potensi investasi yang berbeda berdasarkan analisis multi-variabel.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- High Potential -->
            <div class="group relative bg-gradient-to-br from-[#FFEBEE] to-white rounded-3xl p-8 border border-[#FFCDD2] relative overflow-hidden hover:shadow-2xl hover:shadow-red-500/20 transition-all duration-500">
                <div class="absolute top-0 right-0 w-40 h-40 bg-[#E53935]/10 rounded-full -mr-20 -mt-20 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="absolute bottom-0 left-0 w-32 h-32 bg-[#E53935]/5 rounded-full -ml-16 -mb-16 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative">
                    <div class="w-20 h-20 bg-gradient-to-br from-[#E53935] to-[#C62828] rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300 shadow-lg shadow-red-500/30">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-[#E53935] text-white text-sm font-bold rounded-full mb-5 shadow-lg">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                        </span>
                        High Potential
                    </div>
                    <h3 class="text-2xl font-bold text-[#111827] mb-4 font-['Poppins']">Potensi Tinggi</h3>
                    <p class="text-[#4B5563] mb-6 leading-relaxed">
                        Suitable for immediate investment. Wilayah dengan karakteristik terbaik untuk pengembangan pariwisata.
                    </p>
                    <div class="flex items-center gap-3 p-3 bg-[#FFEBEE] rounded-xl">
                        <span class="w-4 h-4 rounded bg-[#E53935] flex items-center justify-center">
                            <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </span>
                        <span class="text-[#E53935] font-semibold text-sm">Cluster Merah - Prioritas Utama</span>
                    </div>
                </div>
            </div>

            <!-- Medium Potential -->
            <div class="group relative bg-gradient-to-br from-[#FFF8E1] to-white rounded-3xl p-8 border border-[#FFE082] relative overflow-hidden hover:shadow-2xl hover:shadow-yellow-500/20 transition-all duration-500">
                <div class="absolute top-0 right-0 w-40 h-40 bg-[#F9A825]/10 rounded-full -mr-20 -mt-20 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="absolute bottom-0 left-0 w-32 h-32 bg-[#F9A825]/5 rounded-full -ml-16 -mb-16 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative">
                    <div class="w-20 h-20 bg-gradient-to-br from-[#F9A825] to-[#F57F17] rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300 shadow-lg shadow-yellow-500/30">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14"></path>
                        </svg>
                    </div>
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-[#F9A825] text-white text-sm font-bold rounded-full mb-5 shadow-lg">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                        </span>
                        Medium Potential
                    </div>
                    <h3 class="text-2xl font-bold text-[#111827] mb-4 font-['Poppins']">Potensi Sedang</h3>
                    <p class="text-[#4B5563] mb-6 leading-relaxed">
                        Promising with strategic development. Perlu pengembangan infrastruktur untuk meningkatkan potensi.
                    </p>
                    <div class="flex items-center gap-3 p-3 bg-[#FFF8E1] rounded-xl">
                        <span class="w-4 h-4 rounded bg-[#F9A825] flex items-center justify-center">
                            <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </span>
                        <span class="text-[#F9A825] font-semibold text-sm">Cluster Kuning - Berkembang</span>
                    </div>
                </div>
            </div>

            <!-- Low Potential -->
            <div class="group relative bg-gradient-to-br from-[#E8F5E9] to-white rounded-3xl p-8 border border-[#C8E6C9] relative overflow-hidden hover:shadow-2xl hover:shadow-green-500/20 transition-all duration-500">
                <div class="absolute top-0 right-0 w-40 h-40 bg-[#2E7D32]/10 rounded-full -mr-20 -mt-20 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="absolute bottom-0 left-0 w-32 h-32 bg-[#2E7D32]/5 rounded-full -ml-16 -mb-16 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative">
                    <div class="w-20 h-20 bg-gradient-to-br from-[#2E7D32] to-[#1B5E20] rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300 shadow-lg shadow-green-500/30">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                        </svg>
                    </div>
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-[#2E7D32] text-white text-sm font-bold rounded-full mb-5 shadow-lg">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                        </span>
                        Low Potential
                    </div>
                    <h3 class="text-2xl font-bold text-[#111827] mb-4 font-['Poppins']">Potensi Rendah</h3>
                    <p class="text-[#4B5563] mb-6 leading-relaxed">
                        Future development opportunities. Potensi untuk dikembangkan dengan investasi jangka panjang.
                    </p>
                    <div class="flex items-center gap-3 p-3 bg-[#E8F5E9] rounded-xl">
                        <span class="w-4 h-4 rounded bg-[#2E7D32] flex items-center justify-center">
                            <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </span>
                        <span class="text-[#2E7D32] font-semibold text-sm">Cluster Hijau - Potensi Masa Depan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 bg-gradient-to-br from-[#1B5E20] via-[#2E7D32] to-[#1565C0] relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-[#F9A825]/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full mb-6 border border-white/20">
            <span class="text-white/80 text-sm font-medium">🚀 Mulai Eksplorasi Sekarang</span>
        </div>
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 font-['Poppins'] leading-tight">
            Siap Menjelajahi<br>Peluang Investasi?
        </h2>
        <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto leading-relaxed">
            Temukan kawasan strategis untuk investasi pariwisata melalui analisis spasial yang didukung teknologi WebGIS dan data yang terintegrasi.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('webgis') }}" class="group relative inline-flex items-center justify-center gap-3 px-10 py-5 bg-white text-[#2E7D32] font-bold rounded-xl overflow-hidden transition-all duration-300 hover:shadow-2xl hover:shadow-white/20 hover:scale-105">
                <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-[#F9A825]/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700"></span>
                <svg class="w-6 h-6 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7"></path>
                </svg>
                <span class="relative z-10">Jelajahi WebGIS</span>
            </a>
            <a href="{{ route('contact') }}" class="group inline-flex items-center justify-center gap-3 px-10 py-5 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white font-bold rounded-xl transition-all border border-white/20 hover:border-white/30 hover:shadow-lg hover:scale-105">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                Hubungi Kami
            </a>
        </div>
    </div>
</section>
@endsection
