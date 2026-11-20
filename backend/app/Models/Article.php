<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Article extends Model
{
    use HasTranslations, SoftDeletes;

    public $translatable = ['nom', 'description', 'perks_data', 'whatsapp_link'];

    public $timestamps = false;
    protected $table = 'articles';

    protected $fillable = [
        'nom',
        'marque',
        'description',
        'prix',
        'prix_solde',
        'image_packshot',
        'image_lifestyle',
        'stock',
        'poids',
        'categorie_id',
        'sous_categorie_id',
        'tailles',
        'couleurs',
        'date_ajout',
        'date_modification',
        'perks_data',
        'whatsapp_link',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'prix_solde' => 'decimal:2',
        'date_ajout' => 'datetime',
        'date_modification' => 'datetime',
        'perks_data' => 'array',
        'whatsapp_link' => 'array',
    ];

    public function pictures()
    {
        return $this->hasMany(ArticlePicture::class, 'article_id');
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function sousCategorie()
    {
        return $this->belongsTo(SousCategorie::class, 'sous_categorie_id');
    }

    public function favoritedBy()
    {
        return $this->hasMany(Favorite::class, 'article_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'article_id');
    }
}
