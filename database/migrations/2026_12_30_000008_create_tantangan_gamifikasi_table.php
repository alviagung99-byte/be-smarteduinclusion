<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tantangan_gamifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aktivitas_gamifikasi_id')->constrained('aktivitas_gamifikasi')->cascadeOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('guru')->nullOnDelete();
            $table->string('judul');
            $table->text('instruksi')->nullable();
            $table->enum('tingkat_kesulitan', ['dasar', 'menengah', 'lanjut'])->default('dasar');
            $table->json('data_soal');
            $table->json('jawaban_benar');
            $table->integer('poin_dasar')->default(20);
            $table->integer('urutan')->default(1);
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tantangan_gamifikasi');
    }
};
