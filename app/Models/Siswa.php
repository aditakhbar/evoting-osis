<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Siswa extends Model
{
    protected $fillable = ['nis', 'nama', 'kelas', 'jurusan', 'password', 'sudah_voting'];

    protected $hidden = ['password'];

    protected $casts = [
        'sudah_voting' => 'boolean',
    ];

    public function hasilVotings(): HasMany
    {
        return $this->hasMany(HasilVoting::class);
    }

    // Cek apakah siswa sudah voting di pemilihan tertentu
    public function sudahVotingDi(int $pemilihanId): bool
    {
        return $this->hasilVotings()->where('pemilihan_id', $pemilihanId)->exists();
    }
    public function kelas()
{
    return $this->belongsTo(Kelas::class);
}
}
