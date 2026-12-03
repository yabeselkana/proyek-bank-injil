<?php
namespace App\Filament\Resources;
use Filament\Forms\Components\{TextInput, Textarea, RichEditor, Toggle, Select, FileUpload, DateTimePicker};
class SectionResource extends ManagedResource
{
 protected static ?string $model = \App\Models\Section::class;
 protected static ?string $modelLabel = 'Bagian Website';
 protected static ?string $pluralModelLabel = 'Bagian Website';
 protected static string | \UnitEnum | null $navigationGroup = 'Website';
 protected static function fields(): array { return [TextInput::make('key')->label('Kode bagian')->required()->unique(ignoreRecord: true)->disabled(fn(string $operation) => $operation === 'edit')->dehydrated()->helperText('Kode digunakan untuk menghubungkan bagian dengan desain halaman.'), Textarea::make('title')->label('Judul')->required()->maxLength(255)->rows(2)->helperText('Gunakan Enter untuk memisahkan baris headline visual-hero.'), TextInput::make('eyebrow')->label('Label kecil'), Textarea::make('description')->label('Deskripsi'), static::imageField(), TextInput::make('button_label')->label('Teks tombol'), TextInput::make('button_url')->label('Tujuan tombol')->rules(['regex:~^(/(?!/)|https?://|mailto:|tel:|#)[^\\\\]*$~']), TextInput::make('sort_order')->label('Urutan')->numeric()->default(0), FileUpload::make('audio_path')->label('Audio narasi pengganti')->disk('public')->directory('audio')->acceptedFileTypes(['audio/mpeg', 'audio/mp4', 'audio/wav', 'audio/x-wav'])->maxSize(15360)->helperText('Khusus hero-narration. Kosongkan untuk suara bawaan. Isi konten di bawah menjadi transkrip; setelah mengubah naskah, unggah rekaman yang sesuai.'), static::bodyField()]; }
 public static function getPages(): array { return ['index' => SectionResource\Pages\ManageSection::route('/')]; }
 
}
