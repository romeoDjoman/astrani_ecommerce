<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Support\Facades\Cache;

class HomeSavoirFaireSetting extends Model
{
    use HasTranslations;

    public $translatable = ['data'];

    protected $fillable = [
        'data',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
        ];
    }

    protected static function booted()
    {
        static::saved(function () {
            Cache::forget('site_home_savoir_faire');
        });
        static::deleted(function () {
            Cache::forget('site_home_savoir_faire');
        });
    }
}
