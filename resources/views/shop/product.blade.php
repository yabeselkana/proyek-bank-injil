@extends('layouts.site')
@section('title', $product->title)
@section('description', $product->description)
@section('content')
<div class="shop-surface">
    <div class="container">
        @include('partials.shop-nav')
        <nav class="shop-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('shop.index') }}">Merchandise</a><span>/</span><span>{{ $product->categoryLabel() }}</span></nav>
        @include('partials.shop-alerts')
        <div class="shop-product-detail">
            <div class="shop-detail-art">
                @include('partials.product-gallery')
            </div>
            <div class="shop-detail-copy">
                <h1>{{ $product->title }}</h1>
                <p>{{ $product->description }}</p>
                @if($product->is_demo)<div class="shop-notice"><strong>Ini produk contoh.</strong><p>Nama, rancangan, harga, dan varian hanya untuk pratinjau. Produk ini belum dijual.</p></div>@endif
                @if($product->availableVariants->isNotEmpty())
                    <form action="{{ route('shop.cart.add') }}" method="post" class="shop-buy-form">
                        @csrf
                        <fieldset><legend>Pilih varian</legend>
                            @foreach($product->availableVariants as $variant)
                                <label class="shop-variant"><input type="radio" name="variant_id" value="{{ $variant->id }}" @checked($loop->first) @disabled(! $product->is_demo && $variant->stock < 1)>
                                    <span>{{ $variant->name }}<small>{{ $product->is_demo ? 'Contoh varian' : ($variant->stock > 0 ? 'Tersedia '.$variant->stock : 'Stok habis') }}</small></span><strong>Rp{{ number_format($variant->price, 0, ',', '.') }}</strong>
                                </label>
                            @endforeach
                        </fieldset>
                        <div class="shop-buy-row"><label for="quantity">Jumlah<input id="quantity" type="number" name="quantity" min="1" max="10" value="1" required @disabled($product->is_demo)></label><button type="submit" class="shop-button" @disabled($product->is_demo || ! $settings->checkout_enabled || $product->availableVariants->sum('stock') < 1)>{{ $product->is_demo ? 'Produk contoh · belum dijual' : (! $settings->checkout_enabled ? 'Pemesanan belum dibuka' : ($product->availableVariants->sum('stock') < 1 ? 'Stok habis' : 'Tambah ke keranjang')) }}<x-pbi-icon name="bag"/></button></div>
                    </form>
                @else<p class="shop-notice">Varian dan harga produk sedang dilengkapi.</p>@endif
                <div class="shop-detail-note"><x-pbi-icon name="truck"/><p>Ongkir ditetapkan admin sesuai alamat. Anda melihat total lengkap sebelum membayar.</p></div>
                @if($product->body)<div class="shop-product-prose">{!! \App\Support\SafeHtml::display($product->body) !!}</div>@endif
                @if($url = $settings->whatsappUrl('Saya ingin bertanya tentang '.$product->title))<a href="{{ $url }}" class="shop-inline-link" target="_blank" rel="noopener noreferrer">Tanya tentang produk ini <x-pbi-icon name="arrow"/></a>@endif
            </div>
        </div>
    </div>
</div>
@endsection
