<?php
namespace App\Filament\Resources;
use Filament\Forms\Components\{TextInput, Textarea, RichEditor, Toggle, Select, FileUpload, DateTimePicker};
class EventResource extends ManagedResource
{
 protected static ?string $model = \App\Models\Event::class;
 protected static ?string $modelLabel = 'Jadwal Pertemuan';
 protected static ?string $pluralModelLabel = 'Jadwal Pertemuan';
 protected static string | \UnitEnum | null $navigationGroup = 'Portal Peserta';
 protected static function fields(): array { return [static::titleField(), TextInput::make('type')->label('Program')->required()->default('KPBI'), Select::make('course_id')->label('Kelas terkait')->relationship('course','title')->searchable(), TextInput::make('schedule_label')->label('Jadwal rutin')->helperText('Contoh: Setiap Minggu, 06.30 WIB'), DateTimePicker::make('starts_at')->label('Tanggal pertemuan')->seconds(false), TextInput::make('location')->label('Lokasi')->default('Online'), TextInput::make('join_url')->label('URL Zoom / siaran')->url(), Toggle::make('is_public')->label('Tampilkan untuk publik')->default(true), Toggle::make('is_published')->label('Terbit')->default(false)]; }
 public static function getPages(): array { return ['index' => EventResource\Pages\ManageEvent::route('/')]; }
 
}
