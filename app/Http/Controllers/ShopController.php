<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ShopSetting;
use App\Support\MidtransGateway;
use App\Support\ShopCart;
use App\Support\ShopOrders;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $category = in_array($request->query('kategori'), ['buku', 'baju', 'lainnya'], true) ? $request->query('kategori') : null;
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $products = Product::published()->with('availableVariants')
            ->when($category, fn ($query) => $query->where('category', $category))
            ->when($search, fn ($query) => $query->where('title', 'like', '%'.$search.'%'))
            ->orderBy('sort_order')->orderBy('id')->paginate(12)->withQueryString();

        return view('shop.index', ['products' => $products, 'settings' => ShopSetting::current(), 'category' => $category, 'search' => $search]);
    }

    public function product(string $slug): View
    {
        return view('shop.product', ['product' => Product::published()->with('availableVariants')->where('slug', $slug)->firstOrFail(), 'settings' => ShopSetting::current()]);
    }

    public function cart(ShopCart $cart): View
    {
        return view('shop.cart', ['rows' => $cart->rows(), 'subtotal' => $cart->subtotal(), 'settings' => ShopSetting::current()]);
    }

    public function add(Request $request, ShopCart $cart): RedirectResponse
    {
        $data = $request->validate(['variant_id' => 'required|integer|exists:product_variants,id', 'quantity' => 'required|integer|min:1|max:10']);
        $cart->put(ProductVariant::with('product')->findOrFail($data['variant_id']), (int) $data['quantity']);
        if (Order::where('checkout_key', session('shop_checkout_key', ''))->exists()) {
            $request->session()->forget('shop_checkout_key');
        }

        return redirect()->route('shop.cart')->with('shop_success', 'Barang ditambahkan ke keranjang.');
    }

    public function update(Request $request, ProductVariant $variant, ShopCart $cart): RedirectResponse
    {
        $data = $request->validate(['quantity' => 'required|integer|min:1|max:10']);
        $cart->put($variant, (int) $data['quantity'], false);

        return redirect()->route('shop.cart')->with('shop_success', 'Jumlah barang diperbarui.');
    }

    public function remove(ProductVariant $variant, ShopCart $cart): RedirectResponse
    {
        $cart->remove($variant->id);

        return redirect()->route('shop.cart')->with('shop_success', 'Barang dihapus dari keranjang.');
    }

    public function checkout(ShopCart $cart): View|RedirectResponse
    {
        if (! $cart->quantities()) {
            return redirect()->route('shop.cart');
        }
        if (! session('shop_checkout_key')) {
            session(['shop_checkout_key' => Str::random(64)]);
        }

        return view('shop.checkout', ['rows' => $cart->rows(), 'subtotal' => $cart->subtotal(), 'settings' => ShopSetting::current()]);
    }

    public function place(Request $request, ShopCart $cart, ShopOrders $orders): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120', 'email' => 'required|email|max:200', 'phone' => 'required|string|regex:/^[+0-9 ()-]{8,30}$/',
            'address' => 'required|string|min:10|max:1000', 'city' => 'required|string|max:120', 'province' => 'required|string|max:120',
            'postal_code' => 'required|digits:5', 'notes' => 'nullable|string|max:1500', 'payment_method' => 'required|in:manual,midtrans',
            'checkout_key' => 'required|string|size:64', 'agree' => 'accepted',
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'phone.regex' => 'Masukkan nomor WhatsApp yang valid, misalnya 081234567890.',
            'address.min' => 'Lengkapi alamat, kecamatan, dan kelurahan agar barang dapat dikirim.',
            'postal_code.digits' => 'Kode pos harus terdiri dari 5 angka.',
            'agree.accepted' => 'Centang persetujuan penggunaan data untuk memproses pesanan.',
        ], [
            'name' => 'nama penerima', 'email' => 'email', 'phone' => 'nomor WhatsApp', 'address' => 'alamat lengkap',
            'city' => 'kota / kabupaten', 'province' => 'provinsi', 'postal_code' => 'kode pos', 'payment_method' => 'cara pembayaran',
        ]);
        abort_unless(is_string(session('shop_checkout_key')) && hash_equals(session('shop_checkout_key'), $data['checkout_key']), 419);
        $order = $orders->checkout($data, $cart->quantities(), $data['checkout_key'], $request->user()?->id);
        $request->session()->forget('shop_cart');

        return redirect()->route('shop.order', $order->access_token);
    }

    public function order(string $token): Response
    {
        $order = Order::with('items')->where('access_token', $token)->firstOrFail();

        return response()->view('shop.order', ['order' => $order, 'settings' => ShopSetting::current()])
            ->header('Cache-Control', 'private, no-store')->header('Referrer-Policy', 'no-referrer')->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function confirmTransfer(Request $request, string $token, ShopOrders $orders): RedirectResponse
    {
        $data = $request->validate(['reference' => 'required|string|min:3|max:200']);
        $order = Order::where('access_token', $token)->firstOrFail();
        $orders->reportTransfer($order, $data['reference']);

        return redirect()->route('shop.order', $token)->with('shop_success', 'Konfirmasi diterima. Admin akan mencocokkan transfer dengan mutasi rekening.');
    }

    public function pay(string $token, MidtransGateway $gateway): RedirectResponse
    {
        $order = Order::where('access_token', $token)->firstOrFail();
        try {
            $url = $gateway->paymentUrl($order);
        } catch (ConnectionException|RequestException $exception) {
            return back()->withErrors(['payment' => 'Layanan pembayaran belum merespons. Pesanan tetap tersimpan. Hubungi admin atau coba periksa status pembayaran.']);
        }

        return redirect()->away($url);
    }

    public function sync(string $token, MidtransGateway $gateway): RedirectResponse
    {
        $order = Order::where('access_token', $token)->firstOrFail();
        abort_unless($order->payment_method === 'midtrans' && $order->payment_requested_at, 422);
        try {
            $gateway->sync($order);
        } catch (ConnectionException|RequestException $exception) {
            return back()->withErrors(['payment' => 'Status belum bisa diperiksa. Coba lagi sebentar atau hubungi admin.']);
        }

        return redirect()->route('shop.order', $token)->with('shop_success', 'Status pembayaran sudah diperiksa.');
    }

    public function notification(Request $request, MidtransGateway $gateway): JsonResponse
    {
        $data = $request->validate([
            'order_id' => 'required|string|max:100', 'status_code' => 'required|string|max:10', 'gross_amount' => 'required|string|max:30',
            'signature_key' => 'required|string|max:128', 'transaction_status' => 'required|string|max:40', 'currency' => 'sometimes|string|max:3',
        ]);
        try {
            $gateway->verifyNotification($data);
        } catch (ConnectionException|RequestException $exception) {
            return response()->json(['message' => 'Status verification unavailable. Please retry.'], 503);
        }

        return response()->json(['message' => 'OK']);
    }
}
