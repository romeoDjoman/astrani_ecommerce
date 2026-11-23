<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BrandSetting;

class BrandSettingSeeder extends Seeder
{
    public function run(): void
    {
        BrandSetting::truncate();

        $frHeroContent = 'Nous croyons que l\'excellence réside dans l\'authenticité et l\'originalité. Pour nos clients, que nous appelons nos « Astres » car ils rayonnent par leur élégance et leur singularité, nous concevons des créations qui transcendent les tendances éphémères et offrent un morceau d\'Afrique dans chaque confection. Notre promesse : des souliers d\'une qualité supérieure, une histoire inspirante et l\'occasion d\'incarner la « Black Excellence ».';

        $frVisionContent = 'Astrani est le résultat d\'une volonté profonde de promouvoir la « Black Excellence », afin de rendre hommage à la Terre Mère, notre chère Afrique, en valorisant son savoir-faire d\'exception sur la scène internationale. Nous aspirons à devenir une référence majeure du soulier haut de gamme et un modèle entrepreneurial de « success-story made by Africa ».';

        $frHistoireContent = 'Astrani est l\'histoire de deux juristes africains, Paul et André, qui, animés par leur passion pour l\'élégance et leur désir de valoriser l\'artisanat africain, ont fondé une maison de souliers mêlant tradition et modernité. De leur parcours académique à Paris est née une amitié solide et une vision partagée.';

        $enHeroContent = 'We believe that true excellence lies in authenticity and originality. For our clients, whom we proudly call our "Stars" as they radiate elegance and distinction, we craft pieces that transcend ephemeral trends and offer a piece of Africa in every creation. Our promise: superior quality footwear, an inspiring story, and the opportunity to embody "Black Excellence".';

        $enVisionContent = 'ASTRANI is born from a profound desire to champion "Black Excellence", paying tribute to the Motherland, our beloved Africa, by elevating its exceptional craftsmanship on the international stage. We aspire to become a leading reference in premium footwear and an entrepreneurial model of a "success story made by Africa".';

        $enHistoireContent = 'ASTRANI is the story of two African legal professionals, Paul and André, whose shared passion for elegance and African craftsmanship led them to found a premium footwear house bridging heritage and contemporary design. Their academic journey in Paris fostered an enduring friendship and a unified vision.';

        $contentFr = [
            [
                'type' => 'hero',
                'data' => [
                    'subtitle' => 'La Maison',
                    'title' => 'Savoir-Faire &amp; Héritage',
                    'image_url' => 'brand/hero-savoir-faire.jpg',
                ]
            ],
            [
                'type' => 'text_image',
                'data' => [
                    'image_position' => 'right',
                    'subtitle' => 'Notre Philosophie',
                    'title' => 'Chez Astrani',
                    'content' => '<p>' . $frHeroContent . '</p>',
                    'quote' => null,
                    'image_url' => 'brand/philosophie-craft.jpg',
                ]
            ],
            [
                'type' => 'values',
                'data' => [
                    'items' => [
                        ['text' => 'En quête d\'excellence et d\'élégance authentique, nous avons fait du « 100% cuir » notre signature, incarnant ce que nous appelons « L\'Esthétisme Éloquent », alliant confort absolu, finesse et distinction.'],
                        ['text' => 'Nous nous engageons dans des méthodes de confection éthiques et durables, respectueuses des artisans et des matériaux nobles, pour créer un impact positif et durable.'],
                        ['text' => 'Portés par l\'exigence du détail et l\'audace créative, nous veillons avec une rigueur absolue au respect de nos procédés de fabrication artisanale.'],
                    ]
                ]
            ],
            [
                'type' => 'text_image',
                'data' => [
                    'image_position' => 'left',
                    'subtitle' => 'Notre Engagement',
                    'title' => 'Notre Vision',
                    'content' => '<p>' . $frVisionContent . '</p>',
                    'quote' => null,
                    'image_url' => 'brand/vision-craft.jpg',
                ]
            ],
            [
                'type' => 'text_image',
                'data' => [
                    'image_position' => 'right',
                    'subtitle' => 'Les Origines',
                    'title' => 'Notre Histoire',
                    'content' => '<p>' . $frHistoireContent . '</p>',
                    'quote' => null,
                    'image_url' => 'brand/histoire-craft.jpg',
                ]
            ]
        ];

        $contentEn = [
            [
                'type' => 'hero',
                'data' => [
                    'subtitle' => 'The House',
                    'title' => 'Craftsmanship &amp; Heritage',
                    'image_url' => 'brand/hero-savoir-faire.jpg',
                ]
            ],
            [
                'type' => 'text_image',
                'data' => [
                    'image_position' => 'right',
                    'subtitle' => 'Our Philosophy',
                    'title' => 'At ASTRANI,',
                    'content' => '<p>' . $enHeroContent . '</p>',
                    'quote' => null,
                    'image_url' => 'brand/philosophie-craft.jpg',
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
                    'subtitle' => 'Our Commitment',
                    'title' => 'Our Vision',
                    'content' => '<p>' . $enVisionContent . '</p>',
                    'quote' => null,
                    'image_url' => 'brand/vision-craft.jpg',
                ]
            ],
            [
                'type' => 'text_image',
                'data' => [
                    'image_position' => 'right',
                    'subtitle' => 'The Origins',
                    'title' => 'Our Story',
                    'content' => '<p>' . $enHistoireContent . '</p>',
                    'quote' => null,
                    'image_url' => 'brand/histoire-craft.jpg',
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
