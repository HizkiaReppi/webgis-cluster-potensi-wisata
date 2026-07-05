@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Aksesibilitas" breadcrumbItems="[['label' => 'Aksesibilitas', 'url' => route('admin.aksesibilitas.index')], ['label' => 'Edit']]" />

    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <form action="{{ route('admin.aksesibilitas.update', $aksesibilitas) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="kelurahan_id" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Kelurahan <span class="text-red-500">*</span>
                </label>
                <select name="kelurahan_id" id="kelurahan_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('kelurahan_id') border-red-500 @enderror"
                        required>
                    <option value="">Pilih Kelurahan</option>
                    @foreach($kelurahans as $kelurahan)
                        <option value="{{ $kelurahan['id'] }}" {{ old('kelurahan_id', $aksesibilitas->kelurahan_id) == $kelurahan['id'] ? 'selected' : '' }}>
                            {{ $kelurahan['nama'] }}
                        </option>
                    @endforeach
                </select>
                @error('kelurahan_id')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="panjang_jalan_km" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Panjang Jalan (KM) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="panjang_jalan_km" id="panjang_jalan_km" value="{{ old('panjang_jalan_km', $aksesibilitas->panjang_jalan_km) }}" step="0.01"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('panjang_jalan_km') border-red-500 @enderror"
                           placeholder="Masukkan panjang jalan dalam kilometer" required>
                    @error('panjang_jalan_km')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kondisi" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Kondisi <span class="text-red-500">*</span>
                    </label>
                    <select name="kondisi" id="kondisi"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('kondisi') border-red-500 @enderror"
                            required>
                        <option value="">Pilih Kondisi</option>
                        <option value="baik" {{ old('kondisi', $aksesibilitas->kondisi) == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="sedang" {{ old('kondisi', $aksesibilitas->kondisi) == 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="rusak" {{ old('kondisi', $aksesibilitas->kondisi) == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>
                    @error('kondisi')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="keterangan" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Keterangan
                </label>
                <textarea name="keterangan" id="keterangan" rows="4"
                          class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white @error('keterangan') border-red-500 @enderror"
                          placeholder="Masukkan keterangan tambahan">{{ old('keterangan', $aksesibilitas->keterangan) }}</textarea>
                @error('keterangan')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.aksesibilitas.index') }}"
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