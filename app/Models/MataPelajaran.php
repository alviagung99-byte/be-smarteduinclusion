<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran';

    protected $primaryKey = 'kode_mapel';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
    ];

    public function modul()
    {
        return $this->hasMany(Modul::class, 'kode_mapel', 'kode_mapel');
    }
}
