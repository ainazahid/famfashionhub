<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Get the message envelope (Laravel 9+).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Order Confirmed — ' . $this->order->order_number,
        );
    }

    /**
     * Get the message content definition (Laravel 9+).
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.order-confirmation',
            with: [
                'order' => $this->order,
            ],
        );
    }

    /**
     * Fallback build() method for older Laravel versions.
     * Laravel will use envelope()/content() first if available.
     */
    public function build()
    {
        return $this->subject('Order Confirmed — ' . $this->order->order_number)
                    ->view('emails.order-confirmation')
                    ->with(['order' => $this->order]);
    }
}
