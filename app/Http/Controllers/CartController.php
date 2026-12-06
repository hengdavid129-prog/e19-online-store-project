<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartItemRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Exception;

class CartController extends Controller
{
    public function index() {
        $cart = Cart::with('cartItems.product.productImages')
            ->firstOrCreate(['user_id' => auth()->id()]);

        return view('cart.index', [
            'items' => $cart->cartItems,
            'subtotal' => $cart->cartItems->sum(fn ($item) => $item->quantity * $item->product->price),
        ]);
    }

    public function store(CartItemRequest $request, Product $product) {
        if (! $product->is_active) {
            return back()->with('error', 'This product is no longer available.');
        }

        $quantity = (int) $request->validated()['quantity'];

        try {
            $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);

            $item = $cart->cartItems()->firstOrNew(['product_id' => $product->id]);
            $requested = $item->quantity + $quantity;

            if ($requested > $product->stock) {
                return back()->with('error', $item->exists
                    ? "You already have {$item->quantity} in your cart and only {$product->stock} are in stock."
                    : "Only {$product->stock} left in stock.");
            }

            $item->quantity = $requested;
            $item->save();
        } catch (Exception $e) {
            report($e);
            return back()->with('error', 'Failed to add this product to your cart.');
        }

        return back()->with('message', 'Added to your cart.');
    }

    public function update(CartItemRequest $request, CartItem $cartItem) {
        abort_unless($cartItem->cart->user_id === auth()->id(), 403);

        $quantity = (int) $request->validated()['quantity'];

        if ($quantity > $cartItem->product->stock) {
            return back()->with('error', "Only {$cartItem->product->stock} left in stock");
        }

        try {
            $cartItem->update(['quantity' => $quantity]);
        } catch (Exception $e) {
            report($e);
            return back()->with('error', 'Failed to update your cart.');
        }
        return back()->with('message', 'Cart updated');
    }

    public function destroy(CartItem $cartItem) {
        abort_unless($cartItem->cart->user_id === auth()->id(), 403);
        try {
            $cartItem->delete();
        } catch(Exception $e) {
            report($e);
            return back()->with('error', 'Failed to remove this item');
        }
        return back()->with('message', 'Item remove from your cart.');
    }
}
