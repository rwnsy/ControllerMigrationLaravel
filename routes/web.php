<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GoogleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts', [PostController::class, 'index']);

// Halaman List Buku dan Detail Buku berbasis slug SEO (P12 §3.2.3 & Kode 3.26, keputusan D-07).
Route::get('/list-buku', [BukuController::class, 'listBuku'])->name('buku.list');
Route::get('/detail-buku/{title}', [BukuController::class, 'galbuku'])->name('galeri.buku');

// Registrasi dan reset password dinonaktifkan (P9 Listing 3.10).
Auth::routes([
    'register' => false,
    'reset' => false,
]);

// Route Login SSO Google dengan middleware guest (BAB XIII).
Route::middleware(['guest'])->group(function () {
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

// Seluruh fitur pengelolaan memerlukan login (P10, P12, & BAB XIII).
Route::middleware(['auth'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // /buku/search harus didaftarkan sebelum resource agar tidak tertangkap route resource.
    Route::get('/buku/search', [BukuController::class, 'search'])->name('buku.search');
    Route::resource('buku', BukuController::class)->except(['show']);

    // Halaman indeks Gallery dapat diakses seluruh user login (P12 Kode 3.9).
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');

    // Manajemen pengguna, pengelolaan foto Gallery, dan penandaan notifikasi khusus admin.
    Route::middleware(['admin'])->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('gallery', GalleryController::class)->except(['index', 'show']);
        Route::post('/notifikasi/baca-semua', [DashboardController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    });
});
