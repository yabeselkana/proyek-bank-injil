<?php
namespace App\Filament\Resources;
use Filament\Forms\Components\{TextInput, Textarea, RichEditor, Toggle, Select, FileUpload, DateTimePicker};
class PostResource extends ManagedResource
{
 protected static ?string $model = \App\Models\Post::class;
 protected static ?string $modelLabel = 'Artikel & Blog';
 protected static ?string $pluralModelLabel = 'Artikel & Blog';
 protected static string | \UnitEnum | null $navigationGroup = 'Website';
 protected static function fields(): array { return [static::titleField(), static::slugField(), TextInput::make('author')->label('Penulis')->required(), TextInput::make('category')->label('Kategori')->default('KPBI')->required(), Textarea::make('excerpt')->label('Ringkasan')->columnSpanFull(), static::imageField(), DateTimePicker::make('published_at')->label('Tanggal terbit')->seconds(false)->required(), Toggle::make('is_published')->label('Terbit')->default(false), static::bodyField()]; }
 public static function getPages(): array { return ['index' => PostResource\Pages\ManagePost::route('/')]; }
 
}
