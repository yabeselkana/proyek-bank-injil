<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProductVariant> */
class ProductVariantFactory extends Factory
{
    public function definition(): array
    {
        return ['product_id' => Product::factory(), 'name' => 'Standar', 'sku' => fake()->unique()->bothify('PBI-####-????'), 'price' => 75000, 'stock' => 10, 'is_active' => true];
    }
}
