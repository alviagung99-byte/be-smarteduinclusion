<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPermainan extends Model
{
    use HasFactory;

    protected $table = 'riwayat_permainan';

    protected $fillable = [
        'siswa_id',
        'tantangan_gamifikasi_id',
        'jawaban_siswa',
        'skor',
        'poin_diperoleh',
        'is_lulus',
        'durasi_detik',
    ];

    protected function casts(): array
    {
        return [
            'jawaban_siswa' => 'array',
            'skor' => 'integer',
            'poin_diperoleh' => 'integer',
            'is_lulus' => 'boolean',
            'durasi_detik' => 'integer',
        ];
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function tantangan()
    {
        return $this->belongsTo(TantanganGamifikasi::class, 'tantangan_gamifikasi_id');
    }
}
