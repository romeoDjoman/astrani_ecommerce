<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FooterSetting;

class FooterSettingSeeder extends Seeder
{
    public function run(): void
    {
        FooterSetting::truncate();
        FooterSetting::create([
            'brand_description' => [
                'fr' => "L'incarnation du Black Excellence. Des créations authentiques qui marient l'élégance intemporelle à l'héritage culturel africain.",
                'en' => "The embodiment of Black Excellence. Authentic creations that marry timeless elegance with African cultural heritage.",
            ],
            'copyright_text' => [
                'fr' => '© 2024 ASTRANI. Tous droits réservés.',
                'en' => '© 2024 ASTRANI. All rights reserved.',
            ],
            'columns_data' => [
                'fr' => [
                    [
                        'title' => 'Pages utiles',
                        'links' => [
                            ['label' => 'Produits', 'url' => '/collection'],
                            ['label' => 'Panier', 'url' => '#panier'],
                        ]
                    ],
                    [
                        'title' => 'Maison',
                        'links' => [
                            ['label' => 'Notre histoire', 'url' => '/la-marque'],
                            ['label' => 'Contact', 'url' => '/contact'],
                        ]
                    ],
                    [
                        'title' => 'Service',
                        'links' => [
                            ['label' => 'Suivre ma commande', 'url' => '/suivi-commande'],
                        ]
                    ],
                ],
                'en' => [
                    [
                        'title' => 'Useful Pages',
                        'links' => [
                            ['label' => 'Products', 'url' => '/collection'],
                            ['label' => 'Cart', 'url' => '#panier'],
                        ]
                    ],
                    [
                        'title' => 'House',
                        'links' => [
                            ['label' => 'Our Story', 'url' => '/la-marque'],
                            ['label' => 'Contact', 'url' => '/contact'],
                        ]
                    ],
                    [
                        'title' => 'Service',
                        'links' => [
                            ['label' => 'Track my order', 'url' => '/suivi-commande'],
                        ]
                    ],
                ],
            ],
            'social_links' => [
                ['platform' => 'Instagram', 'url' => 'https://www.instagram.com/astranishoes?igsh=MTFlczdpZ2hoeTdzZA=='],
                ['platform' => 'Facebook', 'url' => 'https://www.facebook.com/share/1GQ6yhrtCD/?mibextid=wwXIfr'],
                ['platform' => 'Linkedin', 'url' => 'https://www.linkedin.com/company/astranigroup/'],
            ],
            'bottom_links' => [
                'fr' => [
                    ['label' => 'Mentions légales', 'url' => '/mentions-legales'],
                    ['label' => 'Confidentialité', 'url' => '/politique-confidentialite'],
                    ['label' => 'Cookies', 'url' => '/cookies'],
                    ['label' => 'CGV', 'url' => '/cgv'],
                ],
                'en' => [
                    ['label' => 'Legal Notice', 'url' => '/mentions-legales'],
                    ['label' => 'Privacy Policy', 'url' => '/politique-confidentialite'],
                    ['label' => 'Cookies', 'url' => '/cookies'],
                    ['label' => 'Terms & Conditions', 'url' => '/cgv'],
                ],
            ],
        ]);
    }
}
