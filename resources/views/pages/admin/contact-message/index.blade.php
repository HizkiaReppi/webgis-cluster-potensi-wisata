@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Pesan Masuk" />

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

    <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-800">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Pesan</p>
            <p class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $totalCount }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-800">
            <p class="text-sm text-gray-500 dark:text-gray-400">Belum Dibaca</p>
            <p class="mt-1 text-2xl font-bold {{ $unreadCount > 0 ? 'text-brand-500' : 'text-gray-800 dark:text-white' }}">
                {{ $unreadCount }}
            </p>
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-800">
        <div class="table-container">
            <table class="w-full" id="contact-message-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Status</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Subjek</th>
                        <th>Diterima</th>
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
            $('#contact-message-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('admin.contact-message.data') }}',
                    type: 'GET'
                },
                columns: [
                    { data: null, name: 'row_num', render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }, orderable: false, searchable: false },
                    { data: 'status', name: 'status', orderable: false, searchable: false, render: function(data) {
                        return data === 'baru'
                            ? '<span class="px-2 py-1 rounded-full text-xs font-medium bg-brand-100 text-brand-700 dark:bg-brand-500/20 dark:text-brand-400">Baru</span>'
                            : '<span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">Dibaca</span>';
                    }},
                    { data: 'nama', name: 'nama' },
                    { data: 'email', name: 'email' },
                    { data: 'subjek_label', name: 'subjek_label', orderable: false },
                    { data: 'diterima', name: 'created_at' },
                    { data: null, name: 'actions', orderable: false, searchable: false, render: function(data, type, row) {
                        return `<a href="/admin/pesan/${row.id}" class="text-brand-500 hover:text-brand-600 font-medium">Baca</a>`;
                    }},
                ],
                order: [[5, 'desc']],
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                language: {
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    zeroRecords: "Belum ada pesan yang masuk",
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
        });
    </script>
@endpush
