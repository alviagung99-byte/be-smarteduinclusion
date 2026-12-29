<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modul extends Model
{
    use HasFactory;

    protected $table = 'modul';

    protected $fillable = [
        'guru_id',
        'kode_mapel',
        'nama_modul',
        'deskripsi',
        'gambar',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'kode_mapel', 'kode_mapel');
    }

    public function materi()
    {
        return $this->hasMany(Materi::class)->orderBy('urutan');
    }
}
