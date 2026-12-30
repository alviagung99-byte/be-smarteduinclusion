<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TantanganGamifikasi extends Model
{
    use HasFactory;

    protected $table = 'tantangan_gamifikasi';

    protected $fillable = [
        'aktivitas_gamifikasi_id',
        'guru_id',
        'judul',
        'instruksi',
        'tingkat_kesulitan',
        'data_soal',
        'jawaban_benar',
        'poin_dasar',
        'urutan',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'data_soal' => 'array',
            'jawaban_benar' => 'array',
            'poin_dasar' => 'integer',
            'urutan' => 'integer',
            'is_aktif' => 'boolean',
        ];
    }

    public function aktivitas()
    {
        return $this->belongsTo(AktivitasGamifikasi::class, 'aktivitas_gamifikasi_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function riwayatPermainan()
    {
        return $this->hasMany(RiwayatPermainan::class);
    }
}
