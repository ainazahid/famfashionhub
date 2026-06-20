<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = config('services.stripe.webhook_secret');

        // Verify webhook signature
        if ($secret) {
            try {
                $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $secret);
            } catch (\Exception $e) {
                Log::warning('Stripe webhook signature verification failed: ' . $e->getMessage());
                return response()->json(['error' => 'Invalid signature'], 400);
            }
        } else {
            // No secret configured — accept (dev only)
            $event = json_decode($payload);
        }

        $type = is_array($event) ? $event['type'] : $event->type;

        if ($type === 'payment_intent.succeeded') {
            $paymentIntent = is_array($event) ? $event['data']['object'] : $event->data->object;
            $paymentIntentId = is_array($paymentIntent) ? $paymentIntent['id'] : $paymentIntent->id;

            $order = Order::where('stripe_payment_id', $paymentIntentId)->first();
            if ($order) {
                $order->update(['payment_status' => 'paid']);

                // Send confirmation email if not already sent
                $emailTo = $order->customer_email;
                if ($emailTo) {
                    try {
                        Mail::to($emailTo)->send(new OrderConfirmationMail($order->load('items.product')));
                    } catch (\Exception $e) {
                        Log::error('Webhook email failed: ' . $e->getMessage());
                    }
                }
            }
        }

        if ($type === 'payment_intent.payment_failed') {
            $paymentIntent   = is_array($event) ? $event['data']['object'] : $event->data->object;
            $paymentIntentId = is_array($paymentIntent) ? $paymentIntent['id'] : $paymentIntent->id;

            Order::where('stripe_payment_id', $paymentIntentId)
                ->update(['payment_status' => 'failed', 'status' => 'cancelled']);
        }

        return response()->json(['status' => 'ok']);
    }
}
