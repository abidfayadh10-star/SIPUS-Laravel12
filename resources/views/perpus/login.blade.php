@extends('layouts.app')
@section('content')
<div class="row justify-content-center mt-5"><div class="col-md-5"><div class="hero mb-3"><h2>Selamat Datang di SIPUS</h2><p class="mb-0">Masuk untuk mengakses layanan perpustakaan kampus.</p></div>
<div class="panel"><h4 class="mb-3">Login</h4><form method="POST" action="{{ route('perpus.login.check') }}">@csrf
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required></div>
<div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
<button class="btn btn-primary w-100">Masuk</button></form><p class="mt-3 mb-0">Belum punya akun? <a href="{{ route('perpus.register') }}">Daftar</a></p></div></div></div>
@endsection
