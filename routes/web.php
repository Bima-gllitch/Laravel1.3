<?php

use Illuminate\Support\Facades\Route;

// Import semua controller yang digunakan
use App\Http\Controllers\CastController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\PeranController; // ← Tambahkan ini!
use App\Http\Controllers\AuthController;  // ← Tambahkan ini!

// ================== ROUTE DEFAULT ==================
Route::get('/', function () {
    return redirect()->route('login');
});

// ================== ROUTE AUTH ==================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================== ROUTE DASHBOARD ==================
Route::middleware('auth')->get('/dashboard', function () {
    return view('dashboard'); // nanti kita buat file dashboard.blade.php
})->name('dashboard');

// ================== ROUTE YANG DI-PROTEKSI LOGIN ==================
Route::middleware('auth')->group(function () {

    // Route resource
    Route::resource('cast', CastController::class);
    Route::resource('films', FilmController::class);
    Route::resource('genres', GenreController::class);

    // Tambahan route khusus
    Route::get('/film/ringkasan', [FilmController::class, 'ringkasan'])->name('film.ringkasan');

    // Route untuk peran
    Route::get('/film/{film}/peran/create', [PeranController::class, 'create'])->name('peran.create');
    Route::post('/film/{film}/peran', [PeranController::class, 'store'])->name('peran.store');
});
