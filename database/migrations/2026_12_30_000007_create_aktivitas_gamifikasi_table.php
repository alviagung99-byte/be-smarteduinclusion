<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aktivitas_gamifikasi', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', [
                'matching_mission',
                'counting_adventure',
                'word_builder',
                'story_sequence',
                'memory_challenge',
                'daily_life_mission',
            ])->unique();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->enum('tingkat_kesulitan', ['dasar', 'menengah', 'lanjut'])->default('dasar');
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aktivitas_gamifikasi');
    }
};
