<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class SiteSettingsController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Cache::rememberForever('site_settings', fn () => SiteSetting::current()));
    }
}
