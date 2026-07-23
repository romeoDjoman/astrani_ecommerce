<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ReassuranceSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class ReassuranceSettingsController extends Controller
{
    public function index(): JsonResponse
    {
        $locale = app()->getLocale();
        $settings = Cache::rememberForever('site_reassurance_' . $locale, function () {
            $setting = ReassuranceSetting::first();
            return $setting ? [
                'id' => $setting->id,
                'features_data' => $setting->features_data,
            ] : null;
        });
        
        return response()->json($settings);
    }
}
