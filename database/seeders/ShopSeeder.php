<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Product;
use App\Models\ShopSetting;
use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        ShopSetting::current();
        $examples = [
            ['slug' => 'contoh-buku-catatan-injil', 'title' => 'Catatan Injil', 'category' => 'buku', 'description' => 'Contoh buku catatan untuk refleksi dan perenungan pribadi.', 'price' => 75000],
            ['slug' => 'contoh-kaos-bawa-terang', 'title' => 'Kaos Bawa Terang', 'category' => 'baju', 'description' => 'Contoh kaos komunitas. Foto, bahan, dan panduan ukuran akan dilengkapi sebelum penjualan.', 'price' => 125000],
            ['slug' => 'contoh-tas-teman-perjalanan', 'title' => 'Tas Teman Perjalanan', 'category' => 'lainnya', 'description' => 'Contoh tas untuk membawa buku dan kebutuhan sehari-hari.', 'price' => 65000],
        ];
        foreach ($examples as $index => $example) {
            $image = '/images/products/'.(['buku' => 'catatan-injil', 'baju' => 'kaos-bawa-terang', 'lainnya' => 'tas-teman-perjalanan'][$example['category']]).'.png';
            $gallery = match ($example['category']) {
                'buku' => ['uploads/products/catatan-injil-detail.png', 'uploads/products/catatan-injil-terbuka.png'],
                'baju' => ['uploads/products/kaos-bawa-terang-lipat.png', 'uploads/products/kaos-bawa-terang-detail.png'],
                default => ['uploads/products/tas-teman-perjalanan-belakang.png', 'uploads/products/tas-teman-perjalanan-detail.png'],
            };
            Media::firstOrCreate(['path' => $image], [
                'title' => 'Foto contoh — '.$example['title'],
                'alt' => 'Foto mockup produk contoh '.$example['title'],
            ]);
            $product = Product::firstOrCreate(['slug' => $example['slug']], [
                'title' => $example['title'], 'category' => $example['category'], 'description' => $example['description'],
                'image' => $image,
                'gallery' => $gallery,
                'is_demo' => true, 'is_published' => true, 'sort_order' => $index,
                'body' => '<p>Produk contoh untuk pratinjau toko. Nama, deskripsi, harga, foto, dan stok bukan penawaran penjualan. Admin dapat menggantinya dengan data produk asli.</p>',
            ]);
            if ($product->is_demo && blank($product->image)) {
                $product->update(['image' => $image]);
            }
            if ($product->is_demo && $product->gallery === null) {
                $product->update(['gallery' => $gallery]);
            }
            if ($product->wasRecentlyCreated) {
                $names = $example['category'] === 'baju' ? ['S', 'M', 'L', 'XL'] : ['Standar'];
                foreach ($names as $name) {
                    $product->variants()->create(['name' => $name, 'sku' => 'DEMO-'.($index + 1).'-'.$name, 'price' => $example['price'], 'stock' => 0, 'is_active' => true]);
                }
            }
        }
    }
}
