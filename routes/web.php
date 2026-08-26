<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ViewController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::get('/', [ViewController::class, 'home'])->name('berita');
Route::get('/kategori/{slug}', [ViewController::class, 'kategori'])->name('kategori');
Route::get('/berita/{slug}', [ViewController::class, 'detail'])->name('det_berita');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
Route::post('/login-post', [App\Http\Controllers\AuthController::class, 'login']);

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

Auth::routes();

Route::get('/admin', function () {
    return view('dashboard');
})->middleware('auth')->name('admin');

Route::get('/berita', [BeritaController::class, 'berita'])->name('be.berita');
Route::get('/table-berita', [BeritaController::class, 'table_berita'])->name('table_berita');
Route::post('/berita', [BeritaController::class, 'store'])->name('berita.store');
Route::get('/berita/{id}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
Route::put('/berita/{id}', [BeritaController::class, 'update'])->name('berita.update');
Route::delete('/berita/{id}', [BeritaController::class, 'destroy'])->name('berita.destroy');

Route::get('/kategori', [KategoriController::class, 'kategori'])->name('be.kategori');
Route::get('/table-kategori', [KategoriController::class, 'table_kategori'])->name('table_kategori'); 
Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store'); 
Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('kategori.edit'); 
Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update'); 
Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
