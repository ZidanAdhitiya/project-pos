<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StockOpname;
use App\Models\Product;
use App\Models\StockOpnameDetail;

class StockOpnameDetailSeeder extends Seeder
{
    public function run(): void
    {
        $opname = StockOpname::first();
        $product = Product::first();

        if ($opname && $product) {
            StockOpnameDetail::create([
                'stock_opname_id' => $opname->id,
                'product_id' => $product->id,
                'system_stock' => 50,
                'physical_stock' => 48,
                'difference' => 48 - 50,
                'description_detail' => 'Hilang 2 pcs',
            ]);
        }
    }
}
