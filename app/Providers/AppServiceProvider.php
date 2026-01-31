<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;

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
        Inertia::share([
            'auth' => function () {
                return [
                    'user' => auth()->user(),
                ];
            },

            'revenue' => function () {
                return DB::table('transactions')
                    ->join('products', 'transactions.product_id', '=', 'products.id')
                    ->sum(DB::raw('transactions.amount * products.price'));
            },
        ]);
    }
}
