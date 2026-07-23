<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Support\Facades\Cache;

class ReassuranceSetting extends Model
{
    use HasTranslations;

    public $translatable = ['features_data'];

    protected $fillable = [
        'features_data',
    ];

    protected function casts(): array
    {
        return [
            'features_data' => 'array',
        ];
    }

    protected static function booted()
    {
        static::saved(function () {
            Cache::forget('site_reassurance');
        });
        static::deleted(function () {
            Cache::forget('site_reassurance');
        });
    }
}
