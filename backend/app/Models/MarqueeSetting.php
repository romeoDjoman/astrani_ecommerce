<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Support\Facades\Cache;

class MarqueeSetting extends Model
{
    use HasTranslations;

    public $translatable = ['phrases'];

    protected $fillable = [
        'phrases',
    ];

    protected function casts(): array
    {
        return [
            'phrases' => 'array',
        ];
    }

    protected static function booted()
    {
        static::saved(function () {
            Cache::forget('site_marquee');
        });
        static::deleted(function () {
            Cache::forget('site_marquee');
        });
    }
}
