<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SousCategorie extends Model
{
    protected $table = 'sous_categorie';
    public $timestamps = false;
    protected $fillable = [
        'sous_categorie', 'categorie_parente', 'description_sc', 'image_sc', 'sort_order_sc',
    ];
}
