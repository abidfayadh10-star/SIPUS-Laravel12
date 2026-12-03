# Laporan Hasil Pengujian & Debugging SIPUS

| No | Fitur / URL | Skenario | Potensi masalah / penyebab | Penanganan | Status |
|---|---|---|---|---|---|
| 1 | `/perpus/login` | Positive | Halaman login gagal dirender jika route/view tidak terdaftar | Route dan Blade login disediakan | Uji otomatis: `test_halaman_login_berhasil_diakses` |
| 2 | `POST /api/buku` | Negative / validasi | Stok negatif atau kolom wajib kosong | Validator mengembalikan JSON 422, bukan error 500 | Uji otomatis: `test_api_menolak_stok_negatif_dengan_status_422` |
| 3 | `GET /api/buku/999999` | Negative / 404 | ID buku tidak ada | Controller mengembalikan JSON 404 | Uji otomatis: `test_buku_tidak_ditemukan_mengembalikan_404` |
| 4 | `/perpus/kelola-buku` | Otorisasi | Anggota mencoba membuka halaman pustakawan | Middleware role mengembalikan 403 | Uji otomatis: `test_anggota_tidak_boleh_mengakses_kelola_buku` |
| 5 | Penyimpanan buku | Runtime | Proses simpan gagal karena kondisi database atau data | try-catch, `Log::error()`, pesan ramah pengguna | Perlu uji manual dan cek `storage/logs/laravel.log` |

## Praktik debugging
Gunakan `dd($data)` atau `dump($data)` sementara pada controller untuk memeriksa data request/query. Hapus kembali setelah pemeriksaan agar tidak menghentikan aplikasi saat digunakan.

Periksa log:
```bash
type storage\\logs\\laravel.log
```
atau buka `storage/logs/laravel.log` melalui VS Code.

## Bukti hasil
Setelah menjalankan `php artisan test`, isi status aktual PASS/FAIL berdasarkan hasil terminal. Jangan mengisi PASS sebelum pengujian benar-benar dijalankan pada komputer.
