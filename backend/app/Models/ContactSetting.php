<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class ContactSetting extends Model
{
    use HasTranslations;

    public $translatable = ['header_data', 'form_data', 'contact_details'];

    protected $fillable = [
        'header_data',
        'form_data',
        'contact_details',
    ];

    protected $casts = [
        'header_data' => 'array',
        'form_data' => 'array',
        'contact_details' => 'array',
    ];
}
