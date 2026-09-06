<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon & App Icons -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo.png') }}">

    <!-- Default SEO Meta (overridden by page sections) -->
    @section('seo')
        <x-seo.head
            title="{{ $pageTitle ?? 'GITA - Geographic Investment Tourism Analytics' }}"
            description="GITA - Geographic Investment Tourism Analytics. Platform WebGIS untuk analisis potensi investasi pariwisata Kota Tomohon menggunakan K-Means Clustering."
            :og-image="asset('images/logo.png')"
            og-type="website"
        />
        <x-seo.schema />
    @show

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Additional head content -->
    @stack('head')

    <style>
        /* GITA Brand Typography */
        body {
            font-family: 'Inter', sans-serif;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
        }

        /* Brand Colors */
        .brand-primary { color: #2E7D32; }
        .brand-secondary { color: #1565C0; }
        .brand-accent { color: #F9A825; }

        .bg-brand-primary { background-color: #2E7D32; }
        .bg-brand-secondary { background-color: #1565C0; }
        .bg-brand-accent { background-color: #F9A825; }

        .hover\:brand-primary:hover { color: #1B5E20; }
        .hover\:bg-brand-primary:hover { background-color: #1B5E20; }

        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #2E7D32 0%, #1565C0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Hero Gradient - Forest Green to Ocean Blue */
        .hero-gradient {
            background: linear-gradient(135deg, #1B5E20 0%, #2E7D32 25%, #1565C0 75%, #0D47A1 100%);
        }

        /* Card Hover Effect */
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        /* Floating Animation */
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        /* Pulse Slow */
        .animate-pulse-slow {
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        /* Badge Glow */
        .badge-glow {
            animation: glow 2s ease-in-out infinite;
        }

        @keyframes glow {
            0%, 100% { box-shadow: 0 0 5px rgba(46, 125, 50, 0.3); }
            50% { box-shadow: 0 0 20px rgba(46, 125, 50, 0.5); }
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#263238] antialiased">
    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-white/95 backdrop-blur-md border-b border-[#E5E7EB] shadow-sm" role="navigation" aria-label="Main navigation">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group" aria-label="GITA - Kembali ke Beranda">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo GITA" class="h-10 w-10 object-contain transition-transform group-hover:scale-110" width="40" height="40" loading="eager">
                    <div class="flex flex-col leading-tight">
                        <span class="font-bold text-lg tracking-tight text-[#111827]">
                            <span class="text-[#2E7D32]">G</span>ITA
                        </span>
                        <span class="text-[10px] text-[#9CA3AF] -mt-1">Geographic Investment Tourism Analytics</span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="text-sm font-medium hover:text-[#2E7D32] transition-colors {{ request()->routeIs('home') ? 'text-[#2E7D32]' : 'text-[#4B5563]' }}" aria-current="{{ request()->routeIs('home') ? 'page' : 'false' }}">
                        Beranda
                    </a>
                    <a href="{{ route('kelurahan.peringkat') }}" class="text-sm font-medium hover:text-[#2E7D32] transition-colors {{ request()->routeIs('kelurahan.*') ? 'text-[#2E7D32]' : 'text-[#4B5563]' }}" aria-current="{{ request()->routeIs('kelurahan.*') ? 'page' : 'false' }}">
                        Peringkat
                    </a>
                    <a href="{{ route('about') }}" class="text-sm font-medium hover:text-[#2E7D32] transition-colors {{ request()->routeIs('about') ? 'text-[#2E7D32]' : 'text-[#4B5563]' }}" aria-current="{{ request()->routeIs('about') ? 'page' : 'false' }}">
                        Tentang
                    </a>
                    <a href="{{ route('contact') }}" class="text-sm font-medium hover:text-[#2E7D32] transition-colors {{ request()->routeIs('contact') ? 'text-[#2E7D32]' : 'text-[#4B5563]' }}" aria-current="{{ request()->routeIs('contact') ? 'page' : 'false' }}">
                        Kontak
                    </a>
                    <div class="flex items-center gap-3 ml-4 pl-4 border-l border-[#E5E7EB]">
                        <a href="{{ route('webgis') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#2E7D32] hover:bg-[#1B5E20] text-white text-sm font-medium rounded-xl transition-all hover:shadow-lg hover:shadow-[#2E7D32]/25" aria-label="Buka Peta WebGIS">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20" aria-hidden="true">
                                <path d="M3 6l7-2 7 2 4-2v16l-4 2-7-2-7 2V6z" />
                                <line x1="10" y1="4" x2="10" y2="20" />
                                <line x1="17" y1="6" x2="17" y2="22" />
                            </svg>
                            Peta
                        </a>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 text-[#4B5563] hover:text-[#2E7D32] transition-colors" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobile-menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-data="{ mobileMenuOpen: false }" x-show="mobileMenuOpen" x-transition id="mobile-menu" class="md:hidden bg-white border-t border-[#E5E7EB]" role="menu">
            <div class="px-4 py-4 space-y-3">
                <a href="{{ route('home') }}" class="block py-2 text-sm font-medium text-[#4B5563] hover:text-[#2E7D32]" role="menuitem">Beranda</a>
                <a href="{{ route('kelurahan.peringkat') }}" class="block py-2 text-sm font-medium text-[#4B5563] hover:text-[#2E7D32]" role="menuitem">Peringkat</a>
                <a href="{{ route('about') }}" class="block py-2 text-sm font-medium text-[#4B5563] hover:text-[#2E7D32]" role="menuitem">Tentang</a>
                <a href="{{ route('contact') }}" class="block py-2 text-sm font-medium text-[#4B5563] hover:text-[#2E7D32]" role="menuitem">Kontak</a>
                <div class="pt-3 border-t border-[#E5E7EB]">
                    <a href="{{ route('webgis') }}" class="block w-full py-2.5 text-center bg-[#2E7D32] hover:bg-[#1B5E20] text-white text-sm font-medium rounded-xl transition-colors" role="menuitem">
                        Peta
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16" role="main" id="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#111827] text-white" role="contentinfo">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <!-- Brand -->
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo GITA" class="h-12 w-12 object-contain" width="48" height="48" loading="lazy">
                        <div>
                            <span class="font-bold text-xl">
                                <span class="text-[#2E7D32]">G</span>ITA
                            </span>
                            <p class="text-[10px] text-[#9CA3AF] -mt-1">Geographic Investment Tourism Analytics</p>
                        </div>
                    </div>
                    <p class="text-[#9CA3AF] text-sm max-w-md leading-relaxed mb-6">
                        Empowering Tourism Investment Through Geospatial Intelligence. Platform analitik geospasial untuk menganalisis potensi investasi pariwisata menggunakan K-Means Clustering.
                    </p>
                    <!-- Social Links -->
                    <div class="flex gap-3">
                        <a href="#" class="w-9 h-9 bg-white/10 hover:bg-[#2E7D32] rounded-lg flex items-center justify-center transition-colors" aria-label="Twitter">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-9 h-9 bg-white/10 hover:bg-[#2E7D32] rounded-lg flex items-center justify-center transition-colors" aria-label="LinkedIn">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-9 h-9 bg-white/10 hover:bg-[#2E7D32] rounded-lg flex items-center justify-center transition-colors" aria-label="Instagram">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="font-semibold text-white mb-4">Menu</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('home') }}" class="text-[#9CA3AF] hover:text-[#2E7D32] transition-colors">Beranda</a></li>
                        <li><a href="{{ route('about') }}" class="text-[#9CA3AF] hover:text-[#2E7D32] transition-colors">Tentang</a></li>
                        <li><a href="{{ route('contact') }}" class="text-[#9CA3AF] hover:text-[#2E7D32] transition-colors">Kontak</a></li>
                        <li><a href="{{ route('webgis') }}" class="text-[#9CA3AF] hover:text-[#2E7D32] transition-colors">WebGIS</a></li>
                        <li><a href="{{ route('kelurahan.peringkat') }}" class="text-[#9CA3AF] hover:text-[#2E7D32] transition-colors">Peringkat Kelurahan</a></li>
                        <li><a href="{{ route('kelurahan.bandingkan') }}" class="text-[#9CA3AF] hover:text-[#2E7D32] transition-colors">Bandingkan Kelurahan</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-semibold text-white mb-4">Kontak</h4>
                    <ul class="space-y-3 text-sm text-[#9CA3AF]">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#2E7D32] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>Kota Tomohon, Sulawesi Utara, Indonesia</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-[#2E7D32] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <a href="mailto:info@gita.tomohon.go.id" class="hover:text-[#2E7D32] transition-colors">info@gita.tomohon.go.id</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-[#2E7D32] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span>(0431) 321-001</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="mt-12 pt-8 border-t border-[#374151]">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-sm text-[#9CA3AF]">
                        &copy; {{ date('Y') }} GITA. Empowering Tourism Investment Through Geospatial Intelligence.
                    </p>
                    <div class="flex items-center gap-6 text-sm">
                        <a href="{{ route('privacy-policy') }}" class="text-[#9CA3AF] hover:text-[#2E7D32] transition-colors">Kebijakan Privasi</a>
                        <a href="{{ route('terms-of-service') }}" class="text-[#9CA3AF] hover:text-[#2E7D32] transition-colors">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Skip to Content Link -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-[#2E7D32] focus:text-white focus:rounded-lg">
        Skip to main content
    </a>

    @stack('scripts')
</body>
</html>
