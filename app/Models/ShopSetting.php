<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopSetting extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['checkout_enabled' => 'boolean', 'midtrans_enabled' => 'boolean'];
    }

    public static function current(): self
    {
        return static::firstOrCreate(['id' => 1], [
            'title' => 'Bawa terang dalam keseharian.',
            'description' => 'Buku, pakaian, dan barang pilihan untuk menemani keseharian dalam terang Injil.',
        ]);
    }

    public function manualReady(): bool
    {
        return filled($this->bank_name) && filled($this->bank_account) && filled($this->bank_holder);
    }

    public function gatewayReady(): bool
    {
        return $this->midtrans_enabled && filled(config('services.midtrans.server_key'));
    }

    public function whatsappUrl(?string $message = null): ?string
    {
        $phone = preg_replace('/\D/', '', $this->whatsapp ?? '');
        if (! $phone) {
            return null;
        }
        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        return 'https://wa.me/'.$phone.($message ? '?text='.rawurlencode($message) : '');
    }
}
