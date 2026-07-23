<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MarqueeSetting;

class MarqueeSettingSeeder extends Seeder
{
    public function run(): void
    {
        MarqueeSetting::firstOrCreate(
            ['id' => 1],
            [
                'phrases' => [
                    ['texte' => 'BLACK EXCELLENCE'],
                    ['texte' => 'DESIGN INNOVANT'],
                    ['texte' => 'QUALITÉ SUPÉRIEURE'],
                    ['texte' => 'ÉLÉGANCE INTEMPORELLE'],
                    ['texte' => 'ARTISANAT AFRICAIN'],
                ]
            ]
        );
    }
}
