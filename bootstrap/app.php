
<?php

use App\Http\Middleware\CekRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {

        /*
        |--------------------------------------------------------------------------
        | REDIRECT AUTENTIKASI
        |--------------------------------------------------------------------------
        */

        // Jika belum login, arahkan ke halaman login
        $middleware->redirectGuestsTo('/perpus/login');

        // Jika sudah login dan membuka halaman guest,
        // arahkan ke dashboard
        $middleware->redirectUsersTo('/perpus/dashboard');


        /*
        |--------------------------------------------------------------------------
        | MIDDLEWARE ROLE
        |--------------------------------------------------------------------------
        */

        // Daftarkan middleware untuk hak akses pengguna
        $middleware->alias([
            'role' => CekRole::class,
        ]);

    })

    ->withExceptions(function (Exceptions $exceptions): void {

        // Konfigurasi penanganan error

    })

    ->create();
