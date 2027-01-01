<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Gate;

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
        Gate::authorize('view', $order);

        return view('orders.show', [
            'order' => $order->load('orderItems'),
        ]);
    }
}
