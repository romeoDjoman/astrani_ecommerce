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
        $locale = request()->header('Accept-Language', 'fr');
        app()->setLocale($locale);

        $settings = Cache::rememberForever('site_home_savoir_faire', function () {
            return HomeSavoirFaireSetting::first();
        });

        if (!$settings) {
            return response()->json([
                'subtitle' => 'L\'ARTISANAT',
                'title' => 'Un <em class="text-accent">Savoir-Faire</em> Unique',
                'description' => 'Chaque pièce est une œuvre d\'art façonnée avec passion, mariant traditions ancestrales africaines et techniques modernes pour un rendu d\'une précision exceptionnelle.',
                'cta_label' => 'DÉCOUVRIR NOTRE HISTOIRE',
                'cta_url' => '/la-marque',
                'image_url' => null,
            ]);
        }

        $data = $settings->data ?? [];

        return response()->json($data);
    }
}
