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
                        'description' => 'Un cuir rigoureusement sélectionné et travaillé à la main par nos maîtres artisans pour garantir confort et durabilité absolue.',
                        'cta_label' => 'VOIR L\'ARTISANAT',
                        'cta_url' => '/collection',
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
                ],
                'en' => [
                    [
                        'type' => 'image',
                        'media_url' => '',
                        'subtitle' => 'UNIQUE CRAFTSMANSHIP',
                        'title' => "The art of <br/><em class=\"text-accent\">Material</em>.",
                        'description' => 'Rigorously selected leather, hand-crafted by our master artisans to guarantee absolute comfort and durability.',
                        'cta_label' => 'DISCOVER CRAFTSMANSHIP',
                        'cta_url' => '/collection',
                    ],
                    [
                        'type' => 'image',
                        'media_url' => '',
                        'subtitle' => 'The Astrani Heritage',
                        'title' => "The embodiment of <br/><em class=\"text-accent\">Black Excellence</em>.",
                        'description' => 'Authentic creations that marry timeless elegance with African cultural heritage, crafted to elevate your journey.',
                        'cta_label' => 'Explore the collection',
                        'cta_url' => '/collection',
                    ]
                ]
            ]
        ]);
    }
}
