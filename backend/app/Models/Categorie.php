<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $table = 'categorie';
    public $timestamps = false;
    protected $fillable = [
        'categorie', 'description_cat', 'image_cat', 'sort_order_cat',
    ];
}
