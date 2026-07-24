<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SizeGuide extends Model
{
    protected $fillable = [
        'categorie_id',
        'name',
        'description',
        'guide_data',
    ];

    protected $casts = [
        'guide_data' => 'array',
    ];

    public function categorie()
    {
        return $this->belongsTo(\App\Models\Categorie::class, 'categorie_id');
    }
}
