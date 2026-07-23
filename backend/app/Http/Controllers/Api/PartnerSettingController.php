<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PartnerSetting;

class PartnerSettingController extends Controller
{
    public function index()
    {
        $setting = PartnerSetting::first();
        if ($setting) {
            return response()->json([
                'id' => $setting->id,
                'homepage_title' => $setting->homepage_title,
                'partners_list' => $setting->partners_list,
                'page_title' => $setting->page_title,
                'page_content' => $setting->page_content,
            ]);
        }
        return response()->json(null);
    }
}
