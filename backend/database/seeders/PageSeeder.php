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
                            'data' => ['content' => "<h1>Mentions Légales</h1><h2>1. Éditeur du site</h2><p>ASTRANI – Marque de maroquinerie de luxe</p><p><strong>Email :</strong> contact@astrani.com</p><h2>2. Hébergement</h2><p>Le site est hébergé par un prestataire d'hébergement professionnel.</p><h2>3. Propriété intellectuelle</h2><p>L'ensemble des contenus présents sur ce site (textes, images, logos) sont la propriété exclusive d'ASTRANI. Toute reproduction est interdite sans autorisation préalable.</p><h2>4. Données personnelles</h2><p>Les données personnelles collectées sur ce site sont traitées conformément à notre politique de confidentialité.</p>"]
                        ]
                    ],
                    'en' => [
                        [
                            'type' => 'rich_text',
                            'data' => ['content' => "<h1>Legal Notice</h1><h2>1. Website Publisher</h2><p>ASTRANI – Luxury leather goods brand</p><p><strong>Email:</strong> contact@astrani.com</p><h2>2. Hosting</h2><p>This website is hosted by a professional hosting provider.</p><h2>3. Intellectual Property</h2><p>All content on this site (texts, images, logos) is the exclusive property of ASTRANI. Any reproduction is prohibited without prior authorization.</p><h2>4. Personal Data</h2><p>Personal data collected on this site is processed in accordance with our privacy policy.</p>"]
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
                            'data' => ['content' => "<h1>Politique de Confidentialité</h1><h2>1. Collecte des données</h2><p>ASTRANI collecte des données personnelles lors de vos commandes et inscriptions : nom, prénom, adresse email, adresse de livraison.</p><h2>2. Utilisation des données</h2><p>Vos données sont utilisées pour traiter vos commandes, vous envoyer des informations sur vos achats et, avec votre consentement, nos newsletters.</p><h2>3. Vos droits</h2><p>Conformément au RGPD, vous disposez d'un droit d'accès, de rectification et de suppression de vos données. Contactez-nous à : contact@astrani.com</p><h2>4. Cookies</h2><p>Notre site utilise des cookies pour améliorer votre expérience. Vous pouvez les désactiver dans les paramètres de votre navigateur.</p>"]
                        ]
                    ],
                    'en' => [
                        [
                            'type' => 'rich_text',
                            'data' => ['content' => "<h1>Privacy Policy</h1><h2>1. Data Collection</h2><p>ASTRANI collects personal data during your orders and registrations: last name, first name, email address, delivery address.</p><h2>2. Use of Data</h2><p>Your data is used to process your orders, send you information about your purchases, and, with your consent, our newsletters.</p><h2>3. Your Rights</h2><p>In accordance with GDPR, you have the right to access, rectify and delete your data. Contact us at: contact@astrani.com</p><h2>4. Cookies</h2><p>Our site uses cookies to improve your experience. You can disable them in your browser settings.</p>"]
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
                            'data' => ['content' => "<h1>Politique des Cookies</h1><h2>Qu'est-ce qu'un cookie ?</h2><p>Un cookie est un petit fichier texte déposé sur votre terminal lors de la visite d'un site web. Il permet de mémoriser vos préférences et d'améliorer votre expérience de navigation.</p><h2>Types de cookies utilisés</h2><ul><li><strong>Cookies essentiels :</strong> Nécessaires au fonctionnement du site (panier, authentification).</li><li><strong>Cookies analytiques :</strong> Nous aident à comprendre comment vous utilisez le site.</li></ul><h2>Gestion des cookies</h2><p>Vous pouvez gérer ou désactiver les cookies dans les paramètres de votre navigateur à tout moment.</p>"]
                        ]
                    ],
                    'en' => [
                        [
                            'type' => 'rich_text',
                            'data' => ['content' => "<h1>Cookie Policy</h1><h2>What is a cookie?</h2><p>A cookie is a small text file placed on your device when you visit a website. It helps remember your preferences and improve your browsing experience.</p><h2>Types of cookies used</h2><ul><li><strong>Essential cookies:</strong> Necessary for the site to function (cart, authentication).</li><li><strong>Analytical cookies:</strong> Help us understand how you use the site.</li></ul><h2>Cookie Management</h2><p>You can manage or disable cookies in your browser settings at any time.</p>"]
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
                            'data' => ['content' => "<h1>Conditions Générales de Vente</h1><h2>Article 1 – Objet</h2><p>Les présentes conditions générales de vente (CGV) régissent les relations contractuelles entre ASTRANI et ses clients lors de tout achat réalisé sur le site astrani.com.</p><h2>Article 2 – Prix</h2><p>Les prix sont indiqués en FCFA, EUR ou USD selon votre sélection. Ils incluent toutes les taxes applicables. Les frais de livraison sont calculés séparément.</p><h2>Article 3 – Commande</h2><p>En validant votre panier, vous confirmez avoir pris connaissance et accepté les présentes CGV. Toute commande vaut acceptation des prix et descriptions des produits.</p><h2>Article 4 – Livraison</h2><p>Les délais de fabrication et livraison sont de 3 semaines maximum à compter de la confirmation de commande.</p><h2>Article 5 – Retours</h2><p>En cas de défaut avéré, ASTRANI s'engage à procéder à l'échange ou au remboursement du produit dans un délai de 14 jours.</p><h2>Article 6 – Paiement</h2><p>Le paiement est sécurisé via Stripe. ASTRANI ne conserve aucune donnée bancaire.</p>"]
                        ]
                    ],
                    'en' => [
                        [
                            'type' => 'rich_text',
                            'data' => ['content' => "<h1>Terms & Conditions</h1><h2>Article 1 – Purpose</h2><p>These general terms and conditions of sale (T&Cs) govern the contractual relations between ASTRANI and its customers for any purchase made on the astrani.com website.</p><h2>Article 2 – Prices</h2><p>Prices are shown in FCFA, EUR, or USD depending on your selection. They include all applicable taxes. Shipping costs are calculated separately.</p><h2>Article 3 – Order</h2><p>By confirming your cart, you acknowledge having read and accepted these T&Cs. Any order constitutes acceptance of the prices and product descriptions.</p><h2>Article 4 – Delivery</h2><p>Manufacturing and delivery times are a maximum of 3 weeks from order confirmation.</p><h2>Article 5 – Returns</h2><p>In the event of a proven defect, ASTRANI undertakes to exchange or refund the product within 14 days.</p><h2>Article 6 – Payment</h2><p>Payment is secured via Stripe. ASTRANI does not retain any banking data.</p>"]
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
