<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TransactionCategory;

class TransactionCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Kas Masuk', 'parent_type' => 'in', 'description' => 'Penerimaan kas'],
            ['name' => 'Kas Keluar', 'parent_type' => 'out', 'description' => 'Pengeluaran kas'],
        ];

        foreach ($categories as $c) {
            TransactionCategory::create($c);
        }
    }
}
