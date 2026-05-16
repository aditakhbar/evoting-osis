<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;
use App\Models\Kelas;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $kelasList = Kelas::all();

        $siswas = [
            ['nis' => '1001', 'nama' => 'Ahmad Fauzi',     'jurusan' => 'Teknik Komputer dan Jaringan'],
            ['nis' => '1002', 'nama' => 'Budi Santoso',    'jurusan' => 'Teknik Komputer dan Jaringan'],
            ['nis' => '1003', 'nama' => 'Citra Dewi',      'jurusan' => 'Teknik Komputer dan Jaringan'],
            ['nis' => '1004', 'nama' => 'Dina Safitri',    'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nis' => '1005', 'nama' => 'Eko Prasetyo',    'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nis' => '1006', 'nama' => 'Fajar Nugroho',   'jurusan' => 'Teknik Komputer dan Jaringan'],
            ['nis' => '1007', 'nama' => 'Gita Rahayu',     'jurusan' => 'Teknik Komputer dan Jaringan'],
            ['nis' => '1008', 'nama' => 'Hendra Wijaya',   'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nis' => '1009', 'nama' => 'Indah Permata',   'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nis' => '1010', 'nama' => 'Joko Susanto',    'jurusan' => 'Teknik Komputer dan Jaringan'],
        ];

        foreach ($siswas as $index => $s) {
            Siswa::create([
                'nis'          => $s['nis'],
                'nama'         => $s['nama'],
                'jurusan'      => $s['jurusan'],
                'password'     => Hash::make('siswa123'),
                'sudah_voting' => false,
                'kelas_id'     => $kelasList[$index % $kelasList->count()]->id,
            ]);
        }
    }
}