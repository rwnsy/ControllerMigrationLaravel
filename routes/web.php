<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\BukuController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts', [PostController::class, 'index']);

// /buku/search harus didaftarkan sebelum resource agar tidak tertangkap route resource.
Route::get('/buku/search', [BukuController::class, 'search'])->name('buku.search');
Route::resource('buku', BukuController::class)->except(['show']);
