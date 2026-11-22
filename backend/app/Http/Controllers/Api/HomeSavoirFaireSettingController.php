<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HomeSavoirFaireSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class HomeSavoirFaireSettingController extends Controller
{
    public function index(): JsonResponse
    {
        $rawLocale = request()->header('Accept-Language', 'fr');
        $locale = str_starts_with(strtolower($rawLocale), 'en') ? 'en' : 'fr';
        app()->setLocale($locale);

        $data = Cache::rememberForever('site_home_savoir_faire_' . $locale, function () use ($locale) {
            $settings = HomeSavoirFaireSetting::first();
            if (!$settings) {
                return [
                    'subtitle' => $locale === 'en' ? 'OUR CRAFTSMANSHIP' : 'L\'ARTISANAT',
                    'title' => $locale === 'en' ? 'A Unique <em class="text-accent">Know-How</em>' : 'Un <em class="text-accent">Savoir-Faire</em> Unique',
                    'description' => $locale === 'en'
                        ? 'Each pair is a work of art crafted with passion, blending ancestral African traditions and modern techniques for exceptional precision.'
                        : 'Chaque pièce est une œuvre d\'art façonnée avec passion, mariant traditions ancestrales africaines et techniques modernes pour un rendu d\'une précision exceptionnelle.',
                    'cta_label' => $locale === 'en' ? 'DISCOVER OUR STORY' : 'DÉCOUVRIR NOTRE HISTOIRE',
                    'cta_url' => '/la-marque',
                    'image_url' => 'savoir-faire/craft-home.jpg',
                ];
            }

            $item = $settings->getTranslation('data', $locale, false) ?: [];
            
            // Fallback image from other locale or default if missing
            if (empty($item['image_url'])) {
                $frItem = $settings->getTranslation('data', 'fr', false) ?: [];
                $item['image_url'] = $frItem['image_url'] ?? 'savoir-faire/craft-home.jpg';
            }

            return $item;
        });

        return response()->json($data);
    }
}
