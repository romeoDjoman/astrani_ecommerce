<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSetting;

class HeroSettingSeeder extends Seeder
{
    public function run(): void
    {
        HeroSetting::truncate();
        HeroSetting::create([
            'slides_data' => [
                'fr' => [
                    [
                        'type' => 'image',
                        'media_url' => '',
                        'subtitle' => 'SAVOIR-FAIRE UNIQUE',
                        'title' => "L'art de la <br/><em class=\"text-accent\">Matière</em>.",
                        'description' => 'Des cuirs pleine fleur rigoureusement sélectionnés et façonnés à la main par nos maîtres artisans en Côte d\'Ivoire, pour garantir souplesse, distinction et durabilité absolue.',
                        'cta_label' => 'Découvrir la collection',
                        'cta_url' => '/collection',
                    ],
                    [
                        'type' => 'image',
                        'media_url' => '',
                        'subtitle' => 'L\'Héritage Astrani',
                        'title' => "L'incarnation de la <br/><em class=\"text-accent\">Black Excellence</em>.",
                        'description' => 'Mocassins, tennis et souliers d\'exception en cuir véritable, façonnés artisanalement en Côte d\'Ivoire par nos maîtres artisans, célébrant l\'élégance contemporaine et l\'artisanat d\'art africain.',
                        'cta_label' => 'Découvrir la collection',
                        'cta_url' => '/collection',
                    ]
                ],
                'en' => [
                    [
                        'type' => 'image',
                        'media_url' => '',
                        'subtitle' => 'EXCEPTIONAL CRAFTSMANSHIP',
                        'title' => "The art of <br/><em class=\"text-accent\">Material</em>.",
                        'description' => 'Full-grain leathers rigorously selected and hand-crafted by our master artisans to guarantee unmatched comfort, distinction and longevity.',
                        'cta_label' => 'Explore the collection',
                        'cta_url' => '/collection',
                    ],
                    [
                        'type' => 'image',
                        'media_url' => '',
                        'subtitle' => 'The Astrani Heritage',
                        'title' => "The embodiment of <br/><em class=\"text-accent\">Black Excellence</em>.",
                        'description' => 'Exceptional loafers, sneakers, and leather footwear crafted by master artisans in Côte d\'Ivoire, uniting contemporary elegance and African heritage.',
                        'cta_label' => 'Explore the collection',
                        'cta_url' => '/collection',
                    ]
                ]
            ]
        ]);
    }
}
