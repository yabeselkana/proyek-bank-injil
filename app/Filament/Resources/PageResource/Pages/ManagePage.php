<?php
namespace App\Filament\Resources\PageResource\Pages;
use App\Filament\Resources\PageResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions\CreateAction;
class ManagePage extends ManageRecords
{
 protected static string $resource = PageResource::class;
 protected function getHeaderActions(): array { return [CreateAction::make()->modalWidth('5xl')]; }
}
