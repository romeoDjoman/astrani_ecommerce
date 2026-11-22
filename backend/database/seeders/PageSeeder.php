<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    /**
     * Seed the legal pages with bilingual JSON content for Spatie Translatable.
     */
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'mentions-legales',
                'title' => [
                    'fr' => 'Mentions Légales',
                    'en' => 'Legal Notice',
                ],
                'content' => [
                    'fr' => [
                        [
                            'type' => 'rich_text',
                            'data' => ['content' => "<h1>Mentions Légales</h1><p><em>Dernière mise à jour : Novembre 2024</em></p><h2>1. Éditeur du site</h2><p>Le site internet <strong>group-astrani.com</strong> est édité par la société <strong>ASTRANI</strong>, Société à Responsabilité Limitée (SARL) au capital social de 5 000 000 FCFA.</p><ul><li><strong>Siège social :</strong> Abidjan, Commune de Yopougon Niangon Lokoa, Lot 1003, Ilot 116, Section LP, Titre Foncier 21161, 21 BP 1831 Abidjan 21, Côte d'Ivoire.</li><li><strong>Numéro RCCM :</strong> CI-ABJ-03-2024-B12-00479 (Tribunal de Commerce d'Abidjan).</li><li><strong>Activité :</strong> Création, confection et commercialisation de souliers, mocassins et accessoires d'exception.</li><li><strong>Email :</strong> contact@group-astrani.com / contact@astrani.com</li><li><strong>Téléphone :</strong> +225 07 00 00 00 00</li></ul><h2>2. Direction de la publication</h2><p><strong>Directeur de la publication :</strong> M. KOUAKOU Kouassi Simon, en sa qualité de Gérant d'ASTRANI SARL.</p><h2>3. Hébergement du site</h2><p>Le nom de domaine et les services d'hébergement web sont fournis par :</p><ul><li><strong>Prestataire :</strong> TPE Cloud (infrastructure serveurs professionnels / Afriregister / cPanel).</li><li><strong>Site web :</strong> https://tpecloud.com</li></ul><h2>4. Propriété intellectuelle</h2><p>L'intégralité du site <strong>group-astrani.com</strong> (structure, charte graphique, textes, logos, photographies, vidéos, identité visuelle et modèles de souliers) constitue une œuvre de l'esprit protégée par les législations relatives à la propriété intellectuelle et aux droits d'auteur. Toute reproduction, représentation, diffusion ou exploitation, totale ou partielle, sans l'accord préalable écrit d'ASTRANI SARL est strictement interdite.</p><h2>5. Droit applicable</h2><p>Le présent site et ses mentions légales sont régis par le droit en vigueur en République de Côte d'Ivoire et les dispositions de l'OHADA. Tout litige relatif à l'utilisation du site relève de la compétence exclusive des juridictions compétentes d'Abidjan.</p>"]
                        ]
                    ],
                    'en' => [
                        [
                            'type' => 'rich_text',
                            'data' => ['content' => "<h1>Legal Notice</h1><p><em>Last updated: November 2024</em></p><h2>1. Website Publisher</h2><p>The website <strong>group-astrani.com</strong> is published by <strong>ASTRANI SARL</strong>, a limited liability company with a share capital of 5,000,000 FCFA.</p><ul><li><strong>Head Office:</strong> Abidjan, Yopougon Niangon Lokoa, Lot 1003, Ilot 116, Section LP, Land Title 21161, 21 BP 1831 Abidjan 21, Ivory Coast.</li><li><strong>RCCM Registration:</strong> CI-ABJ-03-2024-B12-00479 (Abidjan Commercial Court).</li><li><strong>Activity:</strong> Design, manufacturing and sale of exceptional loafers, footwear and accessories.</li><li><strong>Email:</strong> contact@group-astrani.com / contact@astrani.com</li><li><strong>Phone:</strong> +225 07 00 00 00 00</li></ul><h2>2. Publishing Director</h2><p><strong>Publishing Director:</strong> Mr. KOUAKOU Kouassi Simon, Managing Director of ASTRANI SARL.</p><h2>3. Hosting Provider</h2><p>Domain name management and hosting services are provided by:</p><ul><li><strong>Provider:</strong> TPE Cloud (professional server infrastructure / Afriregister / cPanel).</li><li><strong>Website:</strong> https://tpecloud.com</li></ul><h2>4. Intellectual Property</h2><p>All contents of this website (design, texts, images, logos, product designs) are protected by intellectual property and copyright laws. Any unauthorized reproduction or use is strictly prohibited without prior written consent from ASTRANI SARL.</p><h2>5. Applicable Law</h2><p>This website and its legal terms are governed by the laws of Ivory Coast and OHADA uniform acts. Any dispute shall be submitted to the exclusive jurisdiction of the courts of Abidjan.</p>"]
                        ]
                    ],
                ],
                'is_published' => true,
            ],
            [
                'slug' => 'politique-confidentialite',
                'title' => [
                    'fr' => 'Politique de Confidentialité',
                    'en' => 'Privacy Policy',
                ],
                'content' => [
                    'fr' => [
                        [
                            'type' => 'rich_text',
                            'data' => ['content' => "<h1>Politique de Confidentialité</h1><p><em>Dernière mise à jour : Novembre 2024</em></p><h2>1. Responsable du traitement</h2><p>Le responsable du traitement des données personnelles est la société <strong>ASTRANI SARL</strong>, immatriculée au RCCM sous le numéro CI-ABJ-03-2024-B12-00479, sise à Abidjan, Côte d'Ivoire. Pour toute question relative à vos données, vous pouvez nous écrire à : <strong>contact@group-astrani.com</strong>.</p><h2>2. Données personnelles collectées</h2><p>Dans le cadre de votre navigation et de vos achats, nous collectons les informations nécessaires au bon traitement de votre commande :</p><ul><li><strong>Identité et coordonnées :</strong> Nom, prénom, adresse e-mail, numéro de téléphone, adresse postale complète de livraison et de facturation.</li><li><strong>Commandes et transactions :</strong> Historique de vos achats, pointures, modèles commandés.</li><li><strong>Données de paiement :</strong> Vos transactions financières sont traitées directement par nos partenaires bancaires certifiés (Stripe, CinetPay) via un protocole chiffré SSL/TLS. <em>ASTRANI ne conserve à aucun moment vos coordonnées bancaires ou numéros de carte de crédit.</em></li><li><strong>Données de connexion :</strong> Adresse IP, logs de navigation, type de terminal.</li></ul><h2>3. Finalités et bases légales</h2><p>Vos données sont traitées pour des finalités précises :</p><ul><li><strong>Exécution de vos commandes :</strong> Gestion de la commande, confection artisanale, livraison et facturation (Base légale : exécution du contrat).</li><li><strong>Service client & Suivi :</strong> Notification sur l'avancement de votre commande et gestion des retours (Base légale : exécution du contrat).</li><li><strong>Communication et Newsletter :</strong> Envoi d'actualités et d'offres exclusives sur la Maison ASTRANI (Base légale : votre consentement, révocable à tout moment).</li><li><strong>Obligations légales :</strong> Tenue des documents comptables et factures (Base légale : obligation légale).</li></ul><h2>4. Destinataires et sous-traitants</h2><p>Vos données ne sont jamais vendues, cédées ou louées à des tiers. Elles sont uniquement transmises à nos sous-traitants de confiance indispensables à l'exécution de nos services :</p><ul><li>Prestataires de paiement sécurisé (Stripe, CinetPay).</li><li>Services logistiques et transporteurs pour la livraison de vos colis.</li><li>Hébergeur et prestataire technique du site (TPE Cloud).</li></ul><h2>5. Durée de conservation</h2><p>Vos données de compte et de commande sont conservées pendant toute la durée de la relation commerciale. Les données comptables et factures sont conservées 10 ans conformément aux obligations légales. Les données liées aux newsletters sont conservées jusqu'à votre désinscription ou après 3 ans d'inactivité.</p><h2>6. Vos droits</h2><p>Conformément aux réglementations sur la protection des données personnelles, vous disposez des droits suivants :</p><ul><li>Droit d'accès et de copie de vos données.</li><li>Droit de rectification de données inexactes ou incomplètes.</li><li>Droit à l'effacement (« droit à l'oubli »).</li><li>Droit d'opposition et droit à la limitation du traitement.</li><li>Droit à la portabilité de vos données.</li><li>Droit de retirer votre consentement à tout moment.</li></ul><p>Pour exercer vos droits, contactez notre délégué à la protection des données à : <strong>contact@group-astrani.com</strong>.</p><h2>7. Réclamation auprès de l'autorité de contrôle</h2><p>Si vous estimez que vos droits ne sont pas respectés, vous disposez du droit d'introduire une réclamation auprès de l'ARTCI (Autorité de Régulation des Télécommunications/TIC de Côte d'Ivoire) ou de la CNIL (pour les résidents européens).</p>"]
                        ]
                    ],
                    'en' => [
                        [
                            'type' => 'rich_text',
                            'data' => ['content' => "<h1>Privacy Policy</h1><p><em>Last updated: November 2024</em></p><h2>1. Data Controller</h2><p>The data controller is <strong>ASTRANI SARL</strong>, registered under RCCM CI-ABJ-03-2024-B12-00479, located in Abidjan, Ivory Coast. For any inquiry regarding your personal data, contact us at: <strong>contact@group-astrani.com</strong>.</p><h2>2. Collected Data</h2><p>We collect essential data to process and deliver your orders:</p><ul><li><strong>Identity & Contact:</strong> Full name, email address, phone number, shipping and billing address.</li><li><strong>Orders & History:</strong> Ordered footwear models, shoe sizes, transaction records.</li><li><strong>Payment Data:</strong> All transactions are securely handled by certified payment partners (Stripe, CinetPay) via encrypted SSL/TLS protocols. <em>ASTRANI never stores your credit card details.</em></li><li><strong>Connection Logs:</strong> IP address, device type, browser settings.</li></ul><h2>3. Legal Bases and Purposes</h2><p>Data processing is justified by: contractual execution (orders and deliveries), legal compliance (invoicing), and explicit consent (newsletters, revocable anytime).</p><h2>4. Your Rights</h2><p>You have full rights to access, rectify, delete, restrict, or port your personal data. Contact us at <strong>contact@group-astrani.com</strong> to exercise these rights.</p>"]
                        ]
                    ],
                ],
                'is_published' => true,
            ],
            [
                'slug' => 'cookies',
                'title' => [
                    'fr' => 'Politique des Cookies',
                    'en' => 'Cookie Policy',
                ],
                'content' => [
                    'fr' => [
                        [
                            'type' => 'rich_text',
                            'data' => ['content' => "<h1>Politique des Cookies</h1><p><em>Dernière mise à jour : Novembre 2024</em></p><h2>1. Qu'est-ce qu'un cookie ?</h2><p>Un cookie est un traceur ou un petit fichier texte déposé sur votre appareil (ordinateur, tablette, smartphone) lors de la visite d'un site internet. Il permet de reconnaître votre terminal, de mémoriser vos préférences et de faciliter votre navigation.</p><h2>2. Les cookies que nous utilisons</h2><p>Nous veillons à limiter l'utilisation des cookies au strict nécessaire :</p><ul><li><strong>Cookies techniques essentiels :</strong> Indispensables au bon fonctionnement du site (gestion du panier d'achat, maintien de la session connectée, mémorisation de la devise choisie et de la langue). Ces cookies ne peuvent pas être désactivés.</li><li><strong>Cookies de mesure d'audience :</strong> Ces cookies nous permettent d'analyser anonymement la fréquentation du site (pages les plus consultées, fluidité du parcours) afin d'améliorer en permanence l'expérience d'achat.</li></ul><h2>3. Gestion de votre consentement</h2><p>Lors de votre première visite sur <strong>group-astrani.com</strong>, un bandeau d'information vous invite à accepter ou refuser les cookies facultatifs. Vous pouvez à tout moment modifier vos préférences ou retirer votre consentement via les paramètres de votre navigateur ou directement depuis le lien « Gestion des cookies » en bas de page.</p>"]
                        ]
                    ],
                    'en' => [
                        [
                            'type' => 'rich_text',
                            'data' => ['content' => "<h1>Cookie Policy</h1><p><em>Last updated: November 2024</em></p><h2>1. What is a cookie?</h2><p>A cookie is a small text file placed on your device to ensure optimal browsing performance, retain shopping cart items and remember your language and currency preferences.</p><h2>2. Types of cookies used</h2><ul><li><strong>Essential cookies:</strong> Required for the shopping cart, account login, and security.</li><li><strong>Analytics cookies:</strong> Anonymously measure audience and improve user experience.</li></ul><h2>3. Managing your preferences</h2><p>You can accept or decline non-essential cookies via our consent banner on your first visit, or adjust your browser cookie settings at any time.</p>"]
                        ]
                    ],
                ],
                'is_published' => true,
            ],
            [
                'slug' => 'cgv',
                'title' => [
                    'fr' => 'Conditions Générales de Vente',
                    'en' => 'Terms & Conditions',
                ],
                'content' => [
                    'fr' => [
                        [
                            'type' => 'rich_text',
                            'data' => ['content' => "<h1>Conditions Générales de Vente</h1><p><em>Dernière mise à jour : Novembre 2024</em></p><h2>Article 1 – Objet</h2><p>Les présentes Conditions Générales de Vente (CGV) régissent l'ensemble des ventes de souliers, mocassins et accessoires d'exception conclues sur le site <strong>group-astrani.com</strong> entre la société ASTRANI SARL et ses clients.</p><h2>Article 2 – Caractéristiques des produits</h2><p>Les souliers ASTRANI sont façonnés de manière artisanale à partir de cuirs rigoureusement sélectionnés. Chaque modèle est présenté avec un descriptif détaillé des finitions et des matières nobles employées.</p><h2>Article 3 – Prix et devises</h2><p>Les prix affichés sur le site sont indiqués en FCFA, EUR (€) ou USD ($) selon le choix du client. Les prix sont nets et incluent les taxes en vigueur. Les frais de livraison sont détaillés avant la validation finale de la commande.</p><h2>Article 4 – Commande et fabrication</h2><p>La validation du panier vaut acceptation intégrale des présentes CGV. Chaque commande fait l'objet d'un contrôle rigoureux avant son expédition.</p><h2>Article 5 – Délais de livraison</h2><p>Nos souliers étant confectionnés avec le plus grand soin artisanal, le délai de fabrication et d'acheminement est généralement de 2 à 3 semaines à compter de la confirmation du paiement.</p><h2>Article 6 – Modalités de paiement sécurisé</h2><p>Le règlement s'effectue via nos passerelles de paiement partenaires certifiées et sécurisées (Stripe, CinetPay). ASTRANI ne conserve aucune coordonnée bancaire.</p><h2>Article 7 – Droit de rétractation et retours</h2><p>Conformément aux usages du commerce haut de gamme, vous disposez d'un délai de 14 jours à compter de la réception de votre commande pour demander un échange de pointure ou un retour, sous réserve que les souliers soient neufs, non portés et dans leur emballage d'origine.</p><h2>Article 8 – Service client</h2><p>Notre service client est à votre écoute pour toute demande d'assistance par email à <strong>contact@group-astrani.com</strong> ou via WhatsApp.</p>"]
                        ]
                    ],
                    'en' => [
                        [
                            'type' => 'rich_text',
                            'data' => ['content' => "<h1>Terms & Conditions</h1><p><em>Last updated: November 2024</em></p><h2>Article 1 – Purpose</h2><p>These General Terms and Conditions of Sale govern all orders of exceptional footwear made on <strong>group-astrani.com</strong> published by ASTRANI SARL.</p><h2>Article 2 – Products and Craftsmanship</h2><p>ASTRANI shoes are hand-crafted using rigorously selected premium leathers.</p><h2>Article 3 – Pricing and Currencies</h2><p>Prices are displayed in FCFA, EUR, or USD as selected. Applicable shipping costs are calculated prior to checkout.</p><h2>Article 4 – Delivery Times</h2><p>Due to fine artisanal manufacturing, standard production and delivery takes approximately 2 to 3 weeks from order confirmation.</p><h2>Article 5 – Returns & Exchanges</h2><p>Customers have 14 days from reception to request a size exchange or return, provided the footwear is in brand new, unworn condition in original packaging.</p><h2>Article 6 – Contact</h2><p>For questions, contact our concierge at <strong>contact@group-astrani.com</strong>.</p>"]
                        ]
                    ],
                ],
                'is_published' => true,
            ],
            [
                'slug' => 'guide-des-tailles',
                'title' => [
                    'fr' => 'Guide des Tailles',
                    'en' => 'Size Guide',
                ],
                'content' => [
                    'fr' => [
                        [
                            'type' => 'rich_text',
                            'data' => ['content' => "<h1>Guide des Tailles &amp; Pointures</h1><p><em>Maison ASTRANI • Savoir-Faire d'Artisanat</em></p><div style=\"background: rgba(228, 222, 213, 0.45); padding: 1.5rem; border-left: 3px solid #8B5A2B; margin: 2rem 0;\"><p style=\"font-size: 1.1rem; font-style: italic; margin: 0; line-height: 1.8;\"><strong>Information importante :</strong> Notre guide interactif officiel des pointures et des mesures d'atelier est actuellement en cours d'élaboration et sera disponible très prochainement afin de vous accompagner avec la plus grande précision dans le choix de vos souliers.</p></div><h2>Chaussant &amp; Pointures Européennes</h2><p>Tous les souliers et mocassins ASTRANI sont façonnés dans le respect des pointures standard européennes (EU). Nous vous recommandons de choisir votre pointure habituelle pour l'ensemble de nos silhouettes.</p><h2>Comment mesurer votre pied</h2><p>En attendant la mise en ligne complète de notre guide interactif, nos maîtres artisans vous conseillent la méthode suivante :</p><ol><li>Placez une feuille de papier blanc au sol contre un mur droit.</li><li>Posez votre pied nu bien à plat sur la feuille, le talon appuyé contre le mur.</li><li>Tracez un repère précis à l'aide d'un crayon devant l'extrémité de votre orteil le plus long.</li><li>Mesurez avec précision la distance en centimètres entre le bord de la feuille et votre tracé.</li></ol><h2>Conseil personnalisé &amp; Conciergerie</h2><p>Si vous hésitez entre deux pointures ou désirez une recommandation sur mesure selon le cou-de-pied de votre modèle préféré, notre service conciergerie est à votre entière écoute :</p><ul><li>Par WhatsApp : assistance directe et conseils de nos conseillers.</li><li>Par email : <strong>contact@group-astrani.com</strong></li></ul>"]
                        ]
                    ],
                    'en' => [
                        [
                            'type' => 'rich_text',
                            'data' => ['content' => "<h1>Size &amp; Fit Guide</h1><p><em>Maison ASTRANI • Master Craftsmanship</em></p><div style=\"background: rgba(228, 222, 213, 0.45); padding: 1.5rem; border-left: 3px solid #8B5A2B; margin: 2rem 0;\"><p style=\"font-size: 1.1rem; font-style: italic; margin: 0; line-height: 1.8;\"><strong>Important Notice:</strong> Our official interactive Size and Measurement Guide is currently being prepared and will be available very soon to assist you with the highest precision in selecting your exceptional footwear.</p></div><h2>European Sizing Standard</h2><p>All ASTRANI shoes and loafers are crafted in accordance with standard European sizing (EU). We recommend selecting your customary European shoe size for all silhouettes.</p><h2>How to Measure Your Foot</h2><p>While our interactive tool is being finalized, our master artisans recommend the following method:</p><ol><li>Place a sheet of blank paper on a hard floor against a straight wall.</li><li>Stand upright with your bare foot flat and your heel touching the wall.</li><li>Mark the longest point of your foot with a pencil.</li><li>Measure the distance from the wall to the mark in centimeters.</li></ol><h2>Personalized Advice &amp; Concierge</h2><p>Should you hesitate between two sizes or wish for tailored guidance regarding a specific silhouette, our concierge service is at your complete disposal:</p><ul><li>Via WhatsApp: direct assistance from our advisors.</li><li>Via email: <strong>contact@group-astrani.com</strong></li></ul>"]
                        ]
                    ],
                ],
                'is_published' => true,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'title' => $page['title'],
                    'content' => $page['content'],
                    'is_published' => $page['is_published'],
                ]
            );
        }
    }
}
