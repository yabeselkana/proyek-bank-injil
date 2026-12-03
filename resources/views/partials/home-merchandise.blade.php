<section id="merchandise" class="home-merchandise" aria-labelledby="merchandise-heading">
    <div class="container">
        <header class="home-merchandise-header">
            <div><h2 id="merchandise-heading">Merchandise.</h2><p class="home-merchandise-title">{{ $store->title }}</p></div>
            <div class="home-merchandise-description"><p>{{ $store->description }}</p><a href="{{ route('shop.index') }}" class="shop-button">Lihat semua koleksi <x-pbi-icon name="arrow"/></a></div>
        </header>
        @if($merchandiseProducts->isNotEmpty())
            <div class="shop-product-grid home-merchandise-products">
                @foreach($merchandiseProducts as $product)<x-product-card :product="$product"/>@endforeach
            </div>
        @else
            <div class="home-merchandise-empty"><p>Koleksi sedang disiapkan. Buku, pakaian, dan merchandise pilihan akan hadir di sini.</p></div>
        @endif
        <div class="home-merchandise-bottom">
            <nav class="home-merchandise-categories" aria-label="Kategori merchandise">
                @foreach(['buku' => 'Buku', 'baju' => 'Baju', 'lainnya' => 'Lainnya'] as $category => $label)
                    <a href="{{ route('shop.index', ['kategori' => $category]) }}">{{ $label }}<x-pbi-icon name="arrow"/></a>
                @endforeach
            </nav>
            @unless($store->checkout_enabled)<p>Pratinjau koleksi · pemesanan belum dibuka.</p>@endunless
        </div>
    </div>
</section>
