<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Store a newly created review in storage.
     */
    public function store(Request $request, $articleId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $article = Article::findOrFail($articleId);

        // Optional: Check if user actually bought the article. For now, open to all registered users.
        // We will leave the is_approved to false by default so admin can moderate.

        // Check if user already reviewed this article
        $existingReview = Review::where('user_id', Auth::id())
                                ->where('article_id', $article->id)
                                ->first();

        if ($existingReview) {
            return response()->json(['message' => 'Vous avez déjà laissé un avis pour cet article.'], 400);
        }

        $review = Review::create([
            'user_id' => Auth::id(),
            'article_id' => $article->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => false,
        ]);

        return response()->json([
            'message' => 'Votre avis a été soumis avec succès. Il sera visible après modération.',
            'review' => $review
        ], 201);
    }

    /**
     * Get approved reviews for a specific article.
     */
    public function index($articleId)
    {
        $article = Article::findOrFail($articleId);

        $reviews = Review::with('user:id,firstname,lastname')
                        ->where('article_id', $article->id)
                        ->where('is_approved', true)
                        ->orderBy('created_at', 'desc')
                        ->get();

        // Calculate average rating
        $averageRating = $reviews->avg('rating');

        return response()->json([
            'reviews' => $reviews,
            'average_rating' => $averageRating ? round($averageRating, 1) : null,
            'total_reviews' => $reviews->count()
        ]);
    }
}
