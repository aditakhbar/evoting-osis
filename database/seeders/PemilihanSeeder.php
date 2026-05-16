<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pemilihan;

class PemilihanSeeder extends Seeder
{
    public function run(): void
    {
        Pemilihan::create([
            'judul'   => 'Pemilihan Ketua OSIS 2026',
            'mulai'   => now(),
            'selesai' => now()->addDays(3),
            'status'  => 'aktif',
        ]);
    }
}