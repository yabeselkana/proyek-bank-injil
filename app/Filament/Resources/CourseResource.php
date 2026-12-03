<?php
namespace App\Filament\Resources;
use Filament\Forms\Components\{TextInput, Textarea, RichEditor, Toggle, Select, FileUpload, DateTimePicker};
class CourseResource extends ManagedResource
{
 protected static ?string $model = \App\Models\Course::class;
 protected static ?string $modelLabel = 'Kelas KPBI';
 protected static ?string $pluralModelLabel = 'Kelas KPBI';
 protected static string | \UnitEnum | null $navigationGroup = 'Portal Peserta';
 protected static function fields(): array { return [static::titleField(), static::slugField(), Textarea::make('description')->label('Deskripsi')->columnSpanFull(), static::imageField(), Toggle::make('is_published')->label('Terbit')->default(false)]; }
 public static function getPages(): array { return ['index' => CourseResource\Pages\ManageCourse::route('/')]; }
 
}
