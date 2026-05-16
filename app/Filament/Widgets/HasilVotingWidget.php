<?php

namespace App\Filament\Widgets;

use App\Models\Kandidat;
use App\Models\Pemilihan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class HasilVotingWidget extends BaseWidget
{
    protected static bool $isDiscovered = false;

    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $pemilihan = Pemilihan::whereHas('hasilVotings')->latest()->first()
            ?? Pemilihan::latest()->first();

        if (!$pemilihan) return [];

        $kandidats = Kandidat::where('pemilihan_id', $pemilihan->id)
            ->withCount('hasilVotings')
            ->orderByDesc('hasil_votings_count')
            ->get();

        $total = $kandidats->sum('hasil_votings_count');

        return $kandidats->map(function ($k, $index) use ($total) {
            $persen = $total > 0 ? round($k->hasil_votings_count / $total * 100, 1) : 0;

            $stat = Stat::make(
                ($index === 0 ? ' PEMENANG — ' : '') . $k->nomor_urut . '. ' . $k->nama,
                $k->hasil_votings_count . ' suara'
            )->description($persen . '% dari total ' . $total . ' suara');

            if ($index === 0) {
                $stat->color('success');
            }

            return $stat;
        })->toArray();
    }
}