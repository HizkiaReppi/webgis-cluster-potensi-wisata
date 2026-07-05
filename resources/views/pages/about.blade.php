@extends('layouts.public')

@section('title', 'Tentang GITA')

@section('seo')
    <x-seo.head
        title="Tentang GITA - Geographic Investment Tourism Analytics"
        description="Pelajari tentang GITA - platform WebGIS untuk analisis potensi investasi pariwisata Kota Tomohon menggunakan K-Means Clustering. Visi, misi, dan metodologi analisis."
        keywords="tentang GITA, Geographic Investment Tourism Analytics, platform WebGIS, analisis investasi pariwisata, K-Means Clustering Tomohon, potensi wisata Sulawesi Utara"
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
        <!-- Badge -->
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full mb-6">
            <span class="w-2 h-2 bg-[#F9A825] rounded-full animate-pulse"></span>
            <span class="text-sm text-white/90 font-medium">Geographic Investment Tourism Analytics</span>
        </div>

        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 font-['Poppins']">
            Tentang <span class="text-[#F9A825]">GITA</span>
        </h1>
        <p class="text-xl text-white/80 max-w-3xl mx-auto">
            Platform analitik geospasial untuk mendukung pengembangan investasi pariwisata secara cerdas, berkelanjutan, dan berbasis data.
        </p>
    </div>
</section>

<!-- About Content -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Text Content -->
            <div>
                <span class="inline-block px-4 py-1 bg-[#E8F5E9] text-[#2E7D32] text-sm font-semibold rounded-full mb-4">
                    Tentang Kami
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-[#111827] mb-6 font-['Poppins']">
                    Apa itu GITA?
                </h2>
                <div class="space-y-4 text-[#4B5563] leading-relaxed">
                    <p>
                        <strong class="text-[#111827]">GITA (Geographic Investment Tourism Analytics)</strong> adalah platform WebGIS yang dirancang untuk membantu pemerintah, investor, akademisi, dan masyarakat dalam menganalisis potensi investasi sektor pariwisata menggunakan pendekatan geospasial dan analitik data.
                    </p>
                    <p>
                        Dengan menggabungkan teknologi WebGIS dan algoritma K-Means Clustering, platform ini memberikan insight mendalam tentang potensi investasi di setiap kelurahan berdasarkan berbagai variabel seperti Nilai Jual Objek Pajak (NJOP), jumlah objek wisata, fasilitas pendukung, dan aksesibilitas jalan.
                    </p>
                    <p>
                        Sistem ini dirancang untuk membantu investor, pemerintah daerah, dan pemangku kepentingan dalam mengambil keputusan investasi yang lebih tepat dan berbasis data.
                    </p>
                </div>
            </div>

            <!-- Visual -->
            <div class="relative">
                <div class="bg-gradient-to-br from-[#E8F5E9] to-[#E3F2FD] rounded-3xl p-12 aspect-square flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'40\' height=\'40\' viewBox=\'0 0 40 40\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%232E7D32\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M20 0L40 20L20 40L0 20z\'/%3E%3C/g%3E%3C/svg%3E');"></div>
                    <div class="text-center relative">
                        <div class="w-32 h-32 bg-white rounded-3xl shadow-xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-16 h-16 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                            </svg>
                        </div>
                        <div class="text-2xl font-bold text-[#111827] font-['Poppins']">Kota Tomohon</div>
                        <div class="text-[#4B5563]">Sulawesi Utara, Indonesia</div>
                    </div>
                </div>
                <!-- Decorative -->
                <div class="absolute -top-4 -right-4 w-24 h-24 bg-[#F9A825]/20 rounded-full blur-xl"></div>
                <div class="absolute -bottom-4 -left-4 w-32 h-32 bg-[#1565C0]/20 rounded-full blur-xl"></div>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-20 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12">
            <!-- Vision -->
            <div class="bg-white rounded-3xl p-10 border border-[#E5E7EB] relative overflow-hidden group hover:shadow-xl transition-shadow">
                <div class="absolute top-0 right-0 w-40 h-40 bg-[#2E7D32]/5 rounded-full -mr-20 -mt-20 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative">
                    <div class="w-14 h-14 bg-[#E8F5E9] rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-[#111827] mb-4 font-['Poppins']">Visi</h3>
                    <p class="text-[#4B5563] leading-relaxed">
                        Menjadi platform analitik geospasial yang mendukung pengembangan investasi pariwisata secara cerdas, berkelanjutan, dan berbasis data.
                    </p>
                </div>
            </div>

            <!-- Mission -->
            <div class="bg-white rounded-3xl p-10 border border-[#E5E7EB] relative overflow-hidden group hover:shadow-xl transition-shadow">
                <div class="absolute top-0 right-0 w-40 h-40 bg-[#1565C0]/5 rounded-full -mr-20 -mt-20 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative">
                    <div class="w-14 h-14 bg-[#E3F2FD] rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-[#1565C0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-[#111827] mb-4 font-['Poppins']">Misi</h3>
                    <ul class="space-y-3 text-[#4B5563]">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#2E7D32] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Menyediakan informasi spasial mengenai potensi investasi pariwisata
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#2E7D32] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Mengintegrasikan data ekonomi, infrastruktur, dan destinasi wisata
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#2E7D32] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Mendukung proses pengambilan keputusan berbasis data
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Brand Values -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-1 bg-[#FFF8E1] text-[#F9A825] text-sm font-semibold rounded-full mb-4">
                Our Values
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-[#111827] mb-4 font-['Poppins']">
                Brand Values
            </h2>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-[#E8F5E9] rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-[#111827] mb-2">Data Driven</h3>
                <p class="text-sm text-[#4B5563]">Setiap rekomendasi berasal dari hasil analisis data yang terukur</p>
            </div>

            <div class="text-center p-6">
                <div class="w-16 h-16 bg-[#E3F2FD] rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-[#1565C0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-[#111827] mb-2">Geographic Intelligence</h3>
                <p class="text-sm text-[#4B5563]">Mengoptimalkan informasi spasial untuk hasil yang komprehensif</p>
            </div>

            <div class="text-center p-6">
                <div class="w-16 h-16 bg-[#FFF8E1] rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-[#F9A825]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-[#111827] mb-2">Transparency</h3>
                <p class="text-sm text-[#4B5563]">Menyajikan informasi yang terbuka, jelas, dan mudah dipahami</p>
            </div>

            <div class="text-center p-6">
                <div class="w-16 h-16 bg-[#E8F5E9] rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-[#111827] mb-2">Innovation</h3>
                <p class="text-sm text-[#4B5563]">Memanfaatkan teknologi WebGIS dan data analytics</p>
            </div>

            <div class="text-center p-6">
                <div class="w-16 h-16 bg-[#E3F2FD] rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-[#1565C0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-[#111827] mb-2">Sustainability</h3>
                <p class="text-sm text-[#4B5563]">Mendukung pembangunan pariwisata yang berkelanjutan</p>
            </div>

            <div class="text-center p-6">
                <div class="w-16 h-16 bg-[#FFF8E1] rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-[#F9A825]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-[#111827] mb-2">Collaboration</h3>
                <p class="text-sm text-[#4B5563]">Kerjasama dengan pemerintah dan investor</p>
            </div>
        </div>
    </div>
</section>

<!-- Methodology -->
<section class="py-20 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-1 bg-[#E3F2FD] text-[#1565C0] text-sm font-semibold rounded-full mb-4">
                Methodology
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-[#111827] mb-4 font-['Poppins']">
                Metodologi Analisis
            </h2>
            <p class="text-[#4B5563] max-w-2xl mx-auto">
                Pendekatan ilmiah untuk menghasilkan analisis potensi investasi yang akurat dan dapat dipertanggungjawabkan.
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Data Sources -->
            <div class="bg-white rounded-3xl p-8 border border-[#E5E7EB]">
                <h3 class="text-xl font-semibold text-[#111827] mb-6 flex items-center gap-3 font-['Poppins']">
                    <span class="w-10 h-10 bg-[#E8F5E9] rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                        </svg>
                    </span>
                    Sumber Data
                </h3>
                <ul class="space-y-4 text-[#4B5563]">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-[#2E7D32] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span><strong class="text-[#111827]">NJOP</strong> - Nilai Jual Objek Pajak dari Perwali Kota Tomohon</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-[#2E7D32] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span><strong class="text-[#111827]">Objek Wisata</strong> - Data destinasi wisata dari Dinas Pariwisata</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-[#2E7D32] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span><strong class="text-[#111827]">Fasilitas Pendukung</strong> - Hotel, restoran, cafe, guest house, homestay</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-[#2E7D32] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span><strong class="text-[#111827]">Aksesibilitas</strong> - Panjang dan kondisi jalan</span>
                    </li>
                </ul>
            </div>

            <!-- Clustering Process -->
            <div class="bg-white rounded-3xl p-8 border border-[#E5E7EB]">
                <h3 class="text-xl font-semibold text-[#111827] mb-6 flex items-center gap-3 font-['Poppins']">
                    <span class="w-10 h-10 bg-[#E3F2FD] rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#1565C0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </span>
                    Proses Clustering
                </h3>
                <ul class="space-y-4 text-[#4B5563]">
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 bg-[#E8F5E9] text-[#2E7D32] rounded-full flex items-center justify-center text-sm font-medium flex-shrink-0">1</span>
                        <span>Normalisasi data menggunakan Min-Max scaling (0-1)</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 bg-[#E3F2FD] text-[#1565C0] rounded-full flex items-center justify-center text-sm font-medium flex-shrink-0">2</span>
                        <span>Inisialisasi centroid menggunakan K-Means++ untuk konvergensi lebih cepat</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 bg-[#FFF8E1] text-[#F9A825] rounded-full flex items-center justify-center text-sm font-medium flex-shrink-0">3</span>
                        <span>Iterasi assign ke cluster terdekat dan update centroid</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 bg-[#FFEBEE] text-[#E53935] rounded-full flex items-center justify-center text-sm font-medium flex-shrink-0">4</span>
                        <span>Map cluster ke potensi: Tinggi, Sedang, Rendah</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Target Users -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-1 bg-[#E8F5E9] text-[#2E7D32] text-sm font-semibold rounded-full mb-4">
                Target Users
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-[#111827] mb-4 font-['Poppins']">
                Siapa yang Dapat Menggunakan GITA?
            </h2>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-[#F8FAFC] rounded-2xl p-6 border border-[#E5E7EB] text-center hover:border-[#2E7D32] transition-colors">
                <div class="w-14 h-14 bg-[#E8F5E9] rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-[#111827] mb-2">Pemerintah Daerah</h3>
                <p class="text-sm text-[#4B5563]">Perencanaan investasi dan pengembangan kawasan wisata</p>
            </div>

            <div class="bg-[#F8FAFC] rounded-2xl p-6 border border-[#E5E7EB] text-center hover:border-[#1565C0] transition-colors">
                <div class="w-14 h-14 bg-[#E3F2FD] rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-[#1565C0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-[#111827] mb-2">Investor</h3>
                <p class="text-sm text-[#4B5563]">Analisis lokasi dan identifikasi kawasan potensial</p>
            </div>

            <div class="bg-[#F8FAFC] rounded-2xl p-6 border border-[#E5E7EB] text-center hover:border-[#F9A825] transition-colors">
                <div class="w-14 h-14 bg-[#FFF8E1] rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-[#F9A825]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-[#111827] mb-2">Akademisi</h3>
                <p class="text-sm text-[#4B5563]">Penelitian dan analisis spasial</p>
            </div>

            <div class="bg-[#F8FAFC] rounded-2xl p-6 border border-[#E5E7EB] text-center hover:border-[#2E7D32] transition-colors">
                <div class="w-14 h-14 bg-[#E8F5E9] rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-[#111827] mb-2">Masyarakat</h3>
                <p class="text-sm text-[#4B5563]">Informasi potensi wilayah dan destinasi wisata</p>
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
            Mulai Eksplorasi Sekarang
        </h2>
        <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto">
            Jelajahi potensi investasi pariwisata di Kota Tomohon melalui peta interaktif kami.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('webgis') }}" class="inline-flex items-center justify-center gap-3 px-10 py-4 bg-white text-[#2E7D32] font-bold rounded-xl hover:bg-gray-100 transition-all hover:scale-105 hover:shadow-2xl group">
                <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7"></path>
                </svg>
                Buka WebGIS
            </a>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-3 px-10 py-4 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white font-bold rounded-xl transition-all border border-white/20">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>
@endsection
