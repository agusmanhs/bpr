<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            SettingSeeder::class,
            BannerSeeder::class,
            ProductSeeder::class,
            InterestRateSeeder::class,
            NewsSeeder::class,
            TestimonialSeeder::class,
            FaqSeeder::class,
        ]);
    }
}
