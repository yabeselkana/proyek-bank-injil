<?php
namespace App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions\CreateAction;
class ManageUser extends ManageRecords
{
 protected static string $resource = UserResource::class;
 protected function getHeaderActions(): array { return [CreateAction::make()->modalWidth('5xl')]; }
}
