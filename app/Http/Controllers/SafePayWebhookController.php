<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * SafePay Webhook Controller
 *
 * SafePay calls this endpoint when a payment is completed.
 * Webhook URL to register in SafePay dashboard:
 *   https://yourdomain.com/safepay/webhook
 *
 * Events SafePay sends:
 *   payment:created  → payment initiated
 *   payment:success  → payment confirmed ✅
 *   payment:failed   → payment failed ❌
 */
class SafePayWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload   = $request->all();
        $eventType = $payload['type'] ?? $payload['event'] ?? null;
        $secret    = config('services.safepay.webhook_secret');

        Log::info('[SafePay Webhook] Event received: ' . $eventType, $payload);

        // ── Verify signature (if secret configured) ───────────────────────
        if ($secret) {
            $signature = $request->header('X-SFPY-SIGNATURE') ?? $request->header('Safepay-Signature');
            $expected  = hash_hmac('sha256', $request->getContent(), $secret);
            if (!hash_equals($expected, $signature ?? '')) {
                Log::warning('[SafePay Webhook] Invalid signature');
                return response()->json(['error' => 'Invalid signature'], 401);
            }
        }

        // ── Handle payment success ────────────────────────────────────────
        if (in_array($eventType, ['payment:success', 'payment.success', 'PAYMENT_SUCCESS'])) {
            $token = $payload['data']['tracker']['token']
                  ?? $payload['tracker']
                  ?? $payload['token']
                  ?? null;

            if ($token) {
                $order = Order::where('safepay_token', $token)->first();
                if ($order && $order->payment_status !== 'paid') {
                    $order->update(['payment_status' => 'paid']);

                    // Send confirmation email
                    if ($order->customer_email) {
                        try {
                            Mail::to($order->customer_email)
                                ->send(new OrderConfirmationMail($order->load('items.product')));
                        } catch (\Exception $e) {
                            Log::error('[SafePay Webhook] Email error: ' . $e->getMessage());
                        }
                    }
                    Log::info('[SafePay Webhook] Order #' . $order->order_number . ' marked as paid.');
                }
            }
        }

        // ── Handle payment failure ────────────────────────────────────────
        if (in_array($eventType, ['payment:failed', 'payment.failed', 'PAYMENT_FAILED'])) {
            $token = $payload['data']['tracker']['token'] ?? $payload['token'] ?? null;
            if ($token) {
                Order::where('safepay_token', $token)
                     ->update(['payment_status' => 'failed', 'status' => 'cancelled']);
                Log::info('[SafePay Webhook] Payment failed for token: ' . $token);
            }
        }

        return response()->json(['status' => 'received'], 200);
    }
}
