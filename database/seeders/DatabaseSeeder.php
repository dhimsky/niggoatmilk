<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@nigdairy.co.id'],
            [
                'name' => 'Admin NIG Dairy',
                'password' => bcrypt('password'), // GANTI setelah login pertama!
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            SettingSeeder::class,
            PageContentSeeder::class,
            ProductSeeder::class,
            FaqSeeder::class,
            PostSeeder::class,
        ]);
    }
}
