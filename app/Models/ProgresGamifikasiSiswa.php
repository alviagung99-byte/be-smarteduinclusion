<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgresGamifikasiSiswa extends Model
{
    use HasFactory;

    protected $table = 'progres_gamifikasi_siswa';

    protected $fillable = [
        'siswa_id',
        'aktivitas_gamifikasi_id',
        'level_saat_ini',
        'jumlah_percobaan',
        'jumlah_berhasil',
        'rata_rata_skor',
        'skor_tertinggi',
        'terakhir_main_pada',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_percobaan' => 'integer',
            'jumlah_berhasil' => 'integer',
            'rata_rata_skor' => 'integer',
            'skor_tertinggi' => 'integer',
            'terakhir_main_pada' => 'datetime',
        ];
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function aktivitas()
    {
        return $this->belongsTo(AktivitasGamifikasi::class, 'aktivitas_gamifikasi_id');
    }
}
