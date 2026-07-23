<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FooterSetting;
use App\Models\FooterColumn;
use App\Models\FooterSocial;
use App\Models\FooterLegalLink;

class FooterSeeder extends Seeder
{
    public function run(): void
    {
        FooterSetting::firstOrCreate([
            'id' => 1
        ], [
            'brand_name' => 'Astrani',
            'brand_description' => 'Découvrez une expérience d\'achat unique avec Astrani. Qualité, élégance et service client exceptionnel.',
            'copyright_text' => '© ' . date('Y') . ' Astrani. Tous droits réservés.',
            'newsletter_is_active' => true,
            'newsletter_label' => 'Abonnez-vous à notre newsletter',
            'newsletter_button_text' => 'S\'abonner',
            'bg_color' => '#18181b', // zinc-900
            'text_color' => '#a1a1aa' // zinc-400
        ]);

        $col1 = FooterColumn::firstOrCreate(['title' => 'Boutique'], ['order' => 1]);
        $col1->links()->firstOrCreate(['label' => 'Nouveautés'], ['url' => '/nouveautes', 'order' => 1]);
        $col1->links()->firstOrCreate(['label' => 'Meilleures ventes'], ['url' => '/meilleures-ventes', 'order' => 2]);
        $col1->links()->firstOrCreate(['label' => 'Promotions'], ['url' => '/promotions', 'order' => 3]);

        $col2 = FooterColumn::firstOrCreate(['title' => 'Service Client'], ['order' => 2]);
        $col2->links()->firstOrCreate(['label' => 'Nous contacter'], ['url' => '/contact', 'order' => 1]);
        $col2->links()->firstOrCreate(['label' => 'Livraison & Retours'], ['url' => '/livraison', 'order' => 2]);
        $col2->links()->firstOrCreate(['label' => 'FAQ'], ['url' => '/faq', 'order' => 3]);

        $col3 = FooterColumn::firstOrCreate(['title' => 'À propos'], ['order' => 3]);
        $col3->links()->firstOrCreate(['label' => 'Notre histoire'], ['url' => '/histoire', 'order' => 1]);
        $col3->links()->firstOrCreate(['label' => 'Carrières'], ['url' => '/carrieres', 'order' => 2]);
        $col3->links()->firstOrCreate(['label' => 'Presse'], ['url' => '/presse', 'order' => 3]);

        FooterSocial::firstOrCreate(['platform' => 'Facebook'], ['icon' => 'facebook', 'url' => 'https://facebook.com', 'order' => 1]);
        FooterSocial::firstOrCreate(['platform' => 'Instagram'], ['icon' => 'instagram', 'url' => 'https://instagram.com', 'order' => 2]);
        FooterSocial::firstOrCreate(['platform' => 'Twitter'], ['icon' => 'twitter', 'url' => 'https://twitter.com', 'order' => 3]);

        FooterLegalLink::firstOrCreate(['label' => 'Mentions légales'], ['url' => '/mentions-legales', 'order' => 1]);
        FooterLegalLink::firstOrCreate(['label' => 'Politique de confidentialité'], ['url' => '/confidentialite', 'order' => 2]);
        FooterLegalLink::firstOrCreate(['label' => 'CGV'], ['url' => '/cgv', 'order' => 3]);
        FooterLegalLink::firstOrCreate(['label' => 'Gestion des cookies'], ['url' => '/cookies', 'order' => 4]);
    }
}
