<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderStatusRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));
        $status = $request->input('status');

        $orders = Order::query()
            ->with('user')
            ->withSum('orderItems', 'quantity')
            ->when($search !== '', function ($query) use($search) {
                $term = '%' . addcslashes($search, '%_\\') . '%';
                $query->where(function ($query) use ($term) {
                    $query->where('order_number', 'like', $term)
                        ->orWhere('shipping_name', 'like', $term)
                        ->orWhere('shipping_phone', 'like', $term)
                        ->orWhereHas('user', fn($query) => $query->where('email', 'like', $term));
                });
            })
            ->when(in_array($status, Order::STATUSES, true), fn($query) => $query->where('status', $status))
            ->orderByDesc('placed_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.order.index', [
            'orders' => $orders,
            'search' => $search,
            'status' => $status
        ]);
    }

    public function show(Order $order)
    {
        return view('admin.order.show', [
            'order' => $order->load(['user', 'orderItems']),
        ]);
    }

    public function updateStatus(OrderStatusRequest $request, Order $order)
    {
        $status = $request->input('status');

        if (! $order->canTransitionTo($status)) {
            return back()->with('error', "An order that is {$order->status} cannot be marked {$status}.");
        }

        try {
            DB::transaction(function () use ($order, $status) {
                // Re-read under a lock: two admins on the same orders must not
                // both pass the check above and restock the same items twice.
                $locked = Order::whereKey($order->id)->lockForUpdate()->first();

                if (! $locked->canTransitionTo($status)) {
                    throw new Exception('Order status changed in another request.');
                }

                if ($status === 'cancelled') {
                    $this->restock($locked);
                }

                $locked->update(['status' => $status]);
            });
        } catch (Exception $e) {
            report($e);
            return back()->with('error', 'Failed to updated the order status.');
        }

        return back()->with('message', "Order marked {$status}");
    }

    /**
     * Put cancelled stock back. Items whose product was deleted have a null
     * product_id (nullOnDelete on order_items) and are skipped.
     */
    private function restock(Order $order): void {
        $items = $order->orderItems()->whereNotNull('product_id')->get();

        foreach ($items as $item) {
            Product::whereKey($item->product_id)->increment('stock', $item->quantity);
        }
    }
}
