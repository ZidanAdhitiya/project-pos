<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Adjustment;
use App\Models\Product;
use App\Models\AdjustmentDetail;

class AdjustmentDetailSeeder extends Seeder
{
    public function run(): void
    {
        $adjustment = Adjustment::first();
        $product = Product::first();

        if ($adjustment && $product) {
            AdjustmentDetail::create([
                'adjustment_id' => $adjustment->id,
                'product_id' => $product->id,
                'name' => $product->name,
                'product_code' => $product->product_code,
                'quantity' => 3,
                'reason' => 'Penyesuaian karena selisih stok',
            ]);
        }
    }
}
