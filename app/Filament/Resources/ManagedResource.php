<?php

namespace App\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\{EditAction, DeleteAction, DeleteBulkAction, BulkActionGroup};
use Filament\Forms\Components\{TextInput, RichEditor, Select};
use App\Models\Media;

abstract class ManagedResource extends Resource
{
    abstract protected static function fields(): array;

    public static function form(Schema $schema): Schema
    {
        return $schema->components(static::fields())->columns(2);
    }

    public static function table(Table $table): Table
    {
        $field = static::$model === \App\Models\User::class || static::$model === \App\Models\Submission::class || static::$model === \App\Models\Testimonial::class ? 'name' : 'title';
        $columns = [TextColumn::make($field)->label('Nama / Judul')->searchable()->sortable()->wrap()];
        if (static::$model === \App\Models\Section::class) $columns[] = TextColumn::make('key')->label('Bagian')->badge();
        if (static::$model === \App\Models\User::class || static::$model === \App\Models\Submission::class) $columns[] = TextColumn::make('email')->searchable();
        if (static::$model === \App\Models\Submission::class) $columns[] = TextColumn::make('type')->label('Jenis')->badge();
        if (in_array(static::$model, [\App\Models\Post::class, \App\Models\Page::class, \App\Models\Course::class, \App\Models\Lesson::class, \App\Models\Event::class])) $columns[] = \Filament\Tables\Columns\IconColumn::make('is_published')->label('Terbit')->boolean();
        $columns[] = TextColumn::make('updated_at')->label('Diperbarui')->dateTime('d M Y H:i')->sortable();
        return $table->columns($columns)->defaultSort('updated_at', 'desc')
            ->recordActions([EditAction::make()->modalWidth('5xl'), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    protected static function titleField(): TextInput { return TextInput::make('title')->label('Judul')->required()->maxLength(255); }
    protected static function slugField(): TextInput { return TextInput::make('slug')->label('Slug URL')->required()->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->unique(ignoreRecord: true)->maxLength(200); }
    protected static function bodyField(): RichEditor
    {
        return RichEditor::make('body')->label('Isi konten')->toolbarButtons(['bold', 'italic', 'underline', 'link', 'h2', 'h3', 'bulletList', 'orderedList', 'blockquote', 'undo', 'redo'])->columnSpanFull();
    }
    protected static function imageField(): Select
    {
        return Select::make('image')->label('Gambar dari pustaka media')->options(fn () => Media::pluck('title', 'path')->all() + ['/images/logo-pbi.png' => 'Logo asli Proyek BANK Injil'])->searchable()->helperText('Unggah gambar baru melalui menu Pustaka Media.');
    }
}
