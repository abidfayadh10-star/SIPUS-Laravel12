@extends('layouts.app')
@section('content')
<div class="hero mb-4"><span class="badge bg-light text-primary mb-2">Dashboard</span><h1>Halo, {{ $user->name }}!</h1><p class="mb-0">Sistem Informasi Perpustakaan Kampus</p></div>
<div class="row g-3"><div class="col-md-6"><div class="panel h-100"><h4>Profil Pengguna</h4><p>Email: {{ $user->email }}</p><p>Role: <span class="badge {{ $user->role==='pustakawan'?'bg-primary':'bg-success' }}">{{ ucfirst($user->role) }}</span></p></div></div>
<div class="col-md-6"><div class="panel h-100"><h4>Menu Layanan</h4><div class="d-grid gap-2">
<a class="btn btn-outline-primary" href="{{ route('perpus.katalog-api') }}">Buka Katalog Buku (REST API)</a>
@if($user->role==='pustakawan')<a class="btn btn-primary" href="{{ route('perpus.buku.index') }}">Kelola Buku</a><a class="btn btn-outline-primary" href="{{ route('perpus.laporan') }}">Laporan & Export</a>
@else<a class="btn btn-success" href="{{ route('perpus.pinjam') }}">Buka Halaman Peminjaman</a>@endif
<a class="btn btn-outline-secondary" href="{{ route('laboratorium.index') }}">Direktori Laboratorium (Tugas MVC)</a>
</div></div></div></div>
@endsection
