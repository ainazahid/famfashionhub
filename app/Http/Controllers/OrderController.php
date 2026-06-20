<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\OrderConfirmationMail;

class OrderController extends Controller
{
    /**
     * Display order history with pagination.
     */
    public function history()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to view order history.');
        }

        $orders = Order::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

        return view('orders.history', compact('orders'));
    }

    /**
     * Track a specific order status.
     */
    public function track($id)
    {
        // Allow tracking by any user (public) or authenticated user
        if (Auth::check()) {
            $order = Order::where('user_id', Auth::id())->findOrFail($id);
        } else {
            $order = Order::findOrFail($id);
        }

        return view('orders.track', compact('order'));
    }

    /**
     * Place a new order and send confirmation email.
     */
    public function place(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'payment_method'   => 'required|in:cod,safepay,easypaisa,bank_transfer',
        ]);

        // ── Get cart items (supports both session-based and user-based) ──────
        $cartItems = null;

        if (Auth::check()) {
            // Try user_id first, then fall back to session
            $cart = Cart::where('user_id', Auth::id())
                        ->orWhere('session_id', session()->getId())
                        ->with('items.product')
                        ->first();
        } else {
            $cart = Cart::where('session_id', session()->getId())
                        ->with('items.product')
                        ->first();
        }

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty!');
        }

        $cartItems = $cart->items;

        try {
            DB::beginTransaction();

            // Calculate total amount
            $totalAmount = $cartItems->sum(function ($item) {
                return $item->price * $item->quantity;
            });

            // Commission calculation
            $commissionRate   = config('app.vendor_commission', 10);
            $commissionAmount = round($totalAmount * $commissionRate / 100, 2);
            $vendorPayout     = round($totalAmount - $commissionAmount, 2);

            // Generate unique order number
            $orderNumber = 'FAM-' . strtoupper(uniqid());

            $order = Order::create([
                'order_number'     => $orderNumber,
                'user_id'          => Auth::id(),  // null for guests
                'customer_name'    => $request->customer_name,
                'customer_email'   => Auth::check() ? Auth::user()->email : $request->input('customer_email', ''),
                'customer_phone'   => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'city'             => $request->input('city', ''),
                'total_amount'     => $totalAmount,
                'commission_rate'  => $commissionRate,
                'commission_amount'=> $commissionAmount,
                'vendor_payout'    => $vendorPayout,
                'status'           => 'pending',
                'payment_method'   => $request->payment_method,
                'payment_status'   => 'pending',
                'notes'            => $request->input('notes', ''),
            ]);

            // Create order items
            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;
                if (!$product) {
                    continue; // Skip deleted products gracefully
                }
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $cartItem->product_id,
                    'product_name' => $product->name,
                    'quantity'     => $cartItem->quantity,
                    'price'        => $cartItem->price,
                    'total'        => $cartItem->price * $cartItem->quantity,
                ]);
            }

            // Clear the cart after successfully moving items to OrderItems
            $cart->items()->delete();
            $cart->delete();

            DB::commit();

            // ── Email Sending (non-blocking) ─────────────────────────────────
            $emailAddress = $order->customer_email;
            if (!empty($emailAddress)) {
                try {
                    // Reload order with items relationship for email
                    $orderForMail = Order::with('items.product')->find($order->id);
                    Mail::to($emailAddress)->send(new OrderConfirmationMail($orderForMail));
                    Log::info("Order confirmation email sent to {$emailAddress} for Order {$order->order_number}");
                } catch (\Exception $mailEx) {
                    // Log error but do NOT fail the whole order
                    Log::error("Mail failed for Order {$order->order_number}: " . $mailEx->getMessage());
                }
            }

            return redirect()->route('orders.confirm', $order->id)
                             ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Order process failed: " . $e->getMessage() . "\n" . $e->getTraceAsString());
            return redirect()->back()->with('error', 'Something went wrong while placing the order. Please try again.');
        }
    }

    /**
     * Show order confirmation page (after placing order).
     */
    public function confirm($id)
    {
        // Allow both guest and authenticated users
        if (Auth::check()) {
            $order = Order::with('items.product')
                          ->where(function($q) {
                              $q->where('user_id', Auth::id());
                          })
                          ->findOrFail($id);
        } else {
            $order = Order::with('items.product')->findOrFail($id);
        }

        return view('orders.confirm', compact('order'));
    }

    /**
     * Show order success page (alias for confirm).
     */
    public function success($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        return view('orders.success', compact('order'));
    }

    /**
     * Show single order details.
     */
    public function show($id)
    {
        if (Auth::check()) {
            $order = Order::with('items.product')
                          ->where('user_id', Auth::id())
                          ->findOrFail($id);
        } else {
            $order = Order::with('items.product')->findOrFail($id);
        }

        return view('orders.show', compact('order'));
    }

    /**
     * Cancel an order.
     */
    public function cancel($id)
    {
        if (Auth::check()) {
            $order = Order::where('user_id', Auth::id())->findOrFail($id);
        } else {
            $order = Order::findOrFail($id);
        }

        // Only allow cancellation if order is still pending or processing
        if (!in_array($order->status, ['pending', 'processing'])) {
            return redirect()->back()->with('error', 'This order cannot be cancelled.');
        }

        $order->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Order cancelled successfully.');
    }

    /**
     * Reorder: add all items from a previous order back to cart.
     */
    public function reorder($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to reorder.');
        }

        $order = Order::with('items.product')
                      ->where('user_id', Auth::id())
                      ->findOrFail($id);

        // Get or create cart (user-based)
        $cart = Cart::firstOrCreate(
            ['user_id' => Auth::id()],
            ['session_id' => session()->getId()]
        );

        foreach ($order->items as $item) {
            if (!$item->product) {
                continue; // Product may have been deleted
            }

            $existingItem = CartItem::where('cart_id', $cart->id)
                                    ->where('product_id', $item->product_id)
                                    ->first();

            if ($existingItem) {
                $existingItem->quantity += $item->quantity;
                $existingItem->save();
            } else {
                CartItem::create([
                    'cart_id'    => $cart->id,
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->product->price, // Use current price
                ]);
            }
        }

        return redirect()->route('cart.index')->with('success', 'Items added to cart!');
    }
}
