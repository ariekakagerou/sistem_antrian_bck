<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\LoketController;
use App\Http\Controllers\Api\AntrianController;
use App\Http\Controllers\AuthController;

// Loket
Route::get('/loket', [LoketController::class, 'index']);
Route::post('/loket', [LoketController::class, 'store']);
Route::get('/loket/{id}', [LoketController::class, 'show']);
Route::put('/loket/{id}', [LoketController::class, 'update']);
Route::delete('/loket/{id}', [LoketController::class, 'destroy']);

// Antrian
Route::get('/antrian', [AntrianController::class, 'index']);
Route::post('/antrian/{loket}', [AntrianController::class, 'store']);
Route::put('/antrian/{id}/status', [AntrianController::class, 'updateStatus']);
Route::get('/antrian/dipanggil', [AntrianController::class, 'sedangDipanggil']);
Route::get('/antrian/menunggu/{loket}', [AntrianController::class, 'menungguPerLoket']);

// API Authentication dengan rate limiting
Route::post('/register', [AuthController::class, 'registerApi'])->middleware('throttle:3,1');
Route::post('/login', [AuthController::class, 'loginApi'])->middleware('throttle:5,1');
