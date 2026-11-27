<?php

namespace App\Providers;

use App\Models\Medicine;
use App\Models\Sale;
use Illuminate\Support\Facades\View;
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
        // Cada vez que se dibuja el header, la campana recibe las alertas actuales
        View::composer('partials.header', function ($view) {
            $stockBajo = Medicine::where('stock', '<=', 10);
            $ventasHoy = Sale::whereDate('created_at', today());

            $view->with([
                // El contador incluye todas las alertas; el menú muestra solo las primeras
                'totalNotifications' => $stockBajo->count() + $ventasHoy->count(),
                'lowStockNotifications' => $stockBajo->orderBy('stock', 'asc')->take(4)->get(),
                'recentSalesNotifications' => $ventasHoy->latest()->take(3)->get(),
            ]);
        });
    }
}
