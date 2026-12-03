<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    public function index()
    {
        $laboratorium = Laboratorium::ambilSemuaLab();
        $totalPc = array_sum(array_column($laboratorium, 'kapasitas_pc'));
        return view('laboratorium.lab_index', compact('laboratorium', 'totalPc'));
    }

    public function detail(string $kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);
        if (!$lab) abort(404, 'Data laboratorium tidak ditemukan.');
        return view('laboratorium.lab_detail', compact('lab'));
    }

    public function statusLab(string $status = 'Tersedia')
    {
        if (!in_array($status, ['Tersedia', 'Sedang Maintenance'], true)) abort(404);
        $laboratorium = Laboratorium::filterBerdasarkanStatus($status);
        $totalPc = array_sum(array_column($laboratorium, 'kapasitas_pc'));
        return view('laboratorium.lab_index', compact('laboratorium', 'totalPc', 'status'));
    }
}
