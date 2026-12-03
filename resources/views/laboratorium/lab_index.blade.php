@extends('layouts.app')
@section('content')
<div class="hero mb-4"><h2>Direktori & Inventaris Laboratorium</h2><p class="mb-0">Modul MVC – Pertemuan 13</p></div>
<div class="panel mb-3"><h5>Total kapasitas komputer: {{ $totalPc }} unit PC</h5><div class="d-flex flex-wrap gap-2 mt-3">
<a class="btn btn-sm btn-primary" href="{{ route('laboratorium.index') }}">Semua Lab</a><a class="btn btn-sm btn-outline-success" href="{{ route('laboratorium.status','Tersedia') }}">Tersedia</a><a class="btn btn-sm btn-outline-danger" href="{{ route('laboratorium.status','Sedang Maintenance') }}">Maintenance</a></div></div>
<div class="panel"><div class="table-responsive"><table class="table"><thead><tr><th>No</th><th>Kode</th><th>Nama Lab</th><th>Penanggung Jawab</th><th>PC</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($laboratorium as $lab)<tr><td>{{ $loop->iteration }}</td><td>{{ $lab['kode_lab'] }}</td><td>{{ $lab['nama_lab'] }}</td><td>{{ $lab['penanggung_jawab'] }}</td><td>{{ $lab['kapasitas_pc'] }}</td><td>@if($lab['status']==='Tersedia')<span class="badge bg-success">Tersedia</span>@else<span class="badge bg-danger">Maintenance</span>@endif</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('laboratorium.detail',$lab['kode_lab']) }}">Lihat Detail</a></td></tr>
@empty<tr><td colspan="7" class="text-center">Tidak ada data.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
