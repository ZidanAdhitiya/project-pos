<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Adjustment;

class AdjustmentSeeder extends Seeder
{
    public function run(): void
    {
        $adjustments = [
            [
                'adjustment_number' => 'ADJ-'.Str::upper(Str::random(6)),
                'adjustment_date' => now()->toDateString(),
                'description' => 'Penyesuaian stok periodik',
                'total' => 0,
                'image' => null,
            ],
        ];

        foreach ($adjustments as $a) {
            Adjustment::create($a);
        }
    }
}
