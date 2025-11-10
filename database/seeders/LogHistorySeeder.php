<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LogHistory;

class LogHistorySeeder extends Seeder
{
    public function run(): void
    {
        LogHistory::create([
            'table_name' => 'products',
            'entity_id' => 1,
            'action' => 'create',
            'user' => 'admin',
            'old_data' => null,
            'new_data' => json_encode(['name' => 'Sample Product']),
            'timestamp' => now(),
        ]);
    }
}
