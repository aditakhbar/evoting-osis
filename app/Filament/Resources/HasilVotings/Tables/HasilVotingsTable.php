<?php

namespace App\Filament\Resources\HasilVotings\Tables;

use App\Models\HasilVoting;
use App\Models\Pemilihan;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class HasilVotingsTable
{
    public static function configure(Table $table): Table
    {
        $pemilihanOptions = Pemilihan::orderByDesc('id')->pluck('judul', 'id')->toArray();

        return $table
            ->columns([
                TextColumn::make('nomor_urut')
                    ->label('No')
                    ->sortable(),
                TextColumn::make('nama')
                    ->label('Kandidat')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('kelas')
                    ->label('Kelas')
                    ->searchable(),
                TextColumn::make('hasil_votings_count')
                    ->label('Total Suara')
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                TextColumn::make('persen')
                    ->label('Persentase')
                    ->suffix('%'),
            ])
            ->filters([
                SelectFilter::make('pemilihan_id')
                    ->label('Pemilihan')
                    ->options($pemilihanOptions)
                    ->query(function ($query, $data) {
                        if (!empty($data['value'])) {
                            $query->where('pemilihan_id', $data['value']);
                        }
                    }),
            ])
            ->defaultSort('hasil_votings_count', 'desc')
            ->paginated(false);
    }
}