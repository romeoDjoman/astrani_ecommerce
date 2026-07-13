<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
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
        'tailles',
        'couleurs',
        'date_ajout',
        'date_modification',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'prix_solde' => 'decimal:2',
        'date_ajout' => 'datetime',
        'date_modification' => 'datetime',
    ];

    public function pictures()
    {
        return $this->hasMany(ArticlePicture::class, 'article_id');
    }
}
