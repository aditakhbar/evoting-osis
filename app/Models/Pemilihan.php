<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemilihan extends Model
{
    protected $fillable = ['judul', 'mulai', 'selesai', 'status'];

    protected $casts = [
        'mulai'   => 'datetime',
        'selesai' => 'datetime',
    ];

    public function kandidats(): HasMany
    {
        return $this->hasMany(Kandidat::class);
    }

    public function hasilVotings(): HasMany
    {
        return $this->hasMany(HasilVoting::class);
    }

    // Helper: cek apakah pemilihan sedang aktif
    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }
}