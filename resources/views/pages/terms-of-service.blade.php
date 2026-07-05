@extends('layouts.public')

@section('title', 'Syarat dan Ketentuan')

@section('seo')
    <x-seo.head
        title="Syarat dan Ketentuan - GITA Geographic Investment Tourism Analytics"
        description="Syarat dan ketentuan penggunaan platform GITA - Geographic Investment Tourism Analytics. Pelajari aturan dan kebijakan penggunaan layanan kami."
        keywords="syarat dan ketentuan GITA, ketentuan penggunaan, aturan platform, kebijakan layanan, terms of service"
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
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <span class="text-sm text-white/90 font-medium">Legal</span>
        </div>

        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 font-['Poppins']">
            Syarat dan <span class="text-[#F9A825]">Ketentuan</span>
        </h1>
        <p class="text-xl text-white/80 max-w-3xl mx-auto">
            Harap baca syarat dan ketentuan ini dengan seksama sebelum menggunakan platform GITA.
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
            <p class="text-sm text-[#6B7280] mt-2">
                Dengan mengakses dan menggunakan platform GITA, Anda mengakui telah membaca, memahami, dan setuju untuk terikat oleh syarat dan ketentuan ini.
            </p>
        </div>

        <!-- Table of Contents -->
        <div class="bg-[#F8FAFC] rounded-2xl p-6 mb-10 border border-[#E5E7EB]">
            <h2 class="text-lg font-bold text-[#111827] mb-4 font-['Poppins']">Daftar Isi</h2>
            <nav class="space-y-2">
                <a href="#definisi" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">01</span>
                    <span class="text-sm">Definisi</span>
                </a>
                <a href="#layanan" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">02</span>
                    <span class="text-sm">Deskripsi Layanan</span>
                </a>
                <a href="#penggunaan" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">03</span>
                    <span class="text-sm">Syarat Penggunaan</span>
                </a>
                <a href="#akun" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">04</span>
                    <span class="text-sm">Akun Pengguna</span>
                </a>
                <a href="#kekayaan-intelektual" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">05</span>
                    <span class="text-sm">Kekayaan Intelektual</span>
                </a>
                <a href="#batasan-tanggung-jawab" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">06</span>
                    <span class="text-sm">Batasan Tanggung Jawab</span>
                </a>
                <a href="#kepatuhan-hukum" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">07</span>
                    <span class="text-sm">Kepatuhan Hukum</span>
                </a>
                <a href="#penyelesaian-sengketa" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">08</span>
                    <span class="text-sm">Penyelesaian Sengketa</span>
                </a>
                <a href="#perubahan-syarat" class="flex items-center gap-2 text-[#2E7D32] hover:text-[#1B5E20] transition-colors">
                    <span class="text-xs font-medium bg-[#E8F5E9] px-2 py-1 rounded">09</span>
                    <span class="text-sm">Perubahan Syarat</span>
                </a>
            </nav>
        </div>

        <!-- Section 1 -->
        <div id="definisi" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#E8F5E9] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#2E7D32]">01</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Definisi</h2>
            </div>
            <div class="pl-13 space-y-3 text-[#4B5563]">
                <p><strong>"Platform GITA"</strong> adalah situs web dan aplikasi yang beroperasi di https://gita.tomohon.go.id yang menyediakan layanan analitik geospasial untuk potensi investasi pariwisata.</p>
                <p><strong>"Pengguna"</strong> adalah individu atau entitas yang mengakses atau menggunakan Platform GITA.</p>
                <p><strong>"Data"</strong> mencakup semua informasi, konten, materi, dan data lainnya yang diinput, diupload, atau diproses melalui Platform GITA.</p>
                <p><strong>"Kami" atau "Penyelenggara"</strong> adalah Pemerintah Kota Tomohon sebagai pihak yang mengelola Platform GITA.</p>
            </div>
        </div>

        <!-- Section 2 -->
        <div id="layanan" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#E3F2FD] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#1565C0]">02</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Deskripsi Layanan</h2>
            </div>
            <div class="pl-13 space-y-3 text-[#4B5563]">
                <p>Platform GITA menyediakan layanan berikut:</p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Visualisasi data geospasial melalui WebGIS</li>
                    <li>Analisis clustering potensi investasi pariwisata menggunakan algoritma K-Means</li>
                    <li>Dashboard interaktif dengan visualisasi data</li>
                    <li>Laporan dan export data (Excel, PDF)</li>
                    <li>Manajemen data master untuk administrator</li>
                </ul>
                <p class="mt-4">Kami berhak mengubah, menangguhkan, atau menghentikan layanan atau bagian mana pun dari layanan sewaktu-waktu.</p>
            </div>
        </div>

        <!-- Section 3 -->
        <div id="penggunaan" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#FFF8E1] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#F9A825]">03</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Syarat Penggunaan</h2>
            </div>
            <div class="pl-13 space-y-4 text-[#4B5563]">
                <p><strong>Anda agree untuk:</strong></p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Menggunakan platform sesuai hukum dan peraturan yang berlaku</li>
                    <li>Tidak menggunakan layanan untuk tujuan ilegal atau tidak sah</li>
                    <li>Tidak mencoba mengakses sistem dengan cara yang tidak diotorisasi</li>
                    <li>Tidak mengganggu atau merusak infrastruktur platform</li>
                    <li>Menjaga kerahasiaan informasi akun Anda</li>
                    <li>Melaporkan jika terjadi penggunaan tidak sah atau pelanggaran keamanan</li>
                </ul>
                <p class="mt-4"><strong>Anda dilarang untuk:</strong></p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Mengupload konten berbahaya atau malware</li>
                    <li>Mengumpulkan data pengguna lain tanpa izin</li>
                    <li>Melakukan spam atau aktivitas yang mengganggu</li>
                    <li>Mengklaim kepemilikan data yang bukan milik Anda</li>
                    <li>Menggunakan robot, spider, atau alat otomatis lainnya tanpa izin</li>
                </ul>
            </div>
        </div>

        <!-- Section 4 -->
        <div id="akun" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#E8F5E9] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#2E7D32]">04</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Akun Pengguna</h2>
            </div>
            <div class="pl-13 space-y-3 text-[#4B5563]">
                <p>Beberapa fitur platform memerlukan akun pengguna:</p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li><strong>Registrasi:</strong> Anda harus memberikan informasi yang akurat dan lengkap</li>
                    <li><strong>Kata Sandi:</strong> Bertanggung jawab untuk menjaga kerahasiaan kata sandi</li>
                    <li><strong>Akses:</strong> Kami dapat membatasi atau menonaktifkan akun yang melanggar syarat</li>
                    <li><strong>Investor:</strong> Akun investor bersifat read-only untuk melihat data dan laporan</li>
                    <li><strong>Admin:</strong> Akses penuh untuk mengelola data master (hanya untuk admin yang ditunjuk)</li>
                </ul>
            </div>
        </div>

        <!-- Section 5 -->
        <div id="kekayaan-intelektual" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#E3F2FD] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#1565C0]">05</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Kekayaan Intelektual</h2>
            </div>
            <div class="pl-13 space-y-3 text-[#4B5563]">
                <p><strong>Hak Kami:</strong></p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Platform GITA, termasuk namun tidak terbatas pada desain, logo, konten, dan kode</li>
                    <li>Data clustering dan hasil analisis yang dihasilkan oleh sistem</li>
                    <li>Merek dagang "GITA" dan "Geographic Investment Tourism Analytics"</li>
                </ul>
                <p class="mt-4"><strong>Penggunaan Data:</strong></p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Data yang Anda input tetap menjadi milik Anda</li>
                    <li>Dengan menggunakan platform, Anda memberikan lisensi untuk menggunakan data tersebut untuk operasi platform</li>
                    <li>Anda bertanggung jawab memastikan Anda memiliki hak untuk membagikan data yang diinput</li>
                </ul>
            </div>
        </div>

        <!-- Section 6 -->
        <div id="batasan-tanggung-jawab" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#FFF8E1] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#F9A825]">06</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Batasan Tanggung Jawab</h2>
            </div>
            <div class="pl-13 space-y-3 text-[#4B5563]">
                <p><strong>Disclaimer:</strong></p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Platform GITA disediakan "sebagaimana adanya" tanpa jaminan apapun</li>
                    <li>Hasil clustering dan analisis bersifat informatif, bukan rekomendasi investasi</li>
                    <li>Kami tidak menjamin ketersediaan, keakuratan, atau kelengkapan data</li>
                    <li>Pengguna bertanggung jawab untuk memverifikasi informasi sebelum pengambilan keputusan</li>
                </ul>
                <p class="mt-4"><strong> Pembatasan:</strong></p>
                <p>Sejauh diizinkan hukum yang berlaku, kami tidak bertanggung jawab atas:</p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Kerugian tidak langsung, insidental, atau konsekuensial</li>
                    <li>Kerugian akibat penggunaan atau ketidakmampuan menggunakan platform</li>
                    <li>Kesalahan atau kelalaian pengguna</li>
                    <li>Gangguan layanan yang tidak dapat kami kendalikan</li>
                </ul>
            </div>
        </div>

        <!-- Section 7 -->
        <div id="kepatuhan-hukum" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#E8F5E9] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#2E7D32]">07</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Kepatuhan Hukum</h2>
            </div>
            <div class="pl-13 space-y-3 text-[#4B5563]">
                <p>Anda setuju untuk:</p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Mematuhi semua hukum dan peraturan yang berlaku di Indonesia</li>
                    <li>Mematuhi peraturan tentang perlindungan data pribadi (UU PDP)</li>
                    <li>Tidak menggunakan platform untuk aktivitas yang melanggar hukum</li>
                    <li>Bertanggung jawab atas semua aktivitas yang terjadi di bawah akun Anda</li>
                </ul>
                <div class="mt-6 p-4 bg-[#E3F2FD] rounded-xl border border-[#1565C0]/20">
                    <p class="text-sm text-[#1565C0]">
                        <strong>Catatan:</strong> Platform ini dikelola oleh Pemerintah Kota Tomohon dan tunduk pada peraturan perundang-undangan Republik Indonesia.
                    </p>
                </div>
            </div>
        </div>

        <!-- Section 8 -->
        <div id="penyelesaian-sengketa" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#E3F2FD] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#1565C0]">08</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Penyelesaian Sengketa</h2>
            </div>
            <div class="pl-13 space-y-3 text-[#4B5563]">
                <p>Jika terjadi sengketa terkait penggunaan platform:</p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Kedua belah pihak akan berusaha menyelesaikan secara musyawarah</li>
                    <li>Sengketa akan diselesaikan di Pengadilan Negeri Tomohon</li>
                    <li>Hukum yang berlaku adalah hukum Republik Indonesia</li>
                </ul>
            </div>
        </div>

        <!-- Section 9 -->
        <div id="perubahan-syarat" class="mb-12 scroll-mt-20">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-[#FFF8E1] rounded-xl flex items-center justify-center">
                    <span class="text-sm font-bold text-[#F9A825]">09</span>
                </div>
                <h2 class="text-2xl font-bold text-[#111827] font-['Poppins']">Perubahan Syarat</h2>
            </div>
            <div class="pl-13 space-y-3 text-[#4B5563]">
                <p>Kami berhak mengubah syarat dan ketentuan ini sewaktu-waktu:</p>
                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>Perubahan akan diumumkan melalui platform dan/atau email</li>
                    <li>Pengguna bertanggung jawab untuk reviewing syarat secara berkala</li>
                    <li>Kelanjutan penggunaan setelah perubahan berarti persetujuan terhadap syarat baru</li>
                    <li>Jika tidak setuju dengan perubahan, pengguna dapat berhenti menggunakan platform</li>
                </ul>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-12 pt-8 border-t border-[#E5E7EB] text-center text-sm text-[#6B7280]">
            <p>Jika Anda memiliki pertanyaan tentang syarat dan ketentuan ini, silakan hubungi kami.</p>
            <p class="mt-2">
                <a href="{{ route('contact') }}" class="text-[#2E7D32] hover:underline">Hubungi Kami</a> |
                <a href="{{ route('privacy-policy') }}" class="text-[#2E7D32] hover:underline">Kebijakan Privasi</a>
            </p>
        </div>
    </div>
</section>
@endsection
