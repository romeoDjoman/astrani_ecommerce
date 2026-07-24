<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PromoSetting;

class PromoSettingSeeder extends Seeder
{
    public function run(): void
    {
        PromoSetting::truncate();
        PromoSetting::create([
            'is_active' => true,
            'badge_text' => [
                'fr' => 'EXCLUSIVITÉ',
                'en' => 'EXCLUSIVE OFFER',
            ],
            'title' => [
                'fr' => '-20% sur la collection Mocassins',
                'en' => '-20% on the Moccasin Collection',
            ],
            'button_label' => [
                'fr' => 'DÉCOUVRIR',
                'en' => 'DISCOVER',
            ],
            'button_url' => '/collection',
            'background_color' => '#32231A',
        ]);
    }
}
