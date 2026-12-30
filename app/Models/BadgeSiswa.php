<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BadgeSiswa extends Model
{
    use HasFactory;

    protected $table = 'badge_siswa';

    protected $fillable = [
        'siswa_id',
        'badge_id',
        'diperoleh_pada',
    ];

    protected function casts(): array
    {
        return [
            'diperoleh_pada' => 'datetime',
        ];
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function badge()
    {
        return $this->belongsTo(Badge::class);
    }
}
