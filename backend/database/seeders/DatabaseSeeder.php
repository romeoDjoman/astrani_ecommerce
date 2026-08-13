<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            HeroSettingSeeder::class,
            MarqueeSettingSeeder::class,
            ReassuranceSettingSeeder::class,
            PromoSettingSeeder::class,
            FooterSettingSeeder::class,
            BrandSettingSeeder::class,
            PageSeeder::class,
            PartnerPageSeeder::class,
            ContactSettingSeeder::class,
        ]);
    }
}
