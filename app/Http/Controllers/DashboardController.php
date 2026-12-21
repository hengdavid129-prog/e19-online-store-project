<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Statuses whose money is commited. A pending order has not been
     * collected yet and a cancelled one never will be.
     */
    private const EARNING_STATUS = ['paid', 'shipped', 'completed'];
    private const LOW_STOCK_THRESHOLD = 5;
    public function index() {
        return view('admin.dashboard.index', [
            'revenue' => (float) Order::whereIn('status', self::EARNING_STATUS)->sum('total'),
            'orderCount' => Order::count(),
            'pendingCount' => Order::where('status', 'pending')->count(),
            'customerCount' => User::whereHas('role', fn($query) => $query->where('name', 'customer'))->count(),
            'productCount' => Product::where('is_active', true)->count(),
            'statusCounts' => Order::selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
            'recentOrders' => Order::with('user')
                ->withSum('orderItems', 'quantity')
                ->latest('placed_at')
                ->take(5)
                ->get(),
            'lowStock' => Product::where('is_active', true)
                ->where('stock', '<=', self::LOW_STOCK_THRESHOLD)
                ->orderBy('stock')
                ->take(5)
                ->get(),
            'lowStockCount' => Product::where('is_active', true)
                ->where('stock', '<=', self::LOW_STOCK_THRESHOLD)
                ->count(),
        ]);
    }
}
