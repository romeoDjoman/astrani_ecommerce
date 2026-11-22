<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomeSavoirFaireSetting;

class HomeSavoirFaireSettingSeeder extends Seeder
{
    public function run(): void
    {
        HomeSavoirFaireSetting::truncate();

        $frData = [
            'subtitle' => 'L\'ARTISANAT',
            'title' => 'Un <em class="text-accent">Savoir-Faire</em> Unique',
            'description' => 'Chaque pièce est une œuvre d\'art façonnée avec passion, mariant traditions ancestrales africaines et techniques modernes pour un rendu d\'une précision exceptionnelle.',
            'cta_label' => 'DÉCOUVRIR NOTRE HISTOIRE',
            'cta_url' => '/la-marque',
            'image_url' => 'savoir-faire/craft-home.jpg',
        ];

        $enData = [
            'subtitle' => 'OUR CRAFTSMANSHIP',
            'title' => 'A Unique <em class="text-accent">Know-How</em>',
            'description' => 'Each pair is a work of art crafted with passion, blending ancestral African traditions and modern techniques for exceptional precision.',
            'cta_label' => 'DISCOVER OUR STORY',
            'cta_url' => '/la-marque',
            'image_url' => 'savoir-faire/craft-home.jpg',
        ];

        $setting = new HomeSavoirFaireSetting();
        $setting->setTranslation('data', 'fr', $frData);
        $setting->setTranslation('data', 'en', $enData);
        $setting->save();
    }
}
