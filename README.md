# Website DPRD Kota Bandung

Website satu halaman (single-page website) yang menyerupai tampilan dan struktur dari website resmi DPRD Kota Bandung.

## Deskripsi

Website ini adalah replika statis dari website DPRD Kota Bandung yang dibuat menggunakan struktur Laravel sederhana. Website ini bersifat single-page application dengan semua konten hardcoded di dalam template Blade.

## Fitur

- **Single Page Application**: Semua konten dalam satu halaman dengan smooth scrolling
- **Responsive Design**: Fully responsive untuk mobile, tablet, dan desktop
- **Hero Slider**: Slider otomatis dengan Swiper.js
- **Navigation Menu**: Menu dropdown sesuai struktur DPRD Bandung
- **Floating Button**: Tombol "Lapor Warga" yang mengarah ke lapor.go.id
- **Modern UI**: Menggunakan Bootstrap 5 dan Font Awesome

## Struktur Menu

- **Beranda**: Hero section dengan slider
- **Profil**: 
  - Sejarah
  - Tugas & Fungsi
  - Struktur Organisasi
- **Kelembagaan**:
  - Alat Kelengkapan Dewan
  - Fraksi
- **Produk Hukum**: Daftar peraturan daerah
- **Berita**: Berita terkini
- **Kontak**: Informasi kontak dan peta

## Teknologi yang Digunakan

- **PHP**: Backend sederhana
- **Bootstrap 5**: Framework CSS
- **Font Awesome**: Ikon
- **Swiper.js**: Slider library
- **Custom CSS/JS**: Styling dan interaksi

## Instalasi

1. Clone atau download proyek ini
2. Pastikan web server (Apache/Nginx) sudah terinstall
3. Letakkan file di direktori web server
4. Akses melalui browser

## Struktur File

```
dprd-website/
├── app/
│   └── bootstrap.php
├── public/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── app.js
│   ├── images/
│   ├── .htaccess
│   └── index.php
├── resources/
│   └── views/
│       └── welcome.blade.php
├── composer.json
└── README.md
```

## Penggunaan

1. Buka website di browser
2. Navigasi menggunakan menu di navbar
3. Scroll untuk melihat semua section
4. Klik tombol "Lapor Warga" untuk mengakses lapor.go.id

## Konten

Semua konten bersifat dummy dan dibuat untuk keperluan demonstrasi. Konten meliputi:
- Informasi profil DPRD
- Struktur organisasi
- Produk hukum
- Berita terkini
- Informasi kontak

## Lisensi

Proyek ini dibuat untuk keperluan edukasi dan demonstrasi.

## Catatan

- Website ini tidak menggunakan database
- Semua konten hardcoded di template
- Tidak ada sistem admin atau login
- Menggunakan CDN untuk library eksternal
