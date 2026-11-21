<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categorie;
use App\Models\Article;

class CategoryAndProductTranslationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Catégories
        $categoriesMap = [
            'Homme' => 'Men',
            'Femme' => 'Women',
            'Promotion' => 'Sale',
            'Personnalisation' => 'Customization',
            'Personnalisation ' => 'Customization',
        ];

        foreach (Categorie::all() as $cat) {
            $frName = $cat->getTranslation('categorie', 'fr');
            if (isset($categoriesMap[$frName])) {
                $cat->setTranslation('categorie', 'en', $categoriesMap[$frName]);
                $cat->save();
            }
        }

        // 2. Articles (19 modèles)
        $articlesTranslations = [
            64 => [
                'name' => 'The Strategist Smooth Leather',
                'desc' => '<p>Whether in personal or professional spheres, authenticity and poise speak volumes about your character. Our model <strong>The Strategist</strong> accompanies you daily. Handcrafted from premium full-grain leather, walk with distinction, comfort and confidence.</p><p><strong>Product features:</strong></p><ul><li>Type: Men\'s Loafers</li><li>Material: 100% Full-grain Smooth Leather</li><li>Outsole: Non-slip Rubber</li><li>Crafting: Traditional Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            65 => [
                'name' => 'The Strategist Grained Leather',
                'desc' => '<p>A textured expression of authority and modern elegance. Handcrafted from rigorously selected grained leather, this piece offers enduring resilience and timeless charm.</p><p><strong>Product features:</strong></p><ul><li>Type: Men\'s Loafers</li><li>Material: 100% Grained Leather</li><li>Outsole: Non-slip Rubber</li><li>Crafting: Traditional Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            66 => [
                'name' => 'The Graceful (No Buckle)',
                'desc' => '<p>Pure lines and understated feminine sophistication. Designed for women who command presence effortlessly without unnecessary ornament.</p><p><strong>Product features:</strong></p><ul><li>Type: Women\'s Loafers</li><li>Material: 100% Premium Leather</li><li>Outsole: Ergonomic Leather & Rubber</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            67 => [
                'name' => 'The Prestigious - Glazed Leather',
                'desc' => '<p>The pinnacle of luminous luxury. Rich glazed leather captures the light and elevates any formal silhouette to pure refinement.</p><p><strong>Product features:</strong></p><ul><li>Type: Women\'s Loafers</li><li>Material: 100% Glazed Leather</li><li>Outsole: Premium Protective Rubber</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            68 => [
                'name' => 'The Graceful with Buckle',
                'desc' => '<p>Subtle jewelry-grade buckle detail elevating a classic feminine loafer. Comfort and elegance united in harmony.</p><p><strong>Product features:</strong></p><ul><li>Type: Women\'s Loafers</li><li>Material: 100% Premium Leather</li><li>Buckle: Brushed Gold Finish</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            69 => [
                'name' => 'The Passionate',
                'desc' => '<p>A bold and distinctive silhouette tailored for visionary women. Made with passion and exceptional artisanal precision.</p><p><strong>Product features:</strong></p><ul><li>Type: Women\'s Loafers</li><li>Material: 100% Selected Calfskin</li><li>Crafting: Handcrafted</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            71 => [
                'name' => 'Objective Grained Leather',
                'desc' => '<p>Created for purposeful leaders. Grained leather designed to withstand the rigors of modern journeys with flawless style.</p><p><strong>Product features:</strong></p><ul><li>Type: Loafers</li><li>Material: 100% Grained Leather</li><li>Outsole: Non-slip Rubber</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            73 => [
                'name' => 'Timeless Gradient Sole',
                'desc' => '<p>Contemporary design meets heritage savoir-faire. Featuring an iconic hand-shaded gradient sole that redefines modern footwear.</p><p><strong>Product features:</strong></p><ul><li>Type: Men\'s Loafers</li><li>Material: 100% Smooth Leather</li><li>Sole: Hand-patinated Gradient Sole</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            74 => [
                'name' => 'Timeless Solid Sole',
                'desc' => '<p>Essential, timeless and uncompromisingly elegant. A versatile staple for every discerning wardrobe.</p><p><strong>Product features:</strong></p><ul><li>Type: Men\'s Loafers</li><li>Material: 100% Smooth Leather</li><li>Sole: Solid Tone Sole</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            76 => [
                'name' => 'Objective Smooth Leather',
                'desc' => '<p>Sleek, refined and razor-sharp. Built for focus, ambition and everyday distinction.</p><p><strong>Product features:</strong></p><ul><li>Type: Men\'s Loafers</li><li>Material: 100% Smooth Leather</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            78 => [
                'name' => 'The Corporate Glazed Leather',
                'desc' => '<p>Distinguished boardroom elegance. Glazed leather finish designed for decisive moments and executive presence.</p><p><strong>Product features:</strong></p><ul><li>Type: Executive Loafers</li><li>Material: 100% Glazed Leather</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            80 => [
                'name' => 'The Corporate Dotted Leather',
                'desc' => '<p>Subtle micro-perforated texture offering depth, breathability and contemporary sartorial flair.</p><p><strong>Product features:</strong></p><ul><li>Type: Executive Loafers</li><li>Material: 100% Micro-textured Leather</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            83 => [
                'name' => 'The Corporate Classic',
                'desc' => '<p>The ultimate professional partner. Reliable, sophisticated and crafted with meticulous attention to detail.</p><p><strong>Product features:</strong></p><ul><li>Type: Executive Loafers</li><li>Material: 100% Leather</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            85 => [
                'name' => 'The Orator',
                'desc' => '<p>Eloquent styling for those whose words and presence command admiration. Clean lines and supreme comfort.</p><p><strong>Product features:</strong></p><ul><li>Type: Men\'s Loafers</li><li>Material: 100% Premium Leather</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            88 => [
                'name' => 'The Audacious',
                'desc' => '<p>For the trailblazer who embraces distinction. Unmatched comfort and fearless craftsmanship.</p><p><strong>Product features:</strong></p><ul><li>Type: Men\'s Loafers</li><li>Material: 100% Selected Leather</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            90 => [
                'name' => 'The Strategist Smooth Leather (Women)',
                'desc' => '<p>The feminine interpretation of our iconic Strategist model. Perfectly contoured for grace, authority and supreme comfort.</p><p><strong>Product features:</strong></p><ul><li>Type: Women\'s Loafers</li><li>Material: 100% Smooth Leather</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            91 => [
                'name' => 'The Strategist Buckled Loafer',
                'desc' => '<p>Elevated with a refined metal accent, marrying contemporary design with artisanal heritage.</p><p><strong>Product features:</strong></p><ul><li>Type: Women\'s Loafers</li><li>Material: 100% Premium Leather</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            92 => [
                'name' => 'Two-Buckle Ballerinas',
                'desc' => '<p>Delicate, comfortable and undeniably chic. Double buckle detailing adds distinct character to everyday mobility.</p><p><strong>Product features:</strong></p><ul><li>Type: Women\'s Ballerinas</li><li>Material: 100% Soft Leather</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
            93 => [
                'name' => 'Oxford Shoe - The Formal',
                'desc' => '<p>The quintessential formal dress shoe. Traditional closed lacing and pristine finish for life\'s grandest occasions.</p><p><strong>Product features:</strong></p><ul><li>Type: Men\'s Oxford Shoes</li><li>Material: 100% Full-grain Calfskin</li><li>Crafting: Hand-stitched</li><li>Origin: Handcrafted in Côte d\'Ivoire</li></ul>',
            ],
        ];

        foreach ($articlesTranslations as $id => $trans) {
            $article = Article::find($id);
            if ($article) {
                $article->setTranslation('nom', 'en', $trans['name']);
                $article->setTranslation('description', 'en', $trans['desc']);
                $article->save();
            }
        }
    }
}
