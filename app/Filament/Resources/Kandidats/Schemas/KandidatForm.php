<?php

namespace App\Filament\Resources\Kandidats\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use App\Models\Kandidat;
use App\Models\Pemilihan;

class KandidatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('pemilihan_id')
                    ->label('Pemilihan')
                    ->options(Pemilihan::all()->pluck('judul', 'id'))
                    ->required()
                    ->live(),

                TextInput::make('nama')
                    ->label('Nama Kandidat')
                    ->required(),

                Select::make('kelas')
                    ->label('Kelas')
                    ->options(\App\Models\Kelas::all()->pluck('nama', 'nama'))
                    ->required()
                    ->searchable(),

                TextInput::make('nomor_urut')
                    ->label('Nomor Urut')
                    ->numeric()
                    ->required()
                    ->default(function () {
                        return Kandidat::max('nomor_urut') + 1 ?? 1;
                    }),

FileUpload::make('foto')
    ->label('Foto')
    ->image()
    ->disk('public')
    ->directory('kandidats')
    ->nullable(),

                Textarea::make('visi')
                    ->label('Visi')
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('misi')
                    ->label('Misi')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}