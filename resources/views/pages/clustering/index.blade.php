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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Clustering Form -->
        <div class="lg:col-span-1">
            <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Parameter Clustering</h3>

                @if(!$hasClusterResults)
                    <form action="{{ route('clustering.run') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="k" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Jumlah Cluster
                            </label>
                            <input type="number" name="k" id="k" value="{{ old('k', 3) }}" min="2" max="10"
                                   class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                            <p class="mt-1 text-xs text-gray-500">Default: 3 (Tinggi, Sedang, Rendah)</p>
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

                        <div class="bg-blue-50 dark:bg-blue-500/10 p-4 rounded-lg mb-4">
                            <h4 class="font-medium text-blue-800 dark:text-blue-400 mb-2">Variabel Analisis:</h4>
                            <ul class="text-sm text-blue-700 dark:text-blue-300 space-y-1">
                                <li>• NJOP (Nilai Indikasi Rata-rata)</li>
                                <li>• Jumlah Objek Wisata</li>
                                <li>• Jumlah Fasilitas Pendukung</li>
                                <li>• Panjang Jalan (KM)</li>
                            </ul>
                        </div>

                        <button type="submit" class="w-full px-4 py-2.5 bg-brand-500 text-white rounded-lg hover:bg-brand-600 transition-colors font-medium">
                            Jalankan Clustering
                        </button>
                    </form>
                @else
                    <div class="bg-green-50 dark:bg-green-500/10 p-4 rounded-lg mb-4">
                        <p class="text-green-700 dark:text-green-400 font-medium">Clustering sudah pernah dijalankan.</p>
                        <p class="text-sm text-green-600 dark:text-green-300 mt-1">Jalankan ulang untuk update hasil.</p>
                    </div>

                    <form action="{{ route('clustering.run') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2.5 bg-brand-500 text-white rounded-lg hover:bg-brand-600 transition-colors font-medium">
                            Jalankan Ulang Clustering
                        </button>
                    </form>

                    <form action="{{ route('clustering.clear') }}" method="POST" class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors font-medium"
                                onclick="return confirm('Hapus semua hasil clustering?')">
                            Hapus Hasil Clustering
                        </button>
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

    @push('scripts')
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script>
            $(function() {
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
                        { data: 'kelurahan', name: 'kelurahan.nama' },
                        { data: 'kecamatan', name: 'kelurahan.kecamatan.nama' },
                        { data: 'njop', name: 'njop_raw', render: function(data) { return 'Rp ' + Number(data).toLocaleString('id-ID'); } },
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