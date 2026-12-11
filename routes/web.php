<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminGuruController;

// --- HALAMAN TAMU (TANPA LOGIN) ---
Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/data-guru', [PublicController::class, 'dataGuru'])->name('data-guru');
Route::get('/about', [PublicController::class, 'about'])->name('about');

// --- AUTENTIKASI ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- HALAMAN ADMIN (WAJIB LOGIN) ---
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminGuruController::class, 'index'])->name('dashboard');
    Route::post('/guru', [AdminGuruController::class, 'store'])->name('guru.store');
    Route::get('/guru/{guru}/edit', [AdminGuruController::class, 'edit'])->name('guru.edit'); // <-- TAMBAHKAN BARIS INI
    Route::put('/guru/{guru}', [AdminGuruController::class, 'update'])->name('guru.update');
    Route::delete('/guru/{guru}', [AdminGuruController::class, 'destroy'])->name('guru.destroy');
});
