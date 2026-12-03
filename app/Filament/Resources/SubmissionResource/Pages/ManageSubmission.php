<?php
namespace App\Filament\Resources\SubmissionResource\Pages;
use App\Filament\Resources\SubmissionResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions\CreateAction;
class ManageSubmission extends ManageRecords
{
 protected static string $resource = SubmissionResource::class;
 protected function getHeaderActions(): array { return [CreateAction::make()->modalWidth('5xl')]; }
}
