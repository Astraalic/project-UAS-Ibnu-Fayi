<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\WisataController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman publik
Route::get('/', [PublicController::class, 'beranda'])->name('public.beranda');
Route::get('/profil', [PublicController::class, 'profil'])->name('public.profil');
Route::get('/destinasi', [PublicController::class, 'destinasi'])->name('public.destinasi');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('public.galeri');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('public.kontak');
Route::post('/kontak', [PublicController::class, 'kontak'])->name('public.kontak.store');

// Autentikasi manual
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route admin - dilindungi middleware auth
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/wisata', [WisataController::class, 'index'])->name('admin.wisata.index');
    Route::get('/admin/wisata/create', [WisataController::class, 'create'])->name('admin.wisata.create');
    Route::get('/admin/wisata/export-pdf', [WisataController::class, 'exportPdf'])->name('admin.wisata.export-pdf');
    Route::post('/admin/wisata', [WisataController::class, 'store'])->name('admin.wisata.store');
    Route::get('/admin/wisata/{wisata}', [WisataController::class, 'show'])->name('admin.wisata.show');
    Route::get('/admin/wisata/{wisata}/edit', [WisataController::class, 'edit'])->name('admin.wisata.edit');
    Route::put('/admin/wisata/{wisata}', [WisataController::class, 'update'])->name('admin.wisata.update');
    Route::delete('/admin/wisata/{wisata}', [WisataController::class, 'destroy'])->name('admin.wisata.destroy');
});
