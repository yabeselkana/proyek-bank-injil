@extends('layouts.site')
@section('title', 'Merchandise')
@section('description', $settings->description)
@section('content')
<div class="shop-surface">
    <div class="container">
        @include('partials.shop-nav')
        <header class="shop-intro">
            <h1>{{ $settings->title }}</h1>
            <div><p>{{ $settings->description }}</p><a href="#koleksi" class="shop-inline-link">Jelajahi koleksi <x-pbi-icon name="arrow"/></a></div>
        </header>
        @if(! $settings->checkout_enabled)<p class="shop-preview-note">Toko sedang dipersiapkan. Produk bertanda “contoh” adalah pratinjau dan belum dapat dibeli.</p>@endif
        <section id="koleksi" aria-label="Koleksi merchandise">
            <div class="shop-toolbar">
                <nav class="shop-categories" aria-label="Kategori produk">
                    @foreach(['' => 'Semua', 'buku' => 'Buku', 'baju' => 'Baju', 'lainnya' => 'Lainnya'] as $value => $label)
                        <a href="{{ route('shop.index', array_filter(['kategori' => $value, 'q' => $search])) }}" @if(($category ?? '') === $value) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                </nav>
                <form action="{{ route('shop.index') }}" method="get" class="shop-search" role="search">
                    @if($category)<input type="hidden" name="kategori" value="{{ $category }}">@endif
                    <label for="shop-search" class="sr-only">Cari produk</label><input id="shop-search" name="q" type="search" value="{{ $search }}" maxlength="100" placeholder="Cari produk"><button type="submit">Cari</button>
                </form>
            </div>
            <div class="shop-product-grid">
                @forelse($products as $product)<x-product-card :product="$product"/>
                @empty<div class="shop-empty"><h2>{{ $search || $category ? 'Produk belum ditemukan.' : 'Koleksi sedang disiapkan.' }}</h2><p>{{ $search || $category ? 'Coba kata lain atau lihat semua koleksi.' : 'Buku, pakaian, dan merchandise akan hadir di sini.' }}</p><a class="shop-inline-link" href="{{ route('shop.index') }}">Lihat semua koleksi <x-pbi-icon name="arrow"/></a></div>@endforelse
            </div>
            @if($products->hasPages())<div class="shop-pagination">{{ $products->links() }}</div>@endif
        </section>
        <div class="shop-how"><h2>Dari koleksi ke tangan Anda.</h2><p>Pilih barang dan isi alamat. Admin akan menetapkan ongkir terlebih dahulu. Pembayaran dilakukan setelah total pesanan lengkap.</p>@if($url = $settings->whatsappUrl())<a class="shop-inline-link" href="{{ $url }}" target="_blank" rel="noopener noreferrer">Tanya admin toko <x-pbi-icon name="arrow"/></a>@endif</div>
    </div>
</div>
@endsection
