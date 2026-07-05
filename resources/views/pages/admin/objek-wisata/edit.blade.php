@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Objek Wisata" breadcrumbItems="[['label' => 'Objek Wisata', 'url' => route('admin.objek-wisata.index')], ['label' => 'Edit']]" />

    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <form action="{{ route('admin.objek-wisata.update', $objekWisata) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="kelurahan_id" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Kelurahan <span class="text-red-500">*</span>
                    </label>
                    <select name="kelurahan_id" id="kelurahan_id"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('kelurahan_id') border-red-500 @enderror"
                            required>
                        <option value="">Pilih Kelurahan</option>
                        @foreach($kelurahans as $kelurahan)
                            <option value="{{ $kelurahan['id'] }}" {{ old('kelurahan_id', $objekWisata->kelurahan_id) == $kelurahan['id'] ? 'selected' : '' }}>
                                {{ $kelurahan['nama'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('kelurahan_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Nama Objek Wisata <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $objekWisata->nama) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('nama') border-red-500 @enderror"
                           placeholder="Masukkan nama objek wisata" required>
                    @error('nama')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="kategori" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select name="kategori" id="kategori"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('kategori') border-red-500 @enderror"
                            required>
                        <option value="">Pilih Kategori</option>
                        <option value="alam" {{ old('kategori', $objekWisata->kategori) == 'alam' ? 'selected' : '' }}>Alam</option>
                        <option value="budaya" {{ old('kategori', $objekWisata->kategori) == 'budaya' ? 'selected' : '' }}>Budaya</option>
                        <option value="religious" {{ old('kategori', $objekWisata->kategori) == 'religious' ? 'selected' : '' }}>Religious</option>
                        <option value="rekreasi" {{ old('kategori', $objekWisata->kategori) == 'rekreasi' ? 'selected' : '' }}>Rekreasi</option>
                    </select>
                    @error('kategori')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="gambar" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Gambar
                    </label>
                    @if($objekWisata->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $objekWisata->gambar) }}" alt="{{ $objekWisata->nama }}"
                                 class="w-32 h-32 object-cover rounded-lg">
                        </div>
                    @endif
                    <input type="file" name="gambar" id="gambar" accept="image/*"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('gambar') border-red-500 @enderror">
                    @error('gambar')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="latitude" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Latitude <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $objekWisata->latitude) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('latitude') border-red-500 @enderror"
                           placeholder="Contoh: 1.4471" required>
                    @error('latitude')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="longitude" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Longitude <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $objekWisata->longitude) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('longitude') border-red-500 @enderror"
                           placeholder="Contoh: 124.8415" required>
                    @error('longitude')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="deskripsi" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Deskripsi
                </label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                          class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('deskripsi') border-red-500 @enderror"
                          placeholder="Masukkan deskripsi objek wisata">{{ old('deskripsi', $objekWisata->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.objek-wisata.index') }}"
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