<?php
namespace App\Filament\Resources\LessonResource\Pages;
use App\Filament\Resources\LessonResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions\CreateAction;
class ManageLesson extends ManageRecords
{
 protected static string $resource = LessonResource::class;
 protected function getHeaderActions(): array { return [CreateAction::make()->modalWidth('5xl')]; }
}
