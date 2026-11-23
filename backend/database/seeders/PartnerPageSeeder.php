<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;
use App\Models\PartnerSetting;

class PartnerPageSeeder extends Seeder
{
    /**
     * Seed the partenaires page and settings with bilingual JSON content.
     */
    public function run(): void
    {
        // 1. Seed PartnerSetting for homepage section API
        PartnerSetting::updateOrCreate(
            ['id' => 1],
            [
                'homepage_title' => [
                    'fr' => 'Nos Partenaires',
                    'en' => 'Our Partners',
                ],
                'page_title' => [
                    'fr' => 'L\'histoire de nos partenariats',
                    'en' => 'The Story of Our Partnerships',
                ],
                'page_content' => [
                    'fr' => '<p>ASTRANI collabore avec des organisations et des institutions d\'excellence qui partagent nos valeurs d\'élégance, d\'artisanat haut de gamme et d\'impact.</p>',
                    'en' => '<p>ASTRANI collaborates with organizations and institutions of excellence sharing our values of elegance and high craftsmanship.</p>',
                ],
                'partners_list' => [
                    'fr' => [
                        [
                            'logo' => 'https://via.placeholder.com/300x120?text=African+Business+Club',
                            'name' => 'African Business Club',
                        ]
                    ],
                    'en' => [
                        [
                            'logo' => 'https://via.placeholder.com/300x120?text=African+Business+Club',
                            'name' => 'African Business Club',
                        ]
                    ]
                ]
            ]
        );

        // 2. Seed Page for /partenaires dedicated page API
        Page::updateOrCreate(
            ['slug' => 'partenaires'],
            [
                'title' => [
                    'fr' => 'Nos Partenaires',
                    'en' => 'Our Partners',
                ],
                'is_published' => true,
                'content' => [
                    'fr' => [
                        [
                            'type' => 'text_media_split',
                            'data' => [
                                'subtitle' => 'RÉSEAU & COLLABORATIONS',
                                'title' => 'L\'histoire de nos partenariats',
                                'content' => '<p>Astrani collabore avec des organisations et des institutions d\'excellence qui partagent nos valeurs d\'élégance, d\'artisanat haut de gamme et d\'impact. Notre réseau constitue le pilier de nos initiatives stratégiques et culturelles.</p><p>Le <strong>African Business Club</strong> est notre partenaire principal pour la promotion du savoir-faire africain et de nos créations artisanales à l\'international.</p>',
                                'image_position' => 'right',
                            ]
                        ],
                        [
                            'type' => 'partners_logo',
                            'data' => [
                                'title' => 'Ils nous font confiance',
                                'subtitle' => 'NOS PARTENAIRES',
                                'cta_label' => '',
                                'cta_url' => '',
                                'logos' => [
                                    [
                                        'image' => 'https://via.placeholder.com/300x120?text=African+Business+Club',
                                        'name' => 'African Business Club',
                                    ]
                                ]
                            ]
                        ]
                    ],
                    'en' => [
                        [
                            'type' => 'text_media_split',
                            'data' => [
                                'subtitle' => 'NETWORK & COLLABORATIONS',
                                'title' => 'The Story of Our Partnerships',
                                'content' => '<p>ASTRANI collaborates with organizations and institutions of excellence that share our values of elegance, high craftsmanship, and impact. Our network is the pillar of our strategic and cultural initiatives.</p><p>The <strong>African Business Club</strong> is our main partner promoting African craftsmanship and emerging luxury internationally.</p>',
                                'image_position' => 'right',
                            ]
                        ],
                        [
                            'type' => 'partners_logo',
                            'data' => [
                                'title' => 'They Trust Us',
                                'subtitle' => 'OUR PARTNERS',
                                'cta_label' => '',
                                'cta_url' => '',
                                'logos' => [
                                    [
                                        'image' => 'https://via.placeholder.com/300x120?text=African+Business+Club',
                                        'name' => 'African Business Club',
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        );
    }
}
