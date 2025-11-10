<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use App\Models\Cash;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $cash = Cash::first();
        $inCat = TransactionCategory::where('parent_type', 'in')->first();
        $outCat = TransactionCategory::where('parent_type', 'out')->first();

        $transactions = [
            [
                'date' => now()->toDateString(),
                'transaction_category_id' => optional($inCat)->id,
                'cash_id' => optional($cash)->id,
                'name' => 'Setoran Awal',
                'amount' => 500000,
                'description' => 'Setoran kas awal',
                'image' => null,
            ],
            [
                'date' => now()->toDateString(),
                'transaction_category_id' => optional($outCat)->id,
                'cash_id' => optional($cash)->id,
                'name' => 'Biaya Operasional',
                'amount' => 150000,
                'description' => 'Pengeluaran kas untuk operasional',
                'image' => null,
            ],
        ];

        foreach ($transactions as $t) {
            Transaction::create($t);
        }
    }
}
