<?php

namespace App\Filament\Resources\ParticipantGroupResource\Pages;

use App\Filament\Resources\ParticipantGroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageParticipantGroup extends ManageRecords
{
    protected static string $resource = ParticipantGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah kelompok')->modalWidth('lg'),
        ];
    }
}
