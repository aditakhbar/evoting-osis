<?php

namespace App\Filament\Resources\HasilVotings\Pages;

use App\Filament\Resources\HasilVotings\HasilVotingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHasilVoting extends EditRecord
{
    protected static string $resource = HasilVotingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
