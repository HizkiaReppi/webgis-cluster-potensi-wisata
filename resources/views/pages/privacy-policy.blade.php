@extends('layouts.public')

@section('title', 'Kebijakan Privasi')

@section('seo')
    <x-seo.head
        title="Kebijakan Privasi - GITA Geographic Investment Tourism Analytics"
        description="Kebijakan privasi GITA - Geographic Investment Tourism Analytics. Pelajari bagaimana kami mengumpulkan, menggunakan, dan melindungi data pribadi Anda."
        keywords="kebijakan privasi GITA, privasi, perlindungan data, keamanan informasi, data pribadi"
        :og-image="asset('images/logo.png')"
        og-type="website"
        twitter-card="summary"
    />
    <x-seo.schema />
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-gradient relative overflow-hidden py-20 md:py-28">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-0 w-full h-full opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-[#2E7D32]/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-[#1565C0]/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full mb-6">
            <svg class="w-4 h-4 text-[#F9A825]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
            <span class="text-sm text-white/90 font-medium">Legal</span>
        </div>

        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 font-['Poppins']">
            Kebijakan <span class="text-[#F9A825]">Privasi</span>
        </h1>
        <p class="text-xl text-white/80 max-w-3xl mx-auto">
            Kami sangat menghargai privasi Anda. Kebijakan ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi pribadi Anda.
        </p>
    </div>
</section>

<!-- Content Section -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Last Updated -->
        <div class="mb-8 pb-8 border-b border-[#E5E7EB]">
            <p class="text-sm text-[#6B7280]">
                <strong>Terakhir diperbarui:</strong> 6 Juli 2026
            </p>
        </div>

        <!-- Table of Contents -->
        <div class="bg-[#F8FAFC] rounded-2xl p-6 mb-10 border border-[#E5E7EB]">
            <h2 class="text-lg font-bold text-[#111827] mb-4 font-['Poppins']">Daftar Isi</h2>
            <nav class="space-y-2">
                <a href="#informasi-yang-kami-kumpulkan" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">01</span>
                    <span class="text-sm">Informasi yang Kami Kumpulkan</span>
                </a>
                <a href="#penggunaan-informasi" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">02</span>
                    <span class="text-sm">Penggunaan Informasi</span>
                </a>
                <a href="#perlindungan-data" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">03</span>
                    <span class="text-sm">Perlindungan Data</span>
                </a>
                <a href="#hak-anda" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">04</span>
                    <span class="text-sm">Hak Anda</span>
                </a>
                <a href="#cookie" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">05</span>
                    <span class="text-sm">Cookie dan Teknologi Pelacakan</span>
                </a>
                <a href="#perubahan-kebijakan" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">06</span>
                    <span class="text-sm">Perubahan Kebijakan</span>
                </a>
                <a href="#kontak" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">07</span>
                    <span class="text-sm">Hubungi Kami</span>
                </a>
            </nav>
        </div>

        <!-- Section 1 -->
        <div id="informasi-yang-kami-kumpulkan" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#E8F5E9] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#2E7D32]">01</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Informasi yang Kami Kumpulkan</h2>
            </div>
            <div class="pl-13 space-y-4 text-[#4B5563]">
                <p>Kami mengumpulkan informasi dengan cara berikut:</p>
                <h3 class="font-semibold text-[#111827] mt-6">Informasi yang Anda Berikan:</h3>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Data formulir kontak (nama, email, subjek, pesan)</li>
                    <li>Informasi akun pengguna (jika Anda mendaftar)</li>
                    <li>Data yang Anda kirimkan untuk analisis clustering</li>
                </ul>
                <h3 class="font-semibold text-[#111827] mt-6">Informasi yang Dikumpulkan Otomatis:</h3>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Alamat IP dan jenis browser</li>
                    <li>Halaman yang dikunjungi dan waktu akses</li>
                    <li>Cookie dan data sesi</li>
                    <li>Data geolokasi (jika diizinkan)</li>
                </ul>
            </div>
        </div>

        <!-- Section 2 -->
        <div id="penggunaan-informasi" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#E3F2FD] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#1565C0]">02</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Penggunaan Informasi</h2>
            </div>
            <div class="pl-13 space-y-4 text-[#4B5563]">
                <p>Kami menggunakan informasi yang dikumpulkan untuk:</p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Menyediakan dan meningkatkan layanan platform GITA</li>
                    <li>Memproses dan menganalisis data clustering investasi pariwisata</li>
                    <li>Merespons pertanyaan dan permintaan dari pengguna</li>
                    <li>Mengirim informasi terkait layanan (dengan persetujuan)</li>
                    <li>Menganalisis tren penggunaan untuk pengembangan platform</li>
                    <li>Memenuhi kewajiban hukum dan peraturan</li>
                </ul>
            </div>
        </div>

        <!-- Section 3 -->
        <div id="perlindungan-data" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#FFF8E1] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#F9A825]">03</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Perlindungan Data</h2>
            </div>
            <div class="pl-13 space-y-4 text-[#4B5563]">
                <p>Kami berkomitmen untuk melindungi data Anda dengan:</p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Penggunaan enkripsi SSL/TLS untuk transmisi data</li>
                    <li>Penyimpanan data di server yang aman</li>
                    <li>Pembatasan akses data hanya untuk personel yang berwenang</li>
                    <li>Penerapan prosedur keamanan IT terbaik</li>
                    <li>Pemantauan dan pembaruan keamanan secara berkala</li>
                </ul>
                <div class="mt-6 p-4 bg-[#E8F5E9] rounded-xl border border-[#2E7D32]/20">
                    <p class="text-sm text-[#2E7D32]">
                        <strong>Catatan:</strong> Meskipun kami berusaha maksimal melindungi data Anda, tidak ada metode transmisi atau penyimpanan internet yang 100% aman. Kami tidak dapat menjamin keamanan absolut.
                    </p>
                </div>
            </div>
        </div>

        <!-- Section 4 -->
        <div id="hak-anda" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#E8F5E9] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#2E7D32]">04</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Hak Anda</h2>
            </div>
            <div class="pl-13 space-y-4 text-[#4B5563]">
                <p>Sesuai dengan peraturan perlindungan data yang berlaku, Anda memiliki hak untuk:</p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li><strong>Akses</strong> - Meminta salinan data pribadi Anda</li>
                    <li><strong>Koreksi</strong> - Meminta perbaikan data yang tidak akurat</li>
                    <li><strong>Hapus</strong> - Meminta penghapusan data pribadi Anda</li>
                    <li><strong>Batasi</strong> - Meminta pembatasan pemrosesan data</li>
                    <li><strong>Portabilitas</strong> - Meminta transfer data ke pihak lain</li>
                    <li><strong>Keberatan</strong> - Menolak pemrosesan data tertentu</li>
                </ul>
                <p class="mt-4">Untuk menggunakan hak-hak ini, silakan hubungi kami melalui kontak yang tersedia.</p>
            </div>
        </div>

        <!-- Section 5 -->
        <div id="cookie" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#E3F2FD] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#1565C0]">05</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Cookie dan Teknologi Pelacakan</h2>
            </div>
            <div class="pl-13 space-y-4 text-[#4B5563]">
                <p>Platform kami menggunakan cookie dan teknologi serupa untuk:</p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Memastikan fungsi dasar platform</li>
                    <li>Mengingat preferensi pengguna</li>
                    <li>Menganalisis traffic dan tren penggunaan</li>
                    <li>Menyediakan konten yang relevan</li>
                </ul>
                <p class="mt-4">Anda dapat mengatur browser untuk memblokir atau menghapus cookie. Namun, beberapa fitur platform mungkin tidak berfungsi dengan baik tanpa cookie.</p>
            </div>
        </div>

        <!-- Section 6 -->
        <div id="perubahan-kebijakan" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#FFF8E1] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#F9A825]">06</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Perubahan Kebijakan</h2>
            </div>
            <div class="pl-13 space-y-4 text-[#4B5563]">
                <p>Kami dapat memperbarui kebijakan privasi ini dari waktu ke waktu. Perubahan akan diumumkan melalui:</p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Pengumuman di platform GITA</li>
                    <li>Email kepada pengguna terdaftar</li>
                    <li> pembaruan tanggal "Terakhir diperbarui" di halaman ini</li>
                </ul>
                <p class="mt-4">Kami encourage Anda untuk reviewing kebijakan ini secara berkala untuk stay informed tentang bagaimana kami melindungi informasi Anda.</p>
            </div>
        </div>

        <!-- Section 7 -->
        <div id="kontak" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#E8F5E9] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#2E7D32]">07</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Hubungi Kami</h2>
            </div>
            <div class="pl-13 space-y-4 text-[#4B5563]">
                <p>Jika Anda memiliki pertanyaan tentang kebijakan privasi ini, silakan hubungi kami:</p>
                <div class="bg-[#F8FAFC] rounded-xl p-6 border border-[#E5E7EB] mt-4">
                    <p class="mb-2"><strong>Pemerintah Kota Tomohon</strong></p>
                    <p>Jl. Taman Celebes No. 1<br>Tomohon, Sulawesi Utara 95442</p>
                    <p class="mt-2">Email: <a href="mailto:info@gita.tomohon.go.id" class="text-[#2E7D32] hover:underline">info@gita.tomohon.go.id</a></p>
                    <p>Telepon: (0431) 321-001</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
