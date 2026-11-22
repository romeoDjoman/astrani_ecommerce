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
                      ->orWhereHas('categorie', function ($catQuery) use ($q) {
                          $catQuery->where('categorie', 'LIKE', "%{$q}%");
                      })
                      ->orWhere('marque', 'LIKE', "%{$q}%")
                      ->orWhere('description', 'LIKE', "%{$q}%");
            });
        }

        // Advanced Filters
        if ($request->has('category') && !empty($request->category)) {
            $category = $request->category;
            $query->whereHas('categorie', function ($catQuery) use ($category) {
                $catQuery->where('categorie', 'LIKE', "%{$category}%");
            });
        }

        if ($request->has('min_price') && is_numeric($request->min_price)) {
            $query->where('prix', '>=', $request->min_price);
        }

        if ($request->has('max_price') && is_numeric($request->max_price)) {
            $query->where('prix', '<=', $request->max_price);
        }

        if ($request->has('size') && !empty($request->size)) {
            $size = $request->size;
            $query->where('tailles', 'LIKE', "%{$size}%");
        }

        if ($request->has('color') && !empty($request->color)) {
            $color = $request->color;
            $query->where('couleurs', 'LIKE', "%{$color}%");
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

            $packshotUrl = $article->image_packshot && Storage::disk('public')->exists($article->image_packshot)
                ? asset('storage/' . $article->image_packshot)
                : $mainImg;

            $lifestyleUrl = $article->image_lifestyle && Storage::disk('public')->exists($article->image_lifestyle)
                ? asset('storage/' . $article->image_lifestyle)
                : '';

            $mappedPictures = $pictures->map(function ($p) {
                return [
                    'url' => Storage::disk('public')->exists($p->filename)
                        ? asset('storage/' . $p->filename)
                        : asset('storage/placeholder.png'),
                    'color' => $p->color_tag ?? null,
                ];
            });
            
            return [
                'id' => (string) $article->id,
                'slug' => \Illuminate\Support\Str::slug($article->getTranslation('nom', 'fr', false) ?: $article->nom),
                'name' => $article->nom ?: $article->getTranslation('nom', 'fr', false),
                'tagline' => $article->marque,
                'desc' => $article->description ?: $article->getTranslation('description', 'fr', false),
                'story' => app()->getLocale() === 'en' 
                    ? "Added on " . $article->date_ajout?->format('m/d/Y')
                    : "Produit ajouté le " . $article->date_ajout?->format('d/m/Y'),
                'price' => $article->prix,
                'stock' => $article->stock,
                'mainImage' => $packshotUrl,
                'packshot_url' => $packshotUrl,
                'lifestyle_url' => $lifestyleUrl,
                'pictures' => $mappedPictures,
                'tailles' => $article->tailles ?? [],
                'couleurs' => $article->couleurs ?? [],
                'parent_category' => $article->categorie ? $article->categorie->categorie : null,
                'sub_category' => $article->sousCategorie ? $article->sousCategorie->sous_categorie : null,
                'category' => $article->categorie ? $article->categorie->categorie : null, // keep backward compatibility
                'perks_data' => !empty($article->perks_data) ? $article->perks_data : ($article->getTranslation('perks_data', 'fr', false) ?? []),
                'whatsapp_link' => $article->whatsapp_link ?: $article->getTranslation('whatsapp_link', 'fr', false),
            ];
        });

        return response()->json($formatted);
    }

    public function show($slug)
    {
        $articles = Article::with(['pictures' => function ($query) {
            $query->orderBy('sort_order', 'asc');
        }, 'categorie', 'sousCategorie'])->get();

        $article = $articles->first(function ($item) use ($slug) {
            if ((string)$item->id === (string)$slug) {
                return true;
            }
            $nomFr = $item->getTranslation('nom', 'fr', false);
            if ($nomFr && \Illuminate\Support\Str::slug($nomFr) === $slug) {
                return true;
            }
            $nomEn = $item->getTranslation('nom', 'en', false);
            if ($nomEn && \Illuminate\Support\Str::slug($nomEn) === $slug) {
                return true;
            }
            $nom = $item->nom ?: $nomFr;
            return $nom && \Illuminate\Support\Str::slug($nom) === $slug;
        });

        if (!$article) {
            abort(404);
        }

        $pictures = $article->pictures;
        $mainImgObj = $pictures->first();
        $mainImg = null;
        if ($mainImgObj) {
            $mainImg = Storage::disk('public')->exists($mainImgObj->filename)
                ? asset('storage/' . $mainImgObj->filename)
                : asset('storage/placeholder.png');
        }

        $packshotUrl = $article->image_packshot && Storage::disk('public')->exists($article->image_packshot)
            ? asset('storage/' . $article->image_packshot)
            : $mainImg;

        $lifestyleUrl = $article->image_lifestyle && Storage::disk('public')->exists($article->image_lifestyle)
            ? asset('storage/' . $article->image_lifestyle)
            : '';

        $mappedPictures = $pictures->map(function ($p) {
            return [
                'url' => Storage::disk('public')->exists($p->filename)
                    ? asset('storage/' . $p->filename)
                    : asset('storage/placeholder.png'),
                'color' => $p->color_tag ?? null,
            ];
        });

        return response()->json([
            'id' => (string) $article->id,
            'slug' => \Illuminate\Support\Str::slug($article->getTranslation('nom', 'fr', false) ?: $article->nom),
            'name' => $article->nom ?: $article->getTranslation('nom', 'fr', false),
            'tagline' => $article->marque,
            'desc' => $article->description ?: $article->getTranslation('description', 'fr', false),
            'story' => app()->getLocale() === 'en' 
                ? "Added on " . $article->date_ajout?->format('m/d/Y')
                : "Produit ajouté le " . $article->date_ajout?->format('d/m/Y'),
            'price' => $article->prix,
            'stock' => $article->stock,
            'mainImage' => $packshotUrl,
            'packshot_url' => $packshotUrl,
            'lifestyle_url' => $lifestyleUrl,
            'pictures' => $mappedPictures,
            'tailles' => $article->tailles ?? [],
            'couleurs' => $article->couleurs ?? [],
            'parent_category' => $article->categorie ? $article->categorie->categorie : null,
            'sub_category' => $article->sousCategorie ? $article->sousCategorie->sous_categorie : null,
            'category' => $article->categorie ? $article->categorie->categorie : null,
            'perks_data' => !empty($article->perks_data) ? $article->perks_data : ($article->getTranslation('perks_data', 'fr', false) ?? []),
            'whatsapp_link' => $article->whatsapp_link ?: $article->getTranslation('whatsapp_link', 'fr', false),
        ]);
    }
}

