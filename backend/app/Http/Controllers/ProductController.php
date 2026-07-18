<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with(['pictures' => function ($q) {
            $q->orderBy('sort_order', 'asc');
        }, 'categorie', 'sousCategorie']);

        if ($request->has('q') && !empty($request->q)) {
            $q = $request->q;
            $query->where(function($builder) use ($q) {
                $builder->where('nom', 'LIKE', "%{$q}%")
                      ->orWhere('categorie_nom', 'LIKE', "%{$q}%")
                      ->orWhere('marque', 'LIKE', "%{$q}%")
                      ->orWhere('description', 'LIKE', "%{$q}%");
            });
        }

        $articles = $query->get();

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
                'parent_category' => $article->categorie ? $article->categorie->categorie : null,
                'sub_category' => $article->sousCategorie ? $article->sousCategorie->sous_categorie : null,
                'category' => $article->categorie_nom, // keep backward compatibility
            ];
        });

        return response()->json($formatted);
    }

    public function show($slug)
    {
        $name = str_replace('-', ' ', $slug);
        $article = Article::with(['pictures' => function ($query) {
            $query->orderBy('sort_order', 'asc');
        }, 'categorie', 'sousCategorie'])->where('nom', 'LIKE', $name)->firstOrFail();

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
            'parent_category' => $article->categorie ? $article->categorie->categorie : null,
            'sub_category' => $article->sousCategorie ? $article->sousCategorie->sous_categorie : null,
            'category' => $article->categorie_nom,
        ]);
    }
}

