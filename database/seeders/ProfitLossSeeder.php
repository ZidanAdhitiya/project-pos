<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProfitLoss;
use App\Models\Cash;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\Purchase;

class ProfitLossSeeder extends Seeder
{
    public function run(): void
    {
        $cash = Cash::first();
        $order = Order::first();
        $transaction = Transaction::first();
        $purchase = Purchase::first();

        $rows = [
            [
                'cash_id' => optional($cash)->id,
                'transaction_id' => optional($transaction)->id,
                'order_id' => optional($order)->id,
                'purchase_id' => null,
                'date' => now()->toDateString(),
                'category' => 'income',
                'amount' => 150000,
            ],
            [
                'cash_id' => optional($cash)->id,
                'transaction_id' => null,
                'order_id' => null,
                'purchase_id' => optional($purchase)->id,
                'date' => now()->toDateString(),
                'category' => 'expense',
                'amount' => 85000,
            ],
        ];

        foreach ($rows as $r) {
            ProfitLoss::create($r);
        }
    }
}
