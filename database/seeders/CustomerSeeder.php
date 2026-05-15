<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['customer_code' => 'CUST001', 'name' => 'John Smith', 'gender' => 'Male', 'phone' => '555-0101', 'address' => '123 Main St'],
            ['customer_code' => 'CUST002', 'name' => 'Jane Doe', 'gender' => 'Female', 'phone' => '555-0102', 'address' => '456 Oak Ave'],
            ['customer_code' => 'CUST003', 'name' => 'Bob Wilson', 'gender' => 'Male', 'phone' => '555-0103', 'address' => '789 Pine Rd'],
            ['customer_code' => 'CUST004', 'name' => 'Alice Brown', 'gender' => 'Female', 'phone' => '555-0104', 'address' => '321 Elm St'],
            ['customer_code' => 'CUST005', 'name' => 'Charlie Davis', 'gender' => 'Male', 'phone' => '555-0105', 'address' => '654 Maple Dr'],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
