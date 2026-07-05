@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Dashboard" />

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Kecamatan</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $statistics['total_kecamatan'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-green-500/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Kelurahan</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $statistics['total_kelurahan'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-blue-500/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Objek Wisata</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $statistics['total_objek_wisata'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-amber-500/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Fasilitas</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $statistics['total_fasilitas'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-purple-500/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Cluster Statistics -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="rounded-xl border border-red-200 bg-red-50 p-6 dark:border-red-900/30 dark:bg-red-900/10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-red-600 dark:text-red-400">Potensi Tinggi</p>
                    <p class="text-2xl font-bold text-red-700 dark:text-red-300">{{ $statistics['total_cluster_tinggi'] }} Kelurahan</p>
                    <p class="text-xs text-red-500/70 mt-1">Prioritas investasi</p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-6 dark:border-yellow-900/30 dark:bg-yellow-900/10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-yellow-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-yellow-600 dark:text-yellow-400">Potensi Sedang</p>
                    <p class="text-2xl font-bold text-yellow-700 dark:text-yellow-300">{{ $statistics['total_cluster_sedang'] }} Kelurahan</p>
                    <p class="text-xs text-yellow-500/70 mt-1">Potensi berkembang</p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-green-200 bg-green-50 p-6 dark:border-green-900/30 dark:bg-green-900/10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-green-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-green-600 dark:text-green-400">Potensi Rendah</p>
                    <p class="text-2xl font-bold text-green-700 dark:text-green-300">{{ $statistics['total_cluster_rendah'] }} Kelurahan</p>
                    <p class="text-xs text-green-500/70 mt-1">Butuh pengembangan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Potensi Tinggi -->
    @if($topKelurahan->isNotEmpty())
    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] mb-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Top 5 Kelurahan Potensi Tinggi</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Prioritas utama untuk investasi pariwisata</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <th class="text-left py-3 px-4 font-medium text-gray-600 dark:text-gray-400">Ranking</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-600 dark:text-gray-400">Kelurahan</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-600 dark:text-gray-400">Kecamatan</th>
                        <th class="text-right py-3 px-4 font-medium text-gray-600 dark:text-gray-400">Cluster Score</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topKelurahan as $i => $kel)
                    <tr class="border-b border-gray-100 dark:border-gray-800">
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full {{ $i === 0 ? 'bg-amber-500 text-white' : ($i === 1 ? 'bg-gray-400 text-white' : ($i === 2 ? 'bg-amber-700 text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400')) }} text-xs font-bold">
                                {{ $i + 1 }}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-medium text-gray-800 dark:text-white">{{ $kel['nama'] }}</td>
                        <td class="py-3 px-4 text-gray-600 dark:text-gray-400">{{ $kel['kecamatan'] }}</td>
                        <td class="py-3 px-4 text-right font-mono text-red-600">{{ $kel['cluster_sum'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Charts Row 1 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Cluster Distribution Pie Chart -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">Distribusi Potensi Investasi</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Perbandingan kelurahan berdasarkan tingkat potensi</p>
            <div id="cluster-chart" class="h-64"></div>
        </div>

        <!-- Objek Wisata per Kecamatan Chart -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">Objek Wisata per Kecamatan</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Jumlah destinasi wisata di setiap kecamatan</p>
            <div id="wisatas-chart" class="h-64"></div>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Average NJOP per Kecamatan -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">Rata-rata NJOP per Kecamatan</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Indikator nilai ekonomi tanah (dalam Juta Rp/m²)</p>
            <div id="njop-chart" class="h-64"></div>
        </div>

        <!-- Fasilitas Distribution Chart -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">Distribusi Fasilitas Pendukung</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Infrastruktur penunjang pariwisata berdasarkan jenis</p>
            <div id="fasilitas-chart" class="h-64"></div>
        </div>
    </div>

    <!-- Charts Row 3 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Fasilitas per Kecamatan -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">Fasilitas per Kecamatan</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Jumlah fasilitas pendukung di setiap kecamatan</p>
            <div id="fasilitas-kec-chart" class="h-64"></div>
        </div>

        <!-- Cluster by Kecamatan Stacked Bar -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">Komposisi Potensi per Kecamatan</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Distribusi tingkat potensi di setiap kecamatan</p>
            <div id="cluster-kec-chart" class="h-64"></div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <a href="{{ route('webgis') }}"
               class="flex flex-col items-center justify-center p-4 bg-green-50 dark:bg-green-500/10 rounded-lg hover:bg-green-100 dark:hover:bg-green-500/20 transition-colors group">
                <svg class="w-8 h-8 text-green-600 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                </svg>
                <span class="text-sm font-medium text-green-700 dark:text-green-400">Buka Peta</span>
            </a>

            <a href="{{ route('clustering.index') }}"
               class="flex flex-col items-center justify-center p-4 bg-purple-50 dark:bg-purple-500/10 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-500/20 transition-colors group">
                <svg class="w-8 h-8 text-purple-600 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <span class="text-sm font-medium text-purple-700 dark:text-purple-400">K-Means</span>
            </a>

            <a href="{{ route('admin.objek-wisata.index') }}"
               class="flex flex-col items-center justify-center p-4 bg-amber-50 dark:bg-amber-500/10 rounded-lg hover:bg-amber-100 dark:hover:bg-amber-500/20 transition-colors group">
                <svg class="w-8 h-8 text-amber-600 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                </svg>
                <span class="text-sm font-medium text-amber-700 dark:text-amber-400">Master Data</span>
            </a>

            <a href="{{ route('laporan.index') }}"
               class="flex flex-col items-center justify-center p-4 bg-blue-50 dark:bg-blue-500/10 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-500/20 transition-colors group">
                <svg class="w-8 h-8 text-blue-600 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span class="text-sm font-medium text-blue-700 dark:text-blue-400">Laporan</span>
            </a>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Fetch chart data
                fetch('/dashboard/chart-data')
                    .then(response => {
                        if (!response.ok) throw new Error('Failed to fetch chart data');
                        return response.json();
                    })
                    .then(data => {
                        console.log('Chart data loaded:', data);

                        // 1. Cluster Distribution Pie Chart
                        const clusterOptions = {
                            series: data.cluster_distribution.map(c => c.count),
                            labels: data.cluster_distribution.map(c => c.label),
                            colors: data.cluster_distribution.map(c => c.color),
                            chart: {
                                type: 'donut',
                                height: 256,
                            },
                            legend: {
                                position: 'bottom',
                            },
                            dataLabels: {
                                enabled: true,
                                formatter: function (val) {
                                    return Math.round(val) + '%';
                                }
                            },
                            plotOptions: {
                                pie: {
                                    donut: {
                                        labels: {
                                            show: true,
                                            name: {
                                                show: true,
                                            },
                                            value: {
                                                show: true,
                                            },
                                            total: {
                                                show: true,
                                                label: 'Total',
                                                formatter: function (w) {
                                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        };
                        new ApexCharts(document.querySelector('#cluster-chart'), clusterOptions).render();

                        // 2. Wisatas per Kecamatan Bar Chart
                        const wisatasOptions = {
                            series: [{
                                name: 'Objek Wisata',
                                data: data.wisatas_per_kecamatan.map(w => w.count),
                            }],
                            chart: {
                                type: 'bar',
                                height: 256,
                            },
                            plotOptions: {
                                bar: {
                                    borderRadius: 4,
                                    distributed: true,
                                }
                            },
                            xaxis: {
                                categories: data.wisatas_per_kecamatan.map(w => w.kecamatan.replace('Tomohon ', '')),
                                labels: {
                                    rotate: -45,
                                    style: {
                                        fontSize: '11px'
                                    }
                                }
                            },
                            colors: ['#f59e0b'],
                            dataLabels: {
                                enabled: true,
                            },
                        };
                        new ApexCharts(document.querySelector('#wisatas-chart'), wisatasOptions).render();

                        // 3. NJOP per Kecamatan
                        const njopOptions = {
                            series: [{
                                name: 'NJOP (Juta Rp/m²)',
                                data: data.njop_per_kecamatan.map(n => n.avg_njop),
                            }],
                            chart: {
                                type: 'bar',
                                height: 256,
                            },
                            plotOptions: {
                                bar: {
                                    borderRadius: 4,
                                    horizontal: false,
                                }
                            },
                            xaxis: {
                                categories: data.njop_per_kecamatan.map(n => n.kecamatan.replace('Tomohon ', '')),
                                labels: {
                                    rotate: -45,
                                    style: {
                                        fontSize: '11px'
                                    }
                                }
                            },
                            colors: ['#10b981'],
                            dataLabels: {
                                enabled: true,
                                formatter: function (val) {
                                    return 'Rp ' + val + 'jt';
                                }
                            },
                            yaxis: {
                                labels: {
                                    formatter: function (val) {
                                        return 'Rp ' + val + 'jt';
                                    }
                                }
                            }
                        };
                        new ApexCharts(document.querySelector('#njop-chart'), njopOptions).render();

                        // 4. Fasilitas Distribution Horizontal Bar
                        const fasilitasOptions = {
                            series: [{
                                name: 'Jumlah',
                                data: data.fasilitas_distribution.map(f => f.count),
                            }],
                            chart: {
                                type: 'bar',
                                height: 256,
                            },
                            plotOptions: {
                                bar: {
                                    horizontal: true,
                                    borderRadius: 4,
                                    distributed: true,
                                }
                            },
                            xaxis: {
                                categories: data.fasilitas_distribution.map(f => f.jenis),
                            },
                            colors: ['#8b5cf6', '#a78bfa', '#c4b5fd', '#7c3aed', '#6d28d9'],
                            dataLabels: {
                                enabled: true,
                            },
                            legend: {
                                show: false,
                            },
                        };
                        new ApexCharts(document.querySelector('#fasilitas-chart'), fasilitasOptions).render();

                        // 5. Fasilitas per Kecamatan
                        const fasilitasKecOptions = {
                            series: [{
                                name: 'Fasilitas',
                                data: data.fasilitas_per_kecamatan.map(f => f.count),
                            }],
                            chart: {
                                type: 'bar',
                                height: 256,
                            },
                            plotOptions: {
                                bar: {
                                    borderRadius: 4,
                                    distributed: true,
                                }
                            },
                            xaxis: {
                                categories: data.fasilitas_per_kecamatan.map(f => f.kecamatan.replace('Tomohon ', '')),
                                labels: {
                                    rotate: -45,
                                    style: {
                                        fontSize: '11px'
                                    }
                                }
                            },
                            colors: ['#6366f1'],
                            dataLabels: {
                                enabled: true,
                            },
                        };
                        new ApexCharts(document.querySelector('#fasilitas-kec-chart'), fasilitasKecOptions).render();

                        // 6. Cluster by Kecamatan Stacked Bar
                        const clusterKecOptions = {
                            series: [
                                {
                                    name: 'Tinggi',
                                    data: data.cluster_by_kecamatan.map(c => c.tinggi),
                                    color: '#ef4444',
                                },
                                {
                                    name: 'Sedang',
                                    data: data.cluster_by_kecamatan.map(c => c.sedang),
                                    color: '#eab308',
                                },
                                {
                                    name: 'Rendah',
                                    data: data.cluster_by_kecamatan.map(c => c.rendah),
                                    color: '#22c55e',
                                },
                            ],
                            chart: {
                                type: 'bar',
                                height: 256,
                                stacked: true,
                            },
                            plotOptions: {
                                bar: {
                                    horizontal: false,
                                    borderRadius: 4,
                                }
                            },
                            xaxis: {
                                categories: data.cluster_by_kecamatan.map(c => c.kecamatan.replace('Tomohon ', '')),
                                labels: {
                                    rotate: -45,
                                    style: {
                                        fontSize: '11px'
                                    }
                                }
                            },
                            legend: {
                                position: 'bottom',
                            },
                            dataLabels: {
                                enabled: true,
                            },
                            stroke: {
                                width: 1,
                            },
                        };
                        new ApexCharts(document.querySelector('#cluster-kec-chart'), clusterKecOptions).render();

                    })
                    .catch(error => {
                        console.error('Error loading chart data:', error);
                    });
            });
        </script>
    @endpush
@endsection
