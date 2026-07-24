<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * Display a listing of the user's favorites.
     */
    public function index(Request $request)
    {
        $favorites = $request->user()->favorites()->with('article')->get();
        return response()->json($favorites);
    }

    /**
     * Store a newly created favorite in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
        ]);

        $user = $request->user();

        // Prevent duplicate favorites
        if ($user->favorites()->where('article_id', $validated['article_id'])->exists()) {
            return response()->json(['message' => 'Article already in favorites'], 409);
        }

        $favorite = $user->favorites()->create([
            'article_id' => $validated['article_id'],
        ]);

        return response()->json([
            'message' => 'Article added to favorites successfully',
            'favorite' => $favorite,
        ], 201);
    }

    /**
     * Remove the specified favorite from storage.
     */
    public function destroy(Request $request, $id)
    {
        // First check if a favorite ID was passed, otherwise assume it's an article ID
        $user = $request->user();
        
        $favorite = $user->favorites()->where('id', $id)->first();
        
        if (!$favorite) {
            // Try matching by article_id
            $favorite = $user->favorites()->where('article_id', $id)->first();
        }

        if (!$favorite) {
            return response()->json(['message' => 'Favorite not found'], 404);
        }

        $favorite->delete();

        return response()->json(['message' => 'Favorite removed successfully']);
    }
}
