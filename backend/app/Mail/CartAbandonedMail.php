<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CartAbandonedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $checkoutUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
        // In a real application, you might regenerate a checkout session,
        // but since we save the order when they initiate checkout,
        // we can link them to a cart recovery page or directly to their order page if they are logged in.
        // For ASTRANI, we'll link to the frontend cart.
        $frontendUrl = rtrim(config('app.frontend_url', env('VITE_API_URL', 'http://localhost:5173')), '/');
        $this->checkoutUrl = $frontendUrl . '/cart';
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre panier vous attend - ASTRANI',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.cart-abandoned',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
