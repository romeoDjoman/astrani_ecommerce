<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    public $timestamps = false;
    protected $table = 'order_items';
    protected $fillable = [
        'order_id', 'product_id', 'item_name', 'quantity', 'item_price', 'item_size', 'item_color',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function article()
    {
        return $this->belongsTo(Article::class, 'product_id');
    }
}
