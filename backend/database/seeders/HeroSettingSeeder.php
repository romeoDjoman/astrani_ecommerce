<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSetting;

class HeroSettingSeeder extends Seeder
{
    public function run(): void
    {
        HeroSetting::firstOrCreate(
            ['id' => 1],
            [
                'slides_data' => [
                    [
                        'type' => 'image',
                        'media_url' => '', // Will be handled via default fallback in React
                        'subtitle' => 'SAVOIR-FAIRE UNIQUE',
                        'title' => "L'art de la <br/><em class=\"text-accent\">Matière</em>.",
                        'description' => 'Un cuir rigoureusement sélectionné et travaillé à la main par nos maîtres artisans pour garantir confort et durabilité absolue.',
                        'cta_label' => 'VOIR L\'ARTISANAT',
                        'cta_url' => '/savoir-faire',
                    ],
                    [
                        'type' => 'image',
                        'media_url' => '',
                        'subtitle' => 'L\'Héritage Astrani',
                        'title' => "L'incarnation du <br/><em class=\"text-accent\">Black Excellence</em>.",
                        'description' => 'Des créations authentiques qui marient l\'élégance intemporelle à l\'héritage culturel africain, façonnées pour sublimer votre parcours.',
                        'cta_label' => 'Découvrir la collection',
                        'cta_url' => '/collection',
                    ]
                ]
            ]
        );
    }
}
