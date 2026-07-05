# GITA - Geographic Investment Tourism Analytics

<p align="center">
    <img src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP Version">
    <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel Version">
    <img src="https://img.shields.io/badge/License-Proprietary-4A90D9?style=flat-square" alt="License">
</p>

Sistem peta potensi investasi pariwisata Kota Tomohon berbasis WebGIS dengan algoritma K-Means clustering. Proyek ini dirancang untuk membantu investor menganalisis potensi investasi pariwisata di setiap kelurahan berdasarkan variabel NJOP, jumlah objek wisata, fasilitas pendukung, dan aksesibilitas jalan.

## Fitur

- **WebGIS Interaktif** - Peta interaktif dengan Leaflet.js dan OpenStreetMap
- **K-Means Clustering** - Analisis clustering untuk mengelompokkan potensi kelurahan
- **Dashboard Analytics** - Visualisasi data dan statistik
- **Export Laporan** - Download data dalam format Excel dan PDF
- **CRUD Master Data** - Kelola data kecamatan, kelurahan, objek wisata, dan lainnya

## Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 13, PHP 8.3 |
| Frontend | Blade + Alpine.js, Tailwind CSS v4 |
| WebGIS | Leaflet.js + OpenStreetMap |
| Database | MySQL |
| Export | Maatwebsite Excel, DomPDF |
| Auth | Laravel Fortify |

## Requirements

- PHP 8.3+
- Composer 2.x
- Node.js 18+
- MySQL 8.0+

## Installation

```bash
# Clone repository
git clone <repository-url>
cd cluster-potensi-tomohon

# Install dependencies
composer install
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create database and configure .env
# DB_DATABASE=gita
# DB_USERNAME=root
# DB_PASSWORD=

# Run migrations
php artisan migrate

# Seed database (optional)
php artisan db:seed

# Start development server
php artisan serve
```

## Default Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@gita.tomohon.go.id | password |

## Lisensi & Hak Cipta

```
================================================================================
                        LISENSI PROPRIETARY
================================================================================

PROYEK INI ADALAH PROPERTI INTELEKTUAL EKSKLUSIF DARI:
    Hizkia Reppi

Hak Cipta (c) 2026 Hizkia Reppi. Seluruh hak dilindungi undang-undang.

--------------------------------------------------------------------------------
KETENTUAN PENGGUNAAN:
--------------------------------------------------------------------------------

1. DILARANG KERAS:
   - Menjual, mendistribusikan, atau memindahtangankan proyek ini kepada
     pihak ketiga dalam bentuk apapun tanpa izin tertulis dari Hizkia Reppi.
   - Menggunakan proyek ini untuk keperluan komersial tanpa izin resmi.
   - Mereklamasikan proyek ini sebagai karya sendiri.

2. HAK YANG DIIZINKAN:
   - Menggunakan proyek ini untuk keperluan internal/institusi sendiri.
   - Memodifikasi kode untuk kebutuhan pribadi/instansi.
   -开源 fork proyek ini (dengan attribution yang jelas).

3. PENJUALAN:
   - HANYA Hizkia Reppi yang berwenang menjual/memindahtangankan proyek ini.
   - Pihak ketiga yang想买 proyek ini HARUS menghubungi Hizkia Reppi secara langsung.

4. PENGGUNAAN INSTANSI:
   - Pemerintah Kota Tomohon dan instansi terkait berwenang menggunakan
     proyek ini untuk keperluan resmi dengan attribution yang sesuai.

--------------------------------------------------------------------------------
PIHAK YANG DIIZINKAN MEMILIKI/PENGGUNA PROYEK INI:
--------------------------------------------------------------------------------

- Hizkia Reppi (Author & Developer Utama)
- Pemerintah Kota Tomohon
- Instansi terkait yang Ditunjuk oleh Hizkia Reppi

--------------------------------------------------------------------------------
PERINGATAN:
--------------------------------------------------------------------------------

Jika Anda menemukan proyek ini dijual oleh pihak yang bukan Hizkia Reppi,
mohon laporkan segera. Penjualan tidak sah akan ditindaklanjuti secara
hukum sesuai dengan undang-undang hak cipta yang berlaku di Indonesia.

--------------------------------------------------------------------------------
HUBUNGI PENULIS:
--------------------------------------------------------------------------------

Email: hizkia.reppi@outlook.com
GitHub: https://github.com/hizkiareppi

================================================================================
```

## Struktur Proyek

```
├── app/
│   ├── Exports/          # Excel export classes
│   ├── Http/
│   │   ├── Controllers/  # Application controllers
│   │   ├── Middleware/   # Custom middleware
│   │   └── Requests/     # Form request validation
│   ├── Imports/          # Excel import classes
│   ├── Models/           # Eloquent models
│   └── Services/        # Business logic services
├── database/
│   ├── migrations/       # Database migrations
│   └── seeders/         # Database seeders
├── resources/
│   └── views/           # Blade templates
├── routes/
│   └── web.php         # Web routes
└── public/
    └── images/          # Public assets
```

## Kontributor

| Nama | Role | Deskripsi |
|------|------|-----------|
| Hizkia Reppi | Fullstack Developer & Data Analyst | Lead Developer |
| William Taroreh | Data Engineer | Data Pipeline |
| [Support] | Data Analyst | Data Analysis Support |

---

<p align="center" style="color: #6B7280; font-size: 0.875rem;">
    Hak Cipta (c) 2026 Hizkia Reppi. Seluruh hak dilindungi undang-undang.
</p>
