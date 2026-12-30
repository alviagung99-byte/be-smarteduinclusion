<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    use HasFactory;

    protected $table = 'badge';

    protected $fillable = [
        'nama',
        'deskripsi',
        'ikon',
        'syarat_jenis',
        'syarat_nilai',
        'poin_bonus',
    ];

    protected function casts(): array
    {
        return [
            'syarat_nilai' => 'integer',
            'poin_bonus' => 'integer',
        ];
    }

    public function badgeSiswa()
    {
        return $this->hasMany(BadgeSiswa::class);
    }
}
