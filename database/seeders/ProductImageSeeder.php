<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;

class ProductImageSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        foreach ($products as $product) {
            ProductImage::create([
                'product_id' => $product->id,
                'image' => 'images/products/'. $product->slug .'-1.jpg',
                'description' => 'Gambar 1 untuk '. $product->name,
                'sort_order' => 1,
            ]);

            ProductImage::create([
                'product_id' => $product->id,
                'image' => 'images/products/'. $product->slug .'-2.jpg',
                'description' => 'Gambar 2 untuk '. $product->name,
                'sort_order' => 2,
            ]);
        }
    }
}
