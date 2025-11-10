<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cash;

class CashSeeder extends Seeder
{
    public function run(): void
    {
        $cashes = [
            ['name' => 'Kas Utama', 'amount' => 1000000],
            ['name' => 'Laci 1', 'amount' => 250000],
        ];

        foreach ($cashes as $c) {
            Cash::create($c);
        }
    }
}
