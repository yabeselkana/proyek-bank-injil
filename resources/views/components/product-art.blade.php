@props(['product'])
@if($cover = $product->coverImageUrl())
    <div class="shop-photo"><img src="{{ $cover }}" alt="{{ $product->title }}" width="640" height="720" loading="lazy"></div>
@else
    <div class="shop-art shop-art--{{ in_array($product->category, ['buku', 'baju', 'lainnya']) ? $product->category : 'lainnya' }}" aria-label="Foto {{ $product->title }} belum ditambahkan">
        <span class="shop-art-brand">PROYEK BANK INJIL</span>
        <span class="shop-art-type">{{ $product->categoryLabel() }}</span>
        <strong>{{ $product->title }}</strong>
        <span class="shop-art-foot">{{ $product->is_demo ? 'Rancangan contoh' : 'Foto produk akan dilengkapi' }}<x-pbi-icon name="arrow"/></span>
    </div>
@endif
