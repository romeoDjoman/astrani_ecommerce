<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class FooterSetting extends Model
{
    use HasTranslations;

    public $translatable = ['brand_description', 'columns_data', 'social_links', 'bottom_links', 'copyright_text'];

    protected $fillable = [
        'brand_description',
        'columns_data',
        'social_links',
        'bottom_links',
        'copyright_text',
    ];

    protected function casts(): array
    {
        return [
            'columns_data' => 'array',
            'social_links' => 'array',
            'bottom_links' => 'array',
        ];
    }
}
