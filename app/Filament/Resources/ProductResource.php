<?php

namespace App\Filament\Resources;

use App\Models\Product;
use App\Support\SafeHtml;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductResource extends ManagedResource
{
    protected static ?string $model = Product::class;

    protected static ?string $modelLabel = 'Produk';

    protected static ?string $pluralModelLabel = 'Produk Merchandise';

    protected static string|\UnitEnum|null $navigationGroup = 'Toko';

    protected static ?int $navigationSort = 1;

    protected static function fields(): array
    {
        return [
            static::titleField(), static::slugField(),
            Select::make('category')->label('Kategori')->options(['buku' => 'Buku', 'baju' => 'Baju', 'lainnya' => 'Lainnya'])->required(),
            TextInput::make('sort_order')->label('Urutan')->integer()->minValue(0)->default(0)->required(),
            Textarea::make('description')->label('Ringkasan')->maxLength(1000)->columnSpanFull(),
            FileUpload::make('image')->label('Unggah foto utama')->disk('public')->directory('uploads/products')
                ->visibility('public')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(8192)->imagePreviewHeight('220')->columnSpanFull()->preventFilePathTampering()
                ->fetchFileInformation(false)
                ->getUploadedFileUsing(static function (string $file): ?array {
                    $url = SafeHtml::image($file);

                    if (! $url || (! str_starts_with($url, '/') && ! preg_match('~^https?://~i', $url))) {
                        return null;
                    }

                    return ['name' => basename(parse_url($url, PHP_URL_PATH) ?: $file), 'size' => 0, 'type' => null, 'url' => $url];
                })
                ->helperText('Pilih atau tarik foto dari komputer. JPG, PNG, atau WebP, maksimal 8 MB. Jika kosong, foto pertama dari galeri menjadi foto utama.'),
            FileUpload::make('gallery')->label('Galeri foto produk')->disk('public')->directory('uploads/products')
                ->visibility('public')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->multiple()->reorderable()->appendFiles()->maxFiles(19)->maxSize(8192)->preventFilePathTampering()
                ->panelLayout('grid')->imagePreviewHeight('120')->columnSpanFull()
                ->helperText('Unggah beberapa foto sekaligus. Tarik untuk mengatur urutan. Maksimal 19 foto tambahan, masing-masing 8 MB. Foto yang dihapus dari galeri tidak lagi tampil di toko.'),
            Toggle::make('is_published')->label('Tampilkan di toko')->default(false),
            Toggle::make('is_demo')->label('Produk contoh — pembelian diblokir')->helperText('Matikan hanya setelah harga, foto, varian, dan stok asli sudah benar.')->default(true)->columnSpanFull(),
            static::bodyField(),
            Repeater::make('variants')->label('Varian, harga, dan stok')->relationship()->schema([
                TextInput::make('name')->label('Nama / ukuran / warna')->required()->maxLength(150),
                TextInput::make('sku')->label('SKU unik')->required()->maxLength(100)->distinct()->unique(ignoreRecord: true),
                TextInput::make('price')->label('Harga (Rp)')->integer()->minValue(1)->maxValue(100000000)->required(),
                TextInput::make('stock')->label('Stok tersedia')->integer()->minValue(0)->maxValue(1000000)->required(),
                Toggle::make('is_active')->label('Aktif')->default(true),
            ])->columns(2)->minItems(1)->defaultItems(1)->deletable(false)->columnSpanFull()->helperText('Stok berkurang saat pesanan dibuat. Pesanan yang dibatalkan mengembalikan stok satu kali. Matikan varian atau tampilan produk untuk mengarsipkan; data pesanan tetap tersimpan.'),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Produk')->searchable()->wrap(),
            TextColumn::make('category')->label('Kategori')->badge(),
            IconColumn::make('is_published')->label('Tampil')->boolean(),
            IconColumn::make('is_demo')->label('Contoh')->boolean(),
            TextColumn::make('variants_sum_stock')->sum('variants', 'stock')->label('Stok tersedia'),
        ])->recordActions([EditAction::make()->modalWidth('5xl')])->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return ['index' => ProductResource\Pages\ManageProduct::route('/')];
    }
}
