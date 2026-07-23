<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Support\Facades\Cache;

class HeroSetting extends Model
{
    use HasTranslations;

    public $translatable = ['slides_data'];

    protected $fillable = [
        'slides_data',
    ];

    protected function casts(): array
    {
        return [
            'slides_data' => 'array',
        ];
    }

    protected static function booted()
    {
        static::saved(function () {
            Cache::forget('site_hero');
        });
        static::deleted(function () {
            Cache::forget('site_hero');
        });
    }
}
