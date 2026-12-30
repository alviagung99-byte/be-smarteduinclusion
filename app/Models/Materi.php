<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materi';

    protected $fillable = [
        'modul_id',
        'judul',
        'deskripsi',
        'konten',
        'urutan',
        'level',
        'gambar',
        'video',
        'audio',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
        ];
    }

    public function modul()
    {
        return $this->belongsTo(Modul::class);
    }

    public function latihanSoal()
    {
        return $this->hasMany(LatihanSoal::class)->orderBy('urutan');
    }
}
