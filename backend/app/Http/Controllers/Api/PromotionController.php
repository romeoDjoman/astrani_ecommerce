<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\JsonResponse;

class PromotionController extends Controller
{
    public function index(): JsonResponse
    {
        $promotions = Promotion::orderBy('start_date', 'desc')->get()->map(function ($promo) {
            $data = $promo->toArray();
            $data['title'] = $promo->title;
            $data['description'] = $promo->description;
            return $data;
        });
        return response()->json($promotions);
    }

    public function show($slug): JsonResponse
    {
        $promotion = Promotion::where('slug', $slug)->firstOrFail();
        $data = $promotion->toArray();
        $data['title'] = $promotion->title;
        $data['description'] = $promotion->description;
        return response()->json($data);
    }
}
