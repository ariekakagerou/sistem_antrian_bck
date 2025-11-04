<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LoketController;
use App\Http\Controllers\Api\AntrianController;
use App\Http\Controllers\AuthController;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes with rate limiting
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:3,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // User profile
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Loket Routes
    Route::prefix('loket')->group(function () {
        Route::get('/', [LoketController::class, 'index']);
        Route::post('/', [LoketController::class, 'store']);
        Route::get('/{id}', [LoketController::class, 'show']);
        Route::put('/{id}', [LoketController::class, 'update']);
        Route::delete('/{id}', [LoketController::class, 'destroy']);
    });

    // Antrian Routes
    Route::prefix('antrian')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\AntrianController::class, 'index']);
        Route::post('/{loket}', [\App\Http\Controllers\Api\AntrianController::class, 'store']);
        Route::get('/dipanggil', [\App\Http\Controllers\Api\AntrianController::class, 'dipanggil']);
        Route::get('/menunggu/{loket_id}', [\App\Http\Controllers\Api\AntrianController::class, 'menunggu']);
        Route::put('/{antrian}/status', [\App\Http\Controllers\Api\AntrianController::class, 'updateStatus']);
    });
});
