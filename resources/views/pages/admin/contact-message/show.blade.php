@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Detail Pesan" />

    <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-800">
        <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-700">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">{{ $pesan->subjek_label }}</h3>
                    <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                        Diterima {{ $pesan->created_at?->translatedFormat('d F Y, H:i') }} WITA
                    </p>
                </div>
                <a href="{{ route('admin.contact-message.index') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 transition-colors hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <div class="space-y-4 p-6">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-medium tracking-wide text-gray-500 uppercase dark:text-gray-400">Pengirim</p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">{{ $pesan->nama }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium tracking-wide text-gray-500 uppercase dark:text-gray-400">Email</p>
                    <p class="mt-1">
                        <a href="mailto:{{ $pesan->email }}" class="font-medium text-brand-500 hover:text-brand-600">
                            {{ $pesan->email }}
                        </a>
                    </p>
                </div>
            </div>

            <div>
                <p class="mb-2 text-xs font-medium tracking-wide text-gray-500 uppercase dark:text-gray-400">Pesan</p>
                <div class="rounded-lg bg-gray-50 p-4 text-sm leading-relaxed whitespace-pre-line text-gray-700 dark:bg-gray-900 dark:text-gray-300">{{ $pesan->pesan }}</div>
            </div>

            @if($pesan->ip_address)
                <p class="text-xs text-gray-400">Dikirim dari IP {{ $pesan->ip_address }}</p>
            @endif
        </div>

        <div class="flex flex-wrap gap-3 border-t border-gray-100 px-6 py-4 dark:border-gray-700">
            <a href="mailto:{{ $pesan->email }}?subject=Re: {{ urlencode($pesan->subjek_label) }}"
               class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-brand-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                Balas via Email
            </a>

            <form action="{{ route('admin.contact-message.destroy', $pesan) }}" method="POST"
                  onsubmit="return confirm('Hapus pesan ini secara permanen?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-red-500 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Hapus
                </button>
            </form>
        </div>
    </div>
@endsection
