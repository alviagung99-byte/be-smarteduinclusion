<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('badge', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->text('deskripsi')->nullable();
            $table->string('ikon')->nullable();
            $table->enum('syarat_jenis', ['total_poin', 'jumlah_selesai', 'skor_sempurna']);
            $table->integer('syarat_nilai');
            $table->integer('poin_bonus')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('badge');
    }
};
