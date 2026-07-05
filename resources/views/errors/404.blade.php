@extends('layouts.fullscreen-layout')

@section('content')
<div class="relative flex flex-col items-center justify-center min-h-screen p-6 overflow-hidden z-1 bg-linear-to-br from-green-50 to-emerald-50 dark:from-gray-900 dark:to-gray-800">
    <!-- Centered Content -->
    <div class="mx-auto w-full max-w-md text-center">
        <!-- Logo -->
        <div class="mb-8 flex justify-center">
            <img src="/images/logo.png" alt="GITA" class="h-20 w-20 object-contain">
        </div>

        <!-- Error Code -->
        <div class="mb-4">
            <span class="inline-block px-4 py-2 text-sm font-semibold tracking-wider text-green-700 uppercase bg-green-100 rounded-full dark:bg-green-900/30 dark:text-green-400">
                Error 404
            </span>
        </div>

        <!-- Title -->
        <h1 class="mb-4 text-4xl font-bold text-gray-800 dark:text-white">
            Halaman Tidak Ditemukan
        </h1>

        <!-- Description -->
        <p class="mb-8 text-gray-600 dark:text-gray-400">
            Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.
        </p>

        <!-- Illustration -->
        <div class="mb-8 flex justify-center">
            <svg class="w-48 h-48 text-gray-300 dark:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01"/>
            </svg>
        </div>

        <!-- Back Button -->
        <a href="{{ url('/') }}"
            class="inline-flex items-center justify-center gap-2 px-6 py-3 text-base font-semibold text-white bg-green-600 rounded-xl shadow-lg hover:bg-green-700 transition-all hover:scale-105 hover:shadow-xl">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Kembali ke Beranda
        </a>
    </div>

    <!-- Footer -->
    <p class="absolute text-sm text-center text-gray-500 -translate-x-1/2 bottom-6 left-1/2 dark:text-gray-400">
        &copy; {{ date('Y') }} GITA - Geographic Investment Tourism Analytics
    </p>
</div>
@endsection
