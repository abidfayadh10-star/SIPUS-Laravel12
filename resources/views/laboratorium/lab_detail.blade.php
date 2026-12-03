@extends('layouts.app')
@section('content')
<div class="hero mb-4"><h2>Detail Laboratorium</h2><p class="mb-0">{{ $lab['kode_lab'] }}</p></div>
<div class="panel"><table class="table"><tr><th>Kode Lab</th><td>{{ $lab['kode_lab'] }}</td></tr><tr><th>Nama Lab</th><td>{{ $lab['nama_lab'] }}</td></tr><tr><th>Penanggung Jawab</th><td>{{ $lab['penanggung_jawab'] }}</td></tr><tr><th>Kapasitas PC</th><td>{{ $lab['kapasitas_pc'] }}</td></tr><tr><th>Status</th><td>{{ $lab['status'] }}</td></tr><tr><th>Fasilitas</th><td>{{ $lab['fasilitas'] }}</td></tr></table><a class="btn btn-primary" href="{{ route('laboratorium.index') }}">Kembali ke Direktori</a></div>
@endsection
