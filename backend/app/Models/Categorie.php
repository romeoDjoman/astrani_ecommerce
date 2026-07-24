<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Categorie extends Model
{
    use HasTranslations;

    protected $table = 'categorie';
    public $timestamps = false;
    protected $guarded = [];

    public $translatable = ['categorie', 'description_cat'];
}
