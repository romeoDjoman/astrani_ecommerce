<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class PartnerSetting extends Model
{
    use HasTranslations;

    public $translatable = ['homepage_title', 'partners_list', 'page_title', 'page_content'];

    use HasFactory;

    protected $fillable = [
        'homepage_title',
        'partners_list',
        'page_title',
        'page_content',
    ];

    protected $casts = [
        'partners_list' => 'array',
    ];
}
