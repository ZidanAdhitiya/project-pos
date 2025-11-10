<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Supplier;
use App\Models\Purchase;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        $supplier = Supplier::first();

        $purchases = [
            [
                'purchase_date' => now()->toDateString(),
                'purchase_number' => 'PUR-'.Str::upper(Str::random(6)),
                'supplier_id' => optional($supplier)->id,
                'cash_id' => null,
                'total_cost' => 350000,
                'status' => 'completed',
                'image' => null,
                'description' => 'Pembelian sample 1',
                'type_payment' => 'transfer',
            ],
            [
                'purchase_date' => now()->toDateString(),
                'purchase_number' => 'PUR-'.Str::upper(Str::random(6)),
                'supplier_id' => optional($supplier)->id,
                'cash_id' => null,
                'total_cost' => 120000,
                'status' => 'pending',
                'image' => null,
                'description' => 'Pembelian sample 2',
                'type_payment' => 'cash',
            ],
        ];

        foreach ($purchases as $p) {
            Purchase::create($p);
        }
    }
}
