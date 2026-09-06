@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="K-Means Clustering" />

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Statistics Cards -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Kelurahan</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $statistics['total_kelurahan'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-brand-500/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Potensi Tinggi</p>
                    <p class="text-2xl font-bold text-red-500">{{ $statistics['cluster_tinggi'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-red-500/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Potensi Rendah</p>
                    <p class="text-2xl font-bold text-green-500">{{ $statistics['cluster_rendah'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-green-500/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ EVALUASI KUALITAS KLASTER ============ --}}
    @if($runTerakhir)
        <div class="mb-6 rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Evaluasi Kualitas Klaster</h3>
                    <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                        Run #{{ $runTerakhir->id }} &middot; k={{ $runTerakhir->k }} &middot;
                        {{ $runTerakhir->initialization }} &middot; n_init={{ $runTerakhir->n_init }} &middot;
                        {{ $runTerakhir->iteration_count }} iterasi
                        ({{ $runTerakhir->converged ? 'konvergen' : 'berhenti di batas iterasi' }})
                        &middot; {{ $runTerakhir->created_at?->translatedFormat('d M Y H:i') }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2 xl:grid-cols-4">
                @php
                    $metrikKartu = [
                        [
                            'label' => 'Silhouette Score',
                            'nilai' => $runTerakhir->silhouette_score,
                            'format' => 4,
                            'arah' => 'Makin mendekati 1 makin baik',
                            'catatan' => $runTerakhir->silhouette_interpretation,
                            'warna' => 'text-brand-500',
                        ],
                        [
                            'label' => 'Davies-Bouldin Index',
                            'nilai' => $runTerakhir->davies_bouldin_index,
                            'format' => 4,
                            'arah' => 'Makin kecil makin baik',
                            'catatan' => 'Rasio sebaran dalam klaster terhadap jarak antar klaster',
                            'warna' => 'text-blue-500',
                        ],
                        [
                            'label' => 'WCSS / Inertia',
                            'nilai' => $runTerakhir->wcss,
                            'format' => 4,
                            'arah' => 'Makin kecil makin rapat',
                            'catatan' => 'Jumlah kuadrat jarak ke centroid (skala ternormalisasi)',
                            'warna' => 'text-amber-500',
                        ],
                        [
                            'label' => 'Calinski-Harabasz',
                            'nilai' => $runTerakhir->calinski_harabasz_index,
                            'format' => 2,
                            'arah' => 'Makin besar makin baik',
                            'catatan' => 'Rasio sebaran antar klaster terhadap dalam klaster',
                            'warna' => 'text-purple-500',
                        ],
                    ];
                @endphp

                @foreach($metrikKartu as $kartu)
                    <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                        <p class="text-xs font-medium tracking-wide text-gray-500 uppercase dark:text-gray-400">{{ $kartu['label'] }}</p>
                        <p class="mt-1 font-mono text-2xl font-bold {{ $kartu['warna'] }}">
                            {{ $kartu['nilai'] !== null ? number_format($kartu['nilai'], $kartu['format'], ',', '.') : '-' }}
                        </p>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $kartu['arah'] }}</p>
                        <p class="mt-1.5 text-xs leading-relaxed text-gray-400">{{ $kartu['catatan'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Tabel centroid --}}
            @if($runTerakhir->centroids_original_scale)
                <div class="border-t border-gray-100 px-6 py-5 dark:border-gray-800">
                    <h4 class="mb-1 text-sm font-semibold text-gray-800 dark:text-white">Centroid Akhir</h4>
                    <p class="mb-3 text-xs text-gray-500 dark:text-gray-400">
                        Titik pusat tiap klaster pada skala asli tiap variabel. Kolom <strong>Skor</strong> adalah
                        jumlah nilai <em>ternormalisasi</em> keempat variabel (rentang 0&ndash;4) dan menjadi dasar
                        penetapan label potensi &mdash; skor tertinggi menjadi Tinggi. Normalisasi dipakai agar
                        keempat variabel berbobot setara; bila dijumlahkan pada skala asli, NJOP akan menentukan
                        hampir seluruh urutan label.
                    </p>

                    <div class="table-container">
                        <table class="w-full text-sm">
                            <thead>
                                <tr>
                                    <th class="text-left">Klaster</th>
                                    <th class="text-left">Potensi</th>
                                    <th class="text-left">Anggota</th>
                                    <th class="text-left">Skor</th>
                                    @foreach($featureLabels as $label)
                                        <th class="text-left">{{ $label }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($runTerakhir->centroids_original_scale as $idx => $centroid)
                                    @php
                                        $potensi = $runTerakhir->potensi_mapping[$idx] ?? null;
                                        $warna = match ($potensi) {
                                            'tinggi' => 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400',
                                            'sedang' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-400',
                                            'rendah' => 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400',
                                            default => 'bg-gray-100 text-gray-600',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="font-medium">{{ $idx }}</td>
                                        <td>
                                            <span class="rounded-full px-2 py-1 text-xs font-medium {{ $warna }}">
                                                {{ ucfirst($potensi ?? '-') }}
                                            </span>
                                        </td>
                                        <td>{{ $runTerakhir->cluster_sizes[$idx] ?? '-' }}</td>
                                        <td class="font-mono font-semibold">
                                            {{ number_format($runTerakhir->centroid_scores[$idx] ?? 0, 4, ',', '.') }}
                                        </td>
                                        @foreach(array_keys($featureLabels) as $fitur)
                                            <td class="font-mono">{{ number_format($centroid[$fitur] ?? 0, 2, ',', '.') }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- Grafik --}}
            <div class="grid grid-cols-1 gap-6 border-t border-gray-100 p-6 xl:grid-cols-2 dark:border-gray-800">
                <div>
                    <h4 class="text-sm font-semibold text-gray-800 dark:text-white">Profil Centroid</h4>
                    <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">
                        Posisi relatif tiap klaster pada keempat variabel (skala ternormalisasi 0-1).
                    </p>
                    <div id="radar-centroid"></div>
                </div>

                <div x-data="scatterKlaster()" x-init="muat()">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h4 class="text-sm font-semibold text-gray-800 dark:text-white">Sebaran Kelurahan</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Pilih dua variabel sebagai sumbu.</p>
                        </div>
                        <div class="flex gap-2">
                            <select x-model="sumbuX" @change="gambar()"
                                    class="rounded-lg border border-gray-300 px-2 py-1 text-xs dark:border-gray-700 dark:bg-gray-800">
                                <template x-for="(label, kode) in fitur" :key="kode">
                                    <option :value="kode" x-text="label"></option>
                                </template>
                            </select>
                            <select x-model="sumbuY" @change="gambar()"
                                    class="rounded-lg border border-gray-300 px-2 py-1 text-xs dark:border-gray-700 dark:bg-gray-800">
                                <template x-for="(label, kode) in fitur" :key="kode">
                                    <option :value="kode" x-text="label"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                    <div id="scatter-klaster" class="mt-2"></div>
                </div>
            </div>

            {{-- Elbow & Silhouette --}}
            <div x-data="evaluasiK()" x-init="muat()" class="border-t border-gray-100 p-6 dark:border-gray-800">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white">Penentuan Jumlah Klaster (k)</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Clustering diulang untuk k=2 sampai k=10 tanpa menyimpan hasil, semata untuk membandingkan metrik.
                        </p>
                    </div>
                    <button @click="muat()" :disabled="memuat"
                            class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-600 transition-colors hover:bg-gray-50 disabled:opacity-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                        <span x-show="!memuat">Hitung ulang</span>
                        <span x-show="memuat">Menghitung...</span>
                    </button>
                </div>

                <div x-show="memuat" class="py-10 text-center text-sm text-gray-400">Menjalankan evaluasi...</div>

                <template x-if="!memuat && ringkasan">
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <div class="rounded-lg bg-gray-50 px-3 py-2 dark:bg-gray-900">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Siku kurva WCSS (Elbow)</p>
                            <p class="font-mono text-lg font-bold text-amber-500" x-text="'k = ' + ringkasan.elbow_k"></p>
                        </div>
                        <div class="rounded-lg bg-gray-50 px-3 py-2 dark:bg-gray-900">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Silhouette tertinggi</p>
                            <p class="font-mono text-lg font-bold text-brand-500" x-text="'k = ' + ringkasan.silhouette_terbaik_k"></p>
                        </div>
                        <div class="rounded-lg bg-gray-50 px-3 py-2 dark:bg-gray-900">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Davies-Bouldin terendah</p>
                            <p class="font-mono text-lg font-bold text-blue-500" x-text="'k = ' + ringkasan.davies_bouldin_terbaik_k"></p>
                        </div>
                    </div>
                </template>

                <div id="chart-evaluasi-k" class="mt-4"></div>

                <div x-show="!memuat && baris.length" class="table-container mt-4">
                    <table class="w-full text-sm">
                        <thead>
                            <tr>
                                <th class="text-left">k</th>
                                <th class="text-left">WCSS</th>
                                <th class="text-left">Penurunan WCSS</th>
                                <th class="text-left">Silhouette</th>
                                <th class="text-left">Davies-Bouldin</th>
                                <th class="text-left">Calinski-Harabasz</th>
                                <th class="text-left">Ukuran Klaster</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="b in baris" :key="b.k">
                                <tr :class="b.k === {{ $runTerakhir->k }} ? 'bg-brand-50 dark:bg-brand-500/10' : ''">
                                    <td class="font-medium">
                                        <span x-text="b.k"></span>
                                        <span x-show="b.k === {{ $runTerakhir->k }}"
                                              class="ml-1 rounded bg-brand-500 px-1.5 py-0.5 text-[10px] font-semibold text-white">dipakai</span>
                                    </td>
                                    <td class="font-mono" x-text="b.wcss.toFixed(4)"></td>
                                    <td class="font-mono" x-text="b.delta_wcss === null ? '-' : b.delta_wcss.toFixed(4)"></td>
                                    <td class="font-mono" x-text="b.silhouette.toFixed(4)"></td>
                                    <td class="font-mono" x-text="b.davies_bouldin.toFixed(4)"></td>
                                    <td class="font-mono" x-text="b.calinski_harabasz.toFixed(2)"></td>
                                    <td class="font-mono text-xs" x-text="Object.values(b.cluster_sizes).join(' / ')"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <p class="mt-3 text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                    Metrik ini saling melengkapi dan tidak selalu menunjuk k yang sama. Elbow Method menilai
                    kerapatan klaster, Silhouette menilai keterpisahan, sedangkan pilihan akhir juga
                    mempertimbangkan keterbacaan label dan ukuran klaster yang wajar.
                </p>
            </div>

            {{-- Riwayat run --}}
            @if($riwayatRun->count() > 1)
                <div class="border-t border-gray-100 px-6 py-5 dark:border-gray-800">
                    <h4 class="mb-3 text-sm font-semibold text-gray-800 dark:text-white">Riwayat Eksekusi</h4>
                    <div class="table-container">
                        <table class="w-full text-sm">
                            <thead>
                                <tr>
                                    <th class="text-left">#</th>
                                    <th class="text-left">Waktu</th>
                                    <th class="text-left">k</th>
                                    <th class="text-left">Inisialisasi</th>
                                    <th class="text-left">n_init</th>
                                    <th class="text-left">Iterasi</th>
                                    <th class="text-left">Silhouette</th>
                                    <th class="text-left">DBI</th>
                                    <th class="text-left">WCSS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayatRun as $run)
                                    <tr class="{{ $run->id === $runTerakhir->id ? 'bg-brand-50 dark:bg-brand-500/10' : '' }}">
                                        <td class="font-medium">{{ $run->id }}</td>
                                        <td>{{ $run->created_at?->translatedFormat('d M Y H:i') }}</td>
                                        <td>{{ $run->k }}</td>
                                        <td>{{ $run->initialization }}</td>
                                        <td>{{ $run->n_init }}</td>
                                        <td>{{ $run->iteration_count }}</td>
                                        <td class="font-mono">{{ number_format($run->silhouette_score ?? 0, 4, ',', '.') }}</td>
                                        <td class="font-mono">{{ number_format($run->davies_bouldin_index ?? 0, 4, ',', '.') }}</td>
                                        <td class="font-mono">{{ number_format($run->wcss ?? 0, 4, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Clustering Form -->
        <div class="lg:col-span-1">
            <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Parameter Clustering</h3>
                    <a href="{{ route('clustering.cara-kerja') }}" class="inline-flex items-center gap-1 text-brand-500 hover:text-brand-600 text-sm font-medium transition-colors">
                        Cara Kerja
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </div>

                @unless(auth()->user()?->isAdmin())
                    <div class="mb-4 rounded-lg bg-blue-50 p-4 dark:bg-blue-500/10">
                        <h4 class="mb-1 font-medium text-blue-800 dark:text-blue-400">Mode Baca</h4>
                        <p class="mb-3 text-sm text-blue-700 dark:text-blue-300">
                            Anda dapat menelaah hasil clustering, namun hanya administrator yang dapat menjalankan
                            ulang atau menghapus analisis.
                        </p>
                        <h4 class="mb-2 font-medium text-blue-800 dark:text-blue-400">Variabel Analisis:</h4>
                        <ul class="space-y-1 text-sm text-blue-700 dark:text-blue-300">
                            <li>• NJOP (Nilai Indikasi Rata-rata)</li>
                            <li>• Jumlah Objek Wisata</li>
                            <li>• Jumlah Fasilitas Pendukung</li>
                            <li>• Panjang Jalan (KM)</li>
                        </ul>
                    </div>
                @endunless

                <form action="{{ route('clustering.run') }}" method="POST" id="runForm" @unless(auth()->user()?->isAdmin()) class="hidden" @endunless>
                    @csrf
                    <div class="mb-4">
                        <label for="k" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Jumlah Cluster
                        </label>
                        <input type="number" name="k" id="k" value="{{ old('k', 3) }}" min="2" max="3"
                               class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <p class="mt-1 text-xs text-gray-500">
                            Maksimal 3, karena label potensi hanya mengenal Tinggi, Sedang, dan Rendah.
                            Nilai k lain dapat dijajaki di panel Penentuan Jumlah Klaster tanpa menyimpan hasil.
                        </p>
                    </div>

                    <div class="mb-4">
                        <label for="max_iterations" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Maksimum Iterasi
                        </label>
                        <input type="number" name="max_iterations" id="max_iterations" value="{{ old('max_iterations', 100) }}" min="10" max="500"
                               class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    </div>

                    <div class="mb-4">
                        <label for="initialization" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Metode Inisialisasi
                        </label>
                        <select name="initialization" id="initialization"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                            <option value="kmeans++" {{ old('initialization', 'kmeans++') == 'kmeans++' ? 'selected' : '' }}>K-Means++ (Recommended)</option>
                            <option value="random" {{ old('initialization') == 'random' ? 'selected' : '' }}>Random</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="n_init" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Pengulangan Inisialisasi (n_init)
                        </label>
                        <input type="number" name="n_init" id="n_init"
                               value="{{ old('n_init', \App\Services\KMeansService::DEFAULT_N_INIT) }}" min="1" max="50"
                               class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <p class="mt-1 text-xs text-gray-500">
                            Algoritma diulang sebanyak ini dari centroid awal berbeda; hasil dengan WCSS terendah yang dipakai.
                        </p>
                    </div>

                    <div class="bg-blue-50 dark:bg-blue-500/10 p-4 rounded-lg mb-4">
                        <h4 class="font-medium text-blue-800 dark:text-blue-400 mb-2">Variabel Analisis:</h4>
                        <ul class="text-sm text-blue-700 dark:text-blue-300 space-y-1">
                            <li>• NJOP (Nilai Indikasi Rata-rata)</li>
                            <li>• Jumlah Objek Wisata</li>
                            <li>• Jumlah Fasilitas Pendukung</li>
                            <li>• Panjang Jalan (KM)</li>
                        </ul>
                    </div>

                    <button type="button" onclick="confirmRunClustering()"
                            class="w-full px-4 py-2.5 bg-brand-500 text-white rounded-lg hover:bg-brand-600 transition-colors font-medium flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Jalankan Clustering
                    </button>
                </form>

                @if($hasClusterResults && auth()->user()?->isAdmin())
                    <button type="button" onclick="confirmDeleteClustering()"
                            class="w-full mt-3 px-4 py-2.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors font-medium flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Hapus Hasil Clustering
                    </button>
                    <form action="{{ route('clustering.clear') }}" method="POST" id="deleteForm" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            </div>
        </div>

        <!-- Results Table -->
        <div class="lg:col-span-2">
            <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Hasil Clustering</h3>
                </div>

                <div class="p-6">
                    <div class="flex gap-4 mb-4">
                        <select id="filter-kecamatan" class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                            <option value="">Semua Kecamatan</option>
                            @foreach($kecamatans as $kecamatan)
                                <option value="{{ $kecamatan->id }}">{{ $kecamatan->nama }}</option>
                            @endforeach
                        </select>
                        <select id="filter-potensi" class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                            <option value="">Semua Potensi</option>
                            <option value="tinggi">Tinggi</option>
                            <option value="sedang">Sedang</option>
                            <option value="rendah">Rendah</option>
                        </select>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[600px]" id="results-table">
                            <thead>
                                <tr class="border-b border-gray-100 dark:border-gray-800">
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kelurahan</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kecamatan</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">NJOP</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Wisata</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fasilitas</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Potensi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div x-data="{ show: false, title: '', message: '', onConfirm: null, type: 'warning' }"
         @open-confirm.window="show = true; title = $event.detail.title; message = $event.detail.message; onConfirm = $event.detail.onConfirm; type = $event.detail.type || 'warning'"
         @close-confirm.window="show = false"
         @keydown.escape.window="show = false">

        <div x-show="show" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
             @click="show = false">
            <div x-show="show" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                 class="w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-2xl overflow-hidden"
                 @click.stop>
                <!-- Icon -->
                <div class="px-6 pt-8 pb-4 text-center">
                    <template x-if="type === 'danger'">
                        <div class="w-16 h-16 mx-auto bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                    </template>
                    <template x-if="type === 'warning'">
                        <div class="w-16 h-16 mx-auto bg-amber-100 dark:bg-amber-900/30 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </template>
                </div>

                <!-- Content -->
                <div class="px-6 pb-6 text-center">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white" x-text="title"></h3>
                    <p class="text-gray-600 dark:text-gray-400 mt-2" x-text="message"></p>
                </div>

                <!-- Actions -->
                <div class="px-6 pb-6 flex gap-3">
                    <button @click="show = false"
                            class="flex-1 px-4 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors font-medium">
                        Batal
                    </button>
                    <button @click="show = false; onConfirm && onConfirm()"
                            class="flex-1 px-4 py-2.5 rounded-xl text-white font-medium shadow-lg transition-all"
                            :class="{
                                'bg-red-500 hover:bg-red-600': type === 'danger',
                                'bg-amber-500 hover:bg-amber-600': type === 'warning',
                                'bg-brand-500 hover:bg-brand-600': type === 'info' || type === 'success'
                            }">
                        Ya, Lanjutkan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmRunClustering() {
            window.dispatchEvent(new CustomEvent('open-confirm', {
                detail: {
                    title: 'Jalankan Clustering?',
                    message: 'Proses clustering akan mengelompokkan semua kelurahan berdasarkan variabel NJOP, objek wisata, fasilitas, dan panjang jalan.',
                    type: 'warning',
                    onConfirm: function() {
                        document.getElementById('runForm').submit();
                    }
                }
            }));
        }

        function confirmDeleteClustering() {
            window.dispatchEvent(new CustomEvent('open-confirm', {
                detail: {
                    title: 'Hapus Hasil Clustering?',
                    message: 'Semua hasil clustering akan dihapus permanen dari database. Tindakan ini tidak dapat dibatalkan.',
                    type: 'danger',
                    onConfirm: function() {
                        document.getElementById('deleteForm').submit();
                    }
                }
            }));
        }
    </script>

    @push('scripts')
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script>
            $(function() {
        /* ============ Evaluasi kualitas klaster ============ */

        const warnaPotensi = { tinggi: '#ef4444', sedang: '#eab308', rendah: '#22c55e' };
        const labelFitur = @json($featureLabels);

        /** Radar profil centroid pada skala ternormalisasi. */
        function gambarRadarCentroid() {
            const el = document.querySelector('#radar-centroid');
            if (!el || typeof ApexCharts === 'undefined') return;

            const centroids = @json($runTerakhir?->centroids ?? []);
            const pemetaan = @json($runTerakhir?->potensi_mapping ?? []);
            if (!centroids.length) return;

            const series = centroids.map((c, i) => ({
                name: 'Klaster ' + i + ' (' + (pemetaan[i] ?? '-') + ')',
                data: c.map((v) => Number((v * 100).toFixed(1))),
            }));

            new ApexCharts(el, {
                chart: { type: 'radar', height: 320, toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
                series: series,
                labels: Object.values(labelFitur),
                colors: centroids.map((_, i) => warnaPotensi[pemetaan[i]] ?? '#6b7280'),
                stroke: { width: 2 },
                fill: { opacity: 0.12 },
                markers: { size: 3 },
                yaxis: { max: 100, min: 0, tickAmount: 4, labels: { formatter: (v) => v + '%' } },
                legend: { position: 'bottom', fontSize: '11px' },
                tooltip: { y: { formatter: (v) => v + '% dari rentang variabel' } },
            }).render();
        }

        /** Scatter kelurahan dengan pemilih sumbu. */
        function scatterKlaster() {
            return {
                titik: [],
                centroids: [],
                pemetaan: [],
                fitur: labelFitur,
                sumbuX: 'njop',
                sumbuY: 'wisata_count',
                chart: null,

                async muat() {
                    try {
                        const res = await fetch('{{ route('clustering.scatter') }}', { headers: { Accept: 'application/json' } });
                        const data = await res.json();
                        this.titik = data.titik ?? [];
                        this.centroids = data.centroids ?? [];
                        this.pemetaan = data.potensi_mapping ?? [];
                        this.gambar();
                    } catch (e) {
                        console.error('Gagal memuat data scatter:', e);
                    }
                },

                gambar() {
                    const el = document.querySelector('#scatter-klaster');
                    if (!el || typeof ApexCharts === 'undefined') return;

                    // Satu seri per klaster agar warnanya konsisten dengan legenda peta.
                    const perKlaster = {};
                    this.titik.forEach((t) => {
                        const key = t.cluster;
                        perKlaster[key] = perKlaster[key] ?? { potensi: t.potensi, warna: t.warna, data: [] };
                        perKlaster[key].data.push({ x: t[this.sumbuX], y: t[this.sumbuY], nama: t.nama, kecamatan: t.kecamatan });
                    });

                    const series = Object.entries(perKlaster).map(([k, v]) => ({
                        name: 'Klaster ' + k + ' (' + v.potensi + ')',
                        data: v.data,
                    }));
                    const warna = Object.values(perKlaster).map((v) => v.warna);

                    // Centroid sebagai seri tambahan berbentuk kotak.
                    if (this.centroids.length) {
                        series.push({
                            name: 'Centroid',
                            data: this.centroids.map((c, i) => ({
                                x: c[this.sumbuX],
                                y: c[this.sumbuY],
                                nama: 'Centroid klaster ' + i,
                                kecamatan: this.pemetaan[i] ?? '',
                            })),
                        });
                        warna.push('#111827');
                    }

                    const opsi = {
                        chart: { type: 'scatter', height: 320, toolbar: { show: false }, zoom: { enabled: true }, fontFamily: 'Inter, sans-serif' },
                        series: series,
                        colors: warna,
                        markers: {
                            size: series.map((s) => (s.name === 'Centroid' ? 9 : 6)),
                            strokeWidth: 1,
                        },
                        xaxis: { title: { text: this.fitur[this.sumbuX] }, tickAmount: 6, labels: { formatter: (v) => Number(v).toLocaleString('id-ID') } },
                        yaxis: { title: { text: this.fitur[this.sumbuY] }, labels: { formatter: (v) => Number(v).toLocaleString('id-ID') } },
                        legend: { position: 'bottom', fontSize: '11px' },
                        tooltip: {
                            custom: ({ seriesIndex, dataPointIndex, w }) => {
                                const d = w.config.series[seriesIndex].data[dataPointIndex];
                                return '<div class="px-2 py-1 text-xs"><strong>' + d.nama + '</strong><br>' +
                                    (d.kecamatan ? d.kecamatan + '<br>' : '') +
                                    labelFitur[this.sumbuX] + ': ' + Number(d.x).toLocaleString('id-ID') + '<br>' +
                                    labelFitur[this.sumbuY] + ': ' + Number(d.y).toLocaleString('id-ID') + '</div>';
                            },
                        },
                    };

                    if (this.chart) {
                        this.chart.destroy();
                    }
                    this.chart = new ApexCharts(el, opsi);
                    this.chart.render();
                },
            };
        }

        /** Elbow Method dan perbandingan Silhouette untuk beberapa nilai k. */
        function evaluasiK() {
            return {
                baris: [],
                ringkasan: null,
                memuat: false,
                chart: null,

                async muat() {
                    this.memuat = true;
                    try {
                        const res = await fetch('{{ route('clustering.evaluasi') }}?k_min=2&k_max=10', { headers: { Accept: 'application/json' } });
                        const data = await res.json();
                        this.baris = data.hasil ?? [];
                        this.ringkasan = {
                            elbow_k: data.elbow_k,
                            silhouette_terbaik_k: data.silhouette_terbaik_k,
                            davies_bouldin_terbaik_k: data.davies_bouldin_terbaik_k,
                        };
                        this.memuat = false;
                        this.$nextTick(() => this.gambar());
                    } catch (e) {
                        console.error('Gagal memuat evaluasi k:', e);
                        this.memuat = false;
                    }
                },

                gambar() {
                    const el = document.querySelector('#chart-evaluasi-k');
                    if (!el || typeof ApexCharts === 'undefined' || !this.baris.length) return;

                    const opsi = {
                        chart: { height: 320, type: 'line', toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
                        series: [
                            { name: 'WCSS (Elbow)', type: 'line', data: this.baris.map((b) => Number(b.wcss.toFixed(4))) },
                            { name: 'Silhouette', type: 'line', data: this.baris.map((b) => Number(b.silhouette.toFixed(4))) },
                        ],
                        colors: ['#F9A825', '#2E7D32'],
                        stroke: { width: [3, 3], curve: 'straight' },
                        markers: { size: 5 },
                        xaxis: { categories: this.baris.map((b) => 'k=' + b.k), title: { text: 'Jumlah klaster' } },
                        yaxis: [
                            { title: { text: 'WCSS' }, labels: { formatter: (v) => Number(v).toFixed(2) } },
                            { opposite: true, title: { text: 'Silhouette' }, min: 0, max: 1, labels: { formatter: (v) => Number(v).toFixed(2) } },
                        ],
                        annotations: {
                            xaxis: [
                                this.ringkasan?.elbow_k ? {
                                    x: 'k=' + this.ringkasan.elbow_k,
                                    borderColor: '#F9A825',
                                    label: { text: 'Elbow', style: { background: '#F9A825', color: '#fff', fontSize: '10px' } },
                                } : null,
                                this.ringkasan?.silhouette_terbaik_k ? {
                                    x: 'k=' + this.ringkasan.silhouette_terbaik_k,
                                    borderColor: '#2E7D32',
                                    label: { text: 'Silhouette maks', style: { background: '#2E7D32', color: '#fff', fontSize: '10px' } },
                                } : null,
                            ].filter(Boolean),
                        },
                        legend: { position: 'bottom', fontSize: '11px' },
                    };

                    if (this.chart) {
                        this.chart.destroy();
                    }
                    this.chart = new ApexCharts(el, opsi);
                    this.chart.render();
                },
            };
        }

        document.addEventListener('DOMContentLoaded', gambarRadarCentroid);

                const table = $('#results-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route('clustering.results') }}',
                        data: function(d) {
                            d.kecamatan_id = $('#filter-kecamatan').val();
                            d.potensi = $('#filter-potensi').val();
                        }
                    },
                    columns: [
                        { data: 'kelurahan', name: 'kelurahan' },
                        { data: 'kecamatan', name: 'kecamatan' },
                        { data: 'njop', name: 'njop', render: function(data) { return 'Rp ' + Number(data).toLocaleString('id-ID'); } },
                        { data: 'wisata_count', name: 'wisata_count' },
                        { data: 'fasilitas_count', name: 'fasilitas_count' },
                        { data: 'potensi_label', name: 'potensi', render: function(data, type, row) {
                            const colors = {
                                'Tinggi': 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400',
                                'Sedang': 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-400',
                                'Rendah': 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400'
                            };
                            return `<span class="px-2 py-1 rounded-full text-xs font-medium ${colors[data] || ''}">${data}</span>`;
                        }},
                    ],
                });

                $('#filter-kecamatan, #filter-potensi').change(function() {
                    table.ajax.reload();
                });
            });
        </script>
    @endpush
@endsection