<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts', [PostController::class, 'index']);

// Registrasi dan reset password dinonaktifkan (P9 Listing 3.10).
Auth::routes([
    'register' => false,
    'reset' => false,
]);

// Seluruh fitur aplikasi memerlukan login (P10).
Route::middleware(['auth'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // /buku/search harus didaftarkan sebelum resource agar tidak tertangkap route resource.
    Route::get('/buku/search', [BukuController::class, 'search'])->name('buku.search');
    Route::resource('buku', BukuController::class)->except(['show']);

    // Manajemen pengguna hanya untuk admin.
    Route::middleware(['admin'])->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});
