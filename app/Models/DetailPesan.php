<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPesan extends Model
{
    use HasFactory;

    protected $table = 'detail_pesan';

    protected $touches = ['pesan'];

    protected $fillable = [
        'pesan_id',
        'pengirim_id',
        'isi_pesan',
        'sudah_dibaca',
    ];

    protected function casts(): array
    {
        return [
            'sudah_dibaca' => 'boolean',
        ];
    }

    public function pesan()
    {
        return $this->belongsTo(Pesan::class, 'pesan_id');
    }

    public function pengirim()
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }
}
