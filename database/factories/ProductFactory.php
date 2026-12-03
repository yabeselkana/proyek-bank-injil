<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return ['title' => $title, 'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 999999),
            'description' => 'Buku untuk dibaca bersama.', 'category' => 'buku', 'is_published' => true, 'is_demo' => false];
    }
}
