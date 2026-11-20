<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HomeCollectionSetting;
use App\Models\Article;

class HomeCollectionSettingController extends Controller
{
    public function index()
    {
        $setting = HomeCollectionSetting::first();
        $articles = [];

        if ($setting && !empty($setting->product_ids)) {
            $articlesQuery = Article::whereIn('id', $setting->product_ids)
                ->with(['pictures' => function ($q) {
                    $q->orderBy('sort_order', 'asc');
                }, 'categorie', 'sousCategorie'])
                ->get();

            $articles = $articlesQuery->map(function ($article) {
                $pictures = $article->pictures;
                
                $mainImgObj = $pictures->first();
                $mainImg = null;
                if ($mainImgObj) {
                    $mainImg = \Illuminate\Support\Facades\Storage::disk('public')->exists($mainImgObj->filename)
                        ? asset('storage/' . $mainImgObj->filename)
                        : asset('storage/placeholder.png');
                }

                $mappedPictures = $pictures->map(function ($p) {
                    return \Illuminate\Support\Facades\Storage::disk('public')->exists($p->filename)
                        ? asset('storage/' . $p->filename)
                        : asset('storage/placeholder.png');
                });
                
                return [
                    'id' => (string) $article->id,
                    'slug' => \Illuminate\Support\Str::slug($article->nom ?: $article->getTranslation('nom', 'fr', false)),
                    'name' => $article->nom ?: $article->getTranslation('nom', 'fr', false),
                    'tagline' => $article->marque,
                    'desc' => $article->description ?: $article->getTranslation('description', 'fr', false),
                    'story' => app()->getLocale() === 'en' 
                        ? "Added on " . ($article->date_ajout ? $article->date_ajout->format('m/d/Y') : '')
                        : "Produit ajouté le " . ($article->date_ajout ? $article->date_ajout->format('d/m/Y') : ''),
                    'price' => $article->prix,
                    'mainImage' => $mainImg,
                    'pictures' => $mappedPictures,
                    'tailles' => $article->tailles ?? [],
                    'couleurs' => $article->couleurs ?? [],
                    'parent_category' => $article->categorie ? $article->categorie->categorie : null,
                    'sub_category' => $article->sousCategorie ? $article->sousCategorie->sous_categorie : null,
                    'category' => $article->categorie_nom,
                ];
            });
        }

        return response()->json([
            'setting' => $setting ? [
                'id' => $setting->id,
                'description' => $setting->description,
                'product_ids' => $setting->product_ids,
            ] : null,
            'articles' => $articles,
        ]);
    }
}
