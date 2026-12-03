<?php

namespace App\Models;

use App\Support\SafeHtml;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends ContentModel
{
    use HasFactory;

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'is_demo' => 'boolean', 'gallery' => 'array'];
    }

    /** @return list<string> */
    public function photoUrls(): array
    {
        return collect([$this->image, ...(array) $this->gallery])
            ->filter(fn (mixed $path): bool => is_string($path) && filled($path))
            ->map(fn (string $path): ?string => SafeHtml::image($path))
            ->filter(fn (?string $url): bool => filled($url) && (str_starts_with($url, '/') || preg_match('~^https?://~i', $url)))
            ->unique()->take(20)->values()->all();
    }

    public function coverImageUrl(): ?string
    {
        return $this->photoUrls()[0] ?? null;
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function availableVariants(): HasMany
    {
        return $this->variants()->where('is_active', true)->orderBy('price');
    }

    public function canBePurchased(): bool
    {
        return $this->is_published && ! $this->is_demo;
    }

    public function categoryLabel(): string
    {
        return ['buku' => 'Buku', 'baju' => 'Baju', 'lainnya' => 'Lainnya'][$this->category] ?? 'Lainnya';
    }
}
