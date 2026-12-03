<?php
namespace App\Filament\Resources;
use Filament\Forms\Components\{TextInput, Textarea, RichEditor, Toggle, Select, FileUpload, DateTimePicker};
class MediaResource extends ManagedResource
{
 protected static ?string $model = \App\Models\Media::class;
 protected static ?string $modelLabel = 'Pustaka Media';
 protected static ?string $pluralModelLabel = 'Pustaka Media';
 protected static string | \UnitEnum | null $navigationGroup = 'Website';
 protected static function fields(): array { return [static::titleField(), TextInput::make('alt')->label('Deskripsi gambar'), FileUpload::make('path')->label('Berkas gambar')->disk('public')->directory('uploads')->image()->maxSize(8192)->required()->columnSpanFull()]; }
 public static function getPages(): array { return ['index' => MediaResource\Pages\ManageMedia::route('/')]; }
 
}
