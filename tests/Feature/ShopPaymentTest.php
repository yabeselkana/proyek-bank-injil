<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\ShopSetting;
use App\Support\MidtransGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ShopPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.midtrans.server_key' => 'test-server-key', 'services.midtrans.production' => false]);
        ShopSetting::current()->update(['checkout_enabled' => true, 'midtrans_enabled' => true]);
        Http::preventStrayRequests();
    }

    private function gatewayOrder(): Order
    {
        $variant = ProductVariant::factory()->create(['stock' => 4]);
        $order = Order::factory()->create(['payment_method' => 'midtrans', 'payment_status' => 'pending', 'subtotal' => 75000, 'shipping_fee' => 15000, 'total' => 90000, 'shipping_quoted_at' => now()]);
        $order->items()->create(['product_variant_id' => $variant->id, 'product_title' => 'Buku', 'variant_name' => 'Standar', 'sku' => 'BUKU-1', 'quantity' => 1, 'unit_price' => 75000, 'line_total' => 75000]);

        return $order;
    }

    private function notification(Order $order, string $status = 'settlement', string $amount = '90000.00'): array
    {
        $payload = ['order_id' => $order->number, 'status_code' => '200', 'gross_amount' => $amount, 'transaction_status' => $status, 'fraud_status' => 'accept', 'currency' => 'IDR'];
        $payload['signature_key'] = hash('sha512', $order->number.'200'.$amount.'test-server-key');

        return $payload;
    }

    public function test_snap_uses_server_total_and_reuses_payment_link(): void
    {
        $order = $this->gatewayOrder();
        Http::fake(['app.sandbox.midtrans.com/snap/v1/transactions' => Http::response(['token' => 'snap-token', 'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token'])]);
        $url = app(MidtransGateway::class)->paymentUrl($order);
        $this->assertStringStartsWith('https://app.sandbox.midtrans.com/', $url);
        app(MidtransGateway::class)->paymentUrl($order->fresh());
        Http::assertSentCount(1);
        Http::assertSent(fn ($request) => $request['transaction_details']['gross_amount'] === 90000 && array_sum(array_map(fn ($item) => $item['price'] * $item['quantity'], $request['item_details'])) === 90000);
        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_webhook_rejects_forged_signature_and_wrong_amount(): void
    {
        $order = $this->gatewayOrder();
        $payload = $this->notification($order);
        $payload['signature_key'] = 'forged';
        $this->postJson('/pembayaran/midtrans/notifikasi', $payload)->assertForbidden();
        $this->postJson('/pembayaran/midtrans/notifikasi', $this->notification($order, amount: '1.00'))->assertUnprocessable();
        $this->assertSame('pending', $order->fresh()->payment_status);
        Http::assertNothingSent();
    }

    public function test_verified_payment_is_idempotent_and_does_not_regress(): void
    {
        $order = $this->gatewayOrder();
        $payload = $this->notification($order);
        Http::fake(['api.sandbox.midtrans.com/v2/*/status' => Http::response($payload)]);
        $this->postJson('/pembayaran/midtrans/notifikasi', $payload)->assertOk();
        $paidAt = $order->fresh()->paid_at;
        $this->postJson('/pembayaran/midtrans/notifikasi', $payload)->assertOk();
        $this->postJson('/pembayaran/midtrans/notifikasi', $this->notification($order, 'pending'))->assertOk();
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertTrue($paidAt->equalTo($order->fresh()->paid_at));
        $this->assertSame(4, $order->items->first()->variant->stock);
    }

    public function test_expiry_releases_stock_once_and_late_payment_requires_review(): void
    {
        $order = $this->gatewayOrder();
        $payload = $this->notification($order, 'expire');
        $paid = $this->notification($order);
        Http::fake(['api.sandbox.midtrans.com/v2/*/status' => Http::sequence()->push($payload)->push($payload)->push($paid)]);
        $this->postJson('/pembayaran/midtrans/notifikasi', $payload)->assertOk();
        $this->postJson('/pembayaran/midtrans/notifikasi', $payload)->assertOk();
        $this->assertSame(5, $order->items->first()->variant->fresh()->stock);
        $this->postJson('/pembayaran/midtrans/notifikasi', $paid)->assertOk();
        $this->assertSame('review', $order->fresh()->payment_status);
    }

    public function test_network_failure_preserves_pending_order_and_reserved_stock(): void
    {
        $order = $this->gatewayOrder();
        Http::fake(['app.sandbox.midtrans.com/*' => Http::failedConnection()]);
        $this->post(route('shop.pay', $order->access_token))->assertSessionHasErrors('payment');
        $this->assertSame('pending', $order->fresh()->payment_status);
        $this->assertNull($order->fresh()->stock_released_at);
        $this->assertNull($order->fresh()->paid_at);
    }

    public function test_browser_redirect_does_not_mark_paid(): void
    {
        $order = $this->gatewayOrder();
        $this->get(route('shop.order', $order->access_token).'?transaction_status=settlement&status_code=200')->assertOk();
        $this->assertSame('pending', $order->fresh()->payment_status);
        Http::assertNothingSent();
    }

    public function test_reconciliation_command_verifies_pending_payment_without_browser_callback(): void
    {
        $order = $this->gatewayOrder();
        $order->update(['payment_requested_at' => now(), 'payment_environment' => 'sandbox']);
        Http::fake(['api.sandbox.midtrans.com/v2/*/status' => Http::response($this->notification($order))]);
        $this->artisan('shop:sync-payments')->assertSuccessful();
        $this->assertSame('paid', $order->fresh()->payment_status);
    }

    public function test_pending_payment_without_selected_gateway_channel_keeps_stock_reserved(): void
    {
        $order = $this->gatewayOrder();
        Http::fake(['api.sandbox.midtrans.com/v2/*/status' => Http::response(['status_code' => '404'], 404)]);
        $this->postJson('/pembayaran/midtrans/notifikasi', $this->notification($order, 'pending'))->assertOk();
        $this->assertSame('pending', $order->fresh()->payment_status);
        $this->assertNull($order->fresh()->stock_released_at);
    }

    public function test_gateway_capture_with_fraud_challenge_is_not_paid(): void
    {
        $order = $this->gatewayOrder();
        $status = array_replace($this->notification($order, 'capture'), ['fraud_status' => 'challenge']);
        Http::fake(['api.sandbox.midtrans.com/v2/*/status' => Http::response($status)]);
        $this->postJson('/pembayaran/midtrans/notifikasi', $this->notification($order, 'capture'))->assertOk();
        $this->assertSame('pending', $order->fresh()->payment_status);
        $this->assertNull($order->fresh()->paid_at);
    }
}
