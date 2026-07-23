<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BrandSetting;

class BrandSettingSeeder extends Seeder
{
    public function run(): void
    {
        $content = [
            [
                'type' => 'hero',
                'data' => [
                    'subtitle' => 'La Maison',
                    'title' => 'Savoir-Faire & <span class="italic text-white/90">Héritage</span>',
                    'image_url' => null,
                ]
            ],
            [
                'type' => 'text_image',
                'data' => [
                    'image_position' => 'right',
                    'subtitle' => null,
                    'title' => 'Chez ASTRANI,',
                    'content' => "<p>Nous croyons que l'excellence véritable réside dans l'authenticité et l'originalité. Nous souhaitons que nos clients se perçoivent tels des astres, capables de rehausser leurs standards et de se montrer à la hauteur de ceux-ci. Et pour nos “Astres”, nous racontons des histoires, qui inspirent et qui transcendent les tendances éphémères ; afin de leur offrir, un morceau d'Afrique dans chaque création.</p><p class='mt-4'>Notre promesse :<br>Nous promettons à nos clients, non seulement des produits raffinés de qualité supérieure ; mais aussi une histoire, une émotion et l'occasion de booster leur “personnal branding”, en leur permettant d'incarner le “Black Excellence”, à travers l'usage de nos produits.</p>",
                    'quote' => null,
                    'image_url' => null,
                ]
            ],
            [
                'type' => 'values',
                'data' => [
                    'items' => [
                        ['text' => 'En quête d\'excellence et d\'élégance authentique nous avons fait du "100% cuir" notre marque de fabrique afin de refléter ce que nous appelons chez ASTRANI "L\'Esthétisme Eloquent" alliant confort finesse et grâce'],
                        ['text' => 'Nous aspirons à évoluer vers des pratiques de production éthiques et durables non seulement respectueuses de l\'environnement et des communautés locales mais aussi à booster les économies locales afin de créer un impact positif à long terme'],
                        ['text' => 'Portés par le désir profond d\'être identifiés tel l\'avant-garde de l\'innovation dans l\'industrie de la mode en Afrique nous veillons avec minutie eau respect de nos process de fabrication'],
                        ['text' => 'En quête d\'excellence et d\'élégance authentique nous avons fait du "100% cuir" notre marque de fabrique afin de refléter ce que nous appelons chez ASTRANI "L\'Esthétisme Eloquent" alliant confort finesse et grâce'],
                        ['text' => 'Nous aspirons à évoluer vers des pratiques de production éthiques et durables non seulement respectueuses de l\'environnement et des communautés locales mais aussi à booster les économies locales afin de créer un impact positif à long terme'],
                    ]
                ]
            ],
            [
                'type' => 'text_image',
                'data' => [
                    'image_position' => 'left',
                    'subtitle' => null,
                    'title' => 'Notre Vision',
                    'content' => "<p>Promouvoir le “Black Excellence”,</p><p>ASTRANI est le résultat d’une volonté profonde de promouvoir le “Black Excellence”, dans l’optique de rendre un hommage mérité à la Terre Mère, notre chère Afrique, en redorant son blason sur la scène internationale. Nous aspirons à devenir une référence majeure, dans le secteur du luxe et un modèle entrepreneurial de “succes-story made by Africa”. Notre ambition est de valoriser l’artisanat et le savoir-faire africain, à travers des créations authentiques qui marient l'élégance intemporelle à l'héritage culturel africain. Nous nous engageons à offrir à nos clients une expérience unique, alliant qualité exceptionnelle, design innovant et respect des méthodologies artisanales. Notre Raison d'être est d'accompagner nos clients dans la création de leur image de marque personnelle, en leur proposant des produits de qualité supérieure, personnifiant l'excellence du savoir-faire africain.</p>",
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
                    'content' => "<p>“Il était une fois....<br>ASTRANI” ASTRANI est l'histoire de deux juristes africains, Paul et André, qui, animés par leur passion pour la mode et leur désir de valoriser l’artisanat africain, ont créé une marque de luxe mêlant tradition et modernité.</p><p>Paul et André : de l’expatriation académique à une amitié solide<br>Paul, originaire de Côte d'Ivoire, et André, originaire du Cameroun, se sont rencontrés sur les bancs de l'Université Sorbonne Paris Nord. De cette expatriation académique est née une amitié solide, forgée dans les défis de l'immigration et une passion commune pour le droit, la mode, et la gastronomie africaine.</p><p>Mode et identité culturelle<br>Déterminés à briser les stéréotypes sur la communauté noire et promouvoir la richesse culturelle africaine, ils utilisent la mode comme marqueur fort d’affirmation de soi, un moyen d'expression culturelle et le parfait outil de promotion de l'identité africaine et de ses valeurs.</p>",
                    'quote' => null,
                    'image_url' => null,
                ]
            ]
        ];

        BrandSetting::create([
            'content_blocks' => $content,
        ]);
    }
}
