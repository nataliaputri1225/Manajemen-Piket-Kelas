<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hari extends Model
{
    protected $fillable = [
        'nama_hari',
    ];

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }
}
