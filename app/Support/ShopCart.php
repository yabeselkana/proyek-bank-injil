<?php

namespace App\Support;

use App\Models\ProductVariant;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ShopCart
{
    /** @return array<int, int> */
    public function quantities(): array
    {
        return array_slice((array) session('shop_cart', []), 0, 20, true);
    }

    /** @return Collection<int, array{variant: ProductVariant, quantity: int, line_total: int}> */
    public function rows(): Collection
    {
        $quantities = $this->quantities();

        return ProductVariant::with('product')->whereIn('id', array_keys($quantities))->get()->map(fn (ProductVariant $variant): array => [
            'variant' => $variant, 'quantity' => (int) $quantities[$variant->id],
            'line_total' => $variant->price * (int) $quantities[$variant->id],
        ]);
    }

    public function subtotal(): int
    {
        return (int) $this->rows()->sum('line_total');
    }

    public function put(ProductVariant $variant, int $quantity, bool $add = true): void
    {
        $cart = $this->quantities();
        $quantity += $add ? (int) ($cart[$variant->id] ?? 0) : 0;
        if (! $variant->product->canBePurchased() || ! $variant->is_active || $variant->price < 1) {
            throw ValidationException::withMessages(['cart' => 'Produk ini belum tersedia untuk dibeli. Pilih produk lain.']);
        }
        if ($quantity < 1 || $quantity > 10 || $quantity > $variant->stock) {
            throw ValidationException::withMessages(['cart' => 'Jumlah tidak tersedia. Maksimal 10 barang per varian dan sesuai stok.']);
        }
        if (! isset($cart[$variant->id]) && count($cart) >= 20) {
            throw ValidationException::withMessages(['cart' => 'Keranjang maksimal memuat 20 varian.']);
        }
        $cart[$variant->id] = $quantity;
        session(['shop_cart' => $cart]);
    }

    public function remove(int $variantId): void
    {
        $cart = $this->quantities();
        unset($cart[$variantId]);
        session(['shop_cart' => $cart]);
    }
}
