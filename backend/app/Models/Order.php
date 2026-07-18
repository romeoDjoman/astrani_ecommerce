<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    protected static function booted()
    {
        static::updated(function ($order) {
            if ($order->isDirty('order_status')) {
                $order->statusHistories()->create([
                    'status' => $order->order_status,
                ]);

                // Send email to customer when status changes
                if ($order->order_status !== 'pending') {
                    \Illuminate\Support\Facades\Mail::to($order->billing_email)
                        ->send(new \App\Mail\OrderStatusUpdated($order));
                }
            }
        });
        
        static::created(function ($order) {
            $order->statusHistories()->create([
                'status' => $order->order_status,
            ]);
        });
    }
}
