@extends('layouts.admin.master')

@section('title', 'Dashboard')

@section('style')
    <style>
        .stat-card .stat-icon {
            width: 3rem;
            height: 3rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.75rem;
            font-size: 1.25rem;
        }

        .stat-card .stat-value {
            font-size: 1.5rem;
            font-weight: 600;
            line-height: 1.2;
        }
    </style>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon bg-success-subtle text-success">
                        <i class="fa-solid fa-dollar-sign"></i>
                    </span>
                    <div>
                        <div class="text-muted small">Revenue</div>
                        <div class="stat-value">{{ money($revenue) }}</div>
                        <div class="text-muted small">paid, shipping &amp; completed</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon bg-primary-subtle text-primary">
                        <i class="fa-solid fa-receipt"></i>
                    </span>
                    <div>
                        <div class="text-muted small">Orders</div>
                        <div class="stat-value">{{ $orderCount }}</div>
                        <div class="text-muted small">{{ $pendingCount }} awaiting action</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon bg-info-subtle text-info">
                        <i class="fa-solid fa-users"></i>
                    </span>
                    <div>
                        <div class="text-muted small">Customers</div>
                        <div class="stat-value">{{ $customerCount }}</div>
                        <div class="text-muted small">registerd account</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Active products</div>
                        <div class="stat-value">{{ $productCount }}</div>
                        <div class="text-muted small">{{ $lowStockCount }} low on stock</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body d-flex flex-wrap gap-3">
            @foreach (App\Models\Order::STATUSES as $status)
                <a href="{{ route('admin.order.index', ['status' => $status]) }}"
                    class="text-decoration-none">
                    <span class="badge text-bg-secondary text-capitalize">{{ $status }}</span>
                    <span class="fw-bold ms-1">{{ $statusCounts[$status] ?? 0 }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Recent orders</h5>
                        <a href="{{ route('admin.order.index') }}" class="btn btn-sm btn-outline-primary">View all</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle text-nowrap mb-0">
                            <tr>
                                <th class="text-center">Order</th>
                                <th class="text-center">Customer</th>
                                <th class="text-center">Items</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Status</th>
                            </tr>
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td class="text-start">
                                        <a href="{{ route('admin.order.show', $order) }}">{{ $order->order_number }}</a>
                                    </td>
                                    <td class="text-start">{{ $order->shipping_name }}</td>
                                    <td class="text-center">{{ $order->order_items_sum_quantity }}</td>
                                    <td class="text-center">{{ money($order->total) }}</td>
                                    <td class="text-center">
                                        <span class="badge text-bg-{{ $order->statusBadge() }} text-capitalize">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No orders yet.</td>
                                </tr>
                            @endforelse
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Low stock</h5>
                        <a href="{{ route('admin.product.index') }}" class="btn btn-sm btn-outline-primary">Products</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <tr>
                                <th class="text-start">Product</th>
                                <th class="text-start">SKU</th>
                                <th class="text-center">Stock</th>
                            </tr>
                            @forelse ($lowStock as $product)
                                <tr>
                                    <td class="text-start">{{ $product->name }}</td>
                                    <td class="text-start">{{ $product->sku }}</td>
                                    <td class="text-center">
                                        <span class="badge text-bg-{{ $product->stock > 0 ? 'warning' : 'danger' }}">
                                            {{ $product->stock }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">Stock levels are healthy.</td>
                                </tr>
                            @endforelse
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection