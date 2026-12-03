@extends('layouts.site')
@section('title', 'Pesanan '.$order->number)
@section('content')
<div class="shop-surface"><div class="container">
    @include('partials.shop-nav')
    <header class="shop-order-heading"><span class="shop-status">{{ $order->statusLabel() }}</span><h1>Pesanan Anda.</h1><p>{{ $order->number }}</p></header>
    @include('partials.shop-alerts')
    <div class="shop-checkout-grid">
        <div class="shop-order-main">
            <section class="shop-order-message">
                @if($order->payment_status === 'awaiting_shipping')
                    <h2>Alamat diterima.<br>Ongkir sedang disiapkan.</h2><p>Admin akan menghitung ongkir untuk {{ $order->city }}. Setelah itu, total dan petunjuk pembayaran muncul di halaman ini.</p>
                @elseif($order->payment_status === 'verification')
                    <h2>Terima kasih sudah mengonfirmasi.</h2><p>Transfer dengan referensi <strong>{{ $order->payment_reference }}</strong> sedang dicocokkan dengan mutasi rekening oleh admin. Pesanan diproses setelah dinyatakan lunas.</p>
                @elseif($order->payment_status === 'paid')
                    <h2>Pembayaran diterima.</h2><p>Pesanan {{ ['unfulfilled' => 'menunggu diproses', 'processing' => 'sedang disiapkan', 'shipped' => 'sudah dikirim', 'completed' => 'sudah selesai'][$order->fulfillment_status] ?? 'sedang diproses' }}.</p>
                    @if($order->tracking_number)<dl class="shop-tracking"><div><dt>Kurir / pengambilan</dt><dd>{{ $order->courier }}</dd></div><div><dt>Resi / referensi</dt><dd>{{ $order->tracking_number }}</dd></div></dl>@endif
                @elseif($order->canPay())
                    <h2>Total sudah lengkap.<br>Silakan lanjut membayar.</h2>
                    @if($order->payment_method === 'manual')
                        <p>Transfer tepat <strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong> ke rekening berikut.</p><dl class="shop-bank"><div><dt>{{ $order->bank_details['bank'] ?? '' }}</dt><dd>{{ $order->bank_details['account'] ?? '' }}</dd></div><div><dt>Atas nama</dt><dd>{{ $order->bank_details['holder'] ?? '' }}</dd></div></dl>
                        @if($settings->payment_instructions)<p>{{ $settings->payment_instructions }}</p>@endif
                        <form action="{{ route('shop.confirm-transfer', $order->access_token) }}" method="post" class="shop-transfer-form" data-shop-submit>@csrf<label for="reference">Nomor referensi transfer / nama pengirim<input id="reference" name="reference" value="{{ old('reference') }}" required minlength="3" maxlength="200" autocomplete="off"></label><p>Isi setelah Anda benar-benar mentransfer. Admin tetap memeriksa dana yang masuk.</p><button type="submit" class="shop-button">Saya sudah transfer <x-pbi-icon name="arrow"/></button></form>
                    @else
                        <p>Pilih metode pembayaran di halaman Midtrans. Setelah membayar, kembali ke halaman ini untuk memeriksa status pesanan.</p>
                        @unless(config('services.midtrans.production'))<p class="shop-notice">Mode uji coba. Pembayaran ini tidak menagih uang sungguhan.</p>@endunless
                        <form action="{{ route('shop.pay', $order->access_token) }}" method="post" data-shop-submit>@csrf<button class="shop-button" type="submit">Lanjut ke Midtrans <x-pbi-icon name="arrow"/></button></form>
                    @endif
                @else
                    <h2>{{ $order->statusLabel() }}</h2><p>{{ in_array($order->payment_status, ['cancelled', 'expired', 'failed']) ? 'Pesanan ini tidak dapat dibayar lagi. Hubungi admin jika dana sudah terpotong, atau buat pesanan baru.' : 'Hubungi admin agar pembayaran dan ketersediaan barang dapat diperiksa sebelum pengiriman.' }}</p>
                @endif
                @if($order->payment_status === 'pending' && $order->payment_method === 'manual' && $order->admin_notes)<p class="shop-notice">{{ $order->admin_notes }}</p>@endif
            </section>
            <section class="shop-order-address"><h2>Alamat pengiriman</h2><address><strong>{{ $order->name }}</strong><br>{{ $order->address }}<br>{{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}<br>{{ $order->phone }}</address>@if($order->notes)<p>Catatan: {{ $order->notes }}</p>@endif</section>
            <div class="shop-order-help"><p><strong>Simpan tautan halaman ini.</strong> Tautan ini bersifat pribadi dan digunakan untuk memeriksa pesanan Anda. Jangan bagikan kepada orang lain.</p><a class="shop-inline-link" href="{{ route('shop.order', $order->access_token) }}">Muat ulang status <x-pbi-icon name="arrow"/></a>
                @if($order->payment_method === 'midtrans' && $order->payment_requested_at)<form action="{{ route('shop.sync', $order->access_token) }}" method="post" data-shop-submit>@csrf<button class="shop-inline-link" type="submit">Periksa status pembayaran <x-pbi-icon name="arrow"/></button></form>@endif
                @if($url = $settings->whatsappUrl('Saya ingin menanyakan pesanan '.$order->number))<a class="shop-inline-link" href="{{ $url }}" target="_blank" rel="noopener noreferrer">Hubungi admin toko <x-pbi-icon name="arrow"/></a>@endif
            </div>
        </div>
        <aside class="shop-summary"><h2>Rincian pesanan</h2><ul class="shop-summary-items">@foreach($order->items as $item)<li><span>{{ $item->product_title }}<small>{{ $item->variant_name }} × {{ $item->quantity }}</small></span><strong>Rp{{ number_format($item->line_total, 0, ',', '.') }}</strong></li>@endforeach</ul><dl><div><dt>Subtotal</dt><dd>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</dd></div><div><dt>Ongkir</dt><dd>{{ $order->shipping_fee === null ? 'Menunggu admin' : 'Rp'.number_format($order->shipping_fee, 0, ',', '.') }}</dd></div>@if($order->total !== null)<div class="shop-total"><dt>Total pembayaran</dt><dd>Rp{{ number_format($order->total, 0, ',', '.') }}</dd></div>@endif</dl><p>{{ $order->payment_method === 'manual' ? 'Transfer bank · verifikasi admin' : 'Pembayaran melalui Midtrans' }}</p></aside>
    </div>
</div></div>
@endsection
