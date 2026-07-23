<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public $timestamps = false;
    protected $guarded = [];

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

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    protected static function booted()
    {
        static::updated(function ($order) {
            if ($order->isDirty('status')) {
                $order->statusHistories()->create([
                    'status' => $order->status->value,
                ]);

                // Send premium email to customer when status changes
                if ($order->status !== \App\Enums\OrderStatus::Pending) {
                    \Illuminate\Support\Facades\Mail::to($order->billing_email)
                        ->send(new \App\Mail\OrderStatusChangedMail($order));
                }
            }
        });
        
        static::created(function ($order) {
            $order->statusHistories()->create([
                'status' => $order->status ? $order->status->value : 'pending',
            ]);
        });
    }
}
