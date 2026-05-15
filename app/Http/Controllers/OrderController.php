<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        
        $orders = Order::with(['user', 'customer'])
            ->when($search, function ($query) use ($search) {
                return $query->where('order_number', 'like', "%{$search}%");
            })
            ->when($dateFrom, function ($query) use ($dateFrom) {
                return $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($dateTo, function ($query) use ($dateTo) {
                return $query->whereDate('created_at', '<=', $dateTo);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('orders.index', compact('orders', 'search', 'dateFrom', 'dateTo'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'customer', 'details.product']);
        return view('orders.show', compact('order'));
    }

    public function destroy(Order $order)
    {
        foreach ($order->details as $detail) {
            $detail->product->increment('stock_quantity', $detail->quantity);
        }
        
        $order->delete();
        
        return redirect()->route('orders.index')
            ->with('success', 'Order cancelled successfully.');
    }
}
