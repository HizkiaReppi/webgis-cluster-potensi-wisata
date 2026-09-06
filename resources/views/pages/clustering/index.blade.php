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