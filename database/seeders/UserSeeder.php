<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'image' => null,
            'banner' => null,
            'about' => 'Admin utama aplikasi POS.',
            'description' => 'Pengguna dengan akses penuh ke seluruh modul sistem.',
            'address' => 'Jl. Raya POS No.1',
            'phone_number' => '081234567890',
            'wa_number' => '081234567890',
            'status' => 'active',
            'status_display' => 'Aktif',
        ]);
    }
}
