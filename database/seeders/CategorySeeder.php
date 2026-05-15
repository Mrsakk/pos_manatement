<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'description' => 'Electronic devices and accessories'],
            ['name' => 'Clothing', 'description' => 'Apparel and fashion items'],
            ['name' => 'Food & Beverages', 'description' => 'Food and drink products'],
            ['name' => 'Office Supplies', 'description' => 'Office and stationery items'],
            ['name' => 'Home & Garden', 'description' => 'Home improvement and garden items'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
