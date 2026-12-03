@extends('layouts.app')
@section('content')
<div class="hero mb-4"><h2>Kelola Koleksi Buku</h2><p class="mb-0">Tambah dan pantau data koleksi perpustakaan.</p></div>
<div class="panel mb-4"><h5>Tambah Buku</h5><form method="POST" action="{{ route('perpus.buku.store') }}">@csrf
<div class="row g-2"><div class="col-md-2"><input class="form-control" name="kode_buku" placeholder="Kode" required></div><div class="col-md-4"><input class="form-control" name="judul_buku" placeholder="Judul buku" required></div><div class="col-md-3"><input class="form-control" name="penulis" placeholder="Penulis" required></div><div class="col-md-2"><input class="form-control" type="number" min="0" name="stok" placeholder="Stok" required></div><div class="col-md-1"><button class="btn btn-primary">+</button></div></div></form></div>
<div class="panel"><h5>Daftar Buku</h5><div class="table-responsive"><table class="table table-hover"><thead><tr><th>Kode</th><th>Judul</th><th>Penulis</th><th>Stok</th></tr></thead><tbody>
@forelse($bukus as $b)<tr><td>{{ $b->kode_buku }}</td><td>{{ $b->judul_buku }}</td><td>{{ $b->penulis }}</td><td>{{ $b->stok }}</td></tr>@empty<tr><td colspan="4" class="text-center">Belum ada data.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
