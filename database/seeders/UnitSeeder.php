<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            'pcs',
            'box',
            'kg',
            'liter',
        ];

        foreach ($units as $name) {
            Unit::create(['name' => $name]);
        }
    }
}
