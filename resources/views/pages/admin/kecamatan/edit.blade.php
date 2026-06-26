@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Kecamatan" breadcrumbItems="[['label' => 'Kecamatan', 'url' => route('admin.kecamatan.index')], ['label' => 'Edit']]" />

    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <form action="{{ route('admin.kecamatan.update', $kecamatan) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="nama" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Nama Kecamatan <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $kecamatan->nama) }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('nama') border-red-500 @enderror"
                       placeholder="Masukkan nama kecamatan" required>
                @error('nama')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.kecamatan.index') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:text-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 transition-colors">
                    Perbarui
                </button>
            </div>
        </form>
    </div>
@endsection