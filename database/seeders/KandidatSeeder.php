<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kandidat;
use App\Models\Pemilihan;

class KandidatSeeder extends Seeder
{
    public function run(): void
    {
        $pemilihan = Pemilihan::first();

        $kandidats = [
            [
                'nomor_urut'  => 1,
                'nama'        => 'Ahmad Fajar',
                'kelas'       => 'XI TKJ 1',
                'visi'        => 'Mewujudkan OSIS yang aktif, kreatif, dan berprestasi.',
                'misi'        => 'Meningkatkan kegiatan ekstrakurikuler dan prestasi siswa.',
                'foto'        => null,
            ],
            [
                'nomor_urut'  => 2,
                'nama'        => 'Siti Rahayu',
                'kelas'       => 'XI RPL 1',
                'visi'        => 'Membangun OSIS yang solid, inovatif, dan transparan.',
                'misi'        => 'Mengoptimalkan program kerja OSIS untuk seluruh siswa.',
                'foto'        => null,
            ],
            [
                'nomor_urut'  => 3,
                'nama'        => 'Budi Prakoso',
                'kelas'       => 'XI TKJ 2',
                'visi'        => 'Menciptakan lingkungan sekolah yang harmonis dan berprestasi.',
                'misi'        => 'Mendorong partisipasi aktif siswa dalam kegiatan sekolah.',
                'foto'        => null,
            ],
        ];

        foreach ($kandidats as $k) {
            Kandidat::create([
                'pemilihan_id' => $pemilihan->id,
                'nomor_urut'   => $k['nomor_urut'],
                'nama'         => $k['nama'],
                'kelas'        => $k['kelas'],
                'visi'         => $k['visi'],
                'misi'         => $k['misi'],
                'foto'         => $k['foto'],
            ]);
        }
    }
}