<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MarqueeSetting;

class MarqueeSettingSeeder extends Seeder
{
    public function run(): void
    {
        MarqueeSetting::truncate();
        MarqueeSetting::create([
            'phrases' => [
                'fr' => [
                    ['texte' => 'BLACK EXCELLENCE'],
                    ['texte' => 'DESIGN INNOVANT'],
                    ['texte' => 'QUALITÉ SUPÉRIEURE'],
                    ['texte' => 'ÉLÉGANCE INTEMPORELLE'],
                    ['texte' => 'ARTISANAT AFRICAIN'],
                ],
                'en' => [
                    ['texte' => 'BLACK EXCELLENCE'],
                    ['texte' => 'INNOVATIVE DESIGN'],
                    ['texte' => 'SUPERIOR QUALITY'],
                    ['texte' => 'TIMELESS ELEGANCE'],
                    ['texte' => 'AFRICAN CRAFTSMANSHIP'],
                ]
            ]
        ]);
    }
}
