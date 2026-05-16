<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = ['nama', 'jurusan'];

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }
}