<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        Profile::create([
            'profile_name' => 'Toko Maju Jaya',
            'alias' => 'MajuJaya',
            'identity_number' => '1234567890',
            'address' => 'Jl. Utama No. 1, Jakarta',
            'phone_number' => '021-123456',
            'whatsapp_number' => '081234567890',
            'email' => 'info@maj jaya.co.id',
            'website' => 'https://majujaya.co.id',
            'description_1' => 'Toko serba ada.',
            'description_2' => 'Harga murah, kualitas bagus.',
            'description_3' => 'Pelayanan ramah.',
            'logo' => null,
            'logo_dark' => null,
            'favicon' => null,
            'banner' => null,
            'login_background' => null,
            'theme' => 'default',
            'theme_color' => 'blue',
            'boxed_layout' => 'off',
            'sidebar_type' => 'light',
            'card_border' => 'on',
            'direction' => 'ltr',
            'embed_youtube' => null,
            'embed_map' => null,
            'keyword' => 'toko, retail, pos',
            'keyword_description' => 'Sistem POS untuk toko ritel.',
        ]);
    }
}
