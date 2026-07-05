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

    <title>{{ $title ?? 'Login' }} | GITA Admin</title>

    <style>
        [x-cloak] { display: none !important; }
    </style>
    <meta name="title" content="{{ $title ?? 'Login' }} | GITA Admin">
    <meta name="description" content="Halaman login administrator GITA - Geographic Investment Tourism Analytics untuk pengelolaan data potensi investasi pariwisata Kota Tomohon.">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            const theme = savedTheme || systemTheme;
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
                document.body.classList.add('dark');
            }
        })();
    </script>
</head>

<body x-data="{ 'loaded': true }" class="h-full bg-gray-50 dark:bg-gray-900 antialiased">

    <div class="min-h-screen flex flex-col justify-center">
        @yield('content')
    </div>

</body>

</html>
