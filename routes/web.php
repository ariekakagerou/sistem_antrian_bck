<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\GoogleController;

// Root menampilkan halaman beranda (home)
Route::view('/', 'home')->name('home');

Route::get('/healthz', function () {
    return response()->json(['status' => 'ok']);
});

// Protected routes - memerlukan authentication dan role
Route::middleware(['auth', 'role:petugas,admin'])->group(function () {
    Route::view('/petugas/loket', 'livewire.petugas.petugas-loket')->name('petugas.loket');
    Route::view('/petugas', 'petugas.index')->name('petugas.index');
});

Route::middleware(['auth', 'role:patient,pasien'])->group(function () {
    Route::view('/pasien/halaman', 'livewire.pasien.halaman-pasien')->name('pasien.halaman');
    Route::view('/pasien', 'pasien.index')->name('pasien.index');
});

// Public routes - tanpa middleware
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1'); // 5 attempts per minute

Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register'])->middleware('throttle:3,1'); // 3 attempts per minute

Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::get('register/google/complete', [GoogleController::class, 'showGoogleProfileComplete'])->name('register.google.complete');
Route::post('register/google/complete', [GoogleController::class, 'completeGoogleProfile'])->name('register.google.complete.submit');

Route::get('/display', function () {
    return view('display.index');
})->name('display.index');

Route::get('/display/live', function () {
    return view('display.live');
})->name('display.live');

Route::get('/tentang-kami', function () {
    return view('layouts.tentang-kami');
})->name('tentangkami');

Route::get('/pelayanan', function () {
    return view('layouts.pelayanan');
})->name('pelayanan');

Route::get('/jadwal-dokter', function () {
    return view('layouts.jadwal-dokter');
})->name('jadwaldokter');

Route::get('/informasi-antrian', function () {
    return view('layouts.informasi-antrian');
})->name('informasiantrian');

Route::get('/kontak', function () {
    return view('layouts.kontak');
})->name('kontak');

// Display antrian - public access (tidak perlu login)
Route::view('/display/antrian', 'display.antrian')->name('display.antrian');
