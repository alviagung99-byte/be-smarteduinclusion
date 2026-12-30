<?php

use App\Http\Controllers\AktivitasGamifikasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BadgeController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\LatihanSoalController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\ModulController;
use App\Http\Controllers\OrangTuaController;
use App\Http\Controllers\PengerjaanLatihanController;
use App\Http\Controllers\PermainanGamifikasiController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\StaffTuController;
use App\Http\Controllers\TantanganGamifikasiController;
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
        Route::apiResource('mata-pelajaran', MataPelajaranController::class)->parameters(['mata-pelajaran' => 'mata_pelajaran']);

        Route::post('kelas', [KelasController::class, 'store']);
        Route::put('kelas/{kelas}', [KelasController::class, 'update']);
        Route::patch('kelas/{kelas}', [KelasController::class, 'update']);
        Route::delete('kelas/{kelas}', [KelasController::class, 'destroy']);
        Route::post('kelas/{kelas}/siswa', [KelasController::class, 'tambahSiswa']);
        Route::delete('kelas/{kelas}/siswa/{siswa}', [KelasController::class, 'hapusSiswa']);
    });

    // KELAS (SEMUA USER LOGIN BISA MELIHAT)
    Route::get('kelas', [KelasController::class, 'index']);
    Route::get('kelas/{kelas}', [KelasController::class, 'show']);

    // MODUL (SEMUA USER LOGIN BISA MELIHAT)
    Route::get('modul', [ModulController::class, 'index']);
    Route::get('modul/{modul}', [ModulController::class, 'show']);

    // MATERI (SEMUA USER LOGIN BISA MELIHAT)
    Route::get('materi/adaptif', [MateriController::class, 'adaptif']);
    Route::get('materi', [MateriController::class, 'index']);
    Route::get('materi/{materi}', [MateriController::class, 'show']);

    // LATIHAN SOAL (SEMUA USER LOGIN BISA MELIHAT)
    Route::get('latihan-soal', [LatihanSoalController::class, 'index']);
    Route::get('latihan-soal/{latihan_soal}', [LatihanSoalController::class, 'show']);

    // PENGERJAAN LATIHAN & HASIL NILAI
    Route::post('latihan-soal/kerjakan', [PengerjaanLatihanController::class, 'store']);
    Route::get('hasil-latihan', [PengerjaanLatihanController::class, 'index']);
    Route::get('hasil-latihan/{hasil_latihan}', [PengerjaanLatihanController::class, 'show']);

    // GAMIFIKASI (SEMUA USER LOGIN BISA MELIHAT & SISWA BISA BERMAIN)
    Route::get('gamifikasi/aktivitas', [AktivitasGamifikasiController::class, 'index']);
    Route::get('gamifikasi/aktivitas/{aktivitas}', [AktivitasGamifikasiController::class, 'show']);
    Route::get('gamifikasi/tantangan/rekomendasi', [TantanganGamifikasiController::class, 'rekomendasi']);
    Route::get('gamifikasi/tantangan', [TantanganGamifikasiController::class, 'index']);
    Route::get('gamifikasi/tantangan/{tantangan}', [TantanganGamifikasiController::class, 'show']);
    Route::post('gamifikasi/tantangan/{tantangan}/kerjakan', [PermainanGamifikasiController::class, 'kerjakan']);
    Route::get('gamifikasi/badge', [BadgeController::class, 'index']);
    Route::get('gamifikasi/badge/{badge}', [BadgeController::class, 'show']);
    Route::get('gamifikasi/ringkasan', [PermainanGamifikasiController::class, 'ringkasan']);
    Route::get('gamifikasi/progres', [PermainanGamifikasiController::class, 'progres']);
    Route::get('gamifikasi/riwayat-permainan', [PermainanGamifikasiController::class, 'riwayatPermainan']);
    Route::get('gamifikasi/riwayat-poin', [PermainanGamifikasiController::class, 'riwayatPoin']);
    Route::get('gamifikasi/badge-siswa', [PermainanGamifikasiController::class, 'badgeSiswa']);

    // MANAJEMEN MODUL, MATERI & LEVEL SISWA (HANYA GURU)
    Route::middleware('guru')->group(function () {
        Route::patch('siswa/{siswa}/level', [SiswaController::class, 'updateLevel']);

        Route::post('modul', [ModulController::class, 'store']);
        Route::put('modul/{modul}', [ModulController::class, 'update']);
        Route::patch('modul/{modul}', [ModulController::class, 'update']);
        Route::delete('modul/{modul}', [ModulController::class, 'destroy']);

        Route::post('materi', [MateriController::class, 'store']);
        Route::put('materi/{materi}', [MateriController::class, 'update']);
        Route::patch('materi/{materi}', [MateriController::class, 'update']);
        Route::delete('materi/{materi}', [MateriController::class, 'destroy']);

        Route::post('latihan-soal', [LatihanSoalController::class, 'store']);
        Route::put('latihan-soal/{latihan_soal}', [LatihanSoalController::class, 'update']);
        Route::patch('latihan-soal/{latihan_soal}', [LatihanSoalController::class, 'update']);
        Route::delete('latihan-soal/{latihan_soal}', [LatihanSoalController::class, 'destroy']);

        // MANAJEMEN GAMIFIKASI (HANYA GURU)
        Route::post('gamifikasi/aktivitas', [AktivitasGamifikasiController::class, 'store']);
        Route::put('gamifikasi/aktivitas/{aktivitas}', [AktivitasGamifikasiController::class, 'update']);
        Route::patch('gamifikasi/aktivitas/{aktivitas}', [AktivitasGamifikasiController::class, 'update']);
        Route::patch('gamifikasi/aktivitas/{aktivitas}/kesulitan', [AktivitasGamifikasiController::class, 'updateKesulitan']);
        Route::delete('gamifikasi/aktivitas/{aktivitas}', [AktivitasGamifikasiController::class, 'destroy']);

        Route::post('gamifikasi/tantangan', [TantanganGamifikasiController::class, 'store']);
        Route::put('gamifikasi/tantangan/{tantangan}', [TantanganGamifikasiController::class, 'update']);
        Route::patch('gamifikasi/tantangan/{tantangan}', [TantanganGamifikasiController::class, 'update']);
        Route::delete('gamifikasi/tantangan/{tantangan}', [TantanganGamifikasiController::class, 'destroy']);

        Route::post('gamifikasi/badge', [BadgeController::class, 'store']);
        Route::put('gamifikasi/badge/{badge}', [BadgeController::class, 'update']);
        Route::patch('gamifikasi/badge/{badge}', [BadgeController::class, 'update']);
        Route::delete('gamifikasi/badge/{badge}', [BadgeController::class, 'destroy']);
    });

    // KOMUNIKASI ORANG TUA & GURU (PESAN & DETAIL PESAN)
    Route::get('pesan/kontak', [PesanController::class, 'kontak']);
    Route::get('pesan', [PesanController::class, 'index']);
    Route::post('pesan', [PesanController::class, 'store']);
    Route::get('pesan/{pesan}', [PesanController::class, 'show']);
    Route::delete('pesan/detail/{detail_pesan}', [PesanController::class, 'destroy']);
});