<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SizeGuideController extends Controller
{
    public function getByCategory($categoryId)
    {
        $guide = \App\Models\SizeGuide::where('categorie_id', $categoryId)->first();
        
        if (!$guide) {
            // Fallback to a generic one if exists
            $guide = \App\Models\SizeGuide::whereNull('categorie_id')->first();
        }

        if (!$guide) {
            return response()->json(['message' => 'No size guide found'], 404);
        }

        return response()->json($guide);
    }
}
