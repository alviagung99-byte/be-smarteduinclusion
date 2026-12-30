<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPoinSiswa extends Model
{
    use HasFactory;

    protected $table = 'riwayat_poin_siswa';

    protected $fillable = [
        'siswa_id',
        'sumber',
        'referensi_id',
        'poin',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'referensi_id' => 'integer',
            'poin' => 'integer',
        ];
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
