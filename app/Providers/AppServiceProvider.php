<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use App\Models\Banner;
use App\Models\Category;
use Illuminate\Support\ServiceProvider;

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
        View::composer(['layout.client', 'client.*'], function ($view) {
            $cart = session('cart', []);
            $count = array_sum(array_column($cart, 'quantity'));
            $view->with('cartCount', $count);
            $view->with('categories', Category::orderBy('catename')->get())
                ->with('banners', Banner::where('is_active', true)->orderBy('order')->get());
        });
    }
}
