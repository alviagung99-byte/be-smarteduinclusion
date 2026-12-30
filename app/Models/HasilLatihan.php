<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilLatihan extends Model
{
    use HasFactory;

    protected $table = 'hasil_latihan';

    protected $fillable = [
        'siswa_id',
        'materi_id',
        'jumlah_soal',
        'jumlah_benar',
        'total_poin',
        'maksimal_poin',
        'nilai',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_soal' => 'integer',
            'jumlah_benar' => 'integer',
            'total_poin' => 'integer',
            'maksimal_poin' => 'integer',
            'nilai' => 'integer',
        ];
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }

    public function jawabanSiswa()
    {
        return $this->hasMany(JawabanSiswa::class);
    }
}
