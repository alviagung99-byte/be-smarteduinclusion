<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jawaban_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hasil_latihan_id')->constrained('hasil_latihan')->cascadeOnDelete();
            $table->foreignId('latihan_soal_id')->constrained('latihan_soal')->cascadeOnDelete();
            $table->foreignId('pilihan_jawaban_id')->constrained('pilihan_jawaban')->cascadeOnDelete();
            $table->boolean('is_benar');
            $table->integer('poin_didapat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jawaban_siswa');
    }
};
