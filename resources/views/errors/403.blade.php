@extends('layouts.app')
@section('content')
<div class="text-center py-5"><div class="display-1 fw-bold text-danger">403</div><h2>Akses Ditolak</h2><p class="text-muted">Role akun kamu tidak memiliki izin untuk membuka halaman ini.</p><a href="{{ route('perpus.dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a></div>
@endsection
