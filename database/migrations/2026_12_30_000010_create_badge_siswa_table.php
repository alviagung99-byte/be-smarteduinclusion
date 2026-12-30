<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('badge_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('badge_id')->constrained('badge')->cascadeOnDelete();
            $table->timestamp('diperoleh_pada')->useCurrent();
            $table->timestamps();

            $table->unique(['siswa_id', 'badge_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('badge_siswa');
    }
};
