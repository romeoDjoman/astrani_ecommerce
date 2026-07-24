<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BrandSetting;

class BrandSettingSeeder extends Seeder
{
    public function run(): void
    {
        BrandSetting::truncate();

        $frHeroContent = 'Nous croyons que l\'excellence reside dans l\'authenticite et l\'originalite. Pour nos "Astres", nous racontons des histoires qui transcendent les tendances ephemereres et leur offrent un morceau d\'Afrique dans chaque creation. Notre promesse : des produits de qualite superieure, une histoire et l\'occasion d\'incarner le "Black Excellence".';

        $frVisionContent = 'ASTRANI est le resultat d\'une volonte profonde de promouvoir le "Black Excellence", afin de rendre hommage a la Terre Mere, notre chere Afrique, en redorant son blason sur la scene internationale. Nous aspirons a devenir une reference dans le secteur du luxe et un modele entrepreneurial de "succes-story made by Africa".';

        $frHistoireContent = 'ASTRANI est l\'histoire de deux juristes africains, Paul et Andre, qui, animes par leur passion pour la mode et leur desir de valoriser l\'artisanat africain, ont cree une marque de luxe melant tradition et modernite. De leur expatriation academique a Paris est nee une amitie solide et une vision partagee.';

        $enHeroContent = 'We believe that true excellence lies in authenticity and originality. For our "Stars", we tell stories that transcend ephemeral trends and offer them a piece of Africa in every creation. Our promise: superior quality products, a story, and the opportunity to embody "Black Excellence".';

        $enVisionContent = 'ASTRANI is the result of a deep desire to promote "Black Excellence", to pay a well-deserved tribute to the Mother Land, our beloved Africa, by restoring its reputation on the international stage. We aspire to become a major reference in the luxury sector and an entrepreneurial model of a "success-story made by Africa".';

        $enHistoireContent = 'ASTRANI is the story of two African jurists, Paul and Andre, who, driven by their passion for fashion and their desire to promote African craftsmanship, created a luxury brand blending tradition and modernity. From their academic stay in Paris was born a solid friendship and a shared vision.';

        $contentFr = [
            [
                'type' => 'hero',
                'data' => [
                    'subtitle' => 'La Maison',
                    'title' => 'Savoir-Faire &amp; Heritage',
                    'image_url' => null,
                ]
            ],
            [
                'type' => 'text_image',
                'data' => [
                    'image_position' => 'right',
                    'subtitle' => null,
                    'title' => 'Chez ASTRANI,',
                    'content' => '<p>' . $frHeroContent . '</p>',
                    'quote' => null,
                    'image_url' => null,
                ]
            ],
            [
                'type' => 'values',
                'data' => [
                    'items' => [
                        ['text' => 'En quete d\'excellence et d\'elegance authentique, nous avons fait du "100% cuir" notre marque de fabrique, refletant ce que nous appelons "L\'Esthetisme Eloquent" alliant confort, finesse et grace.'],
                        ['text' => 'Nous aspirons a evoluer vers des pratiques de production ethiques et durables, respectueuses de l\'environnement et des communautes locales, afin de creer un impact positif a long terme.'],
                        ['text' => 'Portes par le desir d\'etre identifies comme l\'avant-garde de l\'innovation dans la mode en Afrique, nous veillons avec minutie au respect de nos process de fabrication.'],
                    ]
                ]
            ],
            [
                'type' => 'text_image',
                'data' => [
                    'image_position' => 'left',
                    'subtitle' => null,
                    'title' => 'Notre Vision',
                    'content' => '<p>' . $frVisionContent . '</p>',
                    'quote' => null,
                    'image_url' => null,
                ]
            ],
            [
                'type' => 'text_image',
                'data' => [
                    'image_position' => 'right',
                    'subtitle' => null,
                    'title' => 'Notre histoire',
                    'content' => '<p>' . $frHistoireContent . '</p>',
                    'quote' => null,
                    'image_url' => null,
                ]
            ]
        ];

        $contentEn = [
            [
                'type' => 'hero',
                'data' => [
                    'subtitle' => 'The House',
                    'title' => 'Craftsmanship &amp; Heritage',
                    'image_url' => null,
                ]
            ],
            [
                'type' => 'text_image',
                'data' => [
                    'image_position' => 'right',
                    'subtitle' => null,
                    'title' => 'At ASTRANI,',
                    'content' => '<p>' . $enHeroContent . '</p>',
                    'quote' => null,
                    'image_url' => null,
                ]
            ],
            [
                'type' => 'values',
                'data' => [
                    'items' => [
                        ['text' => 'In pursuit of excellence and authentic elegance, we have made "100% leather" our trademark, reflecting what we call "Eloquent Aestheticism" combining comfort, finesse and grace.'],
                        ['text' => 'We aspire to evolve towards ethical and sustainable production practices, respectful of the environment and local communities, to create a positive long-term impact.'],
                        ['text' => 'Driven by the desire to be identified as the avant-garde of innovation in African fashion, we meticulously ensure respect for our manufacturing processes.'],
                    ]
                ]
            ],
            [
                'type' => 'text_image',
                'data' => [
                    'image_position' => 'left',
                    'subtitle' => null,
                    'title' => 'Our Vision',
                    'content' => '<p>' . $enVisionContent . '</p>',
                    'quote' => null,
                    'image_url' => null,
                ]
            ],
            [
                'type' => 'text_image',
                'data' => [
                    'image_position' => 'right',
                    'subtitle' => null,
                    'title' => 'Our Story',
                    'content' => '<p>' . $enHistoireContent . '</p>',
                    'quote' => null,
                    'image_url' => null,
                ]
            ]
        ];

        BrandSetting::create([
            'content_blocks' => [
                'fr' => $contentFr,
                'en' => $contentEn,
            ],
        ]);
    }
}
