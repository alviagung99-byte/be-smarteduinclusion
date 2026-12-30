<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AktivitasGamifikasi extends Model
{
    use HasFactory;

    protected $table = 'aktivitas_gamifikasi';

    protected $fillable = [
        'jenis',
        'nama',
        'deskripsi',
        'tingkat_kesulitan',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
        ];
    }

    public function tantangan()
    {
        return $this->hasMany(TantanganGamifikasi::class)->orderBy('urutan');
    }

    public function progresSiswa()
    {
        return $this->hasMany(ProgresGamifikasiSiswa::class);
    }
}
