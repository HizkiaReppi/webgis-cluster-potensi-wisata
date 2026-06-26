@extends('layouts.fullscreen-layout')

@section('content')
    <div x-data="webgisMap()" x-init="initMap()" class="relative h-screen w-full overflow-hidden">
        <!-- Map Container -->
        <div id="map" class="h-full w-full z-0"></div>

        <!-- Layer Control Panel -->
        <div class="absolute top-4 left-4 z-[1000] bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 w-64 max-h-[calc(100vh-120px)] overflow-y-auto">
            <h3 class="font-semibold text-gray-800 dark:text-white mb-2">Layer Peta</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">OpenStreetMap</p>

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

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" x-model="layers.fasilitas" @change="toggleLayer('fasilitas')" checked
                           class="rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">Fasilitas Pendukung</span>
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
             class="absolute top-4 right-4 z-[1000] bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 w-80">
            <div class="flex justify-between items-start mb-3">
                <h3 class="font-semibold text-gray-800 dark:text-white" x-text="selectedFeature?.nama || ''"></h3>
                <button @click="selectedFeature = null" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <template x-if="selectedFeature">
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Kecamatan:</span>
                        <span class="font-medium" x-text="selectedFeature.kecamatan"></span>
                    </div>
                    <template x-if="selectedFeature.potensi">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Potensi:</span>
                            <span class="font-medium px-2 py-0.5 rounded text-xs"
                                  :class="{
                                      'bg-red-100 text-red-700': selectedFeature.potensi === 'tinggi',
                                      'bg-yellow-100 text-yellow-700': selectedFeature.potensi === 'sedang',
                                      'bg-green-100 text-green-700': selectedFeature.potensi === 'rendah'
                                  }"
                                  x-text="selectedFeature.potensi_label"></span>
                        </div>
                    </template>
                    <template x-if="selectedFeature.njop">
                        <div class="flex justify-between">
                            <span class="text-gray-500">NJOP:</span>
                            <span class="font-medium" x-text="'Rp ' + Number(selectedFeature.njop).toLocaleString('id-ID')"></span>
                        </div>
                    </template>
                    <template x-if="selectedFeature.wisata_count !== undefined">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Objek Wisata:</span>
                            <span class="font-medium" x-text="selectedFeature.wisata_count"></span>
                        </div>
                    </template>
                    <template x-if="selectedFeature.fasilitas_count !== undefined">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Fasilitas:</span>
                            <span class="font-medium" x-text="selectedFeature.fasilitas_count"></span>
                        </div>
                    </template>
                </div>
            </template>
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
            <button @click="map?.setView([1.4474, 124.8321], 12)"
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
        function webgisMap() {
            return {
                map: null,
                layers: {
                    kecamatan: false,
                    kelurahan: true,
                    objekWisata: true,
                    fasilitas: true,
                },
                layerGroups: {
                    kecamatan: null,
                    kelurahan: null,
                    objekWisata: null,
                    fasilitas: null,
                },
                selectedFeature: null,

                initMap() {
                    // Initialize map centered on Kota Tomohon
                    this.map = L.map('map').setView([1.4474, 124.8321], 12);

                    // Default tile layer (OpenStreetMap - free)
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap contributors',
                        maxZoom: 18,
                    }).addTo(this.map);

                    // Initialize layer groups
                    this.layerGroups.kecamatan = L.layerGroup();
                    this.layerGroups.kelurahan = L.layerGroup().addTo(this.map);
                    this.layerGroups.objekWisata = L.layerGroup().addTo(this.map);
                    this.layerGroups.fasilitas = L.layerGroup().addTo(this.map);

                    // Load data
                    this.loadKelurahanLayer();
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
                },

                async loadKelurahanLayer() {
                    try {
                        const response = await fetch('/api/webgis/kelurahans');
                        const data = await response.json();

                        if (data.type === 'FeatureCollection') {
                            data.features.forEach(feature => {
                                if (feature.geometry) {
                                    const color = feature.properties.color || '#6b7280';

                                    L.geoJSON(feature.geometry, {
                                        style: {
                                            fillColor: color,
                                            fillOpacity: 0.3,
                                            color: color,
                                            weight: 2,
                                        },
                                        onEachFeature: (feature, layer) => {
                                            layer.on('click', () => {
                                                this.selectedFeature = feature.properties;
                                            });
                                        }
                                    }).addTo(this.layerGroups.kelurahan);
                                }
                            });
                        }
                    } catch (error) {
                        console.error('Error loading kelurahan layer:', error);
                    }
                },

                async loadObjekWisataMarkers() {
                    try {
                        const response = await fetch('/api/webgis/objek-wisatas');
                        const data = await response.json();

                        const wisataIcon = L.divIcon({
                            html: '<div class="bg-blue-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg">W</div>',
                            className: '',
                            iconSize: [32, 32],
                            iconAnchor: [16, 16],
                        });

                        data.forEach(wisata => {
                            const marker = L.marker([wisata.latitude, wisata.longitude], { icon: wisataIcon })
                                .bindPopup(`
                                    <div class="p-2">
                                        <h4 class="font-bold">${wisata.nama}</h4>
                                        <p class="text-sm text-gray-600">${wisata.kategori_label}</p>
                                        <p class="text-sm">${wisata.kelurahan}, ${wisata.kecamatan}</p>
                                    </div>
                                `);
                            marker.addTo(this.layerGroups.objekWisata);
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
                            hotel: '<div class="bg-purple-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg">H</div>',
                            restoran: '<div class="bg-orange-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg">R</div>',
                            cafe: '<div class="bg-brown-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg">C</div>',
                            guest_house: '<div class="bg-teal-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg">G</div>',
                            homestay: '<div class="bg-pink-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg">S</div>',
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