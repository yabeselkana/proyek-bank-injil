<?php

namespace App\Support;

use App\Models\Order;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class MidtransGateway
{
    private function environment(): string
    {
        return config('services.midtrans.production') ? 'production' : 'sandbox';
    }

    private function client(): PendingRequest
    {
        return Http::acceptJson()->asJson()->withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->connectTimeout(5)->timeout(12)->withoutRedirecting();
    }

    private function assertEnvironment(Order $order): void
    {
        if (! config('services.midtrans.server_key') || ($order->payment_environment && $order->payment_environment !== $this->environment())) {
            throw ValidationException::withMessages(['payment' => 'Konfigurasi pembayaran pesanan ini perlu diperiksa admin.']);
        }
    }

    public function paymentUrl(Order $order): string
    {
        $this->assertEnvironment($order);
        if ($order->payment_method !== 'midtrans' || ! $order->canPay()) {
            throw ValidationException::withMessages(['payment' => 'Pembayaran belum tersedia untuk pesanan ini.']);
        }
        // Persist the attempt before contacting the gateway: a timeout must not make cancellation release stock.
        Order::whereKey($order->id)->whereNull('payment_requested_at')->update(['payment_requested_at' => now(), 'payment_environment' => $this->environment()]);

        return DB::transaction(function () use ($order): string {
            $order = Order::with('items')->lockForUpdate()->findOrFail($order->id);
            if ($order->payment_method !== 'midtrans' || ! $order->canPay()) {
                throw ValidationException::withMessages(['payment' => 'Pembayaran belum tersedia untuk pesanan ini.']);
            }
            if ($order->payment_url) {
                return $this->trustedUrl($order->payment_url);
            }
            $host = $this->environment() === 'production' ? 'app.midtrans.com' : 'app.sandbox.midtrans.com';
            $items = $order->items->map(fn ($item): array => ['id' => $item->sku, 'name' => mb_substr($item->product_title.' / '.$item->variant_name, 0, 50), 'price' => $item->unit_price, 'quantity' => $item->quantity])->all();
            if ($order->shipping_fee > 0) {
                $items[] = ['id' => 'shipping', 'name' => 'Ongkos kirim', 'price' => $order->shipping_fee, 'quantity' => 1];
            }
            $response = $this->client()->post('https://'.$host.'/snap/v1/transactions', [
                'transaction_details' => ['order_id' => $order->number, 'gross_amount' => $order->total],
                'item_details' => $items, 'customer_details' => ['first_name' => $order->name, 'email' => $order->email, 'phone' => $order->phone],
                'callbacks' => ['finish' => route('shop.order', $order->access_token)],
                'expiry' => ['unit' => 'hours', 'duration' => 24],
            ]);
            $response->throw();
            $url = $this->trustedUrl((string) $response->json('redirect_url'));
            $order->update(['payment_url' => $url]);

            return $url;
        });
    }

    private function trustedUrl(string $url): string
    {
        $host = $this->environment() === 'production' ? 'app.midtrans.com' : 'app.sandbox.midtrans.com';
        if (parse_url($url, PHP_URL_SCHEME) !== 'https' || parse_url($url, PHP_URL_HOST) !== $host || parse_url($url, PHP_URL_USER) || parse_url($url, PHP_URL_PASS)) {
            throw ValidationException::withMessages(['payment' => 'Tautan pembayaran tidak valid. Hubungi admin untuk pemeriksaan.']);
        }

        return $url;
    }

    /** @param array<string, mixed> $status */
    public function assertAmount(Order $order, array $status): void
    {
        $amount = (string) ($status['gross_amount'] ?? '');
        abort_unless($order->payment_method === 'midtrans' && $order->shipping_quoted_at && $order->total > 0
            && ($status['order_id'] ?? '') === $order->number && ($status['currency'] ?? 'IDR') === 'IDR'
            && preg_match('/^\d+(?:\.0{1,2})?$/D', $amount) && (int) $amount === $order->total, 422);
    }

    /** @param array<string, mixed> $payload */
    public function verifyNotification(array $payload): Order
    {
        $key = (string) config('services.midtrans.server_key');
        $signature = hash('sha512', ($payload['order_id'] ?? '').($payload['status_code'] ?? '').($payload['gross_amount'] ?? '').$key);
        abort_unless($key !== '' && hash_equals($signature, (string) ($payload['signature_key'] ?? '')), 403);
        $order = Order::where('number', $payload['order_id'] ?? '')->firstOrFail();
        $this->assertEnvironment($order);
        $this->assertAmount($order, $payload);
        $this->sync($order);

        return $order->refresh();
    }

    public function sync(Order $order): void
    {
        $this->assertEnvironment($order);
        $host = $this->environment() === 'production' ? 'api.midtrans.com' : 'api.sandbox.midtrans.com';
        $response = $this->client()->get('https://'.$host.'/v2/'.rawurlencode($order->number).'/status');
        // Snap may return 404 until a payment channel is chosen. Keep the reservation until a terminal status is verified.
        if ($response->status() === 404 || (string) $response->json('status_code') === '404') {
            return;
        }
        $response->throw();
        $status = $response->json();
        $this->assertAmount($order, $status);
        app(ShopOrders::class)->applyGatewayStatus($order, $status);
    }
}
