<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwalpiket extends Model
{

    protected $fillable = [
        'Siswa_id',
        'hari_id',
        'nama_petugas',
        'keterangan',
    ];
}
