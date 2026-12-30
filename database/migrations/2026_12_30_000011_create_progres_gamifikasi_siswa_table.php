<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progres_gamifikasi_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('aktivitas_gamifikasi_id')->constrained('aktivitas_gamifikasi')->cascadeOnDelete();
            $table->enum('level_saat_ini', ['dasar', 'menengah', 'lanjut'])->default('dasar');
            $table->integer('jumlah_percobaan')->default(0);
            $table->integer('jumlah_berhasil')->default(0);
            $table->integer('rata_rata_skor')->default(0);
            $table->integer('skor_tertinggi')->default(0);
            $table->timestamp('terakhir_main_pada')->nullable();
            $table->timestamps();

            $table->unique(['siswa_id', 'aktivitas_gamifikasi_id'], 'progres_siswa_aktivitas_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progres_gamifikasi_siswa');
    }
};
