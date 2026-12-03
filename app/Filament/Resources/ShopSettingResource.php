<?php

namespace App\Filament\Resources;

use App\Models\ShopSetting;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ShopSettingResource extends ManagedResource
{
    protected static ?string $model = ShopSetting::class;

    protected static ?string $modelLabel = 'Pengaturan Toko';

    protected static ?string $pluralModelLabel = 'Pengaturan Toko';

    protected static string|\UnitEnum|null $navigationGroup = 'Toko';

    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool
    {
        return false;
    }

    protected static function fields(): array
    {
        return [
            TextInput::make('title')->label('Judul toko')->required()->maxLength(150)->columnSpanFull(),
            Textarea::make('description')->label('Deskripsi toko')->maxLength(1000)->columnSpanFull(),
            TextInput::make('bank_name')->label('Nama bank')->maxLength(100),
            TextInput::make('bank_account')->label('Nomor rekening')->regex('/^[0-9 -]+$/')->maxLength(60),
            TextInput::make('bank_holder')->label('Atas nama rekening')->maxLength(150),
            TextInput::make('whatsapp')->label('WhatsApp admin toko')->tel()->regex('/^\\+?[0-9 ()-]{8,25}$/')->helperText('Contoh format: 62812…'),
            Textarea::make('payment_instructions')->label('Petunjuk pembayaran tambahan')->maxLength(2000)->columnSpanFull(),
            Toggle::make('checkout_enabled')->label('Buka pemesanan')->helperText('Aktifkan setelah rekening dan produk asli siap. Produk bertanda contoh tetap tidak dapat dibeli.'),
            Toggle::make('midtrans_enabled')->label('Aktifkan pilihan Midtrans')->helperText('Opsional. Isi MIDTRANS_SERVER_KEY dan MIDTRANS_IS_PRODUCTION pada konfigurasi server. Webhook: /pembayaran/midtrans/notifikasi. Memerlukan akun merchant; transaksi berhasil dikenakan biaya oleh Midtrans.'),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Toko')->wrap(),
            IconColumn::make('checkout_enabled')->label('Pemesanan dibuka')->boolean(),
            TextColumn::make('bank_name')->label('Bank penerima')->placeholder('Belum diisi'),
            IconColumn::make('midtrans_enabled')->label('Midtrans')->boolean(),
        ])->recordActions([EditAction::make()->modalWidth('4xl')]);
    }

    public static function getPages(): array
    {
        return ['index' => ShopSettingResource\Pages\ManageShopSetting::route('/')];
    }
}
