<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $fillable = [
        'code', 'description', 'type', 'value', 'min_cart_value', 'expiry_date', 'is_active',
    ];
}
