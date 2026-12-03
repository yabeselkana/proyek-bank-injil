<?php
namespace App\Filament\Resources;
use Filament\Forms\Components\{TextInput, Textarea, RichEditor, Toggle, Select, FileUpload, DateTimePicker};
class TestimonialResource extends ManagedResource
{
 protected static ?string $model = \App\Models\Testimonial::class;
 protected static ?string $modelLabel = 'Kesaksian';
 protected static ?string $pluralModelLabel = 'Kesaksian';
 protected static string | \UnitEnum | null $navigationGroup = 'Website';
 protected static function fields(): array { return [TextInput::make('name')->label('Nama')->required(), TextInput::make('role')->label('Keterangan'), Textarea::make('quote')->label('Kesaksian')->required()->columnSpanFull(), Toggle::make('is_published')->label('Terbit')->default(true)]; }
 public static function getPages(): array { return ['index' => TestimonialResource\Pages\ManageTestimonial::route('/')]; }
 
}
