<?php

namespace Tests\Feature;

use App\Filament\Resources\OrderResource\Pages\ManageOrder;
use App\Filament\Resources\ProductResource\Pages\ManageProduct;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ShopSetting;
use App\Models\User;
use App\Support\ShopOrders;
use Database\Seeders\ShopSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    private function enableShop(): void
    {
        ShopSetting::current()->update(['checkout_enabled' => true, 'bank_name' => 'Bank Uji', 'bank_account' => '1234567890', 'bank_holder' => 'BANK Injil']);
    }

    private function customer(): array
    {
        return ['name' => 'Pembeli Uji', 'email' => 'pembeli@example.test', 'phone' => '081234567890', 'address' => 'Jalan Pengujian nomor 10', 'city' => 'Bandung', 'province' => 'Jawa Barat', 'postal_code' => '40111', 'payment_method' => 'manual', 'agree' => '1'];
    }

    public function test_catalog_hides_drafts_and_demo_products_cannot_enter_cart(): void
    {
        $published = Product::factory()->create();
        $draft = Product::factory()->create(['is_published' => false]);
        $demo = Product::factory()->create(['is_demo' => true]);
        $variant = ProductVariant::factory()->for($demo)->create();
        $this->get('/merchandise')->assertOk()->assertSee($published->title)->assertDontSee($draft->title);
        $this->get('/merchandise/'.$draft->slug)->assertNotFound();
        $this->post('/keranjang', ['variant_id' => $variant->id, 'quantity' => 1])->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_home_shows_three_published_merchandise_products_in_dashboard_order(): void
    {
        $first = Product::factory()->create(['title' => 'Koleksi Pertama', 'sort_order' => 1]);
        ProductVariant::factory()->for($first)->create(['price' => 85000]);
        Product::factory()->create(['title' => 'Koleksi Ketiga', 'sort_order' => 3]);
        Product::factory()->create(['title' => 'Koleksi Kedua', 'sort_order' => 2]);
        Product::factory()->create(['title' => 'Koleksi Keempat', 'sort_order' => 4]);
        Product::factory()->create(['title' => 'Koleksi Draf Rahasia', 'is_published' => false, 'sort_order' => 0]);

        $this->get('/')->assertOk()->assertSee('id="merchandise"', false)
            ->assertSeeInOrder(['Koleksi Pertama', 'Koleksi Kedua', 'Koleksi Ketiga'])
            ->assertSee('Rp85.000')->assertDontSee('Koleksi Keempat')->assertDontSee('Koleksi Draf Rahasia');
    }

    public function test_checkout_uses_server_price_reserves_stock_and_is_idempotent(): void
    {
        $this->enableShop();
        $variant = ProductVariant::factory()->create(['price' => 75000, 'stock' => 3]);
        $this->post('/keranjang', ['variant_id' => $variant->id, 'quantity' => 2])->assertSessionHasNoErrors();
        $this->get('/checkout')->assertOk();
        $data = $this->customer() + ['checkout_key' => session('shop_checkout_key'), 'price' => 1, 'shipping_fee' => 0];
        $this->post('/checkout', $data)->assertRedirect();
        $order = Order::firstOrFail();
        $this->assertSame(150000, $order->subtotal);
        $this->assertNull($order->shipping_fee);
        $this->assertSame('awaiting_shipping', $order->payment_status);
        $this->assertSame(1, $variant->fresh()->stock);
        $this->assertSame(75000, $order->items->first()->unit_price);
        $this->post('/checkout', $data)->assertRedirect(route('shop.order', $order->access_token));
        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(1, $variant->fresh()->stock);
        $this->get(route('shop.order', $order->access_token))->assertOk()->assertSee('Menunggu ongkir');
        $this->get('/pesanan/'.$order->id)->assertNotFound();
    }

    public function test_checkout_rechecks_stock_and_product_visibility(): void
    {
        $this->enableShop();
        $variant = ProductVariant::factory()->create(['stock' => 1]);
        $this->post('/keranjang', ['variant_id' => $variant->id, 'quantity' => 1]);
        $this->get('/checkout');
        $variant->update(['stock' => 0]);
        $this->post('/checkout', $this->customer() + ['checkout_key' => session('shop_checkout_key')])->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 0);
        $variant->update(['stock' => 2]);
        $variant->product->update(['is_published' => false]);
        $this->post('/checkout', $this->customer() + ['checkout_key' => session('shop_checkout_key')])->assertSessionHasErrors('cart');
    }

    public function test_manual_payment_needs_shipping_quote_and_admin_verification(): void
    {
        $this->enableShop();
        $variant = ProductVariant::factory()->create(['stock' => 4]);
        $this->post('/keranjang', ['variant_id' => $variant->id, 'quantity' => 1]);
        $this->get('/checkout');
        $this->post('/checkout', $this->customer() + ['checkout_key' => session('shop_checkout_key')]);
        $order = Order::firstOrFail();
        $this->post(route('shop.confirm-transfer', $order->access_token), ['reference' => 'REF123'])->assertSessionHasErrors('payment');
        app(ShopOrders::class)->quoteShipping($order, 18000);
        $this->assertSame(93000, $order->fresh()->total);
        $this->post(route('shop.confirm-transfer', $order->access_token), ['reference' => 'REF123'])->assertSessionHasNoErrors();
        $this->assertSame('verification', $order->fresh()->payment_status);
        $this->assertNull($order->fresh()->paid_at);
        app(ShopOrders::class)->confirmManual($order, 'Mutasi REF123 diterima');
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertNotNull($order->fresh()->paid_at);
        $this->assertSame(3, $variant->fresh()->stock);
        $cancelled = Order::factory()->create();
        $cancelled->items()->create(['product_variant_id' => $variant->id, 'product_title' => 'Buku', 'variant_name' => 'Standar', 'sku' => 'UJI', 'quantity' => 1, 'unit_price' => 75000, 'line_total' => 75000]);
        app(ShopOrders::class)->cancelManual($cancelled);
        app(ShopOrders::class)->cancelManual($cancelled);
        $this->assertSame(4, $variant->fresh()->stock);
    }

    public function test_disabled_store_and_unconfigured_gateway_reject_checkout(): void
    {
        $variant = ProductVariant::factory()->create();
        $this->post('/keranjang', ['variant_id' => $variant->id, 'quantity' => 1]);
        $this->get('/checkout');
        $this->post('/checkout', $this->customer() + ['checkout_key' => session('shop_checkout_key')])->assertSessionHasErrors('payment');
        $this->enableShop();
        $this->post('/checkout', array_replace($this->customer(), ['checkout_key' => session('shop_checkout_key'), 'payment_method' => 'midtrans']))->assertSessionHasErrors('payment');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_shop_admin_screens_require_admin_account(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => false]))->get('/admin/products')->assertForbidden();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach (['products', 'orders', 'shop-settings'] as $path) {
            $this->get('/admin/'.$path)->assertOk();
        }
    }

    public function test_admin_can_create_product_variants_and_process_shipping_quote(): void
    {
        $this->enableShop();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        Livewire::test(ManageProduct::class)->callAction('create', data: [
            'title' => 'Buku Pelayanan', 'slug' => 'buku-pelayanan', 'category' => 'buku', 'sort_order' => 0,
            'description' => 'Buku asli untuk pengujian.', 'is_published' => true, 'is_demo' => false,
            'variants' => [['name' => 'Standar', 'sku' => 'TEST-ADMIN-1', 'price' => 65000, 'stock' => 12, 'is_active' => true]],
        ])->assertHasNoActionErrors();
        $this->assertDatabaseHas('products', ['slug' => 'buku-pelayanan', 'is_demo' => false]);
        $this->assertDatabaseHas('product_variants', ['sku' => 'TEST-ADMIN-1', 'price' => 65000, 'stock' => 12]);
        $order = Order::factory()->create();
        Livewire::test(ManageOrder::class)->callAction(TestAction::make('shipping')->table($order), data: ['shipping_fee' => 22000])->assertHasNoActionErrors();
        $this->assertSame(97000, $order->fresh()->total);
        $this->get('/merchandise/buku-pelayanan')->assertOk()->assertSee('Tambah ke keranjang');
    }

    public function test_demo_seeder_is_repeatable_and_keeps_store_closed(): void
    {
        $this->seed(ShopSeeder::class);
        $this->seed(ShopSeeder::class);
        $this->assertDatabaseCount('products', 3);
        $this->assertDatabaseCount('product_variants', 6);
        $this->assertFalse(ShopSetting::current()->checkout_enabled);
        $this->assertSame(3, Product::where('is_demo', true)->count());
    }

    public function test_demo_products_have_catalog_photos_without_replacing_admin_images(): void
    {
        $this->seed(ShopSeeder::class);
        $book = Product::where('slug', 'contoh-buku-catatan-injil')->firstOrFail();
        $this->assertSame('/images/products/catatan-injil.png', $book->image);
        $this->assertDatabaseHas('media', ['path' => $book->image]);
        $this->get('/')->assertOk()->assertSee('src="/images/products/catatan-injil.png"', false);

        $book->update(['image' => '/images/foto-asli-admin.jpg', 'gallery' => ['uploads/products/foto-admin.png']]);
        $this->seed(ShopSeeder::class);
        $this->assertSame('/images/foto-asli-admin.jpg', $book->fresh()->image);
        $this->assertSame(['uploads/products/foto-admin.png'], $book->fresh()->gallery);
        $this->assertDatabaseCount('media', 3);
    }

    public function test_product_gallery_keeps_cover_first_and_filters_duplicate_or_unsafe_paths(): void
    {
        $product = Product::factory()->create([
            'image' => '/images/products/catatan-injil.png',
            'gallery' => ['uploads/products/side.png', '/images/products/catatan-injil.png', 'javascript:alert(1)', null, 'https://example.test/back.jpg'],
        ]);
        $this->assertSame(['/images/products/catatan-injil.png', '/storage/uploads/products/side.png', 'https://example.test/back.jpg'], $product->photoUrls());
        $this->get(route('shop.product', $product->slug))->assertOk()->assertSee('data-product-gallery', false)
            ->assertSee('Lihat foto 3')->assertSee('Foto berikutnya')->assertDontSee('javascript:alert(1)', false);
        $product->update(['image' => null]);
        $this->assertSame('/storage/uploads/products/side.png', $product->fresh()->coverImageUrl());
    }

    public function test_single_photo_product_still_renders_without_gallery_controls(): void
    {
        $product = Product::factory()->create(['image' => '/images/products/catatan-injil.png']);
        $this->get(route('shop.product', $product->slug))->assertOk()->assertSee('catatan-injil.png')->assertDontSee('Foto berikutnya');
    }

    public function test_admin_can_save_and_reorder_multiple_product_photos(): void
    {
        Storage::fake('public');
        foreach (['first.png', 'second.png'] as $file) {
            Storage::disk('public')->put('uploads/products/'.$file, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='));
        }
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $product = Product::factory()->create(['gallery' => ['uploads/products/first.png', 'uploads/products/second.png']]);
        ProductVariant::factory()->for($product)->create();
        Livewire::test(ManageProduct::class)->callAction(TestAction::make('edit')->table($product), data: [
            'gallery' => ['uploads/products/second.png', 'uploads/products/first.png'],
        ])->assertHasNoActionErrors();
        $this->assertSame(['uploads/products/second.png', 'uploads/products/first.png'], $product->fresh()->gallery);
    }

    public function test_admin_can_upload_cover_and_multiple_gallery_photos_from_computer(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $product = Product::factory()->create();
        ProductVariant::factory()->for($product)->create();

        Livewire::test(ManageProduct::class)->callAction(TestAction::make('edit')->table($product), data: [
            'image' => UploadedFile::fake()->image('depan.jpg'),
            'gallery' => [UploadedFile::fake()->image('samping.png'), UploadedFile::fake()->image('belakang.webp')],
        ])->assertHasNoActionErrors();

        $product->refresh();
        $this->assertStringStartsWith('uploads/products/', $product->image);
        $this->assertCount(2, $product->gallery);
        Storage::disk('public')->assertExists([$product->image, ...$product->gallery]);
        $this->get(route('shop.product', $product->slug))->assertOk()
            ->assertSee('/storage/'.$product->image, false)
            ->assertSee('/storage/'.$product->gallery[0], false)
            ->assertSee('/storage/'.$product->gallery[1], false);
    }

    public function test_editing_product_preserves_existing_cover_without_upload(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $product = Product::factory()->create(['image' => '/images/products/catatan-injil.png']);
        ProductVariant::factory()->for($product)->create();

        Livewire::test(ManageProduct::class)->callAction(TestAction::make('edit')->table($product), data: [
            'description' => 'Ringkasan yang diperbarui.',
        ])->assertHasNoActionErrors();

        $this->assertSame('/images/products/catatan-injil.png', $product->fresh()->image);
    }

    public function test_product_photo_upload_rejects_non_images_oversized_files_and_unrelated_paths(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $product = Product::factory()->create(['image' => '/images/products/catatan-injil.png']);
        ProductVariant::factory()->for($product)->create();

        foreach ([
            ['image' => UploadedFile::fake()->create('dokumen.pdf', 10, 'application/pdf')],
            ['image' => UploadedFile::fake()->image('terlalu-besar.jpg')->size(8193)],
            ['image' => ['uploads/products/foto-produk-lain.png']],
            ['gallery' => [UploadedFile::fake()->create('dokumen.pdf', 10, 'application/pdf')]],
            ['gallery' => ['uploads/products/foto-produk-lain.png']],
        ] as $data) {
            Livewire::test(ManageProduct::class)->callAction(TestAction::make('edit')->table($product), data: $data)
                ->assertHasActionErrors([array_key_first($data)]);
        }

        $this->assertSame('/images/products/catatan-injil.png', $product->fresh()->image);
        $this->assertEmpty(Storage::disk('public')->allFiles('uploads/products'));
    }
}
