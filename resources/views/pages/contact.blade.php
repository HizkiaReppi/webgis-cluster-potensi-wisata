@extends('layouts.public')

@section('title', 'Hubungi Kami')

@section('seo')
    <x-seo.head
        title="Hubungi Kami - GITA Geographic Investment Tourism Analytics"
        description="Hubungi tim GITA untuk informasi investasi pariwisata Kota Tomohon. Konsultasi gratis untuk investor dan pemerintah daerah. Email, telepon, dan lokasi kantor."
        keywords="kontak GITA, hubungi kami, informasi investasi pariwisata Tomohon, konsultasi investasi wisata, pemerintah Kota Tomohon, Dinas Pariwisata Tomohon"
        :og-image="asset('images/logo.png')"
        og-type="website"
        twitter-card="summary"
    />
    <x-seo.schema />
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-gradient relative overflow-hidden py-24 md:py-32">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-0 w-full h-full opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-[#2E7D32]/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-[#1565C0]/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full mb-6">
            <span class="w-2 h-2 bg-[#F9A825] rounded-full animate-pulse"></span>
            <span class="text-sm text-white/90 font-medium">Get in Touch</span>
        </div>

        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 font-['Poppins']">
            Hubungi <span class="text-[#F9A825]">Kami</span>
        </h1>
        <p class="text-xl text-white/80 max-w-3xl mx-auto">
            Punya pertanyaan atau butuh bantuan? Jangan ragu untuk menghubungi kami. Tim kami siap membantu Anda.
        </p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-20 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-5 gap-16">
            <!-- Contact Form -->
            <div class="lg:col-span-3">
                <div class="bg-white rounded-3xl p-8 md:p-10 border border-[#E5E7EB] shadow-sm">
                    <h2 class="text-2xl font-bold text-[#111827] mb-2 font-['Poppins']">
                        Kirim Pesan
                    </h2>
                    <p class="text-[#4B5563] mb-8">
                        Isi formulir di bawah ini dan kami akan segera menghubungi Anda.
                    </p>

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                        @csrf

                        @if(session('success'))
                            <div class="p-4 mb-6 bg-green-50 border border-green-200 rounded-xl">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                                </div>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="p-4 mb-6 bg-red-50 border border-red-200 rounded-xl">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-[#E53935] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-sm font-semibold text-[#E53935]">Pesan belum terkirim</p>
                                        <ul class="mt-1 space-y-0.5 text-sm text-[#4B5563]">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Kolom umpan anti-spam: disembunyikan dari pengguna, hanya bot yang mengisinya. --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-[#111827] mb-2">Nama Lengkap</label>
                            <input type="text" id="name" name="name" required value="{{ old('name') }}"
                                   class="w-full px-4 py-3.5 rounded-xl border bg-white text-[#111827] focus:ring-2 focus:ring-[#2E7D32] focus:border-transparent transition-all placeholder:text-[#9CA3AF] @error('name') border-[#E53935] @else border-[#E5E7EB] @enderror"
                                   placeholder="Masukkan nama lengkap Anda">
                            @error('name')<p class="mt-1.5 text-xs text-[#E53935]">{{ $message }}</p>@enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-[#111827] mb-2">Alamat Email</label>
                            <input type="email" id="email" name="email" required value="{{ old('email') }}"
                                   class="w-full px-4 py-3.5 rounded-xl border bg-white text-[#111827] focus:ring-2 focus:ring-[#2E7D32] focus:border-transparent transition-all placeholder:text-[#9CA3AF] @error('email') border-[#E53935] @else border-[#E5E7EB] @enderror"
                                   placeholder="nama@email.com">
                            @error('email')<p class="mt-1.5 text-xs text-[#E53935]">{{ $message }}</p>@enderror
                        </div>

                        <!-- Subject -->
                        <div>
                            <label for="subject" class="block text-sm font-medium text-[#111827] mb-2">Subjek</label>
                            <select id="subject" name="subject" required
                                    class="w-full px-4 py-3.5 rounded-xl border bg-white text-[#111827] focus:ring-2 focus:ring-[#2E7D32] focus:border-transparent transition-all @error('subject') border-[#E53935] @else border-[#E5E7EB] @enderror">
                                <option value="">Pilih subjek</option>
                                @foreach(\App\Models\ContactMessage::subjekOptions() as $nilai => $label)
                                    <option value="{{ $nilai }}" @selected(old('subject') === $nilai)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('subject')<p class="mt-1.5 text-xs text-[#E53935]">{{ $message }}</p>@enderror
                        </div>

                        <!-- Message -->
                        <div>
                            <label for="message" class="block text-sm font-medium text-[#111827] mb-2">Pesan</label>
                            <textarea id="message" name="message" rows="5" required
                                      class="w-full px-4 py-3.5 rounded-xl border bg-white text-[#111827] focus:ring-2 focus:ring-[#2E7D32] focus:border-transparent transition-all resize-none placeholder:text-[#9CA3AF] @error('message') border-[#E53935] @else border-[#E5E7EB] @enderror"
                                      placeholder="Tulis pesan Anda di sini...">{{ old('message') }}</textarea>
                            @error('message')<p class="mt-1.5 text-xs text-[#E53935]">{{ $message }}</p>@enderror
                        </div>

                        <!-- Submit -->
                        <button type="submit"
                                class="w-full px-8 py-4 bg-[#2E7D32] hover:bg-[#1B5E20] text-white font-semibold rounded-xl transition-all hover:shadow-lg hover:shadow-[#2E7D32]/25 flex items-center justify-center gap-2 group">
                            <span>Kirim Pesan</span>
                            <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="lg:col-span-2 space-y-8">
                <div>
                    <h2 class="text-2xl font-bold text-[#111827] mb-6 font-['Poppins']">
                        Informasi Kontak
                    </h2>

                    <div class="space-y-6">
                        <!-- Address -->
                        <div class="flex items-start gap-4 p-4 bg-white rounded-2xl border border-[#E5E7EB]">
                            <div class="w-12 h-12 bg-[#E8F5E9] rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-[#111827] mb-1">Alamat</h3>
                                <p class="text-[#4B5563] text-sm">
                                    Pemerintah Kota Tomohon<br>
                                    Jl. Taman Celebes No. 1<br>
                                    Tomohon, Sulawesi Utara 95442
                                </p>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="flex items-start gap-4 p-4 bg-white rounded-2xl border border-[#E5E7EB]">
                            <div class="w-12 h-12 bg-[#E3F2FD] rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-[#1565C0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-[#111827] mb-1">Telepon</h3>
                                <p class="text-[#4B5563] text-sm">
                                    (0431) 321-001<br>
                                    (0431) 321-002
                                </p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start gap-4 p-4 bg-white rounded-2xl border border-[#E5E7EB]">
                            <div class="w-12 h-12 bg-[#FFF8E1] rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-[#F9A825]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-[#111827] mb-1">Email</h3>
                                <p class="text-[#4B5563] text-sm">
                                    info@gita.tomohon.go.id<br>
                                    pemkot@tomohon.go.id
                                </p>
                            </div>
                        </div>

                        <!-- Hours -->
                        <div class="flex items-start gap-4 p-4 bg-white rounded-2xl border border-[#E5E7EB]">
                            <div class="w-12 h-12 bg-[#E8F5E9] rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-[#111827] mb-1">Jam Operasional</h3>
                                <p class="text-[#4B5563] text-sm">
                                    Senin - Jumat: 08:00 - 16:00 WITA<br>
                                    Sabtu - Minggu: Tutup
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="pt-6">
                    <h3 class="font-semibold text-[#111827] mb-4">Ikuti Kami</h3>
                    <div class="flex gap-3">
                        <a href="#" class="w-11 h-11 bg-white border border-[#E5E7EB] hover:border-[#2E7D32] hover:bg-[#E8F5E9] rounded-xl flex items-center justify-center transition-all">
                            <svg class="w-5 h-5 text-[#4B5563] hover:text-[#2E7D32]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-11 h-11 bg-white border border-[#E5E7EB] hover:border-[#1565C0] hover:bg-[#E3F2FD] rounded-xl flex items-center justify-center transition-all">
                            <svg class="w-5 h-5 text-[#4B5563] hover:text-[#1565C0]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-11 h-11 bg-white border border-[#E5E7EB] hover:border-[#E53935] hover:bg-[#FFEBEE] rounded-xl flex items-center justify-center transition-all">
                            <svg class="w-5 h-5 text-[#4B5563] hover:text-[#E53935]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-11 h-11 bg-white border border-[#E5E7EB] hover:border-[#E53935] hover:bg-[#FFEBEE] rounded-xl flex items-center justify-center transition-all">
                            <svg class="w-5 h-5 text-[#4B5563] hover:text-[#E53935]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="pb-20 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl p-8 border border-[#E5E7EB] shadow-sm">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-[#E8F5E9] rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-[#111827] font-['Poppins']">Lokasi Kami</h2>
                    <p class="text-sm text-[#4B5563]">Jl. Taman Celebes No. 1, Tomohon, Sulawesi Utara</p>
                </div>
            </div>
            <div class="rounded-2xl overflow-hidden h-80 md:h-96 bg-[#E5E7EB]">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31910.25479898741!2d124.79!3d1.34!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x328774d1c1f1c1c1%3A0x1c1c1c1c1c1c1c1c!2sTomohon%2C%20Kota%20Tomohon%2C%20Sulawesi%20Utara!5e0!3m2!1sen!2sid!4v1620000000000!5m2!1sen!2sid"
                    width="100%"
                    height="100%"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    class="grayscale hover:grayscale-0 transition-all duration-500">
                </iframe>
            </div>
        </div>
    </div>
</section>
@endsection
