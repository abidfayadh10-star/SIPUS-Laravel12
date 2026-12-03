# SIPUS – Laravel 12 (Tugas Pertemuan 13–17)

Proyek ini menggabungkan lima tugas modul:
- Pertemuan 13: MVC Direktori & Inventaris Laboratorium (Model statis, Controller, Blade, route prefix).
- Pertemuan 14: Registrasi, Login, Hash password, role pustakawan/anggota, middleware otorisasi.
- Pertemuan 15: RESTful API CRUD katalog buku + halaman Fetch API.
- Pertemuan 16: try-catch, Log::error, validasi, 404/403 custom, automated test.
- Pertemuan 17: laporan filter, PDF DomPDF, CSV UTF-8 BOM, print CSS.

## Persyaratan
- PHP 8.2 atau lebih baru
- Composer
- MySQL/MariaDB melalui Laragon
- Ekstensi PHP yang umum dibutuhkan Laravel (openssl, pdo_mysql, mbstring, tokenizer, xml, ctype, json, fileinfo)

## Instalasi dari nol di Laragon
1. Ekstrak folder proyek ke `C:\laragon\www\SIPUS_Laravel12`.
2. Buka Terminal Laragon pada folder tersebut.
3. Jalankan:
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
   Pada PowerShell, jika `copy` tidak dikenali gunakan `Copy-Item .env.example .env`.
4. Buat database MySQL bernama `sipus` melalui HeidiSQL/phpMyAdmin.
5. Pastikan `.env` berisi DB_DATABASE=sipus, DB_USERNAME=root, DB_PASSWORD= (sesuaikan jika MySQL kamu memakai password).
6. Jalankan:
   ```bash
   php artisan migrate --seed
   php artisan serve
   ```
7. Buka `http://127.0.0.1:8000`.

## Akun demo
- Pustakawan: `pustakawan@sipus.test` / `password123`
- Anggota: `anggota@sipus.test` / `password123`

Keduanya dibuat oleh seeder. Pendaftaran dari halaman register juga tersedia. Untuk sistem produksi, pembuatan role pustakawan harus dibatasi hanya oleh administrator.

## URL utama
- `/perpus/login` – login
- `/perpus/register` – registrasi
- `/perpus/dashboard` – dashboard setelah login
- `/perpus/kelola-buku` – khusus pustakawan
- `/perpus/pinjam-buku` – khusus anggota
- `/perpus/katalog-api` – web client Fetch API
- `/api/buku` – REST API
- `/laboratorium` – direktori lab (tugas MVC pertemuan 13)
- `/perpus/laporan` – laporan dengan filter dan export (pustakawan)

## Pengujian
Jalankan:
```bash
php artisan test
```
Skenario: halaman login (200), validasi stok negatif (422), data buku tidak ditemukan (404), anggota ditolak dari halaman pustakawan (403).

## Endpoint API
| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/buku` | Semua buku |
| POST | `/api/buku` | Tambah buku |
| GET | `/api/buku/{id}` | Detail buku |
| PUT/PATCH | `/api/buku/{id}` | Ubah buku |
| DELETE | `/api/buku/{id}` | Hapus buku |

Contoh JSON POST:
```json
{
  "kode_buku": "BK004",
  "judul_buku": "Belajar Laravel 12",
  "penulis": "Nama Penulis",
  "stok": 10
}
```

## Reporting
Filter `?stok=semua`, `?stok=tersedia`, atau `?stok=habis`. Tombol Export PDF dan CSV mempertahankan filter aktif. PDF membutuhkan `barryvdh/laravel-dompdf` yang sudah tercantum di composer.json.

## Catatan penyerahan
- Lampirkan screenshot login, dashboard tiap role, 403 saat salah role, katalog API, endpoint JSON, laporan PDF, CSV terbuka di Excel, dan hasil `php artisan test`.
- Uji manual semua alur di browser setelah instalasi. ZIP ini berisi source proyek dan konfigurasi; dependensi vendor Laravel diunduh melalui `composer install` pada komputer kamu.
