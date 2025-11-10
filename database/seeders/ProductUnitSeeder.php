<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Unit;
use App\Models\ProductUnit;

class ProductUnitSeeder extends Seeder
{
    public function run(): void
    {
        $unitByName = fn(string $name) => optional(Unit::where('name', $name)->first())->id;

        $baseUnitId = $unitByName('pcs') ?? Unit::query()->value('id');
        $boxUnitId = $unitByName('box');

        foreach (Product::all() as $product) {
            // Base unit
            ProductUnit::create([
                'product_id' => $product->id,
                'unit_id' => $baseUnitId,
                'conversion_factor' => 1,
                'purchase_price' => 0,
                'cost_price' => 0,
                'price_before_discount' => 0,
                'is_base' => true,
                'note' => null,
            ]);

            if ($boxUnitId) {
                ProductUnit::create([
                    'product_id' => $product->id,
                    'unit_id' => $boxUnitId,
                    'conversion_factor' => 12, // 1 box = 12 pcs
                    'purchase_price' => 0,
                    'cost_price' => 0,
                    'price_before_discount' => 0,
                    'is_base' => false,
                    'note' => null,
                ]);
            }
        }
    }
}
