@extends('layouts.app')
@section('content')
<div class="hero"><h2>Halaman Peminjaman Buku</h2><p>Halaman khusus anggota. Modul ini menjadi demonstrasi pembatasan akses role sesuai instruksi tugas.</p></div>
<div class="panel mt-4"><p>Halo, {{ auth()->user()->name }}. Silakan kunjungi pustakawan untuk melakukan transaksi peminjaman buku.</p><a href="{{ route('perpus.katalog-api') }}" class="btn btn-primary">Lihat Katalog Buku</a></div>
@endsection
