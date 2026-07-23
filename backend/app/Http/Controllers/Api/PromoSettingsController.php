<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PromoSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class PromoSettingsController extends Controller
{
    public function index(): JsonResponse
    {
        $locale = app()->getLocale();
        $settings = Cache::rememberForever('site_promo_' . $locale, function () {
            $setting = PromoSetting::first();
            return $setting ? [
                'id' => $setting->id,
                'is_active' => $setting->is_active,
                'badge_text' => $setting->badge_text,
                'title' => $setting->title,
                'button_label' => $setting->button_label,
                'button_url' => $setting->button_url,
                'background_color' => $setting->background_color,
            ] : null;
        });
        
        return response()->json($settings);
    }
}
