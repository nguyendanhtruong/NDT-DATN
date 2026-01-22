<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Đăng ký command
     */
    protected $commands = [
        \App\Console\Commands\AutoConfirmOrders::class,
        \App\Console\Commands\AutoCompleteDeliveredOrders::class,
    ];

    /**
     * Định lịch chạy command
     */
    protected function schedule(Schedule $schedule)
    {
        // ⏱ Tự động xác nhận đơn sau 24h (vd: confirmed → processing)
        $schedule->command('orders:auto-confirm')
            ->hourly()
            ->withoutOverlapping();

        // 🚚 Tự động chuyển đơn sang ĐÃ GIAO sau 15 ngày
        $schedule->command('orders:auto-delivered')
            ->dailyAt('01:00')
            ->withoutOverlapping();
    }

    /**
     * Load command
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
    }
}
