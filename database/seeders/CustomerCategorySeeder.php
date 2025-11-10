<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CustomerCategory;

class CustomerCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Umum',
            'Member',
            'Grosir',
        ];

        foreach ($categories as $name) {
            CustomerCategory::create(['name' => $name]);
        }
    }
}
