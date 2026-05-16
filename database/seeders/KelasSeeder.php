<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $kelas = [
            ['nama' => 'X TKJ 1', 'jurusan' => 'Teknik Komputer dan Jaringan'],
            ['nama' => 'X TKJ 2', 'jurusan' => 'Teknik Komputer dan Jaringan'],
            ['nama' => 'X RPL 1', 'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nama' => 'X RPL 2', 'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nama' => 'XI TKJ 1', 'jurusan' => 'Teknik Komputer dan Jaringan'],
            ['nama' => 'XI TKJ 2', 'jurusan' => 'Teknik Komputer dan Jaringan'],
            ['nama' => 'XI RPL 1', 'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nama' => 'XI RPL 2', 'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nama' => 'XII TKJ 1', 'jurusan' => 'Teknik Komputer dan Jaringan'],
            ['nama' => 'XII TKJ 2', 'jurusan' => 'Teknik Komputer dan Jaringan'],
            ['nama' => 'XII RPL 1', 'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nama' => 'XII RPL 2', 'jurusan' => 'Rekayasa Perangkat Lunak'],
        ];

        foreach ($kelas as $k) {
            Kelas::create($k);
        }
    }
}