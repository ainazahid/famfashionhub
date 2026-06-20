<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Get the current cart for the user (user-based if logged in, else session-based).
     */
    private function getCart(): ?Cart
    {
        if (Auth::check()) {
            // Try user_id first, then session (merges guest cart on login)
            $cart = Cart::where('user_id', Auth::id())->first();

            if (!$cart) {
                // Check if there's a session cart to migrate
                $sessionCart = Cart::where('session_id', session()->getId())
                                   ->whereNull('user_id')
                                   ->first();
                if ($sessionCart) {
                    // Migrate session cart to user
                    $sessionCart->update(['user_id' => Auth::id()]);
                    return $sessionCart;
                }
            }

            return $cart;
        }

        return Cart::where('session_id', session()->getId())->first();
    }

    /**
     * Get or create cart for current user/session.
     */
    private function getOrCreateCart(): Cart
    {
        if (Auth::check()) {
            // Check if session cart exists (guest added items before login)
            $sessionCart = Cart::where('session_id', session()->getId())
                               ->whereNull('user_id')
                               ->first();

            $userCart = Cart::where('user_id', Auth::id())->first();

            if ($sessionCart && $userCart) {
                // Merge session cart items into user cart
                foreach ($sessionCart->items as $item) {
                    $existing = CartItem::where('cart_id', $userCart->id)
                                        ->where('product_id', $item->product_id)
                                        ->first();
                    if ($existing) {
                        $existing->quantity += $item->quantity;
                        $existing->save();
                    } else {
                        $item->update(['cart_id' => $userCart->id]);
                    }
                }
                $sessionCart->delete();
                return $userCart;
            }

            if ($sessionCart) {
                $sessionCart->update(['user_id' => Auth::id()]);
                return $sessionCart;
            }

            return $userCart ?? Cart::create([
                'user_id'    => Auth::id(),
                'session_id' => session()->getId(),
            ]);
        }

        return Cart::firstOrCreate(
            ['session_id' => session()->getId(), 'user_id' => null]
        );
    }

    public function index()
    {
        $cart = $this->getCart();

        if ($cart) {
            $cart->load('items.product');
        } else {
            // Return empty cart view
            $cart = new Cart();
            $cart->setRelation('items', collect());
        }

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1|max:99',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return redirect()->back()->with('error', 'Insufficient stock available.');
        }

        $cart = $this->getOrCreateCart();

        $cartItem = CartItem::where('cart_id', $cart->id)
                            ->where('product_id', $product->id)
                            ->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $product->id,
                'quantity'   => $request->quantity,
                'price'      => $product->sale_price ?? $product->price,
            ]);
        }

        if ($request->ajax()) {
            $cart->load('items');
            return response()->json([
                'success' => true,
                'count'   => $cart->items->sum('quantity'),
                'message' => 'Product added to cart!',
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:99']);

        $cartItem = CartItem::findOrFail($id);
        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        // Recalculate cart total
        $cart  = Cart::with('items')->find($cartItem->cart_id);
        $total = $cart ? $cart->items->sum(fn($i) => $i->price * $i->quantity) : 0;

        if ($request->ajax()) {
            return response()->json([
                'success'  => true,
                'subtotal' => number_format($cartItem->price * $cartItem->quantity, 2),
                'total'    => number_format($total, 2),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    public function remove($id)
    {
        $cartItem = CartItem::findOrFail($id);
        $cartId   = $cartItem->cart_id;
        $cartItem->delete();

        // Delete cart if empty
        $cart = Cart::find($cartId);
        if ($cart && $cart->items()->count() === 0) {
            $cart->delete();
        }

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Item removed.']);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from cart!');
    }

    public function clear()
    {
        $cart = $this->getCart();

        if ($cart) {
            $cart->items()->delete();
            $cart->delete();
        }

        return redirect()->route('cart.index')->with('success', 'Cart cleared!');
    }

    public function getCartCount()
    {
        $cart = $this->getCart();
        $count = $cart ? $cart->items->sum('quantity') : 0;
        return response()->json(['count' => $count]);
    }
}
