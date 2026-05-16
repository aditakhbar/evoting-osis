<?php

namespace App\Filament\Resources\Siswas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SiswaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nis')
                    ->label('NIS')
                    ->required(),
                TextInput::make('nama')
                    ->label('Nama')
                    ->required(),
                Select::make('kelas_id')
                    ->label('Kelas')
                    ->relationship('kelas', 'nama')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn ($state, callable $set) =>
                        $set('jurusan', \App\Models\Kelas::find($state)?->jurusan)
                    ),
                TextInput::make('jurusan')
                    ->label('Jurusan')
                    ->readOnly(),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->required(),
                Toggle::make('sudah_voting')
                    ->label('Sudah Voting'),
            ]);
    }
}