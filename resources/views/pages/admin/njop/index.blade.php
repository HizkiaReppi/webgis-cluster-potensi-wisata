@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="NJOP" />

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

    <div class="mb-4 flex justify-end gap-3">
        <a href="{{ route('admin.njop.import') }}"
           class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
            </svg>
            Import Excel
        </a>
        <a href="{{ route('admin.njop.create') }}"
           class="inline-flex items-center px-4 py-2 bg-brand-500 text-white rounded-lg hover:bg-brand-600 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah NJOP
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

        <select id="filter-zona"
                class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            <option value="">Semua Zona</option>
            @foreach($opsiZona as $nilai)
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
            <table class="w-full" id="njop-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelurahan</th>
                        <th>Zona</th>
                        <th>NIR</th>
                        <th>Formatted NIR</th>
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
            const table = $('#njop-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('admin.njop.data') }}',
                    type: 'GET',
                    data: function (d) {
                        d.kelurahan_id = $('#filter-kelurahan').val();
                        d.zona = $('#filter-zona').val();
                    }
                },
                columns: [
                    { data: null, name: 'row_num', render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }, orderable: false, searchable: false },
                    { data: 'kelurahan', name: 'kelurahan', orderable: false },
                    { data: 'zona', name: 'zona' },
                    { data: 'nir', name: 'nir' },
                    { data: 'formatted_nir', name: 'formatted_nir', orderable: false, searchable: false },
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

            $('#filter-kelurahan, #filter-zona').on('change', function () {
                table.ajax.reload();
            });

            $('#reset-filter').on('click', function () {
                $('#filter-kelurahan, #filter-zona').val('');
                table.ajax.reload();
            });
        });
    </script>
@endpush