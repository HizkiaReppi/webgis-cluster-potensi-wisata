@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Objek Wisata" />

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.objek-wisata.create') }}"
           class="inline-flex items-center px-4 py-2 bg-brand-500 text-white rounded-lg hover:bg-brand-600 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Objek Wisata
        </a>
    </div>

    <div class="mb-4 flex flex-wrap gap-3">
        <select id="filter-kelurahan"
                class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            <option value="">Semua Kelurahan</option>
            @foreach($kelurahans->groupBy(fn ($kel) => $kel->kecamatan?->nama ?? 'Tanpa Kecamatan') as $namaKecamatan => $daftar)
                <optgroup label="{{ $namaKecamatan }}">
                    @foreach($daftar as $kel)
                        <option value="{{ $kel->id }}">{{ $kel->nama }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>

        <select id="filter-kategori"
                class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            <option value="">Semua Kategori</option>
            @foreach($opsiKategori as $nilai)
                <option value="{{ $nilai }}">{{ ucwords(str_replace('_', ' ', $nilai)) }}</option>
            @endforeach
        </select>

        <button type="button" id="reset-filter"
                class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 transition-colors hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700">
            Atur ulang
        </button>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-800">
        <div class="table-container">
            <table class="w-full" id="objek-wisata-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kelurahan</th>
                        <th>Kategori</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const table = $('#objek-wisata-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('admin.objek-wisata.data') }}',
                    type: 'GET',
                    data: function (d) {
                        d.kelurahan_id = $('#filter-kelurahan').val();
                        d.kategori = $('#filter-kategori').val();
                    }
                },
                columns: [
                    { data: null, name: 'row_num', render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }, orderable: false, searchable: false },
                    { data: 'nama', name: 'nama' },
                    { data: 'kelurahan', name: 'kelurahan', orderable: false },
                    { data: 'kategori_label', name: 'kategori', orderable: false },
                    { data: 'latitude', name: 'latitude' },
                    { data: 'longitude', name: 'longitude' },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false },
                ],
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                language: {
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    zeroRecords: "Tidak ada data yang ditemukan",
                    info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                    infoEmpty: "Tidak ada data",
                    search: "Cari:",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    }
                }
            });

            $('#filter-kelurahan, #filter-kategori').on('change', function () {
                table.ajax.reload();
            });

            $('#reset-filter').on('click', function () {
                $('#filter-kelurahan, #filter-kategori').val('');
                table.ajax.reload();
            });
        });
    </script>
@endpush