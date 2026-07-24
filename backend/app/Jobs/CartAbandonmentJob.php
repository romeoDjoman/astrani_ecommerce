<?php

namespace App\Jobs;

use App\Mail\CartAbandonedMail;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class CartAbandonmentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Find orders created between 24 and 48 hours ago that are still pending
        // We limit to 48 hours to avoid sending emails for very old abandoned carts
        $abandonedOrders = Order::where('status', 'pending')
            ->whereNotNull('billing_email')
            ->where('created_at', '<=', Carbon::now()->subHours(24))
            ->where('created_at', '>=', Carbon::now()->subHours(48))
            // Ensure we don't send multiple emails for the same order
            // Normally we'd add an `abandoned_email_sent` column, but for now we'll just check if it was updated recently
            // Let's assume if it hasn't been updated in 24h, it's abandoned.
            ->where('updated_at', '<=', Carbon::now()->subHours(24))
            ->get();

        foreach ($abandonedOrders as $order) {
            try {
                Mail::to($order->billing_email)->send(new CartAbandonedMail($order));
                
                // Touch the updated_at timestamp so we don't send it again on the next run
                $order->touch();
                
                Log::info('Cart abandonment email sent to ' . $order->billing_email . ' for order ' . $order->id);
            } catch (\Exception $e) {
                Log::error('Failed to send cart abandonment email for order ' . $order->id . ': ' . $e->getMessage());
            }
        }
    }
}
