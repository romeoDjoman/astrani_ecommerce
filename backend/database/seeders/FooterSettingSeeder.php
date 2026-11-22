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
                'fr' => "L'incarnation de la Black Excellence. Maison de souliers d'exception alliant cuirs nobles et héritage culturel africain.",
                'en' => "The embodiment of Black Excellence. Exceptional footwear house combining noble leathers and African cultural heritage.",
            ],
            'copyright_text' => [
                'fr' => '© ' . date('Y') . ' ASTRANI SARL. Tous droits réservés.',
                'en' => '© ' . date('Y') . ' ASTRANI LLC. All rights reserved.',
            ],
            'columns_data' => [
                'fr' => [
                    [
                        'title' => 'Boutique',
                        'links' => [
                            ['label' => 'Toute la collection', 'url' => '/collection'],
                            ['label' => 'Mocassins Homme', 'url' => '/collection'],
                            ['label' => 'Suivre mon panier', 'url' => '#panier'],
                        ]
                    ],
                    [
                        'title' => 'La Maison',
                        'links' => [
                            ['label' => 'Notre histoire', 'url' => '/la-marque'],
                            ['label' => 'Le Savoir-Faire', 'url' => '/la-marque'],
                            ['label' => 'Nous contacter', 'url' => '/contact'],
                        ]
                    ],
                    [
                        'title' => 'Aide & Services',
                        'links' => [
                            ['label' => 'Suivi de commande', 'url' => '/suivi-commande'],
                            ['label' => 'Guide des tailles', 'url' => '/guide-des-tailles'],
                            ['label' => 'Livraison & Retours', 'url' => '/cgv'],
                        ]
                    ],
                ],
                'en' => [
                    [
                        'title' => 'Boutique',
                        'links' => [
                            ['label' => 'All Collection', 'url' => '/collection'],
                            ['label' => 'Men Loafers', 'url' => '/collection'],
                            ['label' => 'My Cart', 'url' => '#panier'],
                        ]
                    ],
                    [
                        'title' => 'The House',
                        'links' => [
                            ['label' => 'Our Story', 'url' => '/la-marque'],
                            ['label' => 'Craftsmanship', 'url' => '/la-marque'],
                            ['label' => 'Contact Us', 'url' => '/contact'],
                        ]
                    ],
                    [
                        'title' => 'Help & Services',
                        'links' => [
                            ['label' => 'Order Tracking', 'url' => '/suivi-commande'],
                            ['label' => 'Size Guide', 'url' => '/guide-des-tailles'],
                            ['label' => 'Shipping & Returns', 'url' => '/cgv'],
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
                    ['label' => 'Politique de confidentialité', 'url' => '/politique-confidentialite'],
                    ['label' => 'Gestion des cookies', 'url' => '/cookies'],
                    ['label' => 'Conditions Générales de Vente', 'url' => '/cgv'],
                ],
                'en' => [
                    ['label' => 'Legal Notice', 'url' => '/mentions-legales'],
                    ['label' => 'Privacy Policy', 'url' => '/politique-confidentialite'],
                    ['label' => 'Cookie Management', 'url' => '/cookies'],
                    ['label' => 'Terms & Conditions', 'url' => '/cgv'],
                ],
            ],
        ]);
    }
}
