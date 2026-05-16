<?php

namespace App\Filament\Resources\HasilVotings;

use App\Filament\Resources\HasilVotings\Pages\ListHasilVotings;
use App\Filament\Resources\HasilVotings\Tables\HasilVotingsTable;
use App\Models\HasilVoting;
use App\Models\Kandidat;
use App\Models\Pemilihan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class HasilVotingResource extends Resource
{
    protected static ?string $model = Kandidat::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Hasil Votings';

    protected static ?string $pluralModelLabel = 'Hasil Votings';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function table(Table $table): Table
    {
        return HasilVotingsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return Kandidat::withCount('hasilVotings')
            ->selectRaw('kandidats.*, ROUND(
                (SELECT COUNT(*) FROM hasil_votings WHERE hasil_votings.kandidat_id = kandidats.id) /
                NULLIF((SELECT COUNT(*) FROM hasil_votings WHERE hasil_votings.pemilihan_id = kandidats.pemilihan_id), 0)
                * 100, 1
            ) as persen');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHasilVotings::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}