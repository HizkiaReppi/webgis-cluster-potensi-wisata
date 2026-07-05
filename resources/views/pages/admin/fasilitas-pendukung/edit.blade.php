@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Fasilitas Pendukung" breadcrumbItems="[['label' => 'Fasilitas Pendukung', 'url' => route('admin.fasilitas-pendukung.index')], ['label' => 'Edit']]" />

    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <form action="{{ route('admin.fasilitas-pendukung.update', $fasilitasPendukung) }}" method="POST">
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
                            <option value="{{ $kelurahan['id'] }}" {{ old('kelurahan_id', $fasilitasPendukung->kelurahan_id) == $kelurahan['id'] ? 'selected' : '' }}>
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
                        Nama Fasilitas <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $fasilitasPendukung->nama) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('nama') border-red-500 @enderror"
                           placeholder="Masukkan nama fasilitas" required>
                    @error('nama')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="jenis" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Jenis <span class="text-red-500">*</span>
                    </label>
                    <select name="jenis" id="jenis"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('jenis') border-red-500 @enderror"
                            required>
                        <option value="">Pilih Jenis</option>
                        <option value="hotel" {{ old('jenis', $fasilitasPendukung->jenis) == 'hotel' ? 'selected' : '' }}>Hotel</option>
                        <option value="restoran" {{ old('jenis', $fasilitasPendukung->jenis) == 'restoran' ? 'selected' : '' }}>Restoran</option>
                        <option value="cafe" {{ old('jenis', $fasilitasPendukung->jenis) == 'cafe' ? 'selected' : '' }}>Cafe</option>
                        <option value="guest_house" {{ old('jenis', $fasilitasPendukung->jenis) == 'guest_house' ? 'selected' : '' }}>Guest House</option>
                        <option value="homestay" {{ old('jenis', $fasilitasPendukung->jenis) == 'homestay' ? 'selected' : '' }}>Homestay</option>
                    </select>
                    @error('jenis')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kontak" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Kontak
                    </label>
                    <input type="text" name="kontak" id="kontak" value="{{ old('kontak', $fasilitasPendukung->kontak) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('kontak') border-red-500 @enderror"
                           placeholder="Contoh: 081234567890">
                    @error('kontak')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="latitude" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Latitude <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $fasilitasPendukung->latitude) }}"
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
                    <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $fasilitasPendukung->longitude) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('longitude') border-red-500 @enderror"
                           placeholder="Contoh: 124.8415" required>
                    @error('longitude')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="alamat" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Alamat
                </label>
                <textarea name="alamat" id="alamat" rows="3"
                          class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('alamat') border-red-500 @enderror"
                          placeholder="Masukkan alamat lengkap">{{ old('alamat', $fasilitasPendukung->alamat) }}</textarea>
                @error('alamat')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.fasilitas-pendukung.index') }}"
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