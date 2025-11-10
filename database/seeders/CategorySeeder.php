<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Makanan',
                'description' => 'Produk makanan siap jual atau olahan.',
                'image' => null,
                'position' => 1,
            ],
            [
                'name' => 'Minuman',
                'description' => 'Produk minuman botol atau kemasan.',
                'image' => null,
                'position' => 2,
            ],
            [
                'name' => 'Elektronik',
                'description' => 'Barang elektronik dan perlengkapannya.',
                'image' => null,
                'position' => 3,
            ],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'description' => $cat['description'],
                'image' => $cat['image'],
                'position' => $cat['position'],
            ]);
        }
    }
}