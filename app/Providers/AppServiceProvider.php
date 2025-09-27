<?php

namespace App\Providers;

use App\Providers\_08_Guard\TokenGuard;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // _08_ Guard
        // Mendaftarkan custom guard baru bernama "ini_token" ke sistem autentikasi Laravel
        Auth::extend("ini_token", function (Application $app, string $name, array $config) {

            // Membuat instance dari TokenGuard kita
            // - Auth::createUserProvider($config['provider']) membuat user provider sesuai konfigurasi di auth.php
            // - $app->make(Request::class) mengambil instance Request saat ini dari container Laravel
            $tokenGuard = new TokenGuard(
                Auth::createUserProvider($config['provider']),
                $app->make(Request::class)
            );

            // Memberitahu Laravel untuk memperbarui request di $tokenGuard jika request berubah (misalnya pada setiap request baru)
            $app->refresh("request", $tokenGuard, "setRequest");

            // Mengembalikan guard yang sudah dibuat agar Laravel dapat menggunakannya
            return $tokenGuard;
        });
    }
}
