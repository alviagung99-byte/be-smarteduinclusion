<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JawabanSiswa extends Model
{
    use HasFactory;

    protected $table = 'jawaban_siswa';

    protected $fillable = [
        'hasil_latihan_id',
        'latihan_soal_id',
        'pilihan_jawaban_id',
        'is_benar',
        'poin_didapat',
    ];

    protected function casts(): array
    {
        return [
            'is_benar' => 'boolean',
            'poin_didapat' => 'integer',
        ];
    }

    public function hasilLatihan()
    {
        return $this->belongsTo(HasilLatihan::class);
    }

    public function latihanSoal()
    {
        return $this->belongsTo(LatihanSoal::class);
    }

    public function pilihanJawaban()
    {
        return $this->belongsTo(PilihanJawaban::class);
    }
}
