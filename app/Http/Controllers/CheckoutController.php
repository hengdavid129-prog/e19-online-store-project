<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutException;
use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Flat delivery fee, in dollars. Move this to config or a shipping
     * table once rates vary by destination.
     */
    private const SHIPPING_FEE = 1.50;
    public function create() {
        $cart = Cart::with('cartItems.product')->firstOrCreate(['user_id' => auth()->id()]);

        if ($cart->cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = $this->subtotal($cart->cartItems);

        return view('checkout.create', [
            'items' => $cart->cartItems,
            'addresses' => auth()->user()->addresses()->orderByDesc('is_default')->get(),
            'subtotal' => $subtotal,
            'shippingFee' => self::SHIPPING_FEE,
            'total' => $subtotal + self::SHIPPING_FEE
        ]);
    }

    public function store(CheckoutRequest $request) {
        $validated = $request->validated();

        try {
            $order = DB::transaction(function () use ($validated) {
                $cart = Cart::with('cartItems')->where('user_id', auth()->id())->first();
                $items = $cart?->cartItems ?? collect();
                
                if ($items->isEmpty()) {
                    throw new CheckoutException('Your cart is empty.');
                }

                // Re-read stock inside the transaction and hold the rows until
                // commit, so two checkouts cannot sell the same last unit.
                $products = Product::whereIn('id', $items->pluck('product_id'))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $subtotalCents = 0;
                $lines = [];

                foreach ($items as $item) {
                    $product = $products->get($item->product_id);

                    if (! $product || ! $product->is_active) {
                        throw new CheckoutException('A product in your cart is no longer available.');
                    }

                    if ($item->quantity > $product->stock) {
                        throw new CheckoutException("Only {$product->stock} of \"{$product->name}\" left in stock.");
                    }

                    $unitCents = $this->toCents($product->price);
                    $lineCents = $unitCents * $item->quantity;
                    $subtotalCents += $lineCents;

                    $lines[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_sku' => $product->sku,
                        'unit_price' => $unitCents / 100,
                        'quantity' => $item->quantity,
                        'line_total' => $lineCents / 100
                    ];
                    $product->decrement('stock', $item->quantity);
                }

                $shoppingCents = $this->toCents(self::SHIPPING_FEE);

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'order_number' => $this->orderNumber(),
                    'status' => 'pending',
                    'subtotal' => $subtotalCents / 100,
                    'shipping_fee' => $shoppingCents / 100,
                    'discount_total' => 0,
                    'total' => ($subtotalCents + $shoppingCents) / 100,
                    'currency' => 'USD',
                    'shipping_name' => $validated['shipping_name'],
                    'shipping_phone' => $validated['shipping_phone'],
                    'shipping_house_no' => $validated['shipping_house_no'],
                    'shipping_commune' => $validated['shipping_commune'],
                    'shipping_district' => $validated['shipping_district'],
                    'shipping_province' => $validated['shipping_province'],
                    'shipping_postal_code' => $validated['shipping_postal_code'] ?? null,
                    'shipping_country' => $validated['shipping_country'],
                    'placed_at' => now(),
                    'notes' => $validated['notes'] ?? null,
                 ]);

                 $order->orderItems()->createMany($lines);
                 $cart->cartItems()->delete();

                 return $order;

            });
        } catch (CheckoutException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
         catch (Exception $e) {
            report($e);
            return back()->withInput()->with('error', 'Failed to place your order. Nothing was charged.');
        }
        return redirect()->route('checkout.success', $order)->with('message', 'Your order has been placed.');
    }

    public function success(Order $order) {
        abort_unless($order->user_id === auth()->id(), 403);

        return view('checkout.success', [
            'order' => $order->load('orderItems'),
        ]);
    }

    /**
     * Totals are summed in whole cents so repeated decimal addition cannot drift.
     */

    private function subtotal($items): float {
        $cents = $items->sum(fn($item) => $this->toCents($item->product->price) * $item->quantity);

        return $cents / 100;
    }

    private function toCents(int|float|string $amount):int {
        return (int) round((float) $amount * 100);
    }

    private function orderNumber(): string {
        do {
            $number = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
