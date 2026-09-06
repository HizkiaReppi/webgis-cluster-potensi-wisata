@extends('layouts.public')

@section('title', 'Peringkat Kelurahan')

@section('seo')
    <x-seo.head
        title="Peringkat Potensi Investasi 44 Kelurahan - Kota Tomohon"
        description="Peringkat lengkap potensi investasi pariwisata seluruh kelurahan di Kota Tomohon berdasarkan nilai lahan, daya tarik wisata, kesiapan fasilitas, dan aksesibilitas. Dilengkapi skor kelayakan dan hasil clustering K-Means."
        keywords="peringkat kelurahan Tomohon, potensi investasi Tomohon, ranking wisata Tomohon, skor kelayakan investasi, K-Means clustering Tomohon"
        :og-image="asset('images/logo.png')"
        og-type="website"
        twitter-card="summary_large_image"
    />
    <x-seo.schema />
@endsection

@section('content')
    <section class="border-b border-[#E5E7EB] bg-[#F8FAFC]">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
            <nav class="mb-4 flex items-center gap-1.5 text-xs text-[#9CA3AF]" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[#2E7D32]">Beranda</a>
                <span>/</span>
                <span class="font-medium text-[#4B5563]">Peringkat Kelurahan</span>
            </nav>

            <h1 class="font-poppins text-3xl font-bold text-[#111827] sm:text-4xl">
                Peringkat Potensi Investasi
            </h1>
            <p class="mt-2 max-w-3xl leading-relaxed text-[#4B5563]">
                Seluruh {{ count($peringkat) }} kelurahan di Kota Tomohon diurutkan berdasarkan skor kelayakan
                investasi, yang menggabungkan hasil clustering K-Means dengan empat indikator dasar.
                Klik nama kelurahan untuk membaca profil lengkapnya.
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8"
         x-data="tabelPeringkat()">

        {{-- Penyaring --}}
        <div class="mb-5 flex flex-wrap items-center gap-3">
            <div class="relative min-w-[14rem] flex-1">
                <input type="search" x-model="cari" placeholder="Cari kelurahan atau kecamatan..."
                       class="w-full rounded-xl border border-[#E5E7EB] bg-white py-2.5 pr-4 pl-9 text-sm text-[#111827] transition-all focus:border-transparent focus:ring-2 focus:ring-[#2E7D32] placeholder:text-[#9CA3AF]">
                <svg class="absolute top-3 left-3 h-4 w-4 text-[#9CA3AF]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>

            <select x-model="filterPotensi"
                    class="rounded-xl border border-[#E5E7EB] bg-white px-3 py-2.5 text-sm text-[#111827]">
                <option value="">Semua Potensi</option>
                <option value="tinggi">Potensi Tinggi</option>
                <option value="sedang">Potensi Sedang</option>
                <option value="rendah">Potensi Rendah</option>
            </select>

            <select x-model="filterKecamatan"
                    class="rounded-xl border border-[#E5E7EB] bg-white px-3 py-2.5 text-sm text-[#111827]">
                <option value="">Semua Kecamatan</option>
                <template x-for="kec in daftarKecamatan" :key="kec">
                    <option :value="kec" x-text="kec"></option>
                </template>
            </select>

            <span class="text-xs text-[#9CA3AF]">
                <span x-text="terlihat.length"></span> dari {{ count($peringkat) }} kelurahan
            </span>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto rounded-2xl border border-[#E5E7EB] bg-white">
            <table class="w-full min-w-[56rem] text-sm">
                <thead class="border-b border-[#E5E7EB] bg-[#F8FAFC]">
                    <tr>
                        @foreach([
                            ['kunci' => 'peringkat', 'label' => '#', 'kelas' => 'w-14'],
                            ['kunci' => 'nama', 'label' => 'Kelurahan', 'kelas' => ''],
                            ['kunci' => 'kecamatan', 'label' => 'Kecamatan', 'kelas' => ''],
                            ['kunci' => 'skor_total', 'label' => 'Skor', 'kelas' => 'text-right'],
                            ['kunci' => 'potensi', 'label' => 'Potensi', 'kelas' => ''],
                            ['kunci' => 'nilai_lahan', 'label' => 'Nilai Lahan', 'kelas' => 'text-right'],
                            ['kunci' => 'daya_tarik', 'label' => 'Daya Tarik', 'kelas' => 'text-right'],
                            ['kunci' => 'kesiapan_fasilitas', 'label' => 'Fasilitas', 'kelas' => 'text-right'],
                            ['kunci' => 'aksesibilitas', 'label' => 'Akses', 'kelas' => 'text-right'],
                        ] as $kolom)
                            <th class="px-3 py-3 text-left text-xs font-semibold text-[#4B5563] {{ $kolom['kelas'] }}">
                                <button @click="urutkan('{{ $kolom['kunci'] }}')"
                                        class="inline-flex items-center gap-1 transition-colors hover:text-[#2E7D32]">
                                    {{ $kolom['label'] }}
                                    <span x-show="kunciUrut === '{{ $kolom['kunci'] }}'" class="text-[#2E7D32]">
                                        <span x-text="arahUrut === 'asc' ? '↑' : '↓'"></span>
                                    </span>
                                </button>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB]">
                    <template x-for="baris in terlihat" :key="baris.id">
                        <tr class="transition-colors hover:bg-[#F8FAFC]">
                            <td class="px-3 py-3 font-mono text-xs text-[#9CA3AF]" x-text="baris.peringkat"></td>
                            <td class="px-3 py-3">
                                <a :href="'/kelurahan/' + baris.slug"
                                   class="font-semibold text-[#111827] transition-colors hover:text-[#2E7D32]"
                                   x-text="baris.nama"></a>
                                <span class="ml-1.5 rounded px-1 py-0.5 text-[10px] font-bold text-white"
                                      :style="'background:' + baris.warna" x-text="baris.grade"></span>
                            </td>
                            <td class="px-3 py-3 text-[#4B5563]" x-text="baris.kecamatan"></td>
                            <td class="px-3 py-3 text-right">
                                <span class="font-mono font-bold" :style="'color:' + baris.warna" x-text="baris.skor_total"></span>
                            </td>
                            <td class="px-3 py-3">
                                <span class="rounded-full px-2 py-0.5 text-[11px] font-medium"
                                      :class="{
                                          'bg-red-100 text-red-700': baris.potensi === 'tinggi',
                                          'bg-yellow-100 text-yellow-700': baris.potensi === 'sedang',
                                          'bg-green-100 text-green-700': baris.potensi === 'rendah',
                                          'bg-gray-100 text-gray-600': !baris.potensi
                                      }"
                                      x-text="baris.potensi_label"></span>
                            </td>
                            <td class="px-3 py-3 text-right font-mono text-xs text-[#4B5563]" x-text="baris.indikator.nilai_lahan"></td>
                            <td class="px-3 py-3 text-right font-mono text-xs text-[#4B5563]" x-text="baris.indikator.daya_tarik"></td>
                            <td class="px-3 py-3 text-right font-mono text-xs text-[#4B5563]" x-text="baris.indikator.kesiapan_fasilitas"></td>
                            <td class="px-3 py-3 text-right font-mono text-xs text-[#4B5563]" x-text="baris.indikator.aksesibilitas"></td>
                        </tr>
                    </template>
                    <tr x-show="!terlihat.length">
                        <td colspan="9" class="px-3 py-10 text-center text-sm text-[#9CA3AF]">
                            Tidak ada kelurahan yang cocok dengan penyaring.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p class="mt-5 rounded-xl bg-[#F8FAFC] p-4 text-xs leading-relaxed text-[#9CA3AF]">
            Skor indikator dihitung dengan normalisasi Min-Max terhadap seluruh kelurahan di Kota Tomohon,
            metode yang sama dengan proses clustering. Skor kelayakan menggabungkan hasil klaster K-Means
            dengan indeks komposit keempat indikator tersebut.
        </p>
    </div>
@endsection

@push('scripts')
    <script>
        function tabelPeringkat() {
            return {
                semua: @json($peringkat),
                cari: '',
                filterPotensi: '',
                filterKecamatan: '',
                kunciUrut: 'peringkat',
                arahUrut: 'asc',

                get daftarKecamatan() {
                    return [...new Set(this.semua.map((b) => b.kecamatan))].filter(Boolean).sort();
                },

                get terlihat() {
                    const kata = this.cari.trim().toLowerCase();

                    let hasil = this.semua.filter((b) => {
                        const cocokKata = !kata
                            || (b.nama ?? '').toLowerCase().includes(kata)
                            || (b.kecamatan ?? '').toLowerCase().includes(kata);
                        const cocokPotensi = !this.filterPotensi || b.potensi === this.filterPotensi;
                        const cocokKecamatan = !this.filterKecamatan || b.kecamatan === this.filterKecamatan;

                        return cocokKata && cocokPotensi && cocokKecamatan;
                    });

                    const kunci = this.kunciUrut;
                    const arah = this.arahUrut === 'asc' ? 1 : -1;

                    // Kolom indikator berada satu tingkat lebih dalam.
                    const ambil = (baris) => (baris.indikator && kunci in baris.indikator)
                        ? baris.indikator[kunci]
                        : baris[kunci];

                    return hasil.sort((a, b) => {
                        const x = ambil(a);
                        const y = ambil(b);

                        if (typeof x === 'number' && typeof y === 'number') {
                            return (x - y) * arah;
                        }

                        return String(x ?? '').localeCompare(String(y ?? ''), 'id') * arah;
                    });
                },

                urutkan(kunci) {
                    if (this.kunciUrut === kunci) {
                        this.arahUrut = this.arahUrut === 'asc' ? 'desc' : 'asc';
                        return;
                    }

                    this.kunciUrut = kunci;
                    // Kolom angka lebih berguna dibaca dari nilai tertinggi.
                    this.arahUrut = ['peringkat', 'nama', 'kecamatan', 'potensi'].includes(kunci) ? 'asc' : 'desc';
                },
            };
        }
    </script>
@endpush
