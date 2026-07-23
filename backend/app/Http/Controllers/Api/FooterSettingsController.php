<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FooterSetting;
use Illuminate\Http\JsonResponse;

class FooterSettingsController extends Controller
{
    public function index(): JsonResponse
    {
        $settings = FooterSetting::first();
        
        if ($settings) {
            return response()->json([
                'brand_description' => $settings->brand_description,
                'columns_data' => $settings->columns_data,
                'social_links' => $settings->social_links,
                'bottom_links' => $settings->bottom_links,
                'copyright_text' => $settings->copyright_text,
            ]);
        }
        
        return response()->json(null);
    }
}
