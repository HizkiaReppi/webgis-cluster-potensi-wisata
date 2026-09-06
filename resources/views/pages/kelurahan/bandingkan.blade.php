@extends('layouts.public')

@section('title', 'Bandingkan Kelurahan')

@section('seo')
    <x-seo.head
        title="Bandingkan Potensi Investasi Antar Kelurahan - Kota Tomohon"
        description="Bandingkan hingga empat kelurahan di Kota Tomohon secara berdampingan: skor kelayakan investasi, nilai lahan, daya tarik wisata, kesiapan fasilitas, aksesibilitas, dan rekomendasi sektor usaha."
        keywords="bandingkan kelurahan Tomohon, perbandingan investasi Tomohon, analisis kelurahan Tomohon"
        :og-image="asset('images/logo.png')"
        og-type="website"
    />
    <x-seo.schema />
@endsection

@section('content')
    <section class="border-b border-[#E5E7EB] bg-[#F8FAFC]">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
            <nav class="mb-4 flex items-center gap-1.5 text-xs text-[#9CA3AF]" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[#2E7D32]">Beranda</a>
                <span>/</span>
                <a href="{{ route('kelurahan.peringkat') }}" class="hover:text-[#2E7D32]">Peringkat Kelurahan</a>
                <span>/</span>
                <span class="font-medium text-[#4B5563]">Bandingkan</span>
            </nav>

            <h1 class="font-poppins text-3xl font-bold text-[#111827] sm:text-4xl">Bandingkan Kelurahan</h1>
            <p class="mt-2 max-w-3xl leading-relaxed text-[#4B5563]">
                Pilih 2 sampai {{ $maksimum }} kelurahan untuk dibandingkan berdampingan.
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8" x-data="pemilihBanding()">

        {{-- Pemilih --}}
        <form method="GET" action="{{ route('kelurahan.bandingkan') }}" class="mb-8 rounded-2xl border border-[#E5E7EB] bg-white p-5">
            <input type="hidden" name="kelurahan" :value="terpilih.join(',')">

            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-sm font-semibold text-[#111827]">
                    Kelurahan Terpilih (<span x-text="terpilih.length"></span>/{{ $maksimum }})
                </h2>
                <button type="submit" :disabled="terpilih.length < 2"
                        class="rounded-xl bg-[#2E7D32] px-4 py-2 text-sm font-semibold text-white transition-all hover:bg-[#1B5E20] disabled:cursor-not-allowed disabled:opacity-40">
                    Bandingkan
                </button>
            </div>

            <div class="mt-3 flex flex-wrap gap-2" x-show="terpilih.length">
                <template x-for="slug in terpilih" :key="slug">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E8F5E9] px-3 py-1 text-xs font-medium text-[#2E7D32]">
                        <span x-text="namaDari(slug)"></span>
                        <button type="button" @click="hapus(slug)" class="text-[#2E7D32] hover:text-[#1B5E20]" aria-label="Hapus">&times;</button>
                    </span>
                </template>
            </div>

            <div class="mt-4">
                <input type="search" x-model="cari" placeholder="Cari kelurahan untuk ditambahkan..."
                       class="w-full rounded-xl border border-[#E5E7EB] px-4 py-2.5 text-sm focus:border-transparent focus:ring-2 focus:ring-[#2E7D32]">

                <div class="mt-2 max-h-52 overflow-y-auto rounded-xl border border-[#E5E7EB]" x-show="cari.length > 0">
                    <template x-for="item in hasilCari" :key="item.slug">
                        <button type="button" @click="tambah(item.slug)"
                                :disabled="terpilih.includes(item.slug) || terpilih.length >= {{ $maksimum }}"
                                class="flex w-full items-center justify-between border-b border-[#E5E7EB] px-3 py-2 text-left text-sm transition-colors last:border-0 hover:bg-[#F8FAFC] disabled:opacity-40">
                            <span>
                                <span class="font-medium text-[#111827]" x-text="item.nama"></span>
                                <span class="ml-1 text-xs text-[#9CA3AF]" x-text="item.kecamatan"></span>
                            </span>
                            <span class="text-xs text-[#2E7D32]" x-show="!terpilih.includes(item.slug)">Tambah</span>
                            <span class="text-xs text-[#9CA3AF]" x-show="terpilih.includes(item.slug)">Terpilih</span>
                        </button>
                    </template>
                    <p x-show="!hasilCari.length" class="px-3 py-3 text-sm text-[#9CA3AF]">Tidak ditemukan.</p>
                </div>
            </div>
        </form>

        @if(count($terpilih) < 2)
            <div class="rounded-2xl border border-dashed border-[#E5E7EB] p-12 text-center">
                <p class="text-sm text-[#9CA3AF]">
                    Pilih minimal dua kelurahan di atas, lalu tekan <strong>Bandingkan</strong>.
                </p>
            </div>
        @else
            @php
                $kolom = 'grid-cols-' . min(count($terpilih), 4);
            @endphp

            {{-- Kartu ringkas --}}
            <div class="mb-6 overflow-x-auto">
                <div class="grid gap-4" style="grid-template-columns: repeat({{ count($terpilih) }}, minmax(15rem, 1fr));">
                    @foreach($terpilih as $item)
                        <div class="rounded-2xl border border-[#E5E7EB] bg-white p-5 text-center">
                            <a href="{{ route('kelurahan.show', $item['kelurahan']['slug']) }}"
                               class="font-poppins font-bold text-[#111827] hover:text-[#2E7D32]">
                                {{ $item['kelurahan']['nama'] }}
                            </a>
                            <p class="text-xs text-[#9CA3AF]">{{ $item['kelurahan']['kecamatan'] }}</p>

                            <div class="relative mx-auto mt-4 h-20 w-20">
                                <div class="h-20 w-20 rounded-full"
                                     style="background: conic-gradient({{ $item['skor']['warna'] }} {{ $item['skor']['total'] * 3.6 }}deg, #F1F5F9 0deg)"></div>
                                <div class="absolute inset-[7px] flex flex-col items-center justify-center rounded-full bg-white">
                                    <span class="font-mono text-lg font-bold" style="color: {{ $item['skor']['warna'] }}">{{ $item['skor']['total'] }}</span>
                                </div>
                            </div>

                            <p class="mt-2 text-sm font-bold" style="color: {{ $item['skor']['warna'] }}">Grade {{ $item['skor']['grade'] }}</p>
                            <span class="mt-1 inline-block rounded-full px-2 py-0.5 text-[11px] font-semibold text-white"
                                  style="background: {{ $item['klaster']['warna'] }}">
                                Potensi {{ $item['klaster']['label'] }}
                            </span>
                            <p class="mt-2 text-xs text-[#9CA3AF]">
                                Peringkat {{ $item['skor']['peringkat'] }} dari {{ $item['skor']['dari'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tabel perbandingan --}}
            @php
                $barisBanding = [
                    ['label' => 'Skor Kelayakan', 'ambil' => fn ($d) => $d['skor']['total'], 'sorot' => 'maks'],
                    ['label' => 'Nilai Lahan (skor)', 'ambil' => fn ($d) => collect($d['indikator'])->firstWhere('kode', 'nilai_lahan')['skor'], 'sorot' => 'maks'],
                    ['label' => 'Daya Tarik Wisata (skor)', 'ambil' => fn ($d) => collect($d['indikator'])->firstWhere('kode', 'daya_tarik')['skor'], 'sorot' => 'maks'],
                    ['label' => 'Kesiapan Fasilitas (skor)', 'ambil' => fn ($d) => collect($d['indikator'])->firstWhere('kode', 'kesiapan_fasilitas')['skor'], 'sorot' => 'maks'],
                    ['label' => 'Aksesibilitas (skor)', 'ambil' => fn ($d) => collect($d['indikator'])->firstWhere('kode', 'aksesibilitas')['skor'], 'sorot' => 'maks'],
                    ['label' => 'NIR per m²', 'ambil' => fn ($d) => $d['biaya_lahan']['per_m2'], 'sorot' => null],
                    ['label' => 'Jumlah Objek Wisata', 'ambil' => fn ($d) => count($d['aset']['wisata']), 'sorot' => 'maks'],
                    ['label' => 'Jumlah Fasilitas', 'ambil' => fn ($d) => count($d['aset']['fasilitas']), 'sorot' => 'maks'],
                    ['label' => 'Sektor Paling Sesuai', 'ambil' => fn ($d) => $d['sektor'][0]['ikon'] . ' ' . $d['sektor'][0]['nama'], 'sorot' => null],
                    ['label' => 'Skor Sektor Teratas', 'ambil' => fn ($d) => $d['sektor'][0]['skor'], 'sorot' => 'maks'],
                ];
            @endphp

            <div class="overflow-x-auto rounded-2xl border border-[#E5E7EB] bg-white">
                <table class="w-full text-sm">
                    <thead class="border-b border-[#E5E7EB] bg-[#F8FAFC]">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-[#4B5563]">Aspek</th>
                            @foreach($terpilih as $item)
                                <th class="px-4 py-3 text-left text-xs font-semibold text-[#111827]">{{ $item['kelurahan']['nama'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @foreach($barisBanding as $baris)
                            @php
                                $nilai = array_map($baris['ambil'], $terpilih);
                                $angka = array_filter($nilai, 'is_numeric');
                                $terbaik = ($baris['sorot'] === 'maks' && count($angka)) ? max($angka) : null;
                            @endphp
                            <tr>
                                <td class="px-4 py-3 font-medium text-[#4B5563]">{{ $baris['label'] }}</td>
                                @foreach($nilai as $v)
                                    <td class="px-4 py-3 {{ ($terbaik !== null && $v === $terbaik) ? 'bg-[#E8F5E9] font-bold text-[#2E7D32]' : 'text-[#111827]' }}">
                                        {{ $v }}
                                        @if($terbaik !== null && $v === $terbaik)
                                            <span class="ml-1 text-[10px] font-normal">tertinggi</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Ringkasan naratif --}}
            <div class="mt-6 grid gap-4" style="grid-template-columns: repeat({{ min(count($terpilih), 2) }}, minmax(0, 1fr));">
                @foreach($terpilih as $item)
                    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-5">
                        <h3 class="font-poppins font-semibold text-[#111827]">{{ $item['kelurahan']['nama'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#4B5563]">{{ $item['ringkasan'] }}</p>
                        <a href="{{ route('kelurahan.show', $item['kelurahan']['slug']) }}"
                           class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-[#2E7D32] hover:text-[#1B5E20]">
                            Baca profil lengkap
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        function pemilihBanding() {
            return {
                daftar: @json($daftarKelurahan),
                terpilih: @json(collect($terpilih)->pluck('kelurahan.slug')->all()),
                cari: '',

                get hasilCari() {
                    const kata = this.cari.trim().toLowerCase();
                    if (!kata) return [];

                    return this.daftar
                        .filter((i) => (i.nama ?? '').toLowerCase().includes(kata)
                            || (i.kecamatan ?? '').toLowerCase().includes(kata))
                        .slice(0, 20);
                },

                namaDari(slug) {
                    return this.daftar.find((i) => i.slug === slug)?.nama ?? slug;
                },

                tambah(slug) {
                    if (this.terpilih.includes(slug) || this.terpilih.length >= {{ $maksimum }}) return;
                    this.terpilih.push(slug);
                    this.cari = '';
                },

                hapus(slug) {
                    this.terpilih = this.terpilih.filter((s) => s !== slug);
                },
            };
        }
    </script>
@endpush
