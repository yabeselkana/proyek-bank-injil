<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('title')->default('Bawa terang dalam keseharian.');
            $table->text('description')->nullable();
            $table->boolean('checkout_enabled')->default(false);
            $table->boolean('midtrans_enabled')->default(false);
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('bank_holder')->nullable();
            $table->string('whatsapp')->nullable();
            $table->text('payment_instructions')->nullable();
            $table->timestamps();
        });
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('buku');
            $table->text('description')->nullable();
            $table->longText('body')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->boolean('is_demo')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
        Schema::create('product_variants', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name')->default('Standar');
            $table->string('sku')->unique();
            $table->unsignedBigInteger('price')->default(0);
            $table->unsignedInteger('stock')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->string('number')->unique();
            $table->string('access_token', 64)->unique();
            $table->string('checkout_key', 64)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 120);
            $table->string('email', 200);
            $table->string('phone', 30);
            $table->text('address');
            $table->string('city', 120);
            $table->string('province', 120);
            $table->string('postal_code', 10);
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('shipping_fee')->nullable();
            $table->unsignedBigInteger('total')->nullable();
            $table->timestamp('shipping_quoted_at')->nullable();
            $table->string('payment_method')->default('manual');
            $table->string('payment_status')->default('awaiting_shipping')->index();
            $table->string('fulfillment_status')->default('unfulfilled');
            $table->string('tracking_number')->nullable();
            $table->string('courier')->nullable();
            $table->string('payment_reference')->nullable();
            $table->json('bank_details')->nullable();
            $table->text('admin_notes')->nullable();
            $table->text('payment_url')->nullable();
            $table->string('payment_environment')->nullable();
            $table->timestamp('payment_requested_at')->nullable();
            $table->timestamp('payment_confirmed_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('stock_released_at')->nullable();
            $table->timestamps();
        });
        Schema::create('order_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_title');
            $table->string('variant_name');
            $table->string('sku');
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('unit_price');
            $table->unsignedBigInteger('line_total');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('products');
        Schema::dropIfExists('shop_settings');
    }
};
