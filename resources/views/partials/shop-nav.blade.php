<div class="shop-nav">
    <a href="{{ route('shop.index') }}" class="shop-wordmark"><x-pbi-icon name="bag"/> Merchandise <span>BANK Injil</span></a>
    <a href="{{ route('shop.cart') }}" class="shop-cart-link"><x-pbi-icon name="cart"/> Keranjang <span class="shop-count">{{ array_sum((array) session('shop_cart', [])) }}</span></a>
</div>
