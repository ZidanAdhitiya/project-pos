<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $byName = fn(string $name) => optional(Category::where('name', $name)->first())->id;

        $products = [
            [
                'product_code' => 'PRD-0001',
                'barcode' => '899100210001',
                'name' => 'Nasi Goreng Ayam',
                'category' => 'Makanan',
                'description' => 'Nasi goreng ayam beku siap saji.',
                'image' => null,
                'status_active' => true,
                'status_discount' => false,
                'status_display' => 'Tersedia',
                'note' => null,
                'position' => 1,
                'reminder' => null,
                'link' => null,
                'expire_date' => null,
                'sold' => 0,
                'base_unit_id' => null,
                'base_stock' => 10,
            ],
            [
                'product_code' => 'PRD-0002',
                'barcode' => '899100210002',
                'name' => 'Teh Botol 350ml',
                'category' => 'Minuman',
                'description' => 'Minuman teh manis kemasan botol.',
                'image' => null,
                'status_active' => true,
                'status_discount' => true,
                'status_display' => 'Promo',
                'note' => null,
                'position' => 2,
                'reminder' => null,
                'link' => null,
                'expire_date' => null,
                'sold' => 0,
                'base_unit_id' => null,
                'base_stock' => 25,
            ],
            [
                'product_code' => 'PRD-0003',
                'barcode' => '899100210003',
                'name' => 'Kabel Data USB-C',
                'category' => 'Elektronik',
                'description' => 'Kabel data USB-C 1 meter.',
                'image' => null,
                'status_active' => true,
                'status_discount' => false,
                'status_display' => 'Tersedia',
                'note' => null,
                'position' => 3,
                'reminder' => null,
                'link' => null,
                'expire_date' => null,
                'sold' => 0,
                'base_unit_id' => null,
                'base_stock' => 50,
            ],
        ];

        foreach ($products as $p) {
            $categoryId = $byName($p['category']);
            if (!$categoryId) {
                continue; // skip if category not found
            }

            Product::create([
                'product_code' => $p['product_code'],
                'barcode' => $p['barcode'],
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'category_id' => $categoryId,
                'description' => $p['description'],
                'image' => $p['image'],
                'status_active' => $p['status_active'],
                'status_discount' => $p['status_discount'],
                'status_display' => $p['status_display'],
                'note' => $p['note'],
                'position' => $p['position'],
                'reminder' => $p['reminder'],
                'link' => $p['link'],
                'expire_date' => $p['expire_date'],
                'sold' => $p['sold'],
                'base_unit_id' => $p['base_unit_id'],
                'base_stock' => $p['base_stock'],
            ]);
        }
    }
}
