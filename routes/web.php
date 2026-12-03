
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('perpus.dashboard');
    }

    return redirect()->route('perpus.login');
});

// Alias login untuk kebutuhan middleware Laravel
Route::get('/login', function () {
    if (auth()->check()) {
        return redirect()->route('perpus.dashboard');
    }

    return redirect()->route('perpus.login');
})->name('login');


/*
|--------------------------------------------------------------------------
| DIREKTORI LABORATORIUM - PERTEMUAN 13
|--------------------------------------------------------------------------
*/

Route::prefix('laboratorium')
    ->name('laboratorium.')
    ->group(function () {

        Route::get('/', [LaboratoriumController::class, 'index'])
            ->name('index');

        Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail'])
            ->name('detail');

        Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab'])
            ->name('status');
    });


/*
|--------------------------------------------------------------------------
| SISTEM INFORMASI PERPUSTAKAAN - SIPUS
|--------------------------------------------------------------------------
*/

Route::prefix('perpus')
    ->name('perpus.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | AUTENTIKASI - PERTEMUAN 14
        |--------------------------------------------------------------------------
        */

        Route::middleware('guest')->group(function () {

            // Registrasi
            Route::get('/register', [PerpusAuthController::class, 'register'])
                ->name('register');

            Route::post('/register', [PerpusAuthController::class, 'simpanRegister'])
                ->name('register.store');

            // Login
            Route::get('/login', [PerpusAuthController::class, 'login'])
                ->name('login');

            Route::post('/login', [PerpusAuthController::class, 'cekLogin'])
                ->name('login.check');
        });


        /*
        |--------------------------------------------------------------------------
        | HALAMAN PENGGUNA YANG SUDAH LOGIN
        |--------------------------------------------------------------------------
        */

        Route::middleware('auth')->group(function () {

            // Dashboard
            Route::get('/dashboard', [PerpusAuthController::class, 'dashboard'])
                ->name('dashboard');

            // Logout
            Route::post('/logout', [PerpusAuthController::class, 'logout'])
                ->name('logout');


            /*
            |--------------------------------------------------------------------------
            | HAK AKSES PUSTAKAWAN
            |--------------------------------------------------------------------------
            */

            Route::middleware('role:pustakawan')->group(function () {

                // Kelola buku
                Route::get('/kelola-buku', [BukuController::class, 'index'])
                    ->name('buku.index');

                Route::post('/kelola-buku', [BukuController::class, 'simpan'])
                    ->name('buku.store');

                // Laporan
                Route::get('/laporan', [LaporanController::class, 'index'])
                    ->name('laporan');

                Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])
                    ->name('laporan.pdf');

                Route::get('/laporan/csv', [LaporanController::class, 'csv'])
                    ->name('laporan.csv');
            });


            /*
            |--------------------------------------------------------------------------
            | HAK AKSES ANGGOTA
            |--------------------------------------------------------------------------
            */

            Route::middleware('role:anggota')->group(function () {

                Route::get('/pinjam-buku', function () {
                    return view('perpus.pinjam');
                })->name('pinjam');
            });


            /*
            |--------------------------------------------------------------------------
            | KATALOG RESTFUL API - PERTEMUAN 15
            |--------------------------------------------------------------------------
            */

            Route::get('/katalog-api', function () {
                return view('perpus.katalog-api');
            })->name('katalog-api');

        });
    });
