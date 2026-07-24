<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class SousCategorie extends Model
{
    use HasTranslations;

    protected $table = 'sous_categorie';
    public $timestamps = false;
    protected $guarded = [];

    public $translatable = ['sous_categorie'];
}
