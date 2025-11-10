<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'PT Sumber Maju',
                'email' => 'sales@sumbermaju.co.id',
                'phone' => '021-5550001',
                'address' => 'Jl. Industri No. 10, Jakarta',
            ],
            [
                'name' => 'CV Berkah Niaga',
                'email' => 'admin@berkahniaga.id',
                'phone' => '022-7770002',
                'address' => 'Jl. Merdeka No. 20, Bandung',
            ],
            [
                'name' => 'UD Sejahtera',
                'email' => null,
                'phone' => '081234567891',
                'address' => 'Jl. Raya Timur No. 5, Surabaya',
            ],
        ];

        foreach ($suppliers as $s) {
            Supplier::create($s);
        }
    }
}
