<?php

namespace App\Filament\Resources\Kandidats\Tables;

use App\Models\Pemilihan;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class KandidatsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pemilihan.judul')
                    ->label('Pemilihan')
                    ->sortable(),
                TextColumn::make('nomor_urut')
                    ->label('No')
                    ->sortable(),
                TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable(),
                TextColumn::make('kelas')
                    ->label('Kelas')
                    ->searchable(),
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->circular()
                    ->width(40)
                    ->height(40),
            ])
            ->filters([
                SelectFilter::make('pemilihan_id')
                    ->label('Pemilihan')
                    ->options(Pemilihan::orderByDesc('id')->pluck('judul', 'id'))
                    ->placeholder('Semua Pemilihan'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}