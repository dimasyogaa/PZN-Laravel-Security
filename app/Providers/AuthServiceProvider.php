<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\_11_Gate\Contact;
use App\Models\_14_Policies\Todo;
use App\Models\User;
use App\Policies\_18_Guest_Access\UserPolicy;
use App\Policies\TodoPolicy;
use App\Providers\_08_Guard\TokenGuard;
use App\Providers\_09_User_Provider\SimpleUserProvider;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Auth\Access\Response;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Todo::class => TodoPolicy::class,
        User::class => UserPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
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


        // _09_ User Provider
        Auth::provider("simple", function () {
            return new SimpleUserProvider();
        });

        // _11_ Gate
        Gate::define("get-contact", function (User $user, Contact $contact) {
            return $user->id == $contact->user_id;
        });
        Gate::define("update-contact", function (User $user, Contact $contact) {
            return $user->id == $contact->user_id;
        });
        Gate::define("delete-contact", function (User $user, Contact $contact) {
            return $user->id == $contact->user_id;
        });

        // _13_ Gate Response
        Gate::define("create-contact", function (User $user) {
            if ($user->name == "admin") {
                return Response::allow();
            } else {
                return Response::deny("You are not admin");
            }
        });
    }
}
