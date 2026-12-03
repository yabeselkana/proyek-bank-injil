<?php

namespace App\Filament\Resources;

use App\Models\Order;
use App\Support\MidtransGateway;
use App\Support\ShopOrders;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Validation\ValidationException;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $modelLabel = 'Pesanan';

    protected static ?string $pluralModelLabel = 'Pesanan';

    protected static string|\UnitEnum|null $navigationGroup = 'Toko';

    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('number')->label('Nomor pesanan'), TextInput::make('name')->label('Nama pembeli'),
            TextInput::make('email')->label('Email'), TextInput::make('phone')->label('Telepon'),
            Textarea::make('address')->label('Alamat')->columnSpanFull(), TextInput::make('city')->label('Kota'), TextInput::make('province')->label('Provinsi'),
            TextInput::make('postal_code')->label('Kode pos'), TextInput::make('payment_method')->label('Metode pembayaran'),
            Textarea::make('notes')->label('Catatan pembeli')->columnSpanFull(), TextInput::make('payment_reference')->label('Referensi transfer pembeli'),
            Textarea::make('admin_notes')->label('Catatan pemeriksaan admin')->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('number')->label('Pesanan')->searchable()->copyable(),
            TextColumn::make('name')->label('Pembeli')->searchable()->description(fn (Order $record): string => $record->city),
            TextColumn::make('subtotal')->label('Barang')->money('IDR'),
            TextColumn::make('shipping_fee')->label('Ongkir')->money('IDR')->placeholder('Belum ditentukan'),
            TextColumn::make('total')->label('Total')->money('IDR')->placeholder('Menunggu ongkir'),
            TextColumn::make('payment_status')->label('Pembayaran')->formatStateUsing(fn (string $state): string => Order::PAYMENT_LABELS[$state] ?? $state)->badge()->color(fn (string $state): string => match ($state) {
                'paid' => 'success', 'review', 'chargeback' => 'danger', default => 'warning'
            }),
            TextColumn::make('fulfillment_status')->label('Pengiriman')->formatStateUsing(fn (string $state): string => ['unfulfilled' => 'Belum diproses', 'processing' => 'Disiapkan', 'shipped' => 'Dikirim', 'completed' => 'Selesai'][$state] ?? $state),
            TextColumn::make('created_at')->label('Dibuat')->dateTime('d M Y H:i')->sortable(),
        ])->defaultSort('id', 'desc')->filters([
            SelectFilter::make('payment_status')->label('Pembayaran')->options(Order::PAYMENT_LABELS),
        ])->recordActions([
            ViewAction::make()->label('Rincian')->modalWidth('4xl')->modalContent(fn (Order $record): View => view('filament.shop-order-details', ['order' => $record->load('items')])),
            Action::make('shipping')->label('Tetapkan ongkir')->visible(fn (Order $record): bool => $record->payment_status === 'awaiting_shipping')
                ->schema([TextInput::make('shipping_fee')->label('Ongkir (Rp)')->integer()->minValue(0)->maxValue(10000000)->required()->helperText('Isi 0 hanya jika pengiriman memang gratis / diambil langsung. Total dikunci setelah ongkir ditetapkan.')])
                ->action(fn (Order $record, array $data) => app(ShopOrders::class)->quoteShipping($record, (int) $data['shipping_fee'])),
            Action::make('confirm')->label('Sahkan transfer')->color('success')->visible(fn (Order $record): bool => $record->payment_method === 'manual' && $record->payment_status === 'verification')
                ->modalDescription('Cocokkan dana yang benar-benar masuk di rekening dengan total pesanan. Referensi dari pembeli saja belum membuktikan pembayaran.')
                ->schema([Textarea::make('note')->label('Catatan hasil pemeriksaan mutasi')->required()->maxLength(2000)])
                ->action(fn (Order $record, array $data) => app(ShopOrders::class)->confirmManual($record, $data['note'])),
            Action::make('reject')->label('Transfer belum masuk')->visible(fn (Order $record): bool => $record->payment_method === 'manual' && $record->payment_status === 'verification')
                ->schema([Textarea::make('note')->label('Alasan / catatan untuk pembeli')->required()->maxLength(2000)])
                ->action(fn (Order $record, array $data) => app(ShopOrders::class)->rejectTransfer($record, $data['note'])),
            Action::make('sync')->label('Periksa Midtrans')->visible(fn (Order $record): bool => $record->payment_method === 'midtrans' && $record->payment_requested_at !== null)
                ->action(function (Order $record): void {
                    try {
                        app(MidtransGateway::class)->sync($record);
                        Notification::make()->title('Status Midtrans diperiksa')->success()->send();
                    } catch (ConnectionException|RequestException $exception) {
                        Notification::make()->title('Midtrans belum merespons. Coba lagi.')->danger()->send();
                    }
                }),
            Action::make('fulfill')->label('Pengiriman')->visible(fn (Order $record): bool => $record->payment_status === 'paid')
                ->fillForm(fn (Order $record): array => $record->only('courier', 'tracking_number', 'fulfillment_status'))
                ->schema([
                    Select::make('fulfillment_status')->label('Status')->options(['processing' => 'Disiapkan', 'shipped' => 'Dikirim', 'completed' => 'Selesai'])->required(),
                    TextInput::make('courier')->label('Kurir / diambil langsung')->maxLength(100)->required(),
                    TextInput::make('tracking_number')->label('Nomor resi / referensi pengambilan')->maxLength(150)->required(),
                ])->action(function (Order $record, array $data): void {
                    $record->refresh();
                    if ($record->payment_status !== 'paid') {
                        throw ValidationException::withMessages(['fulfillment_status' => 'Pesanan belum lunas.']);
                    }
                    $record->update($data);
                }),
            Action::make('cancel')->label('Batalkan & kembalikan stok')->color('danger')->requiresConfirmation()
                ->visible(fn (Order $record): bool => in_array($record->payment_status, ['awaiting_shipping', 'pending'], true) && ! ($record->payment_method === 'midtrans' && $record->payment_requested_at))
                ->action(fn (Order $record) => app(ShopOrders::class)->cancelManual($record)),
            Action::make('link')->label('Halaman pembeli')->url(fn (Order $record): string => route('shop.order', $record->access_token))->openUrlInNewTab(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => OrderResource\Pages\ManageOrder::route('/')];
    }
}
