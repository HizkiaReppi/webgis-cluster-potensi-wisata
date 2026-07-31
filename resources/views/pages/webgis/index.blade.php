@extends('layouts.fullscreen-layout')

@php
    View::share('pageTitle', 'WebGIS - GITA Geographic Investment Tourism Analytics');
@endphp

@section('seo')
    <x-seo.head
        title="WebGIS - Peta Investasi Pariwisata Kota Tomohon"
        description="Jelajahi peta interaktif potensi investasi pariwisata Kota Tomohon. Visualisasi clustering K-Means untuk identifikasi kawasan strategis berdasarkan NJOP, objek wisata, fasilitas, dan aksesibilitas."
        keywords="WebGIS Tomohon, peta investasi pariwisata, clustering K-Means, visualisasi geospasial, potensi wisata Tomohon, GIS pariwisata, peta interaktif Sulawesi Utara"
        :og-image="asset('images/logo.png')"
        og-type="website"
        twitter-card="summary_large_image"
    />
    <x-seo.schema />
@endsection

@section('content')
    <div x-data="webgisMap()" x-init="initMap()" class="relative h-screen w-full overflow-hidden">
        <!-- Map Container -->
        <div id="map" class="h-full w-full z-0"></div>

        <!-- Layer Control Panel Toggle Button -->
        <button @click="panelOpen = !panelOpen"
                class="absolute top-4 left-4 z-[1001] bg-white dark:bg-gray-800 rounded-lg shadow-lg p-2 hover:bg-gray-100 dark:hover:bg-gray-700 transition-all"
                :class="{ 'left-[17rem]': panelOpen }">
            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400 transition-transform" :class="{ 'rotate-180': panelOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>

        <!-- Layer Control Panel -->
        <div x-show="panelOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
             class="absolute top-4 left-4 z-[1000] bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 w-64 max-h-[calc(100vh-120px)] overflow-y-auto">

            <div class="flex items-center justify-between mb-4 pb-3 border-b border-[#E5E7EB]">
                <div class="flex items-center gap-2">
                    <img src="/images/logo.png" alt="GITA" class="h-6 w-6 object-contain">
                    <h3 class="font-semibold text-[#111827]">Layer Peta</h3>
                </div>
                <button @click="panelOpen = false" class="text-[#9CA3AF] hover:text-[#4B5563] transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Layer Toggles -->
            <div class="space-y-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" x-model="layers.kecamatan" @change="toggleLayer('kecamatan')"
                           class="rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">Batas Kecamatan</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" x-model="layers.kelurahan" @change="toggleLayer('kelurahan')" checked
                           class="rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">Polygon Kelurahan</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" x-model="layers.objekWisata" @change="toggleLayer('objekWisata')" checked
                           class="rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">Objek Wisata</span>
                </label>

                <!-- Kategori Objek Wisata -->
                <div class="ml-4 mt-2 space-y-1 border-l-2 border-gray-200 dark:border-gray-700 pl-3">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" x-model="layers.wisataAlam" @change="toggleWisataKategori('alam')" checked
                               class="rounded border-gray-300 text-emerald-500 focus:ring-emerald-500">
                        <span class="text-xs text-gray-600 dark:text-gray-400">Alam</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" x-model="layers.wisataBudaya" @change="toggleWisataKategori('budaya')" checked
                               class="rounded border-gray-300 text-amber-500 focus:ring-amber-500">
                        <span class="text-xs text-gray-600 dark:text-gray-400">Budaya</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" x-model="layers.wisataBuatan" @change="toggleWisataKategori('buatan')" checked
                               class="rounded border-gray-300 text-blue-500 focus:ring-blue-500">
                        <span class="text-xs text-gray-600 dark:text-gray-400">Buatan</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" x-model="layers.wisataReligious" @change="toggleWisataKategori('religious')" checked
                               class="rounded border-gray-300 text-purple-500 focus:ring-purple-500">
                        <span class="text-xs text-gray-600 dark:text-gray-400">Religious</span>
                    </label>
                </div>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" x-model="layers.fasilitas" @change="toggleLayer('fasilitas')" checked
                           class="rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">Fasilitas Pendukung</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" x-model="layers.labels" @change="toggleLabels()" checked
                           class="rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">Label Nama</span>
                </label>
            </div>

            <!-- Legend -->
            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Legenda Cluster</h4>
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded bg-red-500"></span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">Potensi Tinggi</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded bg-yellow-500"></span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">Potensi Sedang</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded bg-green-500"></span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">Potensi Rendah</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded bg-gray-400"></span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">Belum di-cluster</span>
                    </div>
                </div>

                <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 mt-4">Legenda Objek Wisata</h4>
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full bg-emerald-500 flex items-center justify-center text-white text-[8px] font-bold">A</span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">Alam</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full bg-amber-500 flex items-center justify-center text-white text-[8px] font-bold">B</span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">Budaya</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full bg-blue-500 flex items-center justify-center text-white text-[8px] font-bold">U</span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">Buatan</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full bg-purple-500 flex items-center justify-center text-white text-[8px] font-bold">R</span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">Religious</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full bg-amber-500 flex items-center justify-center text-white text-[8px] font-bold">AG</span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">Agrowisata</span>
                    </div>
                </div>

                <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 mt-4">Legenda Fasilitas</h4>
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full bg-purple-500 flex items-center justify-center text-white text-[8px] font-bold">H</span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">Hotel</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full bg-orange-500 flex items-center justify-center text-white text-[8px] font-bold">R</span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">Restoran</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full bg-amber-600 flex items-center justify-center text-white text-[8px] font-bold">C</span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">Cafe</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full bg-teal-500 flex items-center justify-center text-white text-[8px] font-bold">G</span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">Guest House</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full bg-pink-500 flex items-center justify-center text-white text-[8px] font-bold">S</span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">Homestay</span>
                    </div>
                </div>
            </div>

            @if(!$hasClusterResults)
                <div class="mt-4 p-3 bg-yellow-50 dark:bg-yellow-500/10 rounded-lg">
                    <p class="text-xs text-yellow-700 dark:text-yellow-400">
                        Jalankan clustering terlebih dahulu untuk melihat hasil di peta.
                    </p>
                </div>
            @endif
        </div>

        <!-- Info Panel (shown on feature click) -->
        <div x-show="selectedFeature" x-transition
             class="absolute top-4 right-4 z-[1000] bg-white rounded-xl shadow-xl border border-[#E5E7EB] p-4 w-80 max-h-[calc(100vh-120px)] overflow-y-auto">
            <div class="flex justify-between items-start mb-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-[#E8F5E9] rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-[#111827]" x-text="selectedFeature?.nama || ''"></h3>
                </div>
                <button @click="selectedFeature = null" class="text-[#9CA3AF] hover:text-[#4B5563] transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <template x-if="selectedFeature">
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between py-2 px-3 bg-[#F8FAFC] rounded-lg">
                        <span class="text-[#4B5563]">Kecamatan:</span>
                        <span class="font-semibold text-[#111827]" x-text="selectedFeature.kecamatan"></span>
                    </div>
                    <template x-if="selectedFeature.potensi">
                        <div class="flex justify-between py-2 px-3 rounded-lg"
                             :class="{
                                 'bg-[#FFEBEE]': selectedFeature.potensi === 'tinggi',
                                 'bg-[#FFF8E1]': selectedFeature.potensi === 'sedang',
                                 'bg-[#E8F5E9]': selectedFeature.potensi === 'rendah'
                             }">
                            <span class="text-[#4B5563]">Potensi:</span>
                            <span class="font-semibold text-sm"
                                  :class="{
                                      'text-[#E53935]': selectedFeature.potensi === 'tinggi',
                                      'text-[#F9A825]': selectedFeature.potensi === 'sedang',
                                      'text-[#2E7D32]': selectedFeature.potensi === 'rendah'
                                  }"
                                  x-text="selectedFeature.potensi_label"></span>
                        </div>
                    </template>

                    <div class="border-t border-[#E5E7EB] pt-3 mt-3 space-y-2">
                        <h4 class="font-medium text-[#111827] mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#1565C0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Data Pendukung
                        </h4>

                        <div class="flex justify-between text-sm">
                            <span class="text-[#4B5563]">NJOP:</span>
                            <span class="font-medium text-[#111827]" x-text="selectedFeature.njop ? 'Rp ' + Number(selectedFeature.njop).toLocaleString('id-ID') : '-'"></span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-[#4B5563]">Objek Wisata:</span>
                            <span class="font-medium text-[#111827]" x-text="selectedFeature.wisata_count ?? '-'"></span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-[#4B5563]">Fasilitas:</span>
                            <span class="font-medium text-[#111827]" x-text="selectedFeature.fasilitas_count ?? '-'"></span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-[#4B5563]">Panjang Jalan:</span>
                            <span class="font-medium text-[#111827]" x-text="selectedFeature.panjang_jalan ? selectedFeature.panjang_jalan + ' km' : '-'"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Back Button -->
        <div class="absolute bottom-4 left-4 z-[1000]">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-[#2E7D32] hover:bg-[#1B5E20] text-white text-sm font-semibold rounded-xl shadow-lg transition-all hover:scale-105 hover:shadow-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Dashboard
                </a>
            @else
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-white hover:bg-[#F8FAFC] text-[#111827] text-sm font-semibold rounded-xl shadow-lg transition-all hover:scale-105 hover:shadow-xl border border-[#E5E7EB]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Beranda
                </a>
            @endauth
        </div>

        <!-- Zoom Controls -->
        <div class="absolute bottom-4 right-4 z-[1000] flex flex-col gap-2">
            <button @click="map?.zoomIn()"
                    class="w-10 h-10 bg-white dark:bg-gray-800 rounded-lg shadow-lg flex items-center justify-center hover:bg-gray-100 dark:hover:bg-gray-700">
                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
            </button>
            <button @click="map?.zoomOut()"
                    class="w-10 h-10 bg-white dark:bg-gray-800 rounded-lg shadow-lg flex items-center justify-center hover:bg-gray-100 dark:hover:bg-gray-700">
                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                </svg>
            </button>
            <button @click="map?.setView([1.34, 124.83], 12)"
                    class="w-10 h-10 bg-white dark:bg-gray-800 rounded-lg shadow-lg flex items-center justify-center hover:bg-gray-100 dark:hover:bg-gray-700" title="Reset View">
                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4l4 4m0 0l4 4m-4-4v12m-4 0h16"></path>
                </svg>
            </button>
        </div>
    </div>
@endsection

@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Mapping dari nama GeoJSON (tanpa spasi) ke nama database (dengan spasi)
        const geoJsonToDbName = {
            // TomohonBarat
            'Taratara': 'Taratara',
            'TarataraDua': 'Taratara Dua',
            'TarataraSatu': 'Taratara Satu',
            'TarataraTiga': 'Taratara Tiga',
            'WoloanDua': 'Woloan Dua',
            'WoloanSatu': 'Woloan Satu',
            'WoloanSatuUtara': 'Woloan Satu Utara',
            'WoloanTiga': 'Woloan Tiga',
            // TomohonSelatan
            'KampungJawa': 'Kampung Jawa',
            'Lahendong': 'Lahendong',
            'Lansot': 'Lansot',
            'Pangolombian': 'Pangolombian',
            'Pinaras': 'Pinaras',
            'Tondangow': 'Tondangow',
            'Tumatangtang': 'Tumatangtang',
            'TumatangtangSatu': 'Tumatangtang Satu',
            'Uluindano': 'Uluindano',
            'Walian': 'Walian',
            'WalianDua': 'Walian Dua',
            'WalianSatu': 'Walian Satu',
            // TomohonTengah
            'Kamasi': 'Kamasi',
            'KamasiSatu': 'Kamasi Satu',
            'Kolongan': 'Kolongan',
            'KolonganSatu': 'Kolongan Satu',
            'MataniDua': 'Matani Dua',
            'MataniSatu': 'Matani Satu',
            'MataniTiga': 'Matani Tiga',
            'TaleteDua': 'Talete Dua',
            'TaleteSatu': 'Talete Satu',
            // TomohonTimur
            'Kumelembuai': 'Kumelembuai',
            'PaslatenDua': 'Paslaten Dua',
            'PaslatenSatu': 'Paslaten Satu',
            'Rurukan': 'Rurukan',
            'RurukanSatu': 'Rurukan Satu',
            // TomohonUtara
            'Kakaskasen': 'Kakaskasen',
            'KakaskasenDua': 'Kakaskasen Dua',
            'KakaskasenSatu': 'Kakaskasen Satu',
            'KakaskasenTiga': 'Kakaskasen Tiga',
            'Kayawu': 'Kayawu',
            'Kinilow': 'Kinilow',
            'KinilowSatu': 'Kinilow Satu',
            'TinoorDua': 'Tinoor Dua',
            'TinoorSatu': 'Tinoor Satu',
            'Wailan': 'Wailan',
        };

        // Mapping nama database ke nama kecamatan dengan spasi
        const geoJsonKecToDbName = {
            'TomohonBarat': 'Tomohon Barat',
            'TomohonSelatan': 'Tomohon Selatan',
            'TomohonTengah': 'Tomohon Tengah',
            'TomohonTimur': 'Tomohon Timur',
            'TomohonUtara': 'Tomohon Utara',
        };

        function getDbName(geoJsonName) {
            return geoJsonToDbName[geoJsonName] || geoJsonName;
        }

        function getDbKecName(geoJsonName) {
            return geoJsonKecToDbName[geoJsonName] || geoJsonName;
        }

        function webgisMap() {
            return {
                map: null,
                panelOpen: true,
                layers: {
                    kecamatan: true,
                    kelurahan: true,
                    objekWisata: true,
                    fasilitas: true,
                    labels: true,
                    // Kategori wisata
                    wisataAlam: true,
                    wisataBudaya: true,
                    wisataBuatan: true,
                    wisataReligious: true,
                },
                layerGroups: {
                    kecamatan: null,
                    kelurahan: null,
                    objekWisata: null,
                    fasilitas: null,
                    // Kategori wisata
                    wisataAlam: null,
                    wisataBudaya: null,
                    wisataBuatan: null,
                    wisataReligious: null,
                },
                labelLayers: {
                    kecamatan: null,
                    kelurahan: null,
                },
                selectedFeature: null,
                featureDetails: @json($featureDetails ?? []),

                tomohonBounds: [
                    [1.15, 124.65],
                    [1.50, 124.98],
                ],

                initMap() {
                    this.map = L.map('map', {
                        center: [1.34, 124.83],
                        zoom: 12,
                        minZoom: 10,
                        maxZoom: 17,
                        maxBounds: this.tomohonBounds,
                        maxBoundsViscosity: 0.5,
                    });

                    const grayscaleTiles = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap',
                        maxZoom: 18,
                    });
                    grayscaleTiles.addTo(this.map);

                    this.layerGroups.kecamatan = L.layerGroup().addTo(this.map);
                    this.layerGroups.kelurahan = L.layerGroup().addTo(this.map);
                    this.layerGroups.objekWisata = L.layerGroup().addTo(this.map);
                    this.layerGroups.fasilitas = L.layerGroup().addTo(this.map);

                    // Layer groups untuk kategori wisata
                    this.layerGroups.wisataAlam = L.layerGroup().addTo(this.map);
                    this.layerGroups.wisataBudaya = L.layerGroup().addTo(this.map);
                    this.layerGroups.wisataBuatan = L.layerGroup().addTo(this.map);
                    this.layerGroups.wisataReligious = L.layerGroup().addTo(this.map);

                    this.labelLayers.kecamatan = L.layerGroup();
                    this.labelLayers.kelurahan = L.layerGroup();

                    this.loadGeoJsonLayers();
                    this.loadObjekWisataMarkers();
                    this.loadFasilitasMarkers();
                },

                toggleLayer(layerName) {
                    const layer = this.layerGroups[layerName];
                    if (!layer) return;

                    if (this.layers[layerName]) {
                        layer.addTo(this.map);
                    } else {
                        this.map.removeLayer(layer);
                    }

                    if (layerName === 'kecamatan' && this.labelLayers.kecamatan) {
                        if (this.layers[layerName] && this.layers.labels) {
                            this.labelLayers.kecamatan.addTo(this.map);
                        } else {
                            this.map.removeLayer(this.labelLayers.kecamatan);
                        }
                    }
                    if (layerName === 'kelurahan' && this.labelLayers.kelurahan) {
                        if (this.layers[layerName] && this.layers.labels) {
                            this.labelLayers.kelurahan.addTo(this.map);
                        } else {
                            this.map.removeLayer(this.labelLayers.kelurahan);
                        }
                    }
                },

                toggleLabels() {
                    ['kecamatan', 'kelurahan'].forEach(type => {
                        const labelLayer = this.labelLayers[type];
                        const polygonLayer = this.layerGroups[type];
                        if (labelLayer && polygonLayer) {
                            if (this.layers.labels && this.layers[type]) {
                                labelLayer.addTo(this.map);
                            } else {
                                this.map.removeLayer(labelLayer);
                            }
                        }
                    });
                },

                toggleWisataKategori(kategori) {
                    const layer = this.layerGroups['wisata' + kategori.charAt(0).toUpperCase() + kategori.slice(1)];
                    if (!layer) return;

                    const layerName = 'wisata' + kategori.charAt(0).toUpperCase() + kategori.slice(1);
                    if (this.layers[layerName]) {
                        layer.addTo(this.map);
                    } else {
                        this.map.removeLayer(layer);
                    }
                },

                getCentroid(coords) {
                    const allPoints = [];
                    const extractPoints = (arr) => {
                        for (const item of arr) {
                            if (Array.isArray(item)) {
                                if (typeof item[0] === 'number') {
                                    allPoints.push(item);
                                } else {
                                    extractPoints(item);
                                }
                            }
                        }
                    };
                    extractPoints(coords);

                    if (allPoints.length === 0) return [0, 0];

                    const sumLon = allPoints.reduce((sum, p) => sum + p[0], 0);
                    const sumLat = allPoints.reduce((sum, p) => sum + p[1], 0);
                    return [sumLat / allPoints.length, sumLon / allPoints.length];
                },

                getFeatureDetails(dbNama) {
                    return this.featureDetails.find(f => f.kelurahan === dbNama) || null;
                },

                async loadGeoJsonLayers() {
                    const clusterResults = @json($clusterResults ?? []);

                    const clusterColors = {
                        'tinggi': '#ef4444',
                        'sedang': '#eab308',
                        'rendah': '#22c55e',
                        'default': '#9ca3af',
                    };

                    const kecColors = {
                        'TomohonBarat': '#7c3aed',
                        'TomohonSelatan': '#0891b2',
                        'TomohonTengah': '#ea580c',
                        'TomohonTimur': '#16a34a',
                        'TomohonUtara': '#dc2626',
                    };

                    try {
                        const kecResponse = await fetch('/storage/gis/tomohon_kecamatan.geojson');
                        const kecData = await kecResponse.json();

                        L.geoJSON(kecData, {
                            style: (feature) => {
                                const kecName = feature.properties.NAME_3;
                                const dbKecName = getDbKecName(kecName);
                                return {
                                    fillColor: kecColors[kecName] || '#6b7280',
                                    fillOpacity: 0.05,
                                    color: kecColors[kecName] || '#6b7280',
                                    weight: 4,
                                    opacity: 0.9,
                                };
                            },
                            onEachFeature: (feature, layer) => {
                                const kecName = feature.properties.NAME_3;
                                const dbKecName = getDbKecName(kecName);
                                layer.bindPopup(`<strong>Kecamatan ${dbKecName}</strong>`);

                                const centroid = this.getCentroid(feature.geometry.coordinates);
                                const labelIcon = L.divIcon({
                                    html: `<div class="font-bold text-sm px-2 py-0.5 rounded shadow-sm text-white" style="background: ${kecColors[kecName] || '#6b7280'}; text-shadow: 0 1px 2px rgba(0,0,0,0.3);">${dbKecName}</div>`,
                                    className: '',
                                    iconSize: [0, 0],
                                });
                                const label = L.marker([centroid[0], centroid[1]], { icon: labelIcon });
                                label.addTo(this.labelLayers.kecamatan);
                            }
                        }).addTo(this.layerGroups.kecamatan);

                        const kelResponse = await fetch('/storage/gis/tomohon_kelurahan.geojson');
                        const kelData = await kelResponse.json();

                        L.geoJSON(kelData, {
                            style: (feature) => {
                                const nama = feature.properties.NAME_4;
                                const dbNama = getDbName(nama);
                                const cluster = clusterResults.find(c => c.kelurahan === dbNama);

                                let fillColor = clusterColors.default;
                                let strokeColor = '#6b7280';

                                if (cluster) {
                                    if (cluster.potensi === 'tinggi') {
                                        fillColor = clusterColors.tinggi;
                                        strokeColor = clusterColors.tinggi;
                                    } else if (cluster.potensi === 'sedang') {
                                        fillColor = clusterColors.sedang;
                                        strokeColor = clusterColors.sedang;
                                    } else if (cluster.potensi === 'rendah') {
                                        fillColor = clusterColors.rendah;
                                        strokeColor = clusterColors.rendah;
                                    }
                                }

                                return {
                                    fillColor: fillColor,
                                    fillOpacity: 0.4,
                                    color: strokeColor,
                                    weight: 1.5,
                                    opacity: 0.85,
                                };
                            },
                            onEachFeature: (feature, layer) => {
                                const nama = feature.properties.NAME_4;
                                const dbNama = getDbName(nama);
                                const kecName = feature.properties.NAME_3;
                                const dbKecName = getDbKecName(kecName);
                                const cluster = clusterResults.find(c => c.kelurahan === dbNama);
                                const details = this.getFeatureDetails(dbNama);

                                let popupContent = `<strong>${dbNama}</strong><br>`;
                                popupContent += `<small>Kecamatan: ${dbKecName}</small>`;

                                if (cluster) {
                                    const badgeColor = cluster.potensi === 'tinggi' ? 'bg-red-100 text-red-700' :
                                                       cluster.potensi === 'sedang' ? 'bg-yellow-100 text-yellow-700' :
                                                       'bg-green-100 text-green-700';
                                    popupContent += `<br><span class="px-2 py-0.5 rounded text-xs ${badgeColor}">Potensi ${cluster.potensi}</span>`;
                                }

                                layer.bindPopup(popupContent);

                                layer.on('click', () => {
                                    this.selectedFeature = {
                                        nama: dbNama,
                                        kecamatan: dbKecName,
                                        potensi: cluster?.potensi,
                                        potensi_label: cluster ? `Potensi ${cluster.potensi.charAt(0).toUpperCase() + cluster.potensi.slice(1)}` : null,
                                        njop: details?.njop || null,
                                        wisata_count: details?.wisata_count ?? null,
                                        fasilitas_count: details?.fasilitas_count ?? null,
                                        panjang_jalan: details?.panjang_jalan ?? null,
                                    };
                                });

                                const centroid = this.getCentroid(feature.geometry.coordinates);
                                let labelBgColor = clusterColors.default;
                                if (cluster) {
                                    labelBgColor = clusterColors[cluster.potensi] || clusterColors.default;
                                }

                                const labelIcon = L.divIcon({
                                    html: `<div class="text-xs font-medium px-1 py-0.5 rounded shadow-sm text-white" style="background: ${labelBgColor}; font-size: 10px; text-shadow: 0 1px 2px rgba(0,0,0,0.3);">${dbNama}</div>`,
                                    className: '',
                                    iconSize: [0, 0],
                                });
                                const label = L.marker([centroid[0], centroid[1]], { icon: labelIcon });
                                label.addTo(this.labelLayers.kelurahan);
                            }
                        }).addTo(this.layerGroups.kelurahan);

                        if (this.layers.labels) {
                            this.labelLayers.kecamatan.addTo(this.map);
                            this.labelLayers.kelurahan.addTo(this.map);
                        }

                    } catch (error) {
                        console.error('Error loading GeoJSON layers:', error);
                    }
                },

                async loadObjekWisataMarkers() {
                    try {
                        const response = await fetch('/api/webgis/objek-wisatas');
                        const data = await response.json();

                        // Ikon berbeda untuk setiap kategori wisata
                        const wisataIcons = {
                            alam: L.divIcon({
                                html: '<div class="bg-emerald-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg border-2 border-white">A</div>',
                                className: '',
                                iconSize: [32, 32],
                                iconAnchor: [16, 16],
                            }),
                            budaya: L.divIcon({
                                html: '<div class="bg-amber-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg border-2 border-white">B</div>',
                                className: '',
                                iconSize: [32, 32],
                                iconAnchor: [16, 16],
                            }),
                            buatan: L.divIcon({
                                html: '<div class="bg-blue-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg border-2 border-white">U</div>',
                                className: '',
                                iconSize: [32, 32],
                                iconAnchor: [16, 16],
                            }),
                            religious: L.divIcon({
                                html: '<div class="bg-purple-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg border-2 border-white">R</div>',
                                className: '',
                                iconSize: [32, 32],
                                iconAnchor: [16, 16],
                            }),
                        };

                        data.forEach(wista => {
                            const kategoriLower = (wista.kategori || '').toLowerCase();
                            const icon = wisataIcons[kategoriLower] || wisataIcons.alam;
                            const marker = L.marker([wista.latitude, wista.longitude], { icon: icon })
                                .bindPopup(`
                                    <div class="p-2">
                                        <h4 class="font-bold">${wista.nama}</h4>
                                        <p class="text-sm text-gray-600">${wista.kategori}</p>
                                        <p class="text-sm">${wista.kelurahan}, ${wista.kecamatan}</p>
                                    </div>
                                `);

                            // Tambahkan ke layer group utama
                            marker.addTo(this.layerGroups.objekWisata);

                            // Tambahkan ke layer group berdasarkan kategori
                            const kategoriLayerMap = {
                                'alam': 'wisataAlam',
                                'budaya': 'wisataBudaya',
                                'buatan': 'wisataBuatan',
                                'religious': 'wisataReligious',
                                'agrowisata': 'wisataBudaya', // Agrowisata menggunakan warna budaya
                            };
                            const kategoriLayer = kategoriLayerMap[kategoriLower];
                            if (kategoriLayer && this.layerGroups[kategoriLayer]) {
                                marker.addTo(this.layerGroups[kategoriLayer]);
                            }
                        });
                    } catch (error) {
                        console.error('Error loading objek wisata markers:', error);
                    }
                },

                async loadFasilitasMarkers() {
                    try {
                        const response = await fetch('/api/webgis/fasilitas-pendukungs');
                        const data = await response.json();

                        const icons = {
                            hotel: '<div class="bg-purple-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg border-2 border-white">H</div>',
                            restoran: '<div class="bg-orange-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg border-2 border-white">R</div>',
                            cafe: '<div class="bg-amber-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg border-2 border-white">C</div>',
                            guest_house: '<div class="bg-teal-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg border-2 border-white">G</div>',
                            homestay: '<div class="bg-pink-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg border-2 border-white">S</div>',
                        };

                        data.forEach(fas => {
                            const fasIcon = L.divIcon({
                                html: icons[fas.jenis] || '<div class="bg-gray-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg">F</div>',
                                className: '',
                                iconSize: [32, 32],
                                iconAnchor: [16, 16],
                            });

                            const marker = L.marker([fas.latitude, fas.longitude], { icon: fasIcon })
                                .bindPopup(`
                                    <div class="p-2">
                                        <h4 class="font-bold">${fas.nama}</h4>
                                        <p class="text-sm text-gray-600">${fas.jenis_label}</p>
                                        <p class="text-sm">${fas.kelurahan}, ${fas.kecamatan}</p>
                                        ${fas.alamat ? `<p class="text-sm">${fas.alamat}</p>` : ''}
                                    </div>
                                `);
                            marker.addTo(this.layerGroups.fasilitas);
                        });
                    } catch (error) {
                        console.error('Error loading fasilitas markers:', error);
                    }
                },
            };
        }
    </script>
@endpush
