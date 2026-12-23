<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    public $timestamps = false;
    protected $fillable = [
        'tracking_number', 'session_id', 'user_id', 'order_date',
        'billing_name', 'billing_prenom', 'billing_email', 'billing_phone',
        'shipping_address', 'delivery_point_id', 'payment_method', 'payment_details',
        'payment_provider', 'transaction_reference', 'amount_paid',
        'checkout_access_token', 'payment_error',
        'mobile_number', 'order_subtotal', 'order_discount', 'discount_amount',
        'shipping_cost', 'order_total', 'promo_code', 'status',
        'currency', 'exchange_rate', 'locale',
    ];

    protected function casts(): array
    {
        return [
            'status' => \App\Enums\OrderStatus::class,
        ];
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function orderReturn()
    {
        return $this->hasOne(OrderReturn::class);
    }
}
