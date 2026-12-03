<?php
namespace App\Filament\Resources;
use Filament\Forms\Components\{TextInput, Textarea, RichEditor, Toggle, Select, FileUpload, DateTimePicker};
class LessonResource extends ManagedResource
{
 protected static ?string $model = \App\Models\Lesson::class;
 protected static ?string $modelLabel = 'Materi & Video';
 protected static ?string $pluralModelLabel = 'Materi & Video';
 protected static string | \UnitEnum | null $navigationGroup = 'Portal Peserta';
 protected static function fields(): array { return [static::titleField(), Select::make('course_id')->label('Kelas')->relationship('course', 'title')->required()->searchable(), TextInput::make('video_url')->label('URL video')->url()->helperText('YouTube, Vimeo, atau tautan video HTTPS.'), FileUpload::make('file_path')->label('Modul privat (PDF)')->disk('local')->directory('materials')->visibility('private')->acceptedFileTypes(['application/pdf'])->maxSize(20480), TextInput::make('sort_order')->label('Urutan')->numeric()->default(0), Toggle::make('is_published')->label('Terbit')->default(false), static::bodyField()]; }
 public static function getPages(): array { return ['index' => LessonResource\Pages\ManageLesson::route('/')]; }
 
}
