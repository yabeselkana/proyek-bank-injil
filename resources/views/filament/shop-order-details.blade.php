<div style="display:grid;gap:20px">
    <p><strong>{{ $order->number }}</strong> · {{ $order->statusLabel() }}</p>
    <p>{{ $order->name }}<br>{{ $order->email }} · {{ $order->phone }}<br>{{ $order->address }}<br>{{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}</p>
    @if($order->notes)<p>Catatan pembeli: {{ $order->notes }}</p>@endif
    <ul>@foreach($order->items as $item)<li>{{ $item->product_title }} / {{ $item->variant_name }} ({{ $item->sku }}) × {{ $item->quantity }} — Rp{{ number_format($item->line_total, 0, ',', '.') }}</li>@endforeach</ul>
    <p>Barang: Rp{{ number_format($order->subtotal, 0, ',', '.') }}<br>Ongkir: {{ $order->shipping_fee === null ? 'Belum ditetapkan' : 'Rp'.number_format($order->shipping_fee, 0, ',', '.') }}<br><strong>Total: {{ $order->total === null ? 'Menunggu ongkir' : 'Rp'.number_format($order->total, 0, ',', '.') }}</strong></p>
    <p>Metode: {{ $order->payment_method }}<br>Referensi pembeli: {{ $order->payment_reference ?? 'Belum ada' }}<br>Catatan admin: {{ $order->admin_notes ?? 'Belum ada' }}<br>Kurir: {{ $order->courier ?? 'Belum diisi' }}<br>Resi: {{ $order->tracking_number ?? 'Belum diisi' }}</p>
    @if($order->payment_method === 'midtrans' && $order->payment_requested_at)<p>Jika pembayaran aktif perlu dibatalkan, batalkan di dashboard Midtrans lalu gunakan “Periksa Midtrans” agar status dan stok disinkronkan. Jangan kirim pesanan berstatus perlu pemeriksaan.</p>@endif
    <p><a href="{{ route('shop.order', $order->access_token) }}" target="_blank" rel="noopener noreferrer" style="text-decoration:underline">Buka tautan pribadi untuk pembeli</a></p>
</div>
