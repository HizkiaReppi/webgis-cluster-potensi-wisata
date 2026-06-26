@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Kelurahan" breadcrumbItems="[['label' => 'Kelurahan', 'url' => route('admin.kelurahan.index')], ['label' => 'Edit']]" />

    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <form action="{{ route('admin.kelurahan.update', $kelurahan) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="kecamatan_id" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Kecamatan <span class="text-red-500">*</span>
                    </label>
                    <select name="kecamatan_id" id="kecamatan_id"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white" required>
                        <option value="">Pilih Kecamatan</option>
                        @foreach($kecamatans as $kecamatan)
                            <option value="{{ $kecamatan->id }}" {{ old('kecamatan_id', $kelurahan->kecamatan_id) == $kecamatan->id ? 'selected' : '' }}>
                                {{ $kecamatan->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="nama" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Nama Kelurahan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $kelurahan->nama) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white" required>
                </div>

                <div>
                    <label for="latitude" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Latitude</label>
                    <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $kelurahan->latitude) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>

                <div>
                    <label for="longitude" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Longitude</label>
                    <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $kelurahan->longitude) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>
            </div>

            <div class="mb-4">
                <label for="polygon_geojson" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Polygon GeoJSON</label>
                <textarea name="polygon_geojson" id="polygon_geojson" rows="4"
                          class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">{{ old('polygon_geojson', $kelurahan->polygon_geojson ? json_encode($kelurahan->polygon_geojson) : '') }}</textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.kelurahan.index') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:text-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600">Batal</a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600">Perbarui</button>
            </div>
        </form>
    </div>
@endsection