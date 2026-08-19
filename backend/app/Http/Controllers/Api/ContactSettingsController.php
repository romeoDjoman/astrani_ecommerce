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
        $locale = request()->header('Accept-Language', 'fr');
        app()->setLocale($locale);

        $settings = Cache::rememberForever('site_contact_' . $locale, function () {
            $setting = ContactSetting::first();
            return $setting ? [
                'id' => $setting->id,
                'header_data' => $setting->header_data,
                'form_data' => $setting->form_data,
                'contact_details' => $setting->contact_details,
            ] : null;
        });
        
        return response()->json($settings);
    }
}
