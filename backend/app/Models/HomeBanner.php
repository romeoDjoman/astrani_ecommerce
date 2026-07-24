<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeBanner extends Model
{
    protected $fillable = [
        'title', 'image_filename', 'link_url', 'sort_order', 'is_active',
    ];
}
