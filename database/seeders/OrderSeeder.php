<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Order;
use App\Models\Customer;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customer = Customer::first();

        $orders = [
            [
                'order_date' => now()->toDateString(),
                'order_number' => 'ORD-'.Str::upper(Str::random(6)),
                'customer_id' => optional($customer)->id,
                'cash_id' => null,
                'total_cost_before' => 250000,
                'percent_discount' => 10,
                'amount_discount' => 25000,
                'input_payment' => 250000,
                'return_payment' => 0,
                'total_cost' => 225000,
                'status' => 'completed',
                'image' => null,
                'description' => 'Order sample 1',
                'type_payment' => 'cash',
            ],
            [
                'order_date' => now()->toDateString(),
                'order_number' => 'ORD-'.Str::upper(Str::random(6)),
                'customer_id' => optional($customer)->id,
                'cash_id' => null,
                'total_cost_before' => 100000,
                'percent_discount' => 0,
                'amount_discount' => 0,
                'input_payment' => 100000,
                'return_payment' => 0,
                'total_cost' => 100000,
                'status' => 'pending',
                'image' => null,
                'description' => 'Order sample 2',
                'type_payment' => 'transfer',
            ],
        ];

        foreach ($orders as $o) {
            Order::create($o);
        }
    }
}
