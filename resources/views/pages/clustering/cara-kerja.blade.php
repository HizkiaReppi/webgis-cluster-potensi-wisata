@extends('layouts.app')

@php
    View::share('pageTitle', 'Cara Kerja K-Means');
@endphp

@section('content')
    <x-common.page-breadcrumb pageTitle="Cara Kerja K-Means" />

    <div class="max-w-5xl mx-auto space-y-8">
        <!-- Hero Section -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-500 via-brand-600 to-purple-600 p-8 md:p-12 text-white">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-30"></div>
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/20 rounded-full text-sm font-medium mb-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    Algoritma Machine Learning
                </div>
                <h1 class="text-3xl md:text-4xl font-bold mb-4">Cara Kerja Algoritma K-Means</h1>
                <p class="text-lg text-white/80 max-w-2xl">
                    K-Means adalah algoritma unsupervised learning yang digunakan untuk mengelompokkan data ke dalam k cluster berdasarkan kemiripan karakteristik.
                </p>
            </div>
            <div class="absolute -bottom-6 -right-6 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -top-6 -right-6 w-32 h-32 bg-purple-400/30 rounded-full blur-2xl"></div>
        </div>

        <!-- Flow Visualization -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6 md:p-8">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Alur Kerja K-Means</h2>
            <div class="relative">
                <!-- Timeline -->
                <div class="hidden md:block absolute left-1/2 top-0 bottom-0 w-1 bg-gradient-to-b from-brand-500 via-purple-500 to-green-500 transform -translate-x-1/2 rounded-full"></div>

                <!-- Step 1 -->
                <div class="relative mb-8 md:mb-12">
                    <div class="md:flex items-center">
                        <div class="md:w-1/2 md:pr-12 md:text-right">
                            <div class="bg-gradient-to-r from-brand-500/10 to-transparent p-4 rounded-xl border border-brand-200 dark:border-brand-800">
                                <h3 class="text-lg font-semibold text-brand-600 dark:text-brand-400 mb-2">1. Persiapan Data</h3>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">
                                    Mengumpulkan dan membersihkan data dari 4 variabel: NJOP, Objek Wisata, Fasilitas Pendukung, dan Panjang Jalan.
                                </p>
                            </div>
                        </div>
                        <div class="hidden md:flex w-12 h-12 bg-brand-500 text-white rounded-full items-center justify-center font-bold absolute left-1/2 transform -translate-x-1/2 shadow-lg shadow-brand-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                            </svg>
                        </div>
                        <div class="md:w-1/2 md:pl-12 mt-4 md:mt-0"></div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative mb-8 md:mb-12">
                    <div class="md:flex items-center">
                        <div class="md:w-1/2 md:pr-12"></div>
                        <div class="hidden md:flex w-12 h-12 bg-purple-500 text-white rounded-full items-center justify-center font-bold absolute left-1/2 transform -translate-x-1/2 shadow-lg shadow-purple-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                            </svg>
                        </div>
                        <div class="md:w-1/2 md:pl-12">
                            <div class="bg-gradient-to-l from-purple-500/10 to-transparent p-4 rounded-xl border border-purple-200 dark:border-purple-800">
                                <h3 class="text-lg font-semibold text-purple-600 dark:text-purple-400 mb-2">2. Normalisasi Data</h3>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">
                                    Semua variabel dinormalisasi menggunakan <strong>Min-Max Scaling</strong> ke skala 0-1 agar memiliki bobot yang sama.
                                </p>
                                <div class="mt-3 p-3 bg-gray-100 dark:bg-gray-800 rounded-lg font-mono text-sm text-center">
                                    x' = (x - min) / (max - min)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative mb-8 md:mb-12">
                    <div class="md:flex items-center">
                        <div class="md:w-1/2 md:pr-12 md:text-right">
                            <div class="bg-gradient-to-r from-amber-500/10 to-transparent p-4 rounded-xl border border-amber-200 dark:border-amber-800">
                                <h3 class="text-lg font-semibold text-amber-600 dark:text-amber-400 mb-2">3. Inisialisasi Centroids</h3>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">
                                    Menggunakan metode <strong>K-Means++</strong> untuk memilih centroid awal secara cerdas, sehingga hasil lebih optimal.
                                </p>
                            </div>
                        </div>
                        <div class="hidden md:flex w-12 h-12 bg-amber-500 text-white rounded-full items-center justify-center font-bold absolute left-1/2 transform -translate-x-1/2 shadow-lg shadow-amber-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path>
                            </svg>
                        </div>
                        <div class="md:w-1/2 md:pl-12 mt-4 md:mt-0"></div>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="relative mb-8 md:mb-12">
                    <div class="md:flex items-center">
                        <div class="md:w-1/2 md:pr-12"></div>
                        <div class="hidden md:flex w-12 h-12 bg-orange-500 text-white rounded-full items-center justify-center font-bold absolute left-1/2 transform -translate-x-1/2 shadow-lg shadow-orange-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                        </div>
                        <div class="md:w-1/2 md:pl-12">
                            <div class="bg-gradient-to-l from-orange-500/10 to-transparent p-4 rounded-xl border border-orange-200 dark:border-orange-800">
                                <h3 class="text-lg font-semibold text-orange-600 dark:text-orange-400 mb-2">4. Iterasi Pengelompokan</h3>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">
                                    Menghitung <strong>Euclidean Distance</strong> setiap data ke centroid, lalu menempatkan ke cluster terdekat. Proses diulang sampai konvergen.
                                </p>
                                <div class="mt-3 p-3 bg-gray-100 dark:bg-gray-800 rounded-lg font-mono text-sm text-center">
                                    d(a,b) = √(Σ(aᵢ - bᵢ)²)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="relative">
                    <div class="md:flex items-center">
                        <div class="md:w-1/2 md:pr-12 md:text-right">
                            <div class="bg-gradient-to-r from-green-500/10 to-transparent p-4 rounded-xl border border-green-200 dark:border-green-800">
                                <h3 class="text-lg font-semibold text-green-600 dark:text-green-400 mb-2">5. Hasil Clustering</h3>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">
                                    Setiap cluster dipetakan ke tingkat potensi berdasarkan rata-rata variabelnya.
                                </p>
                            </div>
                        </div>
                        <div class="hidden md:flex w-12 h-12 bg-green-500 text-white rounded-full items-center justify-center font-bold absolute left-1/2 transform -translate-x-1/2 shadow-lg shadow-green-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="md:w-1/2 md:pl-12 mt-4 md:mt-0"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Variables Card -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6 md:p-8">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Variabel yang Digunakan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="group p-5 bg-gradient-to-br from-blue-50 to-blue-100/50 dark:from-blue-900/20 dark:to-blue-800/10 rounded-xl border border-blue-200 dark:border-blue-800 hover:shadow-lg transition-all">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-blue-500/30">
                            Rp
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 dark:text-white mb-1">NJOP</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Nilai Indikasi Rata-rata per meter persegi. Menunjukkan potensi ekonomi lokasi.</p>
                        </div>
                    </div>
                </div>

                <div class="group p-5 bg-gradient-to-br from-green-50 to-green-100/50 dark:from-green-900/20 dark:to-green-800/10 rounded-xl border border-green-200 dark:border-green-800 hover:shadow-lg transition-all">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-green-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 dark:text-white mb-1">Objek Wisata</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Jumlah atraksi wisata di kelurahan tersebut.</p>
                        </div>
                    </div>
                </div>

                <div class="group p-5 bg-gradient-to-br from-purple-50 to-purple-100/50 dark:from-purple-900/20 dark:to-purple-800/10 rounded-xl border border-purple-200 dark:border-purple-800 hover:shadow-lg transition-all">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-purple-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 dark:text-white mb-1">Fasilitas Pendukung</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Jumlah hotel, restoran, cafe, guest house, homestay.</p>
                        </div>
                    </div>
                </div>

                <div class="group p-5 bg-gradient-to-br from-amber-50 to-amber-100/50 dark:from-amber-900/20 dark:to-amber-800/10 rounded-xl border border-amber-200 dark:border-amber-800 hover:shadow-lg transition-all">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-amber-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-amber-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 dark:text-white mb-1">Panjang Jalan</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Total panjang jalan dalam kilometer. Menunjukkan aksesibilitas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- K-Means++ Advantage -->
        <div class="rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 p-6 md:p-8 text-white relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\"20\" height=\"20\" viewBox=\"0 0 20 20\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cpath d=\"M0 0h20v20H0V0zm10 3a1 1 0 11-2 0 1 1 0 012 0zm-7 7a1 1 0 11-2 0 1 1 0 012 0zm0 7a1 1 0 11-2 0 1 1 0 012 0z\" fill=\"%23ffffff\" fill-opacity=\"0.05\"/%3E%3C/svg%3E')]"></div>
            <div class="relative">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold">Keunggulan K-Means++</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="font-medium">Konsisten</span>
                        </div>
                        <p class="text-sm text-white/70">Hasil deterministic sehingga dapat direproduksi</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            <span class="font-medium">Cepat</span>
                        </div>
                        <p class="text-sm text-white/70">Konvergen lebih cepat dibanding random initialization</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="font-medium">Optimal</span>
                        </div>
                        <p class="text-sm text-white/70">Mengurangi kemungkinan terjebak di local optimum</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Potential Levels -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6 md:p-8">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Tingkat Potensi Hasil Clustering</h2>
            <div class="space-y-4">
                <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-red-50 to-red-100/50 dark:from-red-900/20 dark:to-red-800/10 rounded-xl border border-red-200 dark:border-red-800">
                    <div class="w-16 h-16 bg-red-500 rounded-2xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-red-500/30">A</div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-semibold text-red-600 dark:text-red-400">Potensi Tinggi</h3>
                            <span class="px-2 py-0.5 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 text-xs font-medium rounded-full">Prioritas Investasi</span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Cluster dengan rata-rata variabel tertinggi - Lokasi dengan potensi pariwisata terbaik</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-yellow-50 to-yellow-100/50 dark:from-yellow-900/20 dark:to-yellow-800/10 rounded-xl border border-yellow-200 dark:border-yellow-800">
                    <div class="w-16 h-16 bg-yellow-500 rounded-2xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-yellow-500/30">B</div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-semibold text-yellow-600 dark:text-yellow-400">Potensi Sedang</h3>
                            <span class="px-2 py-0.5 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300 text-xs font-medium rounded-full">Perlu Pengembangan</span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Cluster dengan rata-rata variabel sedang - Lokasi dengan potensi yang dapat dikembangkan</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-green-50 to-green-100/50 dark:from-green-900/20 dark:to-green-800/10 rounded-xl border border-green-200 dark:border-green-800">
                    <div class="w-16 h-16 bg-green-500 rounded-2xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-green-500/30">C</div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-semibold text-green-600 dark:text-green-400">Potensi Rendah</h3>
                            <span class="px-2 py-0.5 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 text-xs font-medium rounded-full">Potensi Dasar</span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Cluster dengan rata-rata variabel terendah - Lokasi dengan potensi dasar yang perlu perhatian khusus</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="flex justify-center">
            <a href="{{ route('clustering.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-brand-500 text-white rounded-xl hover:bg-brand-600 transition-colors font-medium shadow-lg shadow-brand-500/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Clustering
            </a>
        </div>
    </div>
@endsection