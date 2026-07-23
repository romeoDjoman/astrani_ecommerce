<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class HomeCollectionSetting extends Model
{
    use HasTranslations;

    public $translatable = ['description'];

    use HasFactory;

    protected $fillable = [
        'description',
        'product_ids',
    ];

    protected $casts = [
        'product_ids' => 'array',
    ];
}
