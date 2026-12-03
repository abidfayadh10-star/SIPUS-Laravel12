<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    private function query(Request $request)
    {
        $query = Buku::query();
        if ($request->filled('stok')) {
            if ($request->stok === 'tersedia') $query->where('stok', '>', 0);
            if ($request->stok === 'habis') $query->where('stok', '=', 0);
        }
        return $query->orderBy('judul_buku')->get();
    }

    public function index(Request $request)
    {
        $bukus = $this->query($request);
        return view('perpus.laporan', ['bukus'=>$bukus, 'filter'=>$request->stok ?? 'semua', 'totalStok'=>$bukus->sum('stok')]);
    }

    public function pdf(Request $request)
    {
        $bukus = $this->query($request);
        $data = ['bukus'=>$bukus, 'totalStok'=>$bukus->sum('stok'), 'tanggal'=>now()->translatedFormat('d F Y')];
        return Pdf::loadView('perpus.laporan-pdf', $data)->setPaper('a4','portrait')->download('laporan-katalog-buku.pdf');
    }

    public function csv(Request $request)
    {
        $bukus = $this->query($request);
        $filename = 'laporan-katalog-buku-'.date('Y-m-d').'.csv';
        $headers = ['Content-Type'=>'text/csv; charset=UTF-8','Content-Disposition'=>"attachment; filename=\"$filename\""];
        return response()->streamDownload(function () use ($bukus) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode Buku','Judul Buku','Penulis','Stok'], ';');
            foreach ($bukus as $buku) fputcsv($out, [$buku->kode_buku,$buku->judul_buku,$buku->penulis,$buku->stok], ';');
            fputcsv($out, ['', '', 'TOTAL STOK', $bukus->sum('stok')], ';');
            fclose($out);
        }, $filename, $headers);
    }
}
