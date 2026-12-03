<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProyekMandiriTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_berhasil_diakses(): void
    {
        $this->get('/perpus/login')->assertStatus(200)->assertSee('Selamat Datang di SIPUS');
    }

    public function test_api_menolak_stok_negatif_dengan_status_422(): void
    {
        $response = $this->postJson('/api/buku', [
            'kode_buku'=>'NEG001','judul_buku'=>'Buku Uji','penulis'=>'Penulis Uji','stok'=>-1
        ]);
        $response->assertStatus(422)->assertJson(['status'=>false]);
    }

    public function test_buku_tidak_ditemukan_mengembalikan_404(): void
    {
        $this->getJson('/api/buku/999999')->assertStatus(404);
    }

    public function test_anggota_tidak_boleh_mengakses_kelola_buku(): void
    {
        $user = User::create(['name'=>'Anggota Tes','email'=>'anggota-test@example.test','password'=>bcrypt('password123'),'role'=>'anggota']);
        $this->actingAs($user)->get('/perpus/kelola-buku')->assertStatus(403);
    }
}
