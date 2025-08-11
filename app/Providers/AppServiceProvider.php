<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Cart;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         View::composer('*', function ($view) {
        $cartCount = 0;

        if (auth('public')->check()) {
            $cartCount = Cart::where('user_id', auth('public')->id())->sum('quantity');
        }

        $view->with('cartCount', $cartCount);
    });
    }
    
}
