<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LatihanSoal extends Model
{
    use HasFactory;

    protected $table = 'latihan_soal';

    protected $fillable = [
        'materi_id',
        'pertanyaan',
        'gambar',
        'urutan',
        'poin',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'poin' => 'integer',
        ];
    }

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }

    public function pilihanJawaban()
    {
        return $this->hasMany(PilihanJawaban::class);
    }
}
