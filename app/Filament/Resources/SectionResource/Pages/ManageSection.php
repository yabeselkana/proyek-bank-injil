<?php
namespace App\Filament\Resources\SectionResource\Pages;
use App\Filament\Resources\SectionResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions\CreateAction;
class ManageSection extends ManageRecords
{
 protected static string $resource = SectionResource::class;
 protected function getHeaderActions(): array { return [CreateAction::make()->modalWidth('5xl')]; }
}
