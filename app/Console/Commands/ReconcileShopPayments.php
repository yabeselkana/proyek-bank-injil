<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Support\MidtransGateway;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Validation\ValidationException;

class ReconcileShopPayments extends Command
{
    protected $signature = 'shop:sync-payments';

    protected $description = 'Memeriksa status pesanan Midtrans yang belum selesai melalui API server';

    public function handle(MidtransGateway $gateway): int
    {
        if (! config('services.midtrans.server_key')) {
            $this->info('Midtrans belum dikonfigurasi. Transfer manual tetap tersedia.');

            return self::SUCCESS;
        }
        $failed = false;
        Order::where('payment_method', 'midtrans')->where('payment_status', 'pending')
            ->whereNotNull('payment_requested_at')->chunkById(50, function ($orders) use ($gateway, &$failed): void {
                foreach ($orders as $order) {
                    try {
                        $gateway->sync($order);
                    } catch (ConnectionException|RequestException|ValidationException $exception) {
                        $failed = true;
                        $this->warn('Belum dapat memeriksa '.$order->number.'. Stok tetap ditahan sampai status terverifikasi.');
                    }
                }
            });

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
