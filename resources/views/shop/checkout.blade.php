@extends('layouts.site')
@section('title', 'Alamat & pesanan')
@section('content')
<div class="shop-surface"><div class="container">
    @include('partials.shop-nav')
    <header class="shop-page-title"><h1>Ke mana kami kirim?</h1><a href="{{ route('shop.cart') }}" class="shop-inline-link">Ubah keranjang <x-pbi-icon name="arrow"/></a></header>
    @include('partials.shop-alerts')
    @if(! $settings->checkout_enabled || (! $settings->manualReady() && ! $settings->gatewayReady()))<div class="shop-notice" role="status">Pemesanan belum dibuka. Admin sedang menyiapkan produk dan metode pembayaran.</div>@endif
    <form action="{{ route('shop.place') }}" method="post" class="shop-checkout-grid" data-shop-submit>
        @csrf<input type="hidden" name="checkout_key" value="{{ session('shop_checkout_key') }}">
        <div class="shop-checkout-form">
            <fieldset class="shop-fields"><legend>Kontak & alamat pengiriman</legend>
                @foreach([
                    'name' => ['Nama penerima', 'text', 'name'], 'email' => ['Email', 'email', 'email'], 'phone' => ['Nomor WhatsApp', 'tel', 'tel'],
                    'address' => ['Alamat lengkap, kecamatan, dan kelurahan', 'textarea', 'street-address'],
                    'city' => ['Kota / kabupaten', 'text', 'address-level2'], 'province' => ['Provinsi', 'text', 'address-level1'], 'postal_code' => ['Kode pos', 'text', 'postal-code'],
                ] as $name => [$label, $type, $autocomplete])
                    <label class="{{ $name === 'address' || $name === 'name' ? 'shop-field-wide' : '' }}" for="checkout-{{ $name }}">{{ $label }}
                        @if($type === 'textarea')<textarea id="checkout-{{ $name }}" name="{{ $name }}" required maxlength="1000" autocomplete="{{ $autocomplete }}" @if($errors->has($name)) aria-invalid="true" @endif>{{ old($name) }}</textarea>
                        @else<input id="checkout-{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, in_array($name, ['name', 'email', 'phone']) ? auth()->user()?->{$name} : '') }}" autocomplete="{{ $autocomplete }}" required maxlength="{{ $name === 'postal_code' ? 5 : ($name === 'phone' ? 30 : 200) }}" @if($name === 'postal_code') inputmode="numeric" pattern="[0-9]{5}" @endif @if($errors->has($name)) aria-invalid="true" @endif>@endif
                        @error($name)<span class="shop-field-error">{{ $message }}</span>@enderror
                    </label>
                @endforeach
                <label for="checkout-notes" class="shop-field-wide">Catatan untuk admin (opsional)<textarea id="checkout-notes" name="notes" maxlength="1500">{{ old('notes') }}</textarea></label>
            </fieldset>
            <fieldset class="shop-payment-options"><legend>Cara pembayaran setelah ongkir ditetapkan</legend>
                @if($settings->manualReady())<label class="shop-variant"><input type="radio" name="payment_method" value="manual" @checked(old('payment_method', 'manual') === 'manual') required><span>Transfer bank<small>Rekening penerima ditampilkan setelah total lengkap. Transfer diperiksa admin.</small></span></label>@endif
                @if($settings->gatewayReady())<label class="shop-variant"><input type="radio" name="payment_method" value="midtrans" @checked(old('payment_method', $settings->manualReady() ? 'manual' : 'midtrans') === 'midtrans') required><span>Bayar melalui Midtrans{{ config('services.midtrans.production') ? '' : ' (uji coba)' }}<small>Anda diarahkan ke halaman pembayaran setelah ongkir ditetapkan.</small></span></label>@endif
            </fieldset>
        </div>
        <aside class="shop-summary">
            <h2>Pesanan Anda</h2><ul class="shop-summary-items">@foreach($rows as $row)<li><span>{{ $row['variant']->product->title }}<small>{{ $row['variant']->name }} × {{ $row['quantity'] }}</small></span><strong>Rp{{ number_format($row['line_total'], 0, ',', '.') }}</strong></li>@endforeach</ul>
            <dl><div><dt>Subtotal barang</dt><dd>Rp{{ number_format($subtotal, 0, ',', '.') }}</dd></div><div><dt>Ongkir</dt><dd>Menunggu admin</dd></div></dl>
            <p>Belum ada pembayaran pada langkah ini. Simpan tautan pesanan untuk melihat ongkir dan melanjutkan pembayaran.</p>
            <label class="shop-agree"><input type="checkbox" name="agree" value="1" @checked(old('agree')) required><span>Saya menyetujui penggunaan data kontak dan alamat untuk memproses serta mengirim pesanan ini.</span></label>
            <button type="submit" class="shop-button" @disabled(! $settings->checkout_enabled || (! $settings->manualReady() && ! $settings->gatewayReady()))>Buat pesanan <x-pbi-icon name="arrow"/></button>
        </aside>
    </form>
</div></div>
@endsection
