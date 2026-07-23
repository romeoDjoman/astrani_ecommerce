<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PromoSetting;

class PromoSettingSeeder extends Seeder
{
    public function run(): void
    {
        PromoSetting::firstOrCreate(
            ['id' => 1],
            [
                'is_active' => true,
                'badge_text' => 'EXCLUSIVITÉ',
                'title' => '-20% sur la collection Mocassins',
                'button_label' => 'DÉCOUVRIR',
                'button_url' => '/collection',
                'background_color' => '#32231A', // A dark luxury brown
            ]
        );
    }
}
