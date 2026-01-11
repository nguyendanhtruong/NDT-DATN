<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Không cần đăng ký gì thêm
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /**
         * TRUYỀN SỐ LƯỢNG GIỎ HÀNG RA TOÀN BỘ LAYOUT CLIENT
         */
        View::composer('layouts.client', function ($view) {

            $cartCount = 0;

            if (Auth::check()) {
                $cartCount = Cart::where('user_id', Auth::id())
                    ->sum('quantity');
            }

            $view->with('cartCount', $cartCount);
        });
    }
}
