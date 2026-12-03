<?php
namespace App\Filament\Resources\MediaResource\Pages;
use App\Filament\Resources\MediaResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions\CreateAction;
class ManageMedia extends ManageRecords
{
 protected static string $resource = MediaResource::class;
 protected function getHeaderActions(): array { return [CreateAction::make()->modalWidth('5xl')]; }
}
