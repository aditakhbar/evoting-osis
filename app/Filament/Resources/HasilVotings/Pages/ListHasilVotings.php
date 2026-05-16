<?php

namespace App\Filament\Resources\HasilVotings\Pages;

use App\Filament\Resources\HasilVotings\HasilVotingResource;
use Filament\Resources\Pages\ListRecords;

class ListHasilVotings extends ListRecords
{
    protected static string $resource = HasilVotingResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}