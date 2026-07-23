<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Article extends Model
{
    use HasTranslations;

    public $translatable = ['nom', 'description', 'perks_data'];

    public $timestamps = false;
    protected $table = 'articles';

    protected $fillable = [
        'nom',
        'marque',
        'description',
        'prix',
        'prix_solde',
        'stock',
        'poids',
        'categorie_nom',
        'categorie_id',
        'sous_categorie_id',
        'tailles',
        'couleurs',
        'date_ajout',
        'date_modification',
        'perks_data',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'prix_solde' => 'decimal:2',
        'date_ajout' => 'datetime',
        'date_modification' => 'datetime',
        'perks_data' => 'array',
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
}
