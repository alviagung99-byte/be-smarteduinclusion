<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    use HasFactory;

    protected $table = 'pesan';

    protected $fillable = [
        'orang_tua_user_id',
        'guru_user_id',
        'siswa_id',
    ];

    public function orangTuaUser()
    {
        return $this->belongsTo(User::class, 'orang_tua_user_id');
    }

    public function guruUser()
    {
        return $this->belongsTo(User::class, 'guru_user_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function detailPesan()
    {
        return $this->hasMany(DetailPesan::class, 'pesan_id');
    }

    public function pesanTerakhir()
    {
        return $this->hasOne(DetailPesan::class, 'pesan_id')->latestOfMany();
    }
}
