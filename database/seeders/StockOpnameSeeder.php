<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\StockOpname;

class StockOpnameSeeder extends Seeder
{
    public function run(): void
    {
        StockOpname::create([
            'opname_number' => 'OPN-'.Str::upper(Str::random(6)),
            'opname_date' => now()->toDateString(),
            'description' => 'Stock opname bulanan',
            'image' => null,
        ]);
    }
}
