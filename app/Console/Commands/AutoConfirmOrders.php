<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use Carbon\Carbon;

class AutoConfirmOrders extends Command
{
    protected $signature = 'orders:auto-confirm';
    protected $description = 'Tự động xác nhận đơn hàng pending sau 24h';

    public function handle()
    {
        $orders = Order::where('status', 'pending')
            ->where('created_at', '<=', Carbon::now()->subDay())
            ->get();

        foreach ($orders as $order) {
            $order->update([
                'status' => 'confirmed'
            ]);

            $this->info("Đã tự động xác nhận đơn: {$order->order_code}");
        }

        return 0;
    }
}
