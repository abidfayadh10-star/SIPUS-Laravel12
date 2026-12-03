<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Buku;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email'=>'pustakawan@sipus.test'], ['name'=>'Admin Pustakawan','password'=>Hash::make('password123'),'role'=>'pustakawan']);
        User::updateOrCreate(['email'=>'anggota@sipus.test'], ['name'=>'Anggota Demo','password'=>Hash::make('password123'),'role'=>'anggota']);
        $data = [
            ['kode_buku'=>'BK001','judul_buku'=>'Pemrograman Web Laravel','penulis'=>'Septa','stok'=>8],
            ['kode_buku'=>'BK002','judul_buku'=>'Dasar Basis Data','penulis'=>'Abdul Kadir','stok'=>5],
            ['kode_buku'=>'BK003','judul_buku'=>'Jaringan Komputer','penulis'=>'Tanenbaum','stok'=>0],
        ];
        foreach ($data as $item) Buku::updateOrCreate(['kode_buku'=>$item['kode_buku']], $item);
    }
}
