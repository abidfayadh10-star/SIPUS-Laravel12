<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $title ?? 'SIPUS' }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f6fb;color:#172033;font-family:Inter,system-ui,sans-serif}.navbar{background:#172554}.navbar-brand,.nav-link{color:#fff!important}
.hero{background:linear-gradient(120deg,#172554,#2563eb);color:#fff;border-radius:22px;padding:28px}
.panel{background:#fff;border:0;border-radius:18px;box-shadow:0 8px 30px #17255412;padding:22px}
.btn-primary{background:#1d4ed8;border-color:#1d4ed8}.table thead th{background:#eff4ff;color:#1e3a8a}
@media print{.no-print,nav,form,button{display:none!important}body{background:white}.panel{box-shadow:none}}
</style></head><body>
<nav class="navbar navbar-expand-lg mb-4 no-print"><div class="container"><a class="navbar-brand fw-bold" href="{{ route('perpus.dashboard') }}">SIPUS</a>
<div class="navbar-nav ms-auto">
@if(auth()->check())<a class="nav-link" href="{{ route('perpus.dashboard') }}">Dashboard</a>
<a class="nav-link" href="{{ route('perpus.katalog-api') }}">Katalog API</a>
@if(auth()->user()->role==='pustakawan')<a class="nav-link" href="{{ route('perpus.buku.index') }}">Kelola Buku</a><a class="nav-link" href="{{ route('perpus.laporan') }}">Laporan</a>@endif
<form method="POST" action="{{ route('perpus.logout') }}" class="ms-3">@csrf<button class="btn btn-sm btn-outline-light">Logout</button></form>@endif
</div></div></nav>
<main class="container pb-5">
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('warning'))<div class="alert alert-warning">{{ session('warning') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</main></body></html>
