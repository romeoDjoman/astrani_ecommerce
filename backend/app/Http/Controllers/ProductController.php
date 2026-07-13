<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $articles = Article::with(['pictures' => function ($query) {
            $query->orderBy('sort_order', 'asc');
        }])->get();

        $formatted = $articles->map(function ($article) {
            $pictures = $article->pictures;
            
            $mainImgObj = $pictures->first();
            $mainImg = null;
            if ($mainImgObj) {
                $mainImg = Storage::disk('public')->exists($mainImgObj->filename)
                    ? asset('storage/' . $mainImgObj->filename)
                    : asset('storage/placeholder.png');
            }

            $mappedPictures = $pictures->map(function ($p) {
                return Storage::disk('public')->exists($p->filename)
                    ? asset('storage/' . $p->filename)
                    : asset('storage/placeholder.png');
            });
            
            return [
                'id' => (string) $article->id,
                'slug' => strtolower(str_replace(' ', '-', $article->nom)),
                'name' => $article->nom,
                'tagline' => $article->marque,
                'desc' => $article->description,
                'story' => "Produit ajouté le " . $article->date_ajout?->format('d/m/Y'),
                'price' => $article->prix,
                'mainImage' => $mainImg,
                'pictures' => $mappedPictures,
                'tailles' => $article->tailles ?? [],
                'couleurs' => $article->couleurs ?? [],
            ];
        });

        return response()->json($formatted);
    }

    public function show($slug)
    {
        $name = str_replace('-', ' ', $slug);
        $article = Article::with(['pictures' => function ($query) {
            $query->orderBy('sort_order', 'asc');
        }])->where('nom', 'LIKE', $name)->firstOrFail();

        $pictures = $article->pictures;
        $mainImgObj = $pictures->first();
        $mainImg = null;
        if ($mainImgObj) {
            $mainImg = Storage::disk('public')->exists($mainImgObj->filename)
                ? asset('storage/' . $mainImgObj->filename)
                : asset('storage/placeholder.png');
        }

        $mappedPictures = $pictures->map(function ($p) {
            return Storage::disk('public')->exists($p->filename)
                ? asset('storage/' . $p->filename)
                : asset('storage/placeholder.png');
        });

        return response()->json([
            'id' => (string) $article->id,
            'slug' => strtolower(str_replace(' ', '-', $article->nom)),
            'name' => $article->nom,
            'tagline' => $article->marque,
            'desc' => $article->description,
            'story' => "Produit ajouté le " . $article->date_ajout?->format('d/m/Y'),
            'price' => $article->prix,
            'mainImage' => $mainImg,
            'pictures' => $mappedPictures,
            'tailles' => $article->tailles ?? [],
            'couleurs' => $article->couleurs ?? [],
        ]);
    }
}

