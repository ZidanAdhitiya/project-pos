<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\SocialMedia;

class SocialMediaSeeder extends Seeder
{
    public function run(): void
    {
        $profile = Profile::first();
        if (!$profile) {
            return;
        }

        $rows = [
            [
                'profile_id' => $profile->id,
                'name' => 'Instagram',
                'description' => 'Akun IG resmi',
                'link' => 'https://instagram.com/majujaya',
                'image' => null,
            ],
            [
                'profile_id' => $profile->id,
                'name' => 'Facebook',
                'description' => 'Halaman FB resmi',
                'link' => 'https://facebook.com/majujaya',
                'image' => null,
            ],
        ];

        foreach ($rows as $r) {
            SocialMedia::create($r);
        }
    }
}
