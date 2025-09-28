<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// _04_ User Session
Route::get("/users/login", [\App\Http\Controllers\_04_User_Session\UserController::class, "login"]);
//Route::get("/users/current", [\App\Http\Controllers\_04_User_Session\UserController::class, "current"]);

// _07_ Authentication Middleware
Route::get("/users/current", [\App\Http\Controllers\_04_User_Session\UserController::class, "current"])
->middleware("auth");

// _08_ Guard
Route::get("/api/users/current", [\App\Http\Controllers\_04_User_Session\UserController::class, "current"])
    // Menambahkan middleware "auth:_08_guard_token"
    // Artinya: untuk mengakses route ini, user harus terautentikasi
    // menggunakan guard bernama "_08_guard_token" (guard custom yang kita daftarkan sebelumnya)
    ->middleware("auth:_08_guard_token");


// _09_ User Provider
Route::get("/simple-api/users/current", [\App\Http\Controllers\_04_User_Session\UserController::class, "current"])
    ->middleware("auth:_09_simple_token");

Route::get('/', function () {
    return view('welcome');
});

// _16_ Authorize Request
Route::post("/api/todo", [\App\Http\Controllers\_16_Authorize_Request\TodoController::class, "create"]);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
