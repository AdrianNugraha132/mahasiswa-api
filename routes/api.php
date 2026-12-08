<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProdiController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('mahasiswa', MahasiswaController::class);
    Route::apiResource('prodi', ProdiController::class);
});

// use App\Http\Controllers\ProdiController;

// Route::apiResource('prodi', ProdiController::class);