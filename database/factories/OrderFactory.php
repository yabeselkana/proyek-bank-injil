<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Order> */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return ['number' => 'PBI-'.Str::upper(Str::random(16)), 'access_token' => Str::random(64), 'checkout_key' => Str::random(64),
            'name' => fake()->name(), 'email' => fake()->safeEmail(), 'phone' => '081234567890', 'address' => fake()->address(),
            'city' => 'Bandung', 'province' => 'Jawa Barat', 'postal_code' => '40111', 'subtotal' => 75000,
            'payment_method' => 'manual', 'payment_status' => 'awaiting_shipping'];
    }
}
