<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class ContactSettingsController extends Controller
{
    public function index(): JsonResponse
    {
        $rawLocale = request()->header('Accept-Language', 'fr');
        $locale = str_starts_with(strtolower($rawLocale), 'en') ? 'en' : 'fr';
        app()->setLocale($locale);

        $settings = Cache::rememberForever('site_contact_' . $locale, function () use ($locale) {
            $setting = ContactSetting::first();
            return $setting ? [
                'id' => $setting->id,
                'header_data' => $setting->getTranslation('header_data', $locale, false),
                'form_data' => $setting->getTranslation('form_data', $locale, false),
                'contact_details' => $setting->getTranslation('contact_details', $locale, false),
            ] : null;
        });
        
        return response()->json($settings);
    }
}
