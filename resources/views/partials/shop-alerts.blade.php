@if(session('shop_success'))
    <div class="shop-notice shop-notice--success" role="status">{{ session('shop_success') }}</div>
@endif
@if($errors->any())
    <div class="shop-notice shop-notice--error" role="alert" tabindex="-1">
        <strong>Periksa kembali pesanan Anda.</strong>
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
