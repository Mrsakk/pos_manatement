<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use PDF;

class DocumentationController extends Controller
{
    public function generateEnglishPdf()
    {
        $categories = Category::all();
        $products = Product::count();
        $customers = Customer::count();
        $orders = Order::count();
        $users = User::count();

        $pdf = PDF::loadView('documentation.pos-documentation', [
            'generatedDate' => now()->format('F d, Y H:i:s'),
            'categories' => $categories,
            'productsCount' => $products,
            'customersCount' => $customers,
            'ordersCount' => $orders,
            'usersCount' => $users,
        ]);

        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'sans-serif',
        ]);

        return $pdf->download('POS-Management-System-Documentation.pdf');
    }

    public function viewOnline()
    {
        return view('documentation.online');
    }
}
