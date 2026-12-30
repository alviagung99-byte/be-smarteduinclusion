<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'user_id',
        'orang_tua_id',
        'kelas_id',
        'nis',
        'nama_lengkap',
        'level',
        'total_poin_gamifikasi',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'total_poin_gamifikasi' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orangTua()
    {
        return $this->belongsTo(OrangTua::class);
    }

    public function dataKelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function hasilLatihan()
    {
        return $this->hasMany(HasilLatihan::class);
    }

    public function badgeSiswa()
    {
        return $this->hasMany(BadgeSiswa::class);
    }

    public function progresGamifikasi()
    {
        return $this->hasMany(ProgresGamifikasiSiswa::class);
    }

    public function riwayatPermainan()
    {
        return $this->hasMany(RiwayatPermainan::class);
    }

    public function riwayatPoin()
    {
        return $this->hasMany(RiwayatPoinSiswa::class);
    }
}
