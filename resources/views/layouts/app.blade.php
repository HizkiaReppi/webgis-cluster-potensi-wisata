<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#2E7D32">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo.png') }}">

    <title>{{ $pageTitle ?? 'Dashboard' }} | GITA Admin</title>
    <meta name="title" content="{{ $pageTitle ?? 'Dashboard' }} | GITA Admin">
    <meta name="description" content="Dashboard Admin GITA - Geographic Investment Tourism Analytics untuk mengelola data potensi investasi pariwisata Kota Tomohon.">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Custom DataTables Styles for Tailwind -->
    <style>
        /* DataTables container responsive wrapper */
        .dataTables_wrapper {
            padding: 1rem;
        }
        .dataTables_filter {
            margin-bottom: 1rem;
        }
        .dataTables_filter input {
            padding: 0.5rem 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            margin-left: 0.5rem;
            background: white;
            color: #111827;
        }
        .dark .dataTables_filter input {
            background: #1f2937;
            border-color: #374151;
            color: #f9fafb;
        }
        .dataTables_length {
            margin-bottom: 1rem;
        }
        .dataTables_length select {
            padding: 0.5rem 2rem 0.5rem 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            background: white;
            color: #111827;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            appearance: none;
        }
        .dark .dataTables_length select {
            background-color: #1f2937;
            border-color: #374151;
            color: #f9fafb;
        }
        .dataTables_info {
            color: #6b7280;
            padding: 0.75rem 0;
        }
        .dark .dataTables_info {
            color: #9ca3af;
        }
        .dataTables_paginate {
            padding: 0.75rem 0;
        }
        .dataTables_paginate .paginate_button {
            padding: 0.5rem 0.75rem;
            margin: 0 0.25rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            color: #374151;
            background: white;
            cursor: pointer;
        }
        .dark .dataTables_paginate .paginate_button {
            border-color: #374151;
            color: #d1d5db;
            background: #1f2937;
        }
        .dataTables_paginate .paginate_button:hover {
            background: #f3f4f6;
        }
        .dark .dataTables_paginate .paginate_button:hover {
            background: #374151;
        }
        .dataTables_paginate .paginate_button.current {
            background: #2563eb;
            border-color: #2563eb;
            color: white;
        }
        .dataTables_paginate .paginate_button.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Table styles */
        table.dataTable {
            border-collapse: collapse !important;
            width: 100% !important;
        }
        table.dataTable thead th {
            background: #f9fafb;
            color: #374151;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.75rem 1.25rem !important;
            border-bottom: 2px solid #e5e7eb !important;
        }
        .dark table.dataTable thead th {
            background: #1f2937;
            color: #d1d5db;
            border-bottom-color: #374151 !important;
        }
        table.dataTable tbody td {
            padding: 0.875rem 1.25rem !important;
            color: #374151;
            border-bottom: 1px solid #f3f4f6;
        }
        .dark table.dataTable tbody td {
            color: #d1d5db;
            border-bottom-color: #1f2937;
        }
        table.dataTable tbody tr:hover {
            background: #f9fafb;
        }
        .dark table.dataTable tbody tr:hover {
            background: #1f2937;
        }
        table.dataTable tbody tr:last-child td {
            border-bottom: none;
        }

        /* Processing indicator */
        .dataTables_processing {
            background: rgba(255,255,255,0.9);
            padding: 1rem;
            border-radius: 0.5rem;
            color: #374151;
        }
        .dark .dataTables_processing {
            background: rgba(31,41,55,0.9);
            color: #d1d5db;
        }

        /* Responsive table wrapper */
        .table-container {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- jQuery (required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Alpine.js -->
    {{-- <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script> --}}

    <!-- Theme Store -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('theme', {
                init() {
                    const savedTheme = localStorage.getItem('theme');
                    const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' :
                        'light';
                    this.theme = savedTheme || systemTheme;
                    this.updateTheme();
                },
                theme: 'light',
                toggle() {
                    this.theme = this.theme === 'light' ? 'dark' : 'light';
                    localStorage.setItem('theme', this.theme);
                    this.updateTheme();
                },
                updateTheme() {
                    const html = document.documentElement;
                    const body = document.body;
                    if (this.theme === 'dark') {
                        html.classList.add('dark');
                        body.classList.add('dark', 'bg-gray-900');
                    } else {
                        html.classList.remove('dark');
                        body.classList.remove('dark', 'bg-gray-900');
                    }
                }
            });

            Alpine.store('sidebar', {
                // Initialize based on screen size
                isExpanded: window.innerWidth >= 1280, // true for desktop, false for mobile
                isMobileOpen: false,
                isHovered: false,

                toggleExpanded() {
                    this.isExpanded = !this.isExpanded;
                    // When toggling desktop sidebar, ensure mobile menu is closed
                    this.isMobileOpen = false;
                },

                toggleMobileOpen() {
                    this.isMobileOpen = !this.isMobileOpen;
                    // Don't modify isExpanded when toggling mobile menu
                },

                setMobileOpen(val) {
                    this.isMobileOpen = val;
                },

                setHovered(val) {
                    // Only allow hover effects on desktop when sidebar is collapsed
                    if (window.innerWidth >= 1280 && !this.isExpanded) {
                        this.isHovered = val;
                    }
                }
            });
        });
    </script>

    <!-- Apply dark mode immediately to prevent flash -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            const theme = savedTheme || systemTheme;
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
                document.body.classList.add('dark', 'bg-gray-900');
            } else {
                document.documentElement.classList.remove('dark');
                document.body.classList.remove('dark', 'bg-gray-900');
            }
        })();
    </script>
    
</head>

<body
    x-data="{ 'loaded': true}"
    x-init="$store.sidebar.isExpanded = window.innerWidth >= 1280;
    const checkMobile = () => {
        if (window.innerWidth < 1280) {
            $store.sidebar.setMobileOpen(false);
            $store.sidebar.isExpanded = false;
        } else {
            $store.sidebar.isMobileOpen = false;
            $store.sidebar.isExpanded = true;
        }
    };
    window.addEventListener('resize', checkMobile);">

    {{-- preloader --}}
    <x-common.preloader/>
    {{-- preloader end --}}

    <div class="min-h-screen xl:flex">
        @include('layouts.sidebar')

        <div class="flex-1 transition-all duration-300 ease-in-out"
            :class="{
                'xl:ml-[290px]': $store.sidebar.isExpanded || $store.sidebar.isHovered,
                'xl:ml-[90px]': !$store.sidebar.isExpanded && !$store.sidebar.isHovered,
                'ml-0': $store.sidebar.isMobileOpen
            }">
            <!-- app header start -->
            @include('layouts.app-header')
            <!-- app header end -->
            <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
                @yield('content')
            </div>
        </div>

    </div>

    <!-- Global Confirmation Modal -->
    <div x-data="{ show: false, title: '', message: '', onConfirm: null, type: 'warning' }"
         @open-confirm.window="show = true; title = $event.detail.title; message = $event.detail.message; onConfirm = $event.detail.onConfirm; type = $event.detail.type || 'warning'"
         @close-confirm.window="show = false"
         @keydown.escape.window="show = false">

        <div x-show="show" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
             @click="show = false">
            <div x-show="show" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                 class="w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-2xl overflow-hidden"
                 @click.stop>
                <!-- Icon -->
                <div class="px-6 pt-8 pb-4 text-center">
                    <template x-if="type === 'danger'">
                        <div class="w-16 h-16 mx-auto bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                    </template>
                    <template x-if="type === 'warning'">
                        <div class="w-16 h-16 mx-auto bg-amber-100 dark:bg-amber-900/30 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </template>
                    <template x-if="type === 'success'">
                        <div class="w-16 h-16 mx-auto bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </template>
                </div>

                <!-- Content -->
                <div class="px-6 pb-6 text-center">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white" x-text="title"></h3>
                    <p class="text-gray-600 dark:text-gray-400 mt-2" x-text="message"></p>
                </div>

                <!-- Actions -->
                <div class="px-6 pb-6 flex gap-3">
                    <button @click="show = false"
                            class="flex-1 px-4 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors font-medium">
                        Batal
                    </button>
                    <button @click="show = false; if(onConfirm) onConfirm()"
                            class="flex-1 px-4 py-2.5 rounded-xl text-white font-medium shadow-lg transition-all"
                            :class="{
                                'bg-red-500 hover:bg-red-600': type === 'danger',
                                'bg-amber-500 hover:bg-amber-600': type === 'warning',
                                'bg-green-500 hover:bg-green-600': type === 'success'
                            }">
                        Ya, Lanjutkan
                    </button>
                </div>
            </div>
        </div>
    </div>

</body>

@stack('scripts')

</html>
