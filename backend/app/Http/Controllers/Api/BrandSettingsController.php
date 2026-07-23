<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BrandSetting;
use Illuminate\Http\JsonResponse;

class BrandSettingsController extends Controller
{
    public function index(): JsonResponse
    {
        $setting = BrandSetting::first();
        if ($setting) {
            return response()->json([
                'id' => $setting->id,
                'content_blocks' => $setting->content_blocks,
            ]);
        }
        return response()->json(null);
    }
}
