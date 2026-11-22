<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BrandSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class BrandSettingsController extends Controller
{
    public function index(): JsonResponse
    {
        $rawLocale = request()->header('Accept-Language', 'fr');
        $locale = str_starts_with(strtolower($rawLocale), 'en') ? 'en' : 'fr';
        app()->setLocale($locale);

        $data = Cache::rememberForever('site_brand_settings_' . $locale, function () use ($locale) {
            $setting = BrandSetting::first();
            if (!$setting) {
                return null;
            }

            $blocks = $setting->getTranslation('content_blocks', $locale, false) ?: [];
            
            // If image_url is missing for a block in EN, fallback to FR
            if ($locale !== 'fr' && is_array($blocks)) {
                $frBlocks = $setting->getTranslation('content_blocks', 'fr', false) ?: [];
                foreach ($blocks as $i => &$block) {
                    if (empty($block['data']['image_url']) && !empty($frBlocks[$i]['data']['image_url'])) {
                        $block['data']['image_url'] = $frBlocks[$i]['data']['image_url'];
                    }
                }
            }

            return [
                'id' => $setting->id,
                'content_blocks' => $blocks,
            ];
        });

        return response()->json($data);
    }
}
