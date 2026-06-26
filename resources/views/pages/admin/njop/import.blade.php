@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Import NJOP" breadcrumbItems="[['label' => 'NJOP', 'url' => route('admin.njop.index')], ['label' => 'Import']]" />

    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <form action="{{ route('admin.njop.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="file" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                    File Excel <span class="text-red-500">*</span>
                </label>
                <input type="file" name="file" id="file" accept=".xlsx,.xls,.csv"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('file') border-red-500 @enderror"
                       required>
                @error('file')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                    Format yang didukung: .xlsx, .xls, .csv
                </p>
            </div>

            <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg dark:bg-blue-900/20 dark:border-blue-800">
                <h4 class="font-medium text-blue-800 dark:text-blue-300 mb-2">Format File Excel:</h4>
                <ul class="text-sm text-blue-700 dark:text-blue-400 list-disc list-inside space-y-1">
                    <li>Kolom A: kelurahan_id</li>
                    <li>Kolom B: zona (Komersial/Residential/Industri)</li>
                    <li>Kolom C: nir</li>
                </ul>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.njop.index') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:text-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 transition-colors">
                    Import
                </button>
            </div>
        </form>
    </div>
@endsection