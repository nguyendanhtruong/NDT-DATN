<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Shipping;
use Carbon\Carbon;

class AutoConfirmDelivered extends Command
{
    protected $signature = 'orders:auto-confirm';
    protected $description = 'Tự động xác nhận đơn hàng sau 7 ngày giao';

    public function handle()
    {
        $shippings = Shipping::where('shipping_status','in_transit')
            ->where('shipped_at','<=',Carbon::now()->subDays(7))
            ->get();

        foreach ($shippings as $shipping) {
            $shipping->update([
                'shipping_status' => 'delivered',
                'delivered_at' => now()
            ]);

            $shipping->order->update([
                'status' => 'delivered',
                'payment_status' => 'paid'
            ]);
        }

        $this->info('Đã auto xác nhận đơn hàng');
    }
}
