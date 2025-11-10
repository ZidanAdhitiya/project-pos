<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(UnitSeeder::class);
        $this->call(ProductSeeder::class);
        $this->call(ProductUnitSeeder::class);
        $this->call(ProductImageSeeder::class);
        $this->call(CustomerCategorySeeder::class);
        $this->call(SupplierSeeder::class);
        $this->call(CustomerSeeder::class);
        $this->call(OrderSeeder::class);
        $this->call(OrderItemSeeder::class);
        $this->call(PurchaseSeeder::class);
        $this->call(PurchaseItemSeeder::class);
        $this->call(CashSeeder::class);
        $this->call(TransactionCategorySeeder::class);
        $this->call(TransactionSeeder::class);
        $this->call(AdjustmentSeeder::class);
        $this->call(AdjustmentDetailSeeder::class);
        $this->call(StockOpnameSeeder::class);
        $this->call(StockOpnameDetailSeeder::class);
        $this->call(ProfitLossSeeder::class);
        $this->call(ProfileSeeder::class);
        $this->call(SocialMediaSeeder::class);
        $this->call(LogHistorySeeder::class);
    }
}
