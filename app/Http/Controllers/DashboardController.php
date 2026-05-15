<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->format('Y-m-d');
        $yesterday = now()->subDay()->format('Y-m-d');

        $totalSalesToday = Order::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total');

        $totalSalesYesterday = Order::whereDate('created_at', $yesterday)
            ->where('status', 'completed')
            ->sum('total');

        $totalOrdersToday = Order::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->count();

        $totalOrdersYesterday = Order::whereDate('created_at', $yesterday)
            ->where('status', 'completed')
            ->count();

        $salesGrowth = $totalSalesYesterday > 0 ? round((($totalSalesToday - $totalSalesYesterday) / $totalSalesYesterday) * 100, 1) : ($totalSalesToday > 0 ? 100 : 0);
        $ordersGrowth = $totalOrdersYesterday > 0 ? round((($totalOrdersToday - $totalOrdersYesterday) / $totalOrdersYesterday) * 100, 1) : ($totalOrdersToday > 0 ? 100 : 0);

        $totalProducts = Product::count();
        $totalCustomers = Customer::count();

        $recentOrders = Order::with(['user', 'customer'])
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $salesData = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total) as total')
        )
            ->where('status', 'completed')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('dashboard', compact(
            'totalSalesToday',
            'totalOrdersToday',
            'totalProducts',
            'totalCustomers',
            'recentOrders',
            'salesData',
            'salesGrowth',
            'ordersGrowth'
        ));
    }
}
