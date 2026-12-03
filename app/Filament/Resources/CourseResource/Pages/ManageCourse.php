<?php
namespace App\Filament\Resources\CourseResource\Pages;
use App\Filament\Resources\CourseResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions\CreateAction;
class ManageCourse extends ManageRecords
{
 protected static string $resource = CourseResource::class;
 protected function getHeaderActions(): array { return [CreateAction::make()->modalWidth('5xl')]; }
}
