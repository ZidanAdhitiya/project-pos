<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\PurchaseItem;

class PurchaseItemSeeder extends Seeder
{
    public function run(): void
    {
        $purchase = Purchase::first();
        $product = Product::first();

        if ($purchase && $product) {
            $qty = 5;
            $price = 20000;
            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'product_id' => $product->id,
                'quantity' => $qty,
                'purchase_price' => $price,
                'total_price' => $qty * $price,
            ]);
        }
    }
}
