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
        Schema::table('modul', function (Blueprint $table) {
            $table->string('kode_mapel', 20)->nullable()->after('guru_id');
            $table->foreign('kode_mapel')
                ->references('kode_mapel')
                ->on('mata_pelajaran')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('modul', function (Blueprint $table) {
            $table->dropForeign(['kode_mapel']);
            $table->dropColumn('kode_mapel');
        });
    }
};
