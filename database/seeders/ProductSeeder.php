<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::where('name', 'Electronics')->first();
        $clothing = Category::where('name', 'Clothing')->first();
        $food = Category::where('name', 'Food & Beverages')->first();
        $office = Category::where('name', 'Office Supplies')->first();
        $home = Category::where('name', 'Home & Garden')->first();

        $products = [
            ['product_code' => 'ELEC001', 'name' => 'Wireless Mouse', 'category_id' => $electronics->id, 'price' => 25.99, 'stock_quantity' => 50],
            ['product_code' => 'ELEC002', 'name' => 'USB Keyboard', 'category_id' => $electronics->id, 'price' => 45.99, 'stock_quantity' => 30],
            ['product_code' => 'ELEC003', 'name' => 'Headphones', 'category_id' => $electronics->id, 'price' => 79.99, 'stock_quantity' => 25],
            ['product_code' => 'ELEC004', 'name' => 'Webcam HD', 'category_id' => $electronics->id, 'price' => 59.99, 'stock_quantity' => 20],
            ['product_code' => 'CLTH001', 'name' => 'T-Shirt', 'category_id' => $clothing->id, 'price' => 15.99, 'stock_quantity' => 100],
            ['product_code' => 'CLTH002', 'name' => 'Jeans', 'category_id' => $clothing->id, 'price' => 49.99, 'stock_quantity' => 40],
            ['product_code' => 'CLTH003', 'name' => 'Jacket', 'category_id' => $clothing->id, 'price' => 89.99, 'stock_quantity' => 25],
            ['product_code' => 'FOOD001', 'name' => 'Coffee Beans 1kg', 'category_id' => $food->id, 'price' => 19.99, 'stock_quantity' => 60],
            ['product_code' => 'FOOD002', 'name' => 'Green Tea Box', 'category_id' => $food->id, 'price' => 12.99, 'stock_quantity' => 80],
            ['product_code' => 'FOOD003', 'name' => 'Bottled Water (24pk)', 'category_id' => $food->id, 'price' => 8.99, 'stock_quantity' => 100],
            ['product_code' => 'OFFC001', 'name' => 'A4 Paper (500 sheets)', 'category_id' => $office->id, 'price' => 6.99, 'stock_quantity' => 200],
            ['product_code' => 'OFFC002', 'name' => 'Ballpoint Pen (10pk)', 'category_id' => $office->id, 'price' => 4.99, 'stock_quantity' => 150],
            ['product_code' => 'OFFC003', 'name' => 'Stapler', 'category_id' => $office->id, 'price' => 9.99, 'stock_quantity' => 50],
            ['product_code' => 'HOME001', 'name' => 'LED Bulb', 'category_id' => $home->id, 'price' => 7.99, 'stock_quantity' => 120],
            ['product_code' => 'HOME002', 'name' => 'Plant Pot', 'category_id' => $home->id, 'price' => 14.99, 'stock_quantity' => 40],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
