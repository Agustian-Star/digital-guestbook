<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\PesanAdmin;

class AppServiceProvider extends ServiceProvider
{


    /**
     * Register any application services.
     */
    public function register(): void
    {

    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
{
    // Bagikan variabel unreadCount ke semua view
    view()->composer('*', function ($view) {
        $unreadCount = PesanAdmin::where('is_read', false)->count();
        $view->with('unreadCount', $unreadCount);
    });
}
}
