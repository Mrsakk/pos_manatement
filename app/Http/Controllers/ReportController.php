<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function daily(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));
        
        $orders = Order::with(['user', 'customer', 'details.product'])
            ->whereDate('created_at', $date)
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $totalSales = $orders->sum('total');
        $totalOrders = $orders->count();
        $totalItems = $orders->flatMap->details->sum('quantity');
        
        $topProducts = OrderDetail::select(
            'product_id',
            DB::raw('SUM(quantity) as total_quantity'),
            DB::raw('SUM(subtotal) as total_revenue')
        )
            ->whereHas('order', function ($query) use ($date) {
                $query->whereDate('created_at', $date)
                    ->where('status', 'completed');
            })
            ->groupBy('product_id')
            ->with('product')
            ->orderByDesc('total_revenue')
            ->limit(10)
            ->get();
        
        return view('reports.daily', compact('orders', 'date', 'totalSales', 'totalOrders', 'totalItems', 'topProducts'));
    }

    public function monthly(Request $request)
    {
        $year = $request->get('year', now()->format('Y'));
        $month = $request->get('month', now()->format('m'));
        
        $startDate = "{$year}-{$month}-01";
        $endDate = date('Y-m-t', strtotime($startDate));
        
        $orders = Order::with(['user', 'customer', 'details.product'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $totalSales = $orders->sum('total');
        $totalOrders = $orders->count();
        $totalItems = $orders->flatMap->details->sum('quantity');
        
        $dailyData = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as order_count'),
            DB::raw('SUM(total) as daily_total')
        )
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        $topProducts = OrderDetail::select(
            'product_id',
            DB::raw('SUM(quantity) as total_quantity'),
            DB::raw('SUM(subtotal) as total_revenue')
        )
            ->whereHas('order', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate])
                    ->where('status', 'completed');
            })
            ->groupBy('product_id')
            ->with('product')
            ->orderByDesc('total_revenue')
            ->limit(10)
            ->get();
        
        return view('reports.monthly', compact(
            'orders', 'year', 'month', 'totalSales', 'totalOrders', 'totalItems', 'dailyData', 'topProducts'
        ));
    }
}
