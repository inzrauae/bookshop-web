<?php

namespace App\Providers;

use App\Models\Category;
use App\Services\Cart;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Cart::class);
    }

    public function boot(): void
    {
        // Older MySQL / MariaDB versions on shared hosting limit index length.
        Schema::defaultStringLength(191);

        Paginator::defaultView('partials.pagination');

        if (str_starts_with((string) config('app.url'), 'https://') && $this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer(['layouts.app'], function ($view) {
            try {
                $categories = Category::active()->get(['id', 'name', 'slug', 'icon']);
            } catch (Throwable) {
                $categories = collect();
            }
            $view->with('navCategories', $categories)
                ->with('cartCount', app(Cart::class)->count());
        });
    }
}
