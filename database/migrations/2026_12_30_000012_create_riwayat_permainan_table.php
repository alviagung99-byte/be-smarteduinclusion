<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_permainan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('tantangan_gamifikasi_id')->constrained('tantangan_gamifikasi')->cascadeOnDelete();
            $table->json('jawaban_siswa');
            $table->integer('skor');
            $table->integer('poin_diperoleh');
            $table->boolean('is_lulus');
            $table->integer('durasi_detik')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_permainan');
    }
};
