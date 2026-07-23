<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MarqueeSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class MarqueeSettingsController extends Controller
{
    public function index(): JsonResponse
    {
        $locale = app()->getLocale();
        $settings = Cache::rememberForever('site_marquee_' . $locale, function () {
            $setting = MarqueeSetting::first();
            return $setting ? [
                'id' => $setting->id,
                'phrases' => $setting->phrases,
            ] : null;
        });
        
        return response()->json($settings);
    }
}
