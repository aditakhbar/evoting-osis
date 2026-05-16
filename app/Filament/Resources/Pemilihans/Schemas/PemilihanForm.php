<?php

namespace App\Filament\Resources\Pemilihans\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PemilihanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->required(),
                DateTimePicker::make('mulai')
                    ->required(),
                DateTimePicker::make('selesai')
                    ->required(),
                Select::make('status')
                    ->options(['menunggu' => 'Menunggu', 'aktif' => 'Aktif', 'selesai' => 'Selesai'])
                    ->default('menunggu')
                    ->required(),
            ]);
    }
}
