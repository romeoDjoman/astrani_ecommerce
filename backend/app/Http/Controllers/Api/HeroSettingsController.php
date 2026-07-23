<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HeroSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class HeroSettingsController extends Controller
{
    public function index(): JsonResponse
    {
        $locale = app()->getLocale();
        $settings = Cache::rememberForever('site_hero_' . $locale, function () {
            $setting = HeroSetting::first();
            return $setting ? [
                'id' => $setting->id,
                'slides_data' => $setting->slides_data,
            ] : null;
        });
        
        return response()->json($settings);
    }
}
