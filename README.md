
# SIPUS - Sistem Informasi Perpustakaan Kampus

## Deskripsi
SIPUS merupakan aplikasi berbasis web yang dikembangkan menggunakan Laravel 12 untuk membantu pengelolaan informasi perpustakaan kampus.

## Fitur Aplikasi
- Autentikasi login dan registrasi.
- Hak akses pengguna berdasarkan role pustakawan dan anggota.
- Dashboard pengguna.
- Pengelolaan data buku.
- Katalog buku berbasis REST API.
- Laporan koleksi buku dalam format PDF dan CSV.
- Direktori dan informasi laboratorium.
- Pengujian aplikasi menggunakan PHPUnit.

## Teknologi
- Laravel 12
- PHP 8.2 atau lebih baru
- MySQL
- HTML, CSS, Bootstrap
- PHPUnit
- Git dan GitHub

## Identitas Pembuat
- Nama: [Fikri Adriansyah]
- NIM: [221011403311]
- Program Studi: [Teknik Informatika]

## Cara Menjalankan Aplikasi

1. Clone repository:
   `git clone https://github.com/abidfayadh10-star/SIPUS-Laravel12.git`

2. Masuk ke folder proyek:
   `cd SIPUS-Laravel12`

3. Install dependency:
   `composer install`

4. Salin `.env.example` menjadi `.env`.

5. Buat database bernama `sipus` di MySQL dan sesuaikan konfigurasi `.env`.

6. Generate application key:
   `php artisan key:generate`

7. Jalankan migrasi dan seeder:
   `php artisan migrate --seed`

8. Jalankan aplikasi:
   `php artisan serve`
