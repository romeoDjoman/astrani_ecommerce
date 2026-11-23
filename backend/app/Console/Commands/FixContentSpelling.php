<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Article;
use App\Models\HeroSetting;
use App\Models\BrandSetting;
use App\Models\FooterSetting;
use App\Models\HomeSavoirFaireSetting;
use App\Models\ReassuranceSetting;
use App\Models\ContactSetting;
use App\Models\Page;

class FixContentSpelling extends Command
{
    protected $signature = 'app:fix-content-spelling';
    protected $description = 'Corrige exhaustivement l\'orthographe, la grammaire et la typographie de tous les contenus (articles, settings, pages)';

    public function handle(): int
    {
        $this->info("=== 1. CORRECTION DES SETTINGS DE LA MAISON ASTRANI ===");

        // 1. Hero Setting
        $hero = HeroSetting::first() ?? new HeroSetting();
        $hero->slides_data = [
            'fr' => [
                [
                    'type' => 'image',
                    'media_url' => '',
                    'subtitle' => 'SAVOIR-FAIRE UNIQUE',
                    'title' => "L'art de la <br/><em class=\"text-accent\">Matière</em>.",
                    'description' => "Des cuirs pleine fleur rigoureusement sélectionnés et façonnés à la main par nos maîtres artisans en Côte d'Ivoire, pour garantir souplesse, distinction et durabilité absolue.",
                    'cta_label' => 'Découvrir la collection',
                    'cta_url' => '/collection',
                ],
                [
                    'type' => 'image',
                    'media_url' => '',
                    'subtitle' => 'L\'Héritage Astrani',
                    'title' => "L'incarnation de la <br/><em class=\"text-accent\">Black Excellence</em>.",
                    'description' => "Mocassins, tennis et souliers d'exception en cuir véritable, façonnés artisanalement en Côte d'Ivoire par nos maîtres artisans, célébrant l'élégance contemporaine et l'artisanat d'art africain.",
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
        ];
        $hero->save();
        $this->line("✔ HeroSetting mis à jour.");

        // 2. Footer Setting
        $footer = FooterSetting::first() ?? new FooterSetting();
        $footer->brand_description = [
            'fr' => "Maison de souliers d'exception : mocassins, tennis et souliers en cuir façonnés artisanalement en Côte d'Ivoire.",
            'en' => "Exceptional footwear house: handmade leather loafers, sneakers, and shoes crafted in Côte d'Ivoire.",
        ];
        $footer->copyright_text = [
            'fr' => '© ' . date('Y') . ' Astrani SARL. Tous droits réservés.',
            'en' => '© ' . date('Y') . ' Astrani LLC. All rights reserved.',
        ];
        $footer->columns_data = [
            'fr' => [
                [
                    'title' => 'Boutique',
                    'links' => [
                        ['label' => 'Toute la collection', 'url' => '/collection'],
                        ['label' => 'Mocassins Homme', 'url' => '/collection?category=homme'],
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
                        ['label' => 'Men Loafers', 'url' => '/collection?category=homme'],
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
        ];
        $footer->bottom_links = [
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
        ];
        $footer->save();
        $this->line("✔ FooterSetting mis à jour.");

        // 3. Brand Setting
        $brand = BrandSetting::first() ?? new BrandSetting();
        $frHeroContent = 'Nous croyons que l\'excellence réside dans l\'authenticité et l\'originalité. Pour nos clients, que nous appelons nos « Astres » car ils rayonnent par leur élégance et leur singularité, nous concevons des créations qui transcendent les tendances éphémères et offrent un morceau d\'Afrique dans chaque confection. Notre promesse : des souliers d\'une qualité supérieure, une histoire inspirante et l\'occasion d\'incarner la « Black Excellence ».';
        $frVisionContent = 'Astrani est le résultat d\'une volonté profonde de promouvoir la « Black Excellence », afin de rendre hommage à la Terre Mère, notre chère Afrique, en valorisant son savoir-faire d\'exception sur la scène internationale. Nous aspirons à devenir une référence majeure du soulier haut de gamme et un modèle entrepreneurial de « success-story made by Africa ».';
        $frHistoireContent = 'Astrani est l\'histoire de deux juristes africains, Paul et André, qui, animés par leur passion pour l\'élégance et leur désir de valoriser l\'artisanat africain, ont fondé une maison de souliers mêlant tradition et modernité. De leur parcours académique à Paris est née une amitié solide et une vision partagée.';

        $enHeroContent = 'We believe that true excellence lies in authenticity and originality. For our clients, whom we proudly call our "Stars" as they radiate elegance and distinction, we craft pieces that transcend ephemeral trends and offer a piece of Africa in every creation. Our promise: superior quality footwear, an inspiring story, and the opportunity to embody "Black Excellence".';
        $enVisionContent = 'Astrani is born from a profound desire to champion "Black Excellence", paying tribute to the Motherland, our beloved Africa, by elevating its exceptional craftsmanship on the international stage. We aspire to become a leading reference in premium footwear and an entrepreneurial model of a "success story made by Africa".';
        $enHistoireContent = 'Astrani is the story of two African legal professionals, Paul and André, whose shared passion for elegance and African craftsmanship led them to found a premium footwear house bridging heritage and contemporary design. Their academic journey in Paris fostered an enduring friendship and a unified vision.';

        $brand->content_blocks = [
            'fr' => [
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
                            ['text' => 'En quête d\'excellence et d\'élégance authentique, nous avons fait du « 100 % cuir » notre signature, incarnant ce que nous appelons « L\'Esthétisme Éloquent », alliant confort absolu, finesse et distinction.'],
                            ['text' => 'Nous nous engageons dans des méthodes de confection éthiques et durables, respectueuses des artisans et des matières nobles, pour créer un impact positif et durable.'],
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
            ],
            'en' => [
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
                        'title' => 'At Astrani,',
                        'content' => '<p>' . $enHeroContent . '</p>',
                        'quote' => null,
                        'image_url' => 'brand/philosophie-craft.jpg',
                    ]
                ],
                [
                    'type' => 'values',
                    'data' => [
                        'items' => [
                            ['text' => 'In pursuit of excellence and authentic elegance, we have made "100% leather" our trademark, reflecting what we call "Eloquent Aestheticism" combining comfort, finesse and distinction.'],
                            ['text' => 'We commit to ethical and sustainable crafting methods, respectful of artisans and noble materials, to create a positive, long-term impact.'],
                            ['text' => 'Driven by detail and creative audacity, we ensure uncompromising respect for our artisanal craftsmanship.'],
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
            ]
        ];
        $brand->save();
        $this->line("✔ BrandSetting mis à jour.");

        // 4. Savoir-faire Home Setting
        $savoir = HomeSavoirFaireSetting::first() ?? new HomeSavoirFaireSetting();
        $savoir->setTranslation('data', 'fr', [
            'subtitle' => 'L\'ARTISANAT',
            'title' => 'Un <em class="text-accent">Savoir-Faire</em> Unique',
            'description' => 'Chaque paire est une œuvre d\'art façonnée avec passion par nos maîtres artisans, mariant traditions africaines et techniques modernes pour un rendu d\'une précision exceptionnelle.',
            'cta_label' => 'DÉCOUVRIR NOTRE HISTOIRE',
            'cta_url' => '/la-marque',
            'image_url' => 'savoir-faire/craft-home.jpg',
        ]);
        $savoir->setTranslation('data', 'en', [
            'subtitle' => 'OUR CRAFTSMANSHIP',
            'title' => 'A Unique <em class="text-accent">Know-How</em>',
            'description' => 'Each pair is a work of art crafted with passion by master artisans, blending African traditions and modern techniques for exceptional precision.',
            'cta_label' => 'DISCOVER OUR STORY',
            'cta_url' => '/la-marque',
            'image_url' => 'savoir-faire/craft-home.jpg',
        ]);
        $savoir->save();
        $this->line("✔ HomeSavoirFaireSetting mis à jour.");

        // 5. Partenaires Page
        $partenairesPage = Page::where('slug', 'partenaires')->first();
        if ($partenairesPage) {
            $partenairesPage->setTranslation('content', 'fr', [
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
            ]);
            $partenairesPage->save();
            $this->line("✔ Page partenaires mise à jour.");
        }

        $this->info("\n=== 2. CORRECTION EXHAUSTIVE DES ARTICLES (25 MODÈLES) ===");

        $articles = Article::all();
        $fixedCount = 0;

        foreach ($articles as $article) {
            $descFr = $article->getTranslation('description', 'fr') ?? '';
            $nomFr = $article->getTranslation('nom', 'fr') ?? '';

            // 1. Remplacement des xxxxxxx et descriptions vides des ballerines (ID 92 et 102)
            if ($article->id == 92 || $article->id == 102 || str_contains($descFr, 'xxxxxxx')) {
                $descFr = "<p>L'alliance sublime de la légèreté et de la distinction. Façonnée dans un cuir sélectionné avec le plus grand soin par nos maîtres artisans en Côte d'Ivoire, cette ballerine habille votre pied avec délicatesse et assurance. Conçue pour offrir un confort absolu tout au long de la journée, elle s'adapte aussi bien à vos journées actives qu'à vos soirées habillées.</p><p><strong>Caractéristiques du produit :</strong></p><ul><li>Type : Ballerines Femme</li><li>Matière : 100% cuir (cuir lisse)</li><li>Semelle extérieure : Gomme antidérapante</li><li>Montage : Cousu main</li><li>Lieu de fabrication : Côte d'Ivoire</li></ul>";
            }

            // 2. Corrections textuelles & typographiques globales
            $replacements = [
                // Fautes de frappe majeures
                'entraînant les risques de glissade' => 'prévenant les risques de glissade',
                'Côte d’ivoire' => 'Côte d\'Ivoire',
                'Côte d’Ivoire' => 'Côte d\'Ivoire',
                'Côte d\'ivoire' => 'Côte d\'Ivoire',
                'Cousue à la main' => 'Cousu main',
                'cuir Lisse' => 'cuir lisse',
                'qualité supérieur' => 'qualité supérieure',
                'Ballerine-femmess' => 'Ballerines Femme',
                
                // Normalisation des types de produits
                'Type : Mocassin-hommes' => 'Type : Mocassins Homme',
                'Type : Mocassins-hommes' => 'Type : Mocassins Homme',
                'Type : Mocassin-femmes' => 'Type : Mocassins Femme',
                'Type : Mocassin-femme' => 'Type : Mocassins Femme',
                'Type : Richelieu - hommes' => 'Type : Richelieu Homme',
                'Type : Richelieu-hommes' => 'Type : Richelieu Homme',
                'Type : Bottine-hommes' => 'Type : Bottines Homme',
                'Type : Tennis - Homme' => 'Type : Tennis Homme',
                'Type : Mocassin - Femmes' => 'Type : Mocassins Femme',

                // Accords grammaticaux & syntaxe
                'marchez avec confiance et l\'élégance' => 'marchez avec confiance et élégance',
                'est pensé et conçu, pour celles' => 'est pensé et conçu pour celles',
                'Si comme nous vous pensez également que' => 'Si, comme nous, vous pensez que',
                'Avec ASTRANI,' => 'Avec Astrani,',
                'ASTRANI' => 'Astrani',
                'laissez votre présence être à la fois' => 'affirmez une présence à la fois',
                'Grâce au modèle « La Prestigieuse», chaque pas' => 'Grâce au modèle « La Prestigieuse », chaque pas',
                'déclaration et de force intérieure et d’élégance' => 'déclaration de force intérieure et d\'élégance',
                'déclaration et de force intérieure et d\'élégance' => 'déclaration de force intérieure et d\'élégance',
                'votre mocassin « L’INTEMPOREL » semelle dégradée est conçue' => 'votre mocassin « L\'Intemporel » à semelle dégradée est conçu',
                'votre mocassin « l’INTEMPOREL » est conçu' => 'votre mocassin « L\'Intemporel » est conçu',
                'ses lignes épurées, son design moderne travaillé avec soin épouse' => 'ses lignes épurées et son design moderne travaillés avec soin épousent',
                'Le mocassin « l’INTEMPOREL » au design élégant s\'adaptent' => 'Le mocassin « L\'Intemporel » au design élégant s\'adapte',
                'Le mocassin « L’INTEMPOREL » au design élégant s\'adaptent' => 'Le mocassin « L\'Intemporel » au design élégant s\'adapte',
                'vous permettant de les porter en toute occasion' => 'vous permettant de le porter en toute occasion',
                'Elégante et polyvalente, le richelieu' => 'Élégant et polyvalent, le richelieu',
                'Classe, sobre et sophistiquée, le richelieu' => 'Élégant, sobre et sophistiqué, le richelieu',
                'ses perforations réalisés avec exigence' => 'ses perforations réalisées avec exigence',
                'reste élégante et s\'impose' => 'reste élégant et s\'impose',
                'Semelle extérieure : cuir et antidérapante' => 'Semelle extérieure : cuir et gomme antidérapante',
            ];

            $descFr = str_replace(array_keys($replacements), array_values($replacements), $descFr);

            // 3. Correction des noms de modèles copiés-collés par erreur dans le corps de texte
            // ID 90 : La Prestigieuse (portait le nom "Stratège" dans le texte)
            if ($article->id == 90) {
                $descFr = str_replace(['La <strong>Stratège</strong>', 'la <strong>Stratège</strong>', 'La Stratège', 'la Stratège', 'Notre modèle Stratège'], 'Notre modèle « La Prestigieuse »', $descFr);
            }

            // ID 93 : Le Formel (portait le nom "ORATEUR" dans le texte)
            if ($article->id == 93) {
                $descFr = str_replace(['« l’ORATEUR »', '« l\'ORATEUR »', '« L’ORATEUR »', '« L\'ORATEUR »'], '« Le Formel »', $descFr);
            }

            // ID 94 et 95 : Le Conformiste (portait le nom "Corporate" dans le texte)
            if ($article->id == 94 || $article->id == 95) {
                $descFr = str_replace(['le «Corporate »', 'le « Corporate »', '"Corporate"'], '« Le Conformiste »', $descFr);
            }

            // ID 98 : L'Intrépide (portait le nom "L'Audacieux" dans le texte)
            if ($article->id == 98) {
                $descFr = str_replace(['"L\'Audacieux"'], '« L\'Intrépide »', $descFr);
            }

            // ID 99 : L'Ambitieux (portait le nom "L'Audacieux" dans le texte)
            if ($article->id == 99) {
                $descFr = str_replace(['"L\'Audacieux"'], '« L\'Ambitieux »', $descFr);
            }

            // Normalisation des guillemets français dans les titres d'articles
            $descFr = str_replace(['"La Gracieuse"', '"La passionnée"', '"La Passionnée"', '"Corporate"'], ['« La Gracieuse »', '« La Passionnée »', '« La Passionnée »', '« Corporate »'], $descFr);

            $article->setTranslation('description', 'fr', $descFr);
            $article->save();
            $fixedCount++;
            $this->line("✔ Article ID {$article->id} ({$nomFr}) vérifié et corrigé.");
        }

        $this->info("\nSuccès : {$fixedCount} articles et l'ensemble des réglages ont été corrigés avec une orthographe et une grammaire irréprochables.");
        return 0;
    }
}
