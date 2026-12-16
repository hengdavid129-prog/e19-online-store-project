@extends('layouts.admin.master')

@section('title', 'Orders')

@section('style')
    <style>
        .btn-action {
            color: white;
            padding: 0.5rem;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border-radius: 0.3rem;
            transition: opacity 0.05s ease, transform 0.08s ease;
            border: none;
        }

        .btn-action:hover {
            opacity: 0.9;
            transform: scale(1.02)
        }
    </style>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 mb-3">
            <form method="GET" action="{{ route('admin.order.index') }}" class="d-flex gap-2 flex-wrap">
                <input type="search" name="search" value="{{ $search }}" class="form-control" style="width: 25rem;"
                    placeholder="Search order no, name, phone or email...">

                <select name="status" class="form-select" style="width: 10rem;">
                    <option value="">All Status</option>
                    @foreach (App\Models\Order::STATUSES as $option)
                        <option value="{{ $option }}" @selected($status === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-outline-primary">
                    <i class="fas fa-search"></i>
                </button>

                @if ($search !== '' || $status)
                    <a href="{{ route('admin.order.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle text-nowrap">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Order</th>
                        <th class="text-center">Customer</th>
                        <th class="text-center">Items</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Placed</th>
                        <th class="text-center">Action</th>
                    </tr>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="text-center">{{ $orders->firstItem() + $loop->index }}</td>
                            <td class="text-start">{{ $order->order_number }}</td>
                            <td class="text-start">
                                {{ $order->shipping_name }}
                                <br><span class="text-muted small">{{ $order->user?->email ?? 'Deleted user' }}</span>
                            </td>
                            <td class="text-center">{{ $order->order_items_sum_quantity }}</td>
                            <td class="text-center">{{ money($order->total) }}</td>
                            <td class="text-center">
                                <span class="badge text-bg-{{ $order->statusBadge() }} text-capitalize">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="text-center">{{ $order->placed_at?->format('Y-m-d H:i') }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.order.show', $order) }}" class="bg-primary btn-action text-decoration-none">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                @if ($search !== '' || $status)
                                    No orders match your seearch.
                                @else
                                    No Order Yet.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </table>
            </div>
            @if ($orders->hasPages())
                {{ $orders->links() }}
            @endif
        </div>
    </div>
@endsection