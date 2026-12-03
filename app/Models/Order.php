<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $hidden = ['access_token', 'checkout_key'];

    public const PAYMENT_LABELS = [
        'awaiting_shipping' => 'Menunggu ongkir', 'pending' => 'Menunggu pembayaran',
        'verification' => 'Transfer sedang diperiksa', 'paid' => 'Lunas', 'cancelled' => 'Dibatalkan',
        'expired' => 'Kedaluwarsa', 'failed' => 'Pembayaran gagal', 'review' => 'Perlu pemeriksaan admin',
        'refunded' => 'Dana dikembalikan', 'partial_refund' => 'Sebagian dana dikembalikan',
        'chargeback' => 'Sengketa pembayaran',
    ];

    protected function casts(): array
    {
        return ['subtotal' => 'integer', 'shipping_fee' => 'integer', 'total' => 'integer', 'bank_details' => 'array',
            'shipping_quoted_at' => 'datetime', 'paid_at' => 'datetime', 'stock_released_at' => 'datetime',
            'payment_requested_at' => 'datetime', 'payment_confirmed_at' => 'datetime'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::PAYMENT_LABELS[$this->payment_status] ?? 'Perlu pemeriksaan admin';
    }

    public function canPay(): bool
    {
        return $this->shipping_quoted_at !== null && $this->payment_status === 'pending' && $this->stock_released_at === null;
    }
}
