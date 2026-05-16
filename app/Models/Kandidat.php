<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kandidat extends Model
{
    protected $fillable = [
        'pemilihan_id', 'nama', 'kelas', 'foto',
        'visi', 'misi', 'nomor_urut',
    ];

    public function pemilihan(): BelongsTo
    {
        return $this->belongsTo(Pemilihan::class);
    }

    public function hasilVotings(): HasMany
    {
        return $this->hasMany(HasilVoting::class);
    }

    // Hitung total suara kandidat ini
    public function totalSuara(): int
    {
        return $this->hasilVotings()->count();
    }
}