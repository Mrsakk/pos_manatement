<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::with('products')->get();
        $customers = Customer::orderBy('name')->get();
        
        return view('pos.index', compact('categories', 'customers'));
    }

    public function getProducts(Request $request)
    {
        $categoryId = $request->get('category_id');
        
        $products = Product::where('stock_quantity', '>', 0)
            ->when($categoryId, function ($query) use ($categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->get();
        
        return response()->json($products);
    }

    public function searchProducts(Request $request)
    {
        $search = $request->get('q');
        
        $products = Product::where('stock_quantity', '>', 0)
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('product_code', 'like', "%{$search}%");
            })
            ->limit(20)
            ->get();
        
        return response()->json($products);
    }

    public function processSale(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.subtotal' => 'required|numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'change_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,transfer',
        ]);

        if ($validated['paid_amount'] < $validated['total']) {
            return response()->json(['error' => 'Insufficient payment amount'], 422);
        }

        try {
            DB::transaction(function () use ($validated, $request) {
                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'user_id' => auth()->id(),
                    'customer_id' => $validated['customer_id'],
                    'subtotal' => $validated['subtotal'],
                    'discount' => $validated['discount'] ?? 0,
                    'total' => $validated['total'],
                    'paid_amount' => $validated['paid_amount'],
                    'change_amount' => $validated['change_amount'],
                    'payment_method' => $validated['payment_method'],
                    'status' => 'completed',
                ]);

                foreach ($validated['items'] as $item) {
                    $product = Product::find($item['product_id']);
                    
                    if ($product->stock_quantity < $item['quantity']) {
                        throw new \Exception("Insufficient stock for product: {$product->name}");
                    }

                    OrderDetail::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $product->reduceStock($item['quantity']);
                }
            });

            return response()->json(['success' => true, 'message' => 'Sale completed successfully!']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
