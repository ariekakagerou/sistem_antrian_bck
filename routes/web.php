<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\Pasien\DashboardController;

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

// Public Routes
Route::get('/', function () {
    return view('home');
})->name('home');

// Health Check Endpoint
Route::get('/healthz', function () {
    return response()->json(['status' => 'ok']);
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:3,1');
    
    // Google OAuth Routes
    Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
    Route::get('register/google/complete', [GoogleController::class, 'showGoogleProfileComplete'])->name('register.google.complete');
    Route::post('register/google/complete', [GoogleController::class, 'completeGoogleProfile'])->name('register.google.complete.submit');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    
    // Petugas Loket Dashboard
    Route::get('/petugas', function () {
        return view('layouts.app');
    })->middleware('can:isPetugas')->name('petugas.dashboard');
    
    // Queue Management
    Route::post('/antrian/ambil', [AntrianController::class, 'ambilAntrian'])->name('antrian.ambil');
    Route::get('/antrian/riwayat', [AntrianController::class, 'riwayat'])->name('antrian.riwayat');
    Route::post('/ambil-antrian', [AntrianController::class, 'store'])->name('ambil.antrian');
});

// Patient Routes
Route::prefix('pasien')->name('pasien.')->middleware(['auth', 'role:pasien'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Livewire Component Routes
    Route::view('/antrian', 'livewire.pasien.halaman-pasien')->name('antrian');
});

// Staff/Admin Routes
Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'role:petugas,admin'])->group(function () {
    Route::get('/', 'App\Http\Controllers\Petugas\DashboardController@index')->name('index');
    
    // Staff counter dashboard
    Route::get('/loket', [\App\Http\Controllers\Petugas\DashboardController::class, 'index'])->name('loket');
});

// Public Display Routes
Route::prefix('display')->name('display.')->group(function () {
    Route::get('/', function () { return view('display.index'); })->name('index');
    Route::get('/live', function () { return view('display.live'); })->name('live');
    Route::view('/antrian', 'livewire.display.display-antrian')->name('antrian');
});

// Information Pages
Route::get('/tentang-kami', function () { return view('layouts.tentang-kami'); })->name('tentangkami');
Route::get('/pelayanan', function () { return view('layouts.pelayanan'); })->name('pelayanan');
Route::get('/jadwal-dokter', function () { return view('layouts.jadwal-dokter'); })->name('jadwaldokter');
Route::get('/kontak', function () { return view('layouts.kontak'); })->name('kontak');

// Queue Information (Public)
Route::get('/informasi-antrian', [AntrianController::class, 'index'])->name('informasiantrian');
