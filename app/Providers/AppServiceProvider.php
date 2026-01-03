<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // KHÔNG LÀM GÌ CẢ – ĐỂ LARAVEL DÙNG HASHER MẶC ĐỊNH
    }

    public function boot(): void
    {
        //
    }
}