<?php
namespace App\Filament\Resources;
use Filament\Forms\Components\{TextInput, Textarea, RichEditor, Toggle, Select, FileUpload, DateTimePicker};
class SubmissionResource extends ManagedResource
{
 protected static ?string $model = \App\Models\Submission::class;
 protected static ?string $modelLabel = 'Pesan & Pendaftaran';
 protected static ?string $pluralModelLabel = 'Pesan & Pendaftaran';
 protected static string | \UnitEnum | null $navigationGroup = 'Website';
 protected static function fields(): array { return [TextInput::make('name')->label('Nama')->disabled(), TextInput::make('email')->disabled(), TextInput::make('phone')->label('WhatsApp')->disabled(), TextInput::make('city')->label('Kota')->disabled(), TextInput::make('type')->label('Jenis pesan')->disabled(), Textarea::make('message')->label('Pesan')->disabled()->columnSpanFull(), Toggle::make('is_read')->label('Sudah ditindaklanjuti')]; }
 public static function getPages(): array { return ['index' => SubmissionResource\Pages\ManageSubmission::route('/')]; }
 public static function canCreate(): bool { return false; }
}
