<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Umum',
                'email' => null,
                'phone' => null,
                'customer_category_id' => null,
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'phone' => '081234500001',
                'customer_category_id' => null,
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@example.com',
                'phone' => '081234500002',
                'customer_category_id' => null,
            ],
        ];

        foreach ($customers as $c) {
            Customer::create($c);
        }
    }
}
