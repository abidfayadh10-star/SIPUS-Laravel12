@extends('layouts.app')
@section('content')
<div class="hero mb-4"><h2>Laporan Katalog Buku</h2><p class="mb-0">Filter data dan ekspor laporan sesuai hasil filter.</p></div>
<div class="panel mb-3 no-print"><form method="GET" action="{{ route('perpus.laporan') }}" class="row g-2 align-items-end">
<div class="col-md-4"><label class="form-label">Filter Stok</label><select name="stok" class="form-select"><option value="semua" @selected($filter==='semua')>Semua buku</option><option value="tersedia" @selected($filter==='tersedia')>Stok tersedia</option><option value="habis" @selected($filter==='habis')>Stok habis</option></select></div>
<div class="col-md-8 d-flex gap-2"><button class="btn btn-primary">Terapkan Filter</button><a class="btn btn-outline-danger" href="{{ route('perpus.laporan.pdf',['stok'=>$filter]) }}">Export PDF</a><a class="btn btn-outline-success" href="{{ route('perpus.laporan.csv',['stok'=>$filter]) }}">Export CSV/Excel</a><button type="button" onclick="window.print()" class="btn btn-outline-secondary">Cetak Langsung</button></div></form></div>
<div class="panel"><div class="text-center mb-3"><h4>LAPORAN KOLEKSI PERPUSTAKAAN</h4><p>Dicetak {{ now()->format('d-m-Y H:i') }}</p></div>
<p>Jumlah judul: <b>{{ $bukus->count() }}</b> | Total stok: <b>{{ $totalStok }}</b></p>
<table class="table table-bordered"><thead><tr><th>No</th><th>Kode</th><th>Judul Buku</th><th>Penulis</th><th>Stok</th></tr></thead><tbody>
@foreach($bukus as $b)<tr><td>{{ $loop->iteration }}</td><td>{{ $b->kode_buku }}</td><td>{{ $b->judul_buku }}</td><td>{{ $b->penulis }}</td><td>{{ $b->stok }}</td></tr>@endforeach
</tbody></table><div class="row mt-5"><div class="col-7"></div><div class="col-5 text-center">Mengetahui,<br>Kepala Perpustakaan<br><br><br><u>(................................)</u></div></div></div>
@endsection
