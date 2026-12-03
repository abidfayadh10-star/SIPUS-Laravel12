<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class BukuController extends Controller
{
    public function index()
    {
        return view('perpus.kelola-buku', ['bukus'=>Buku::latest()->get()]);
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'kode_buku'=>['required','string','max:30','unique:bukus,kode_buku'],
            'judul_buku'=>['required','string','max:200'],
            'penulis'=>['required','string','max:150'],
            'stok'=>['required','integer','min:0'],
        ]);

        try {
            if ((int)$data['stok'] < 0) throw new \Exception('Stok tidak boleh negatif.');
            Buku::create($data);
            return back()->with('success','Buku berhasil ditambahkan.');
        } catch (Throwable $e) {
            Log::error('Gagal menyimpan buku: '.$e->getMessage(), ['exception'=>$e]);
            return back()->with('warning','Data buku gagal disimpan. Periksa kembali input atau log aplikasi.');
        }
    }
}
