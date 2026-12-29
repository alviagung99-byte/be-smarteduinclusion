<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\OrangTuaController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\StaffTuController;
use Illuminate\Support\Facades\Route;

// ROUTE AUTENTIKASI
Route::post('/auth/login', [AuthController::class, 'login']);

// WAJIB TOKEN
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // MANAJEMEN PENGGUNA (HANYA STAFF TU)
    Route::middleware('staff_tu')->group(function () {
        Route::apiResource('orang-tua', OrangTuaController::class)->parameters(['orang-tua' => 'orang_tua']);
        Route::apiResource('guru', GuruController::class);
        Route::apiResource('siswa', SiswaController::class);
        Route::apiResource('staff-tu', StaffTuController::class)->parameters(['staff-tu' => 'staff_tu']);
    });
});