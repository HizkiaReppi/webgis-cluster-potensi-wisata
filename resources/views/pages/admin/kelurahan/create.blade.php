@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Kelurahan" breadcrumbItems="[['label' => 'Kelurahan', 'url' => route('admin.kelurahan.index')], ['label' => 'Tambah']]" />

    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <form action="{{ route('admin.kelurahan.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="kecamatan_id" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Kecamatan <span class="text-red-500">*</span>
                    </label>
                    <select name="kecamatan_id" id="kecamatan_id"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('kecamatan_id') border-red-500 @enderror" required>
                        <option value="">Pilih Kecamatan</option>
                        @foreach($kecamatans as $kecamatan)
                            <option value="{{ $kecamatan->id }}" {{ old('kecamatan_id') == $kecamatan->id ? 'selected' : '' }}>
                                {{ $kecamatan->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('kecamatan_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Nama Kelurahan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama') }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('nama') border-red-500 @enderror"
                           placeholder="Masukkan nama kelurahan" required>
                    @error('nama')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="latitude" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Latitude</label>
                    <input type="text" name="latitude" id="latitude" value="{{ old('latitude') }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                           placeholder="Contoh: 1.4474">
                </div>

                <div>
                    <label for="longitude" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Longitude</label>
                    <input type="text" name="longitude" id="longitude" value="{{ old('longitude') }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                           placeholder="Contoh: 124.8321">
                </div>
            </div>

            <div class="mb-4">
                <label for="polygon_geojson" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Polygon GeoJSON</label>
                <textarea name="polygon_geojson" id="polygon_geojson" rows="4"
                          class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('polygon_geojson') border-red-500 @enderror"
                          placeholder='{"type": "Polygon", "coordinates": [[[124.83, 1.35], ...]]}'>{{ old('polygon_geojson') }}</textarea>
                @error('polygon_geojson')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.kelurahan.index') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:text-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600">Batal</a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600">Simpan</button>
            </div>
        </form>
    </div>
@endsection