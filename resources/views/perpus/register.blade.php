@extends('layouts.app')
@section('content')
<div class="row justify-content-center mt-4"><div class="col-md-6"><div class="panel"><h3>Registrasi Akun</h3>
<form method="POST" action="{{ route('perpus.register.store') }}">@csrf
<div class="mb-3"><label>Nama</label><input class="form-control" name="name" value="{{ old('name') }}" required></div>
<div class="mb-3"><label>Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required></div>
<div class="mb-3"><label>Password</label><input class="form-control" type="password" name="password" required></div>
<div class="mb-3"><label>Konfirmasi Password</label><input class="form-control" type="password" name="password_confirmation" required></div>
<div class="mb-3"><label>Role</label><select class="form-select" name="role" required><option value="anggota">Anggota</option><option value="pustakawan">Pustakawan</option></select><small class="text-muted">Untuk simulasi tugas. Pada sistem produksi, role pustakawan sebaiknya hanya dibuat oleh administrator.</small></div>
<button class="btn btn-primary">Daftar</button> <a href="{{ route('perpus.login') }}" class="btn btn-light">Kembali</a></form></div></div></div>
@endsection
