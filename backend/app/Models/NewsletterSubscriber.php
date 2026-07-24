<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'email', 'first_name', 'last_name', 'is_active', 'source',
    ];
}
