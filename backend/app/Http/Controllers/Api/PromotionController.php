<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\JsonResponse;

class PromotionController extends Controller
{
    public function index(): JsonResponse
    {
        $promotions = Promotion::orderBy('start_date', 'desc')->get();
        return response()->json($promotions);
    }

    public function show($slug): JsonResponse
    {
        $promotion = Promotion::where('slug', $slug)->firstOrFail();
        return response()->json($promotion);
    }
}
