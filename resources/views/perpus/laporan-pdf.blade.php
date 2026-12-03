<!doctype html><html lang="id"><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#222}h2{text-align:center;margin-bottom:4px}.sub{text-align:center;border-bottom:2px solid #222;padding-bottom:12px}
table{width:100%;border-collapse:collapse;margin-top:18px}th,td{border:1px solid #555;padding:7px}th{background:#e9eef8}.right{text-align:right}.sign{width:40%;margin:45px 0 0 auto;text-align:center}
</style></head><body><h2>SIPUS – PERPUSTAKAAN KAMPUS</h2><div class="sub">LAPORAN KOLEKSI BUKU<br>Tanggal cetak: {{ $tanggal }}</div>
<p>Jumlah judul buku: {{ $bukus->count() }} | Total stok: {{ $totalStok }}</p>
<table><thead><tr><th>No</th><th>Kode Buku</th><th>Judul Buku</th><th>Penulis</th><th>Stok</th></tr></thead><tbody>
@foreach($bukus as $b)<tr><td>{{ $loop->iteration }}</td><td>{{ $b->kode_buku }}</td><td>{{ $b->judul_buku }}</td><td>{{ $b->penulis }}</td><td>{{ $b->stok }}</td></tr>@endforeach
<tr><th colspan="4" class="right">TOTAL STOK</th><th>{{ $totalStok }}</th></tr></tbody></table>
<div class="sign">Mengetahui,<br>Kepala Perpustakaan<br><br><br><br>(................................)</div></body></html>
