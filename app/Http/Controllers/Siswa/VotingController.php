<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\HasilVoting;
use App\Models\Kandidat;
use App\Models\Pemilihan;
use Illuminate\Http\Request;

class VotingController extends Controller
{
    public function index()
    {
        $siswa = session('siswa');

        $pemilihan = Pemilihan::whereIn('status', ['aktif', 'selesai'])->latest()->first();

        if (!$pemilihan) {
            return view('siswa.voting', ['pemilihan' => null, 'kandidats' => []]);
        }

        if ($pemilihan->status === 'selesai') {
            return redirect()->route('siswa.hasil');
        }

        if ($siswa->sudah_voting) {
            return view('siswa.sudah-voting', compact('pemilihan'));
        }

        $kandidats = Kandidat::where('pemilihan_id', $pemilihan->id)
            ->orderBy('nomor_urut')
            ->get();

        return view('siswa.voting', compact('pemilihan', 'kandidats'));
    }

    public function vote(Request $request)
    {
        $siswa = session('siswa');
        $request->validate(['kandidat_id' => 'required|exists:kandidats,id']);

        if ($siswa->sudah_voting) {
            return redirect()->route('siswa.voting')->withErrors(['msg' => 'Kamu sudah voting!']);
        }

        HasilVoting::create([
            'siswa_id'     => $siswa->id,
            'kandidat_id'  => $request->kandidat_id,
            'pemilihan_id' => $request->pemilihan_id,
            'voted_at'     => now(),
        ]);

        \App\Models\Siswa::where('id', $siswa->id)->update(['sudah_voting' => true]);
        session(['siswa' => \App\Models\Siswa::find($siswa->id)]);

        return redirect()->route('siswa.voting');
    }

    public function hasil()
    {
        $pemilihan = Pemilihan::where('status', 'selesai')
            ->whereHas('hasilVotings')
            ->latest()
            ->first();

        if (!$pemilihan) {
            return view('siswa.hasil', [
                'pemilihan' => null,
                'kandidats' => collect(),
                'pemenang'  => null,
                'total'     => 0,
            ]);
        }

        $total = HasilVoting::where('pemilihan_id', $pemilihan->id)->count();

        $kandidats = Kandidat::where('pemilihan_id', $pemilihan->id)
            ->withCount('hasilVotings')
            ->orderByDesc('hasil_votings_count')
            ->get()
            ->map(function ($k) use ($total) {
                $k->persen = $total > 0 ? round($k->hasil_votings_count / $total * 100, 1) : 0;
                return $k;
            });

        $pemenang = $kandidats->first();

        return view('siswa.hasil', compact('pemilihan', 'kandidats', 'pemenang', 'total'));
    }
}