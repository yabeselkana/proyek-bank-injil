<?php
namespace App\Filament\Resources;
use Filament\Forms\Components\{TextInput, Textarea, RichEditor, Toggle, Select, FileUpload, DateTimePicker};
class PageResource extends ManagedResource
{
 protected static ?string $model = \App\Models\Page::class;
 protected static ?string $modelLabel = 'Halaman';
 protected static ?string $pluralModelLabel = 'Halaman';
 protected static string | \UnitEnum | null $navigationGroup = 'Website';
 protected static function fields(): array { return [static::titleField(), static::slugField()->helperText('Alamat halaman mengikuti slug ini. Konten beranda dan judul blog diatur melalui Bagian Website.'), Textarea::make('excerpt')->label('Ringkasan')->columnSpanFull(), static::bodyField(), Toggle::make('is_published')->label('Terbit')->default(true)]; }
 public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder { return parent::getEloquentQuery()->whereNotIn('slug', ['home', 'blog']); }
 public static function getPages(): array { return ['index' => PageResource\Pages\ManagePage::route('/')]; }
 
}
