<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use HasTranslations;

    public $translatable = ['title', 'content'];

    protected $fillable = ['slug', 'title', 'content', 'is_published'];

    protected $casts = [
        'is_published' => 'boolean',
        // Do NOT cast 'content' to 'array' - Spatie handles JSON serialization internally
    ];
}
