<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Support\Facades\Cache;

class PromoSetting extends Model
{
    use HasTranslations;

    public $translatable = ['badge_text', 'title', 'button_label'];

    protected $fillable = [
        'is_active',
        'badge_text',
        'title',
        'button_label',
        'button_url',
        'background_color',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted()
    {
        static::saved(function () {
            Cache::forget('site_promo');
        });
        static::deleted(function () {
            Cache::forget('site_promo');
        });
    }
}
