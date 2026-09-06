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

            <!-- Cari kelurahan -->
            <div class="mb-4">
                <div class="relative">
                    <input type="search" x-model="kataCari" @focus="cariFokus = true"
                           @keydown.escape="kataCari = ''; cariFokus = false"
                           placeholder="Cari kelurahan..."
                           class="w-full rounded-lg border border-[#E5E7EB] py-2 pr-3 pl-8 text-sm text-[#111827] focus:border-transparent focus:ring-2 focus:ring-[#2E7D32] placeholder:text-[#9CA3AF]">
                    <svg class="absolute top-2.5 left-2.5 h-4 w-4 text-[#9CA3AF]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>

                <div x-show="kataCari.length > 0" class="mt-1 max-h-44 overflow-y-auto rounded-lg border border-[#E5E7EB]">
                    <template x-for="hasil in hasilPencarian" :key="hasil.id">
                        <button @click="pilihDariPencarian(hasil)"
                                class="flex w-full items-center justify-between border-b border-[#E5E7EB] px-2.5 py-1.5 text-left transition-colors last:border-0 hover:bg-[#F8FAFC]">
                            <span class="min-w-0">
                                <span class="block truncate text-xs font-medium text-[#111827]" x-text="hasil.kelurahan"></span>
                                <span class="text-[10px] text-[#9CA3AF]" x-text="hasil.kecamatan"></span>
                            </span>
                        </button>
                    </template>
                    <p x-show="!hasilPencarian.length" class="px-2.5 py-2 text-xs text-[#9CA3AF]">Tidak ditemukan.</p>
                </div>
            </div>

            <!-- Penyaring kriteria investasi -->
            <div class="mb-4 rounded-lg border border-[#E5E7EB] p-3">
                <button @click="filterTerbuka = !filterTerbuka"
                        class="flex w-full items-center justify-between text-xs font-semibold text-[#111827]">
                    <span class="flex items-center gap-1.5">
                        <svg class="h-3.5 w-3.5 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Saring Kriteria
                        <span x-show="jumlahLolos !== null"
                              class="rounded-full bg-[#E8F5E9] px-1.5 py-0.5 text-[10px] font-bold text-[#2E7D32]"
                              x-text="jumlahLolos + ' cocok'"></span>
                    </span>
                    <svg class="h-3.5 w-3.5 text-[#9CA3AF] transition-transform" :class="{ 'rotate-180': filterTerbuka }"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="filterTerbuka" x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                     class="mt-3 space-y-3">
                    <div>
                        <label class="mb-1 block text-[11px] text-[#4B5563]">
                            NJOP maksimum: <span class="font-mono font-semibold" x-text="filter.njopMaks"></span>
                        </label>
                        <input type="range" min="50" max="550" step="10" x-model.number="filter.njopMaks"
                               @input="terapkanFilter()" class="w-full accent-[#2E7D32]">
                    </div>

                    <div>
                        <label class="mb-1 block text-[11px] text-[#4B5563]">
                            Minimal objek wisata: <span class="font-mono font-semibold" x-text="filter.wisataMin"></span>
                        </label>
                        <input type="range" min="0" max="6" step="1" x-model.number="filter.wisataMin"
                               @input="terapkanFilter()" class="w-full accent-[#2E7D32]">
                    </div>

                    <div>
                        <label class="mb-1 block text-[11px] text-[#4B5563]">
                            Minimal fasilitas: <span class="font-mono font-semibold" x-text="filter.fasilitasMin"></span>
                        </label>
                        <input type="range" min="0" max="5" step="1" x-model.number="filter.fasilitasMin"
                               @input="terapkanFilter()" class="w-full accent-[#2E7D32]">
                    </div>

                    <div>
                        <label class="mb-1 block text-[11px] text-[#4B5563]">Tingkat potensi</label>
                        <select x-model="filter.potensi" @change="terapkanFilter()"
                                class="w-full rounded-lg border border-[#E5E7EB] px-2 py-1.5 text-xs">
                            <option value="">Semua</option>
                            <option value="tinggi">Tinggi</option>
                            <option value="sedang">Sedang</option>
                            <option value="rendah">Rendah</option>
                        </select>
                    </div>

                    <button @click="resetFilter()"
                            class="w-full rounded-lg border border-[#E5E7EB] py-1.5 text-xs font-medium text-[#4B5563] transition-colors hover:bg-[#F8FAFC]">
                        Atur ulang
                    </button>
                </div>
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

        <!-- Panel Rekomendasi Investasi (muncul saat kelurahan diklik) -->
        <div x-show="selectedFeature" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-x-full opacity-0"
             x-transition:enter-end="translate-x-0 opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0 opacity-100"
             x-transition:leave-end="translate-x-full opacity-0"
             class="absolute top-0 right-0 z-[1002] flex h-full w-full flex-col border-l border-[#E5E7EB] bg-white shadow-2xl sm:w-[27rem]">

            <!-- Header -->
            <div class="relative shrink-0 px-5 pt-5 pb-4 text-white"
                 :style="`background: linear-gradient(135deg, ${rec?.klaster?.warna || '#4B5563'} 0%, #111827 130%)`">
                <button @click="closePanel()"
                        class="absolute top-4 right-4 rounded-lg p-1 text-white/70 transition-colors hover:bg-white/15 hover:text-white">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>

                <p class="text-[11px] font-medium tracking-[0.14em] text-white/60 uppercase">Rekomendasi Investasi</p>
                <h3 class="mt-1 pr-8 text-xl leading-tight font-bold" x-text="selectedFeature?.nama || ''"></h3>
                <p class="mt-0.5 text-xs text-white/70">
                    Kecamatan <span x-text="selectedFeature?.kecamatan || '-'"></span> &middot; Kota Tomohon
                </p>

                <div class="mt-4 flex items-center gap-3" x-show="rec">
                    <!-- Cincin skor -->
                    <div class="relative h-16 w-16 shrink-0">
                        <div class="h-16 w-16 rounded-full"
                             :style="`background: conic-gradient(#ffffff ${(rec?.skor?.total || 0) * 3.6}deg, rgba(255,255,255,0.22) 0deg)`"></div>
                        <div class="absolute inset-[5px] flex flex-col items-center justify-center rounded-full"
                             :style="`background: ${rec?.klaster?.warna || '#4B5563'}`">
                            <span class="text-base leading-none font-bold" x-text="rec?.skor?.total ?? '-'"></span>
                            <span class="mt-0.5 text-[8px] tracking-wider text-white/70 uppercase">skor</span>
                        </div>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="rounded-md bg-white px-2 py-0.5 text-xs font-bold"
                                  :style="`color: ${rec?.klaster?.warna || '#4B5563'}`"
                                  x-text="'Grade ' + (rec?.skor?.grade || '-')"></span>
                            <span class="rounded-md bg-white/20 px-2 py-0.5 text-[11px] font-semibold"
                                  x-text="'Potensi ' + (rec?.klaster?.label || '-')"></span>
                        </div>
                        <p class="mt-1.5 text-sm leading-tight font-semibold" x-text="rec?.skor?.label || ''"></p>
                        <p class="mt-0.5 text-[11px] text-white/70">
                            Peringkat <span class="font-semibold" x-text="rec?.skor?.peringkat"></span>
                            dari <span x-text="rec?.skor?.dari"></span> kelurahan
                            &middot; persentil <span x-text="rec?.skor?.persentil"></span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tab -->
            <div class="flex shrink-0 border-b border-[#E5E7EB] bg-[#F8FAFC]" x-show="rec">
                <template x-for="tab in tabs" :key="tab.id">
                    <button @click="activeTab = tab.id"
                            class="relative flex-1 px-1 py-2.5 text-[11px] font-semibold transition-colors"
                            :class="activeTab === tab.id ? 'text-[#2E7D32]' : 'text-[#9CA3AF] hover:text-[#4B5563]'">
                        <span x-text="tab.label"></span>
                        <span x-show="activeTab === tab.id" class="absolute inset-x-2 -bottom-px h-0.5 rounded-full bg-[#2E7D32]"></span>
                    </button>
                </template>
            </div>

            <!-- Isi panel -->
            <div class="flex-1 overflow-y-auto overscroll-contain">

                <!-- Status memuat -->
                <div x-show="loadingRec" class="space-y-3 p-5">
                    <template x-for="i in 5" :key="i">
                        <div class="animate-pulse space-y-2 rounded-xl border border-[#E5E7EB] p-3">
                            <div class="h-3 w-1/3 rounded bg-[#E5E7EB]"></div>
                            <div class="h-2 w-full rounded bg-[#F1F5F9]"></div>
                            <div class="h-2 w-4/5 rounded bg-[#F1F5F9]"></div>
                        </div>
                    </template>
                </div>

                <!-- Status gagal -->
                <div x-show="recError && !loadingRec" class="p-5">
                    <div class="rounded-xl border border-[#FECACA] bg-[#FEF2F2] p-4">
                        <p class="text-sm font-semibold text-[#E53935]">Gagal memuat rekomendasi</p>
                        <p class="mt-1 text-xs text-[#4B5563]" x-text="recError"></p>
                        <button @click="loadRecommendation(selectedFeature?.id)"
                                class="mt-3 rounded-lg bg-[#E53935] px-3 py-1.5 text-xs font-semibold text-white">Coba lagi</button>
                    </div>
                </div>

                <template x-if="rec && !loadingRec">
                    <div>
                        <!-- ============ TAB RINGKASAN ============ -->
                        <div x-show="activeTab === 'ringkasan'" class="space-y-4 p-5">
                            <div class="rounded-xl border border-[#E5E7EB] bg-[#F8FAFC] p-3.5">
                                <p class="text-[13px] leading-relaxed text-[#111827]" x-text="rec.ringkasan"></p>
                            </div>

                            <!-- Karakter klaster -->
                            <div class="rounded-xl border p-3.5"
                                 :style="`border-color: ${rec.klaster.warna}33; background: ${rec.klaster.warna}0d`">
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full" :style="`background:${rec.klaster.warna}`"></span>
                                    <h4 class="text-xs font-bold tracking-wide text-[#111827] uppercase"
                                        x-text="'Klaster ' + rec.klaster.label"></h4>
                                </div>
                                <p class="mt-1.5 text-xs leading-relaxed text-[#4B5563]" x-text="rec.klaster.karakter"></p>
                            </div>

                            <!-- Indikator -->
                            <div>
                                <h4 class="mb-2.5 flex items-center gap-1.5 text-xs font-bold tracking-wide text-[#111827] uppercase">
                                    <svg class="h-3.5 w-3.5 text-[#1565C0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                    Profil Indikator
                                </h4>

                                <div class="space-y-2.5">
                                    <template x-for="item in rec.indikator" :key="item.kode">
                                        <div class="rounded-xl border border-[#E5E7EB] p-3">
                                            <div class="flex items-baseline justify-between gap-2">
                                                <span class="text-xs font-semibold text-[#111827]" x-text="item.label"></span>
                                                <span class="font-mono text-xs font-bold" :style="`color:${item.warna}`"
                                                      x-text="item.skor + '/100'"></span>
                                            </div>
                                            <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-[#F1F5F9]">
                                                <div class="h-full rounded-full transition-all duration-700"
                                                     :style="`width:${item.skor}%; background:${item.warna}`"></div>
                                            </div>
                                            <div class="mt-1.5 flex items-center justify-between text-[11px]">
                                                <span class="font-medium text-[#4B5563]" x-text="item.nilai_format"></span>
                                                <span class="text-[#9CA3AF]"
                                                      x-text="'#' + item.peringkat + ' dari ' + item.dari"></span>
                                            </div>
                                            <p class="mt-1.5 text-[11px] leading-relaxed text-[#9CA3AF]" x-text="item.interpretasi"></p>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Sektor teratas ringkas -->
                            <div x-show="rec.sektor.length">
                                <h4 class="mb-2 text-xs font-bold tracking-wide text-[#111827] uppercase">Tiga Sektor Terbaik</h4>
                                <div class="space-y-1.5">
                                    <template x-for="(s, i) in rec.sektor.slice(0, 3)" :key="s.kode">
                                        <button @click="activeTab = 'rekomendasi'"
                                                class="flex w-full items-center gap-2.5 rounded-xl border border-[#E5E7EB] p-2.5 text-left transition-colors hover:bg-[#F8FAFC]">
                                            <span class="text-lg" x-text="s.ikon"></span>
                                            <span class="min-w-0 flex-1">
                                                <span class="block truncate text-xs font-semibold text-[#111827]" x-text="s.nama"></span>
                                                <span class="text-[11px]" :style="`color:${s.warna}`" x-text="s.kesesuaian"></span>
                                            </span>
                                            <span class="font-mono text-sm font-bold" :style="`color:${s.warna}`" x-text="s.skor"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- ============ TAB REKOMENDASI ============ -->
                        <div x-show="activeTab === 'rekomendasi'" class="space-y-4 p-5">
                            <p class="text-[11px] leading-relaxed text-[#9CA3AF]">
                                Skor kesesuaian dihitung dari bobot tiap indikator terhadap kebutuhan khas sektor usaha,
                                lalu disesuaikan dengan komposisi aset nyata di kelurahan ini.
                            </p>

                            <div class="space-y-2.5">
                                <template x-for="(s, i) in rec.sektor" :key="s.kode">
                                    <div class="rounded-xl border p-3.5"
                                         :class="i === 0 ? 'border-[#2E7D32] bg-[#E8F5E9]/40' : 'border-[#E5E7EB]'">
                                        <div class="flex items-start gap-2.5">
                                            <span class="text-xl leading-none" x-text="s.ikon"></span>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center gap-1.5">
                                                    <h4 class="text-sm font-bold text-[#111827]" x-text="s.nama"></h4>
                                                    <span x-show="i === 0"
                                                          class="rounded bg-[#2E7D32] px-1.5 py-0.5 text-[9px] font-bold tracking-wide text-white uppercase">Pilihan Utama</span>
                                                </div>
                                                <p class="mt-0.5 text-[11px] leading-relaxed text-[#4B5563]" x-text="s.ringkas"></p>
                                            </div>
                                            <div class="shrink-0 text-right">
                                                <div class="font-mono text-lg leading-none font-bold" :style="`color:${s.warna}`" x-text="s.skor"></div>
                                                <div class="text-[9px] text-[#9CA3AF]">/100</div>
                                            </div>
                                        </div>

                                        <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-[#F1F5F9]">
                                            <div class="h-full rounded-full transition-all duration-700"
                                                 :style="`width:${s.skor}%; background:${s.warna}`"></div>
                                        </div>

                                        <div class="mt-2.5 grid grid-cols-2 gap-1.5 text-[11px]">
                                            <div class="rounded-lg bg-[#F8FAFC] px-2 py-1.5">
                                                <span class="block text-[#9CA3AF]">Kesesuaian</span>
                                                <span class="font-semibold" :style="`color:${s.warna}`" x-text="s.kesesuaian"></span>
                                            </div>
                                            <div class="rounded-lg bg-[#F8FAFC] px-2 py-1.5">
                                                <span class="block text-[#9CA3AF]">Skala modal</span>
                                                <span class="font-semibold text-[#111827]" x-text="s.skala_modal"></span>
                                            </div>
                                            <div class="rounded-lg bg-[#F8FAFC] px-2 py-1.5">
                                                <span class="block text-[#9CA3AF]">Luas tapak tipikal</span>
                                                <span class="font-semibold text-[#111827]"
                                                      x-text="s.luas_tipikal.toLocaleString('id-ID') + ' m²'"></span>
                                            </div>
                                            <div class="rounded-lg bg-[#F8FAFC] px-2 py-1.5">
                                                <span class="block text-[#9CA3AF]">Estimasi biaya lahan</span>
                                                <span class="font-semibold text-[#111827]" x-text="s.estimasi_biaya_lahan"></span>
                                            </div>
                                        </div>

                                        <p class="mt-2 text-[11px] text-[#9CA3AF]" x-text="'Horizon: ' + s.horizon"></p>

                                        <ul x-show="s.alasan.length" class="mt-2 space-y-1 border-t border-[#E5E7EB] pt-2">
                                            <template x-for="(alasan, ai) in s.alasan" :key="ai">
                                                <li class="flex gap-1.5 text-[11px] leading-relaxed text-[#4B5563]">
                                                    <span class="mt-1 h-1 w-1 shrink-0 rounded-full" :style="`background:${s.warna}`"></span>
                                                    <span x-text="alasan"></span>
                                                </li>
                                            </template>
                                        </ul>
                                    </div>
                                </template>
                            </div>

                            <!-- Estimasi biaya lahan -->
                            <div class="rounded-xl border border-[#E5E7EB] p-3.5">
                                <h4 class="text-xs font-bold tracking-wide text-[#111827] uppercase">Estimasi Biaya Lahan</h4>
                                <p class="mt-1 text-[11px] text-[#4B5563]">
                                    NIR rata-rata <span class="font-mono font-semibold" x-text="rec.biaya_lahan.per_m2"></span> per m²
                                </p>

                                <div class="mt-2 space-y-1" x-show="rec.biaya_lahan.zona.length > 1">
                                    <template x-for="z in rec.biaya_lahan.zona" :key="z.zona">
                                        <div class="flex justify-between text-[11px]">
                                            <span class="text-[#9CA3AF]" x-text="'Zona ' + z.zona"></span>
                                            <span class="font-mono text-[#4B5563]" x-text="z.per_m2 + '/m²'"></span>
                                        </div>
                                    </template>
                                </div>

                                <div class="mt-2.5 divide-y divide-[#E5E7EB] overflow-hidden rounded-lg border border-[#E5E7EB]">
                                    <template x-for="sk in rec.biaya_lahan.skenario" :key="sk.luas">
                                        <div class="flex justify-between bg-white px-2.5 py-1.5 text-[11px]">
                                            <span class="text-[#4B5563]" x-text="sk.luas_label"></span>
                                            <span class="font-mono font-semibold text-[#111827]" x-text="sk.total"></span>
                                        </div>
                                    </template>
                                </div>

                                <p class="mt-2 text-[10px] leading-relaxed text-[#9CA3AF]" x-text="rec.biaya_lahan.catatan"></p>
                            </div>
                        </div>

                        <!-- ============ TAB ANALISIS ============ -->
                        <div x-show="activeTab === 'analisis'" class="space-y-4 p-5">
                            <!-- Kekuatan -->
                            <div class="rounded-xl border border-[#E5E7EB] p-3.5">
                                <h4 class="flex items-center gap-1.5 text-xs font-bold tracking-wide text-[#2E7D32] uppercase">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#2E7D32]"></span> Kekuatan
                                </h4>
                                <ul class="mt-2 space-y-1.5">
                                    <template x-for="(poin, i) in rec.kekuatan" :key="i">
                                        <li class="flex gap-1.5 text-[11px] leading-relaxed text-[#4B5563]">
                                            <span class="mt-1 h-1 w-1 shrink-0 rounded-full bg-[#2E7D32]"></span>
                                            <span x-text="poin"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            <!-- Peluang -->
                            <div class="rounded-xl border border-[#E5E7EB] p-3.5">
                                <h4 class="flex items-center gap-1.5 text-xs font-bold tracking-wide text-[#1565C0] uppercase">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#1565C0]"></span> Peluang &amp; Celah Pasar
                                </h4>
                                <ul class="mt-2 space-y-1.5">
                                    <template x-for="(poin, i) in rec.peluang" :key="i">
                                        <li class="flex gap-1.5 text-[11px] leading-relaxed text-[#4B5563]">
                                            <span class="mt-1 h-1 w-1 shrink-0 rounded-full bg-[#1565C0]"></span>
                                            <span x-text="poin"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            <!-- Risiko -->
                            <div class="rounded-xl border border-[#E5E7EB] p-3.5">
                                <h4 class="flex items-center gap-1.5 text-xs font-bold tracking-wide text-[#FB8C00] uppercase">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#FB8C00]"></span> Risiko &amp; Perhatian
                                </h4>
                                <ul class="mt-2 space-y-1.5">
                                    <template x-for="(poin, i) in rec.risiko" :key="i">
                                        <li class="flex gap-1.5 text-[11px] leading-relaxed text-[#4B5563]">
                                            <span class="mt-1 h-1 w-1 shrink-0 rounded-full bg-[#FB8C00]"></span>
                                            <span x-text="poin"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            <!-- Benchmark -->
                            <div class="rounded-xl border border-[#E5E7EB] p-3.5">
                                <h4 class="text-xs font-bold tracking-wide text-[#111827] uppercase">Posisi Relatif</h4>
                                <p class="mt-0.5 text-[10px] text-[#9CA3AF]"
                                   x-text="'Dibandingkan ' + rec.benchmark.jumlah_kelurahan_kota + ' kelurahan se-kota dan ' + rec.benchmark.jumlah_kelurahan_kecamatan + ' kelurahan sekecamatan'"></p>

                                <div class="mt-2.5 space-y-2">
                                    <template x-for="b in rec.benchmark.baris" :key="b.kode">
                                        <div class="rounded-lg bg-[#F8FAFC] px-2.5 py-2">
                                            <div class="flex items-baseline justify-between">
                                                <span class="text-[11px] font-semibold text-[#111827]" x-text="b.label"></span>
                                                <span class="font-mono text-xs font-bold text-[#111827]"
                                                      x-text="b.nilai.toLocaleString('id-ID')"></span>
                                            </div>
                                            <div class="mt-1 flex justify-between text-[10px] text-[#9CA3AF]">
                                                <span x-text="'Rata kota ' + b.rata_kota.toLocaleString('id-ID')"></span>
                                                <span class="font-semibold"
                                                      :class="b.selisih_kota_persen >= 0 ? 'text-[#2E7D32]' : 'text-[#E53935]'"
                                                      x-text="(b.selisih_kota_persen >= 0 ? '+' : '') + b.selisih_kota_persen + '%'"></span>
                                            </div>
                                            <div class="mt-0.5 flex justify-between text-[10px] text-[#9CA3AF]">
                                                <span x-text="'Rata kecamatan ' + b.rata_kecamatan.toLocaleString('id-ID')"></span>
                                                <span class="font-semibold"
                                                      :class="b.selisih_kecamatan_persen >= 0 ? 'text-[#2E7D32]' : 'text-[#E53935]'"
                                                      x-text="(b.selisih_kecamatan_persen >= 0 ? '+' : '') + b.selisih_kecamatan_persen + '%'"></span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Kelurahan pembanding -->
                            <div class="rounded-xl border border-[#E5E7EB] p-3.5" x-show="rec.pembanding.length">
                                <h4 class="text-xs font-bold tracking-wide text-[#111827] uppercase">Kelurahan Berprofil Serupa</h4>
                                <p class="mt-0.5 text-[10px] text-[#9CA3AF]">Pembanding terdekat pada ruang empat indikator.</p>
                                <div class="mt-2 space-y-1.5">
                                    <template x-for="p in rec.pembanding" :key="p.id">
                                        <button @click="selectKelurahanById(p.id, p.nama, p.kecamatan)"
                                                class="flex w-full items-center gap-2 rounded-lg border border-[#E5E7EB] px-2.5 py-2 text-left transition-colors hover:bg-[#F8FAFC]">
                                            <span class="min-w-0 flex-1">
                                                <span class="block truncate text-[11px] font-semibold text-[#111827]" x-text="p.nama"></span>
                                                <span class="text-[10px] text-[#9CA3AF]"
                                                      x-text="p.kecamatan + ' · Potensi ' + p.potensi_label"></span>
                                            </span>
                                            <span class="font-mono text-[11px] font-bold text-[#1565C0]" x-text="p.kemiripan + '%'"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <!-- Langkah lanjutan -->
                            <div class="rounded-xl border border-[#E5E7EB] p-3.5">
                                <h4 class="text-xs font-bold tracking-wide text-[#111827] uppercase">Langkah Uji Kelayakan</h4>
                                <ol class="mt-2 space-y-1.5">
                                    <template x-for="(poin, i) in rec.langkah" :key="i">
                                        <li class="flex gap-2 text-[11px] leading-relaxed text-[#4B5563]">
                                            <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-[#E8F5E9] text-[9px] font-bold text-[#2E7D32]"
                                                  x-text="i + 1"></span>
                                            <span x-text="poin"></span>
                                        </li>
                                    </template>
                                </ol>
                            </div>

                            <!-- Metodologi -->
                            <div class="rounded-xl bg-[#F8FAFC] p-3.5">
                                <h4 class="text-xs font-bold tracking-wide text-[#111827] uppercase">Metodologi</h4>
                                <p class="mt-1 text-[11px] leading-relaxed text-[#4B5563]" x-text="rec.metodologi.ringkas"></p>
                                <div class="mt-2 flex flex-wrap gap-1">
                                    <template x-for="b in rec.metodologi.bobot" :key="b.label">
                                        <span class="rounded bg-white px-1.5 py-0.5 text-[10px] text-[#4B5563]"
                                              x-text="b.label + ' ' + Math.round(b.nilai * 100) + '%'"></span>
                                    </template>
                                </div>
                                <p class="mt-2 text-[10px] leading-relaxed text-[#9CA3AF]" x-text="rec.metodologi.catatan"></p>
                            </div>
                        </div>

                        <!-- ============ TAB ASET ============ -->
                        <div x-show="activeTab === 'aset'" class="space-y-4 p-5">
                            <div>
                                <h4 class="mb-2 text-xs font-bold tracking-wide text-[#111827] uppercase">
                                    Objek Wisata (<span x-text="rec.aset.wisata.length"></span>)
                                </h4>
                                <div x-show="!rec.aset.wisata.length"
                                     class="rounded-xl border border-dashed border-[#E5E7EB] p-4 text-center text-[11px] text-[#9CA3AF]">
                                    Belum ada objek wisata terdata di kelurahan ini.
                                </div>
                                <div class="space-y-1.5">
                                    <template x-for="(w, i) in rec.aset.wisata" :key="i">
                                        <button @click="focusPoint(w.latitude, w.longitude)"
                                                class="flex w-full items-center gap-2 rounded-lg border border-[#E5E7EB] px-2.5 py-2 text-left transition-colors hover:bg-[#F8FAFC]">
                                            <span class="h-6 w-6 shrink-0 rounded-full bg-[#E8F5E9] text-center text-[11px] leading-6 font-bold text-[#2E7D32]"
                                                  x-text="(w.kategori || '?').charAt(0).toUpperCase()"></span>
                                            <span class="min-w-0 flex-1">
                                                <span class="block truncate text-[11px] font-semibold text-[#111827]" x-text="w.nama"></span>
                                                <span class="text-[10px] text-[#9CA3AF]" x-text="w.kategori"></span>
                                            </span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <div>
                                <h4 class="mb-2 text-xs font-bold tracking-wide text-[#111827] uppercase">
                                    Fasilitas Pendukung (<span x-text="rec.aset.fasilitas.length"></span>)
                                </h4>
                                <div x-show="!rec.aset.fasilitas.length"
                                     class="rounded-xl border border-dashed border-[#E5E7EB] p-4 text-center text-[11px] text-[#9CA3AF]">
                                    Belum ada fasilitas pendukung terdata — peluang menjadi penggerak pertama.
                                </div>
                                <div class="space-y-1.5">
                                    <template x-for="(f, i) in rec.aset.fasilitas" :key="i">
                                        <div class="flex items-center gap-2 rounded-lg border border-[#E5E7EB] px-2.5 py-2">
                                            <span class="text-base" x-text="f.ikon"></span>
                                            <span class="min-w-0 flex-1">
                                                <span class="block truncate text-[11px] font-semibold text-[#111827]" x-text="f.nama"></span>
                                                <span class="text-[10px] text-[#9CA3AF]" x-text="f.jenis_label"></span>
                                            </span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Footer -->
            <div class="shrink-0 border-t border-[#E5E7EB] bg-[#F8FAFC] px-5 py-2.5" x-show="rec">
                <template x-if="rec?.kelurahan?.slug">
                    <a :href="'/kelurahan/' + rec.kelurahan.slug"
                       class="mb-2 flex items-center justify-center gap-1.5 rounded-lg bg-[#2E7D32] px-3 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#1B5E20]">
                        Buka halaman lengkap
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </template>
                <p class="text-[10px] leading-relaxed text-[#9CA3AF]">
                    Rekomendasi bersifat indikatif dan disusun dari data spasial GITA. Verifikasi lapangan tetap diperlukan sebelum keputusan investasi.
                </p>
            </div>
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
        <div class="absolute bottom-4 right-4 z-[1000] flex flex-col gap-2 transition-all duration-300"
             :class="{ 'sm:right-[28rem]': selectedFeature }">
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
    <style>
        [x-cloak] { display: none !important; }

        .leaflet-tooltip {
            border-radius: 10px;
            border: 1px solid #E5E7EB;
            box-shadow: 0 4px 12px rgb(17 24 39 / 0.12);
            padding: 6px 9px;
            font-family: inherit;
        }
    </style>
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
                kelurahanLayers: {},

                // Pencarian & penyaringan kriteria investasi
                kataCari: '',
                cariFokus: false,
                filterTerbuka: false,
                jumlahLolos: null,
                clusterPerKelurahan: {},
                filter: {
                    njopMaks: 550,
                    wisataMin: 0,
                    fasilitasMin: 0,
                    potensi: '',
                },

                // Panel rekomendasi investasi
                rec: null,
                loadingRec: false,
                recError: null,
                activeTab: 'ringkasan',
                recRequestId: 0,
                highlightLayer: null,
                tabs: [
                    { id: 'ringkasan', label: 'Ringkasan' },
                    { id: 'rekomendasi', label: 'Rekomendasi' },
                    { id: 'analisis', label: 'Analisis' },
                    { id: 'aset', label: 'Aset' },
                ],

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

                get hasilPencarian() {
                    const kata = this.kataCari.trim().toLowerCase();
                    if (!kata) return [];

                    return this.featureDetails
                        .filter((d) => (d.kelurahan ?? '').toLowerCase().includes(kata)
                            || (d.kecamatan ?? '').toLowerCase().includes(kata))
                        .slice(0, 8);
                },

                pilihDariPencarian(hasil) {
                    this.kataCari = '';
                    this.selectKelurahanById(hasil.id, hasil.kelurahan, hasil.kecamatan);
                },

                /**
                 * Redupkan poligon yang tidak memenuhi kriteria, alih-alih menyembunyikannya,
                 * agar konteks wilayah sekitarnya tetap terlihat.
                 */
                terapkanFilter() {
                    let lolos = 0;

                    this.featureDetails.forEach((detail) => {
                        const layer = this.kelurahanLayers[detail.id];
                        if (!layer) return;

                        const potensi = this.clusterPerKelurahan[detail.kelurahan] ?? null;

                        const cocok = (Number(detail.njop ?? 0) <= this.filter.njopMaks)
                            && (Number(detail.wisata_count ?? 0) >= this.filter.wisataMin)
                            && (Number(detail.fasilitas_count ?? 0) >= this.filter.fasilitasMin)
                            && (!this.filter.potensi || potensi === this.filter.potensi);

                        if (cocok) lolos++;

                        layer.setStyle(cocok
                            ? layer._gitaBaseStyle
                            : { fillOpacity: 0.05, opacity: 0.2, weight: 0.5 });
                    });

                    this.jumlahLolos = this.filterAktif() ? lolos : null;
                },

                filterAktif() {
                    return this.filter.njopMaks < 550
                        || this.filter.wisataMin > 0
                        || this.filter.fasilitasMin > 0
                        || this.filter.potensi !== '';
                },

                resetFilter() {
                    this.filter = { njopMaks: 550, wisataMin: 0, fasilitasMin: 0, potensi: '' };
                    this.terapkanFilter();
                },

                closePanel() {
                    this.selectedFeature = null;
                    this.rec = null;
                    this.recError = null;
                    this.clearHighlight();
                },

                clearHighlight() {
                    if (this.highlightLayer) {
                        this.highlightLayer.setStyle(this.highlightLayer._gitaBaseStyle);
                        this.highlightLayer = null;
                    }
                },

                highlight(layer) {
                    this.clearHighlight();
                    if (!layer) return;
                    layer.setStyle({ weight: 4, opacity: 1, fillOpacity: 0.62, color: '#111827' });
                    layer.bringToFront();
                    this.highlightLayer = layer;
                },

                /**
                 * Buka panel rekomendasi untuk satu kelurahan lalu ambil datanya dari API.
                 */
                openRecommendation(id, nama, kecamatan, layer = null) {
                    this.selectedFeature = { id, nama, kecamatan };
                    this.activeTab = 'ringkasan';
                    this.highlight(layer);
                    this.loadRecommendation(id);
                },

                selectKelurahanById(id, nama, kecamatan) {
                    const layer = this.kelurahanLayers[id] || null;
                    this.openRecommendation(id, nama, kecamatan, layer);
                    if (layer) {
                        this.map.fitBounds(layer.getBounds(), { padding: [80, 80], maxZoom: 14 });
                    }
                },

                async loadRecommendation(id) {
                    this.rec = null;
                    this.recError = null;

                    if (!id) {
                        this.recError = 'Kelurahan ini belum terhubung dengan data master.';
                        return;
                    }

                    const requestId = ++this.recRequestId;
                    this.loadingRec = true;

                    try {
                        const response = await fetch(`/api/webgis/rekomendasi/${id}`, {
                            headers: { 'Accept': 'application/json' },
                        });

                        if (!response.ok) {
                            throw new Error(`Server merespons dengan status ${response.status}.`);
                        }

                        const payload = await response.json();

                        // Abaikan respons yang sudah kedaluwarsa karena user mengklik kelurahan lain.
                        if (requestId !== this.recRequestId) return;

                        this.rec = payload;
                    } catch (error) {
                        if (requestId !== this.recRequestId) return;
                        this.recError = error.message || 'Terjadi kesalahan jaringan.';
                    } finally {
                        if (requestId === this.recRequestId) {
                            this.loadingRec = false;
                        }
                    }
                },

                focusPoint(lat, lng) {
                    if (lat === null || lng === null || !this.map) return;
                    this.map.flyTo([lat, lng], 16, { duration: 0.8 });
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

                    // Simpan potensi per nama kelurahan agar penyaring tidak perlu mencari ulang.
                    clusterResults.forEach((c) => {
                        this.clusterPerKelurahan[c.kelurahan] = c.potensi;
                    });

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

                                // Simpan gaya dasar agar sorotan bisa dikembalikan saat panel ditutup.
                                layer._gitaBaseStyle = { ...layer.options };

                                if (details?.id) {
                                    this.kelurahanLayers[details.id] = layer;
                                }

                                const potensiLabel = cluster
                                    ? `Potensi ${cluster.potensi.charAt(0).toUpperCase() + cluster.potensi.slice(1)}`
                                    : 'Belum di-cluster';

                                layer.bindTooltip(
                                    `<div class="text-xs"><strong>${dbNama}</strong><br>` +
                                    `<span class="text-gray-500">${dbKecName} &middot; ${potensiLabel}</span><br>` +
                                    `<span class="text-emerald-600 font-semibold">Klik untuk rekomendasi investasi</span></div>`,
                                    { sticky: true, direction: 'top', opacity: 0.95 }
                                );

                                layer.on('click', () => {
                                    this.openRecommendation(details?.id ?? null, dbNama, dbKecName, layer);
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
