<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BrandSetting extends Model
{
    use HasTranslations;

    public $translatable = ['content_blocks'];

    use HasFactory;

    protected $fillable = [
        'content_blocks',
    ];

    protected $casts = [
        'content_blocks' => 'array',
    ];
}
