<?php

namespace App\Filament\Resources\HasilVotings\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class HasilVotingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('siswa_id')
                    ->relationship('siswa', 'id')
                    ->required(),
                Select::make('kandidat_id')
                    ->relationship('kandidat', 'id')
                    ->required(),
                Select::make('pemilihan_id')
                    ->relationship('pemilihan', 'id')
                    ->required(),
                DateTimePicker::make('voted_at')
                    ->required(),
            ]);
    }
}
