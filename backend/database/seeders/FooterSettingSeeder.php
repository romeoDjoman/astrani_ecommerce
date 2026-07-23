<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FooterSetting;

class FooterSettingSeeder extends Seeder
{
    public function run(): void
    {
        FooterSetting::firstOrCreate(
            ['id' => 1],
            [
                'brand_description' => "L'incarnation du Black Excellence. Des créations authentiques qui marient l'élégance intemporelle à l'héritage culturel africain.",
                'copyright_text' => '© 2024 ASTRANI',
                'columns_data' => [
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
                            ['label' => 'Notre histoire', 'url' => '/savoir-faire'],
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
                'social_links' => [
                    ['platform' => 'Instagram', 'url' => 'https://instagram.com/astranishoes'],
                    ['platform' => 'Facebook', 'url' => 'https://facebook.com/astranishoes'],
                    ['platform' => 'Linkedin', 'url' => 'https://linkedin.com/company/astranigroup'],
                ],
                'bottom_links' => [
                    ['label' => 'Mentions légales', 'url' => '/mentions-legales'],
                    ['label' => 'Confidentialité', 'url' => '/politique-confidentialite'],
                    ['label' => 'Cookies', 'url' => '/cookies'],
                    ['label' => 'CGV', 'url' => '/cgv'],
                ]
            ]
        );
    }
}
