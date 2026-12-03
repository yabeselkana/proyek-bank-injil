<?php

namespace App\Support;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\ShopSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ShopOrders
{
    /** @param array<string, mixed> $customer @param array<int, int> $quantities */
    public function checkout(array $customer, array $quantities, string $checkoutKey, ?int $userId): Order
    {
        return DB::transaction(function () use ($customer, $quantities, $checkoutKey, $userId): Order {
            if ($existing = Order::where('checkout_key', $checkoutKey)->lockForUpdate()->first()) {
                return $existing;
            }
            $settings = ShopSetting::current();
            if (! $settings->checkout_enabled) {
                throw ValidationException::withMessages(['payment' => 'Pemesanan belum dibuka. Silakan kembali setelah toko siap.']);
            }
            $method = $customer['payment_method'];
            if (($method === 'manual' && ! $settings->manualReady()) || ($method === 'midtrans' && ! $settings->gatewayReady())) {
                throw ValidationException::withMessages(['payment' => 'Metode pembayaran belum disiapkan. Hubungi admin toko.']);
            }
            if (! $quantities || count($quantities) > 20) {
                throw ValidationException::withMessages(['cart' => 'Keranjang kosong. Pilih produk terlebih dahulu.']);
            }
            ksort($quantities);
            $variants = ProductVariant::with('product')->whereIn('id', array_keys($quantities))->orderBy('id')->lockForUpdate()->get();
            if ($variants->count() !== count($quantities)) {
                throw ValidationException::withMessages(['cart' => 'Ada barang yang sudah tidak tersedia. Perbarui keranjang.']);
            }
            $subtotal = 0;
            $items = [];
            foreach ($variants as $variant) {
                $quantity = (int) $quantities[$variant->id];
                if (! $variant->product->canBePurchased() || ! $variant->is_active || $variant->price < 1 || $quantity < 1 || $quantity > 10) {
                    throw ValidationException::withMessages(['cart' => 'Ada barang yang tidak tersedia. Perbarui keranjang.']);
                }
                $reserved = ProductVariant::whereKey($variant->id)->where('stock', '>=', $quantity)->decrement('stock', $quantity);
                if (! $reserved) {
                    throw ValidationException::withMessages(['cart' => 'Stok '.$variant->product->title.' tidak mencukupi. Kurangi jumlah atau pilih produk lain.']);
                }
                $subtotal += $variant->price * $quantity;
                $items[] = ['product_variant_id' => $variant->id, 'product_title' => $variant->product->title,
                    'variant_name' => $variant->name, 'sku' => $variant->sku, 'unit_price' => $variant->price,
                    'quantity' => $quantity, 'line_total' => $variant->price * $quantity];
            }
            $order = Order::create([
                'number' => 'PBI-'.now()->format('ymd').'-'.Str::upper(Str::random(12)), 'access_token' => Str::random(64),
                'checkout_key' => $checkoutKey, 'user_id' => $userId, 'name' => $customer['name'], 'email' => $customer['email'],
                'phone' => $customer['phone'], 'address' => $customer['address'], 'city' => $customer['city'],
                'province' => $customer['province'], 'postal_code' => $customer['postal_code'], 'notes' => $customer['notes'] ?? null,
                'subtotal' => $subtotal, 'payment_method' => $method, 'payment_status' => 'awaiting_shipping',
            ]);
            $order->items()->createMany($items);

            return $order;
        }, 3);
    }

    public function quoteShipping(Order $order, int $fee): void
    {
        DB::transaction(function () use ($order, $fee): void {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if ($order->payment_status !== 'awaiting_shipping' || $fee < 0 || $fee > 10000000) {
                throw ValidationException::withMessages(['shipping_fee' => 'Ongkir hanya bisa ditetapkan sebelum pembayaran dibuka.']);
            }
            $settings = ShopSetting::current();
            if ($order->payment_method === 'manual' && ! $settings->manualReady()) {
                throw ValidationException::withMessages(['shipping_fee' => 'Isi rekening penerima di Pengaturan Toko terlebih dahulu.']);
            }
            $order->update(['shipping_fee' => $fee, 'total' => $order->subtotal + $fee, 'shipping_quoted_at' => now(), 'payment_status' => 'pending',
                'bank_details' => $order->payment_method === 'manual' ? ['bank' => $settings->bank_name, 'account' => $settings->bank_account, 'holder' => $settings->bank_holder] : null]);
        });
    }

    public function reportTransfer(Order $order, string $reference): void
    {
        DB::transaction(function () use ($order, $reference): void {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if ($order->payment_method !== 'manual' || ! $order->canPay()) {
                throw ValidationException::withMessages(['payment' => 'Konfirmasi tersedia setelah ongkir ditetapkan dan sebelum pembayaran diverifikasi.']);
            }
            $order->update(['payment_reference' => $reference, 'payment_confirmed_at' => now(), 'payment_status' => 'verification']);
        });
    }

    public function confirmManual(Order $order, string $note): void
    {
        DB::transaction(function () use ($order, $note): void {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if ($order->payment_method !== 'manual' || $order->payment_status !== 'verification' || $order->stock_released_at || ! $order->shipping_quoted_at || trim($note) === '') {
                throw ValidationException::withMessages(['note' => 'Hanya transfer yang sudah dikonfirmasi pembeli dan diperiksa mutasinya yang dapat disahkan.']);
            }
            $order->update(['payment_status' => 'paid', 'paid_at' => now(), 'admin_notes' => $note, 'fulfillment_status' => 'processing']);
        });
    }

    public function cancelManual(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if ($order->payment_status === 'cancelled') {
                return;
            }
            if (! in_array($order->payment_status, ['awaiting_shipping', 'pending'], true) || ($order->payment_method === 'midtrans' && $order->payment_requested_at)) {
                throw ValidationException::withMessages(['payment' => 'Pesanan ini harus diperiksa lebih dahulu. Pembayaran Midtrans aktif dibatalkan melalui dashboard Midtrans lalu sinkronkan status.']);
            }
            $this->releaseStock($order);
            $order->update(['payment_status' => 'cancelled']);
        });
    }

    public function rejectTransfer(Order $order, string $note): void
    {
        DB::transaction(function () use ($order, $note): void {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if ($order->payment_method !== 'manual' || $order->payment_status !== 'verification') {
                throw ValidationException::withMessages(['note' => 'Tidak ada transfer yang menunggu pemeriksaan.']);
            }
            $order->update(['payment_status' => 'pending', 'payment_reference' => null, 'admin_notes' => $note]);
        });
    }

    /** Caller must hold the order row lock. */
    public function releaseStock(Order $order): void
    {
        if ($order->stock_released_at || $order->paid_at) {
            return;
        }
        foreach ($order->items()->orderBy('product_variant_id')->get() as $item) {
            if ($item->product_variant_id) {
                ProductVariant::whereKey($item->product_variant_id)->increment('stock', $item->quantity);
            }
        }
        $order->update(['stock_released_at' => now()]);
    }

    /** @param array<string, mixed> $status */
    public function applyGatewayStatus(Order $order, array $status): void
    {
        DB::transaction(function () use ($order, $status): void {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            $state = $status['transaction_status'] ?? '';
            if (in_array($state, ['refund', 'partial_refund', 'chargeback', 'partial_chargeback'], true)) {
                if ($order->paid_at) {
                    $order->update(['payment_status' => ['refund' => 'refunded', 'partial_refund' => 'partial_refund'][$state] ?? 'chargeback']);
                }

                return;
            }
            if ($order->paid_at) {
                return;
            }
            if (in_array($state, ['settlement', 'capture'], true) && ($status['status_code'] ?? '') === '200' && ($status['fraud_status'] ?? 'accept') === 'accept') {
                $order->update(['payment_status' => $order->stock_released_at ? 'review' : 'paid', 'paid_at' => now(),
                    'fulfillment_status' => $order->stock_released_at ? 'unfulfilled' : 'processing']);

                return;
            }
            if (in_array($state, ['expire', 'cancel', 'deny', 'failure'], true)) {
                $this->releaseStock($order);
                $order->update(['payment_status' => match ($state) {
                    'expire' => 'expired', 'cancel' => 'cancelled', default => 'failed'
                }]);
            }
        });
    }
}
