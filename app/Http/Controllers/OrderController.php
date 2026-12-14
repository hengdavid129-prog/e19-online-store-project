<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    public function index() {
        $orders = Order::where('user_id', auth()->id())
            ->withCount('orderItems')
            ->withSum('orderItems', 'quantity')
            ->latest('placed_at')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order) {
        abort_unless($order->user_id === auth()->id(), 403);

        return view('orders.show', [
            'order' => $order->load('orderItems'),
        ]);
    }
}
