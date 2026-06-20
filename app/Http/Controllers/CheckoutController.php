<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;

class CheckoutController extends Controller
{
    public function index()
    {
        // Get cart from session (this returns a Cart model object, not an array)
        $cart = Cart::where('session_id', session()->getId())->first();

        // If cart doesn't exist or is empty, redirect back to cart
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        return view('checkout.index', compact('cart'));
    }
}
