@props(['product'])
<article class="shop-product-card">
    <a href="{{ route('shop.product', $product->slug) }}" class="shop-product-image" tabindex="-1" aria-hidden="true"><x-product-art :product="$product"/></a>
    <div class="shop-product-meta">
        <span>{{ $product->categoryLabel() }}
            @if(count($product->photoUrls()) > 1)
                · {{ count($product->photoUrls()) }} foto
            @endif
        </span>
        @if($product->is_demo)
            <span class="shop-demo-label">Produk contoh</span>
        @elseif($product->availableVariants->sum('stock') < 1)
            <span>Stok habis</span>
        @endif
    </div>
    <h3><a href="{{ route('shop.product', $product->slug) }}">{{ $product->title }}<x-pbi-icon name="arrow"/></a></h3>
    @if($price = $product->availableVariants->min('price'))
        <p class="shop-price">{{ $product->is_demo ? 'Contoh harga' : ($product->availableVariants->pluck('price')->unique()->count() > 1 ? 'Mulai' : '') }} <strong>Rp{{ number_format($price, 0, ',', '.') }}</strong></p>
    @else
        <p class="shop-price">Harga akan diumumkan</p>
    @endif
</article>
