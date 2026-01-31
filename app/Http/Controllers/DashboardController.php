<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = Cache::remember('dashboard_stats', 600, function () {
            return [
                'users'        => User::count(),
                'orders'       => Order::count(),
                'paid_orders'  => Order::where('is_paid', true)->count(),
                'products'     => Product::count(),
                'transactions' => Transaction::count(),
                'revenue'      => DB::table('transactions')
                                    ->join('products', 'transactions.product_id', '=', 'products.id')
                                    ->sum(DB::raw('transactions.amount * products.price')),
            ];
        });

        $dailyStats = Transaction::selectRaw('DATE(transactions.created_at) as day')
            ->selectRaw('SUM(transactions.amount * products.price) as revenue')
            ->selectRaw('COUNT(transactions.id) as transactions')
            ->join('products', 'transactions.product_id', '=', 'products.id')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $topProducts = Product::select('products.name')
            ->selectRaw('SUM(transactions.amount) as sold')
            ->join('transactions', 'products.id', '=', 'transactions.product_id')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('sold')
            ->limit(5)
            ->get();

        $monthlyRevenue = Transaction::selectRaw('MONTH(transactions.created_at) as month')
            ->selectRaw('SUM(transactions.amount * products.price) as revenue')
            ->join('products', 'transactions.product_id', '=', 'products.id')
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        $monthlyPerformance = Transaction::selectRaw('MONTH(transactions.created_at) as month') 
            ->selectRaw('SUM(transactions.amount * products.price) as revenue') 
            ->selectRaw('COUNT(transactions.id) as orders') 
            ->join('products', 'transactions.product_id', '=', 'products.id') 
            ->groupBy('month') 
            ->orderBy('month') 
            ->get();

        return inertia('Dashboard', [
            'stats'        => $stats,
            'dailyStats'   => $dailyStats,
            'topProducts'  => $topProducts,
            'monthlyRevenue' => $monthlyRevenue,
            'monthlyPerformance' => $monthlyPerformance,
        ]);
    }
}
