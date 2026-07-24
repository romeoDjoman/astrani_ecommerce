<?php

namespace App\Observers;

use App\Models\Order;
use App\Enums\OrderStatus;
use App\Mail\OrderStatusChangedMail;
use Illuminate\Support\Facades\Mail;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        $order->statusHistories()->create([
            'status' => $order->status ? $order->status->value : 'pending',
        ]);
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        if ($order->isDirty('status')) {
            $order->statusHistories()->create([
                'status' => $order->status->value,
            ]);

            // Send premium email to customer when status changes
            if ($order->status !== OrderStatus::Pending) {
                Mail::to($order->billing_email)->send(new OrderStatusChangedMail($order));
            }
        }
    }
}
