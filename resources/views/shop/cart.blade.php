@extends('layouts.site')
@section('title', 'Keranjang')
@section('content')
<div class="shop-surface"><div class="container">
    @include('partials.shop-nav')
    <header class="shop-page-title"><h1>Keranjang Anda.</h1><a href="{{ route('shop.index') }}" class="shop-inline-link">Lanjut memilih <x-pbi-icon name="arrow"/></a></header>
    @include('partials.shop-alerts')
    @if($rows->isEmpty())
        <div class="shop-empty"><x-pbi-icon name="bag"/><h2>Belum ada barang di sini.</h2><p>Temukan buku atau merchandise yang ingin Anda bawa pulang.</p><a href="{{ route('shop.index') }}" class="shop-button">Jelajahi koleksi <x-pbi-icon name="arrow"/></a></div>
    @else
        <div class="shop-checkout-grid">
            <div class="shop-cart-items">
                @foreach($rows as $row)
                    @php($variant = $row['variant'])
                    <article class="shop-cart-item">
                        <div class="shop-cart-art"><x-product-art :product="$variant->product"/></div>
                        <div class="shop-cart-copy"><h2><a href="{{ route('shop.product', $variant->product->slug) }}">{{ $variant->product->title }}</a></h2><p>{{ $variant->name }} · Rp{{ number_format($variant->price, 0, ',', '.') }}</p>
                            <form action="{{ route('shop.cart.update', $variant) }}" method="post" class="shop-quantity-form">@csrf @method('PATCH')<label for="quantity-{{ $variant->id }}" class="sr-only">Jumlah {{ $variant->product->title }} {{ $variant->name }}</label><input id="quantity-{{ $variant->id }}" type="number" name="quantity" min="1" max="10" value="{{ $row['quantity'] }}" required><button type="submit">Perbarui</button></form>
                            <form action="{{ route('shop.cart.remove', $variant) }}" method="post">@csrf @method('DELETE')<button class="shop-remove" type="submit">Hapus {{ $variant->name }}</button></form>
                        </div><strong class="shop-line-price">Rp{{ number_format($row['line_total'], 0, ',', '.') }}</strong>
                    </article>
                @endforeach
            </div>
            <aside class="shop-summary"><h2>Ringkasan</h2><dl><div><dt>Subtotal barang</dt><dd>Rp{{ number_format($subtotal, 0, ',', '.') }}</dd></div><div><dt>Ongkir</dt><dd>Ditetapkan admin</dd></div></dl><p>Harga dan stok diperiksa kembali saat pesanan dibuat. Pembayaran menyusul setelah ongkir ditetapkan.</p><a href="{{ route('shop.checkout') }}" class="shop-button">Lanjut ke alamat <x-pbi-icon name="arrow"/></a></aside>
        </div>
    @endif
</div></div>
@endsection
