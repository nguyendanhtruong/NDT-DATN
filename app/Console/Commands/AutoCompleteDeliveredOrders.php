<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Shipping;
use Illuminate\Support\Facades\DB;

class AutoCompleteDeliveredOrders extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'orders:auto-delivered';

    /**
     * The console command description.
     */
    protected $description = 'Tự động chuyển đơn hàng sang đã giao sau 15 ngày nếu khách chưa xác nhận';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('⏳ Bắt đầu kiểm tra đơn hàng quá hạn giao...');

        $shippings = Shipping::where('shipping_status', 'in_transit')
            ->whereNotNull('shipped_at')
            ->where('shipped_at', '<=', now()->subDays(15))
            ->with('order')
            ->get();

        if ($shippings->isEmpty()) {
            $this->info('✅ Không có đơn hàng nào cần tự động hoàn tất');
            return Command::SUCCESS;
        }

        foreach ($shippings as $shipping) {
            DB::transaction(function () use ($shipping) {

                // ✅ Cập nhật vận đơn
                $shipping->update([
                    'shipping_status' => 'delivered',
                    'delivered_at'    => now(),
                ]);

                // ✅ Cập nhật đơn hàng
                if ($shipping->order) {
                    $shipping->order->update([
                        'status'         => 'delivered',
                        'payment_status' => 'paid',
                    ]);
                }
            });

            $this->info("✔ Đơn {$shipping->order->order_code} đã được tự động chuyển sang ĐÃ GIAO");
        }

        $this->info('🎉 Hoàn tất xử lý đơn hàng tự động');

        return Command::SUCCESS;
    }
}
