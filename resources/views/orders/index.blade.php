@extends('layouts.shop.show-master')

@section('title', 'My Orders')

@section('content')
    <h4 class="my-4">My Orders</h4>

    @forelse ($orders as $order)
        <div class="card mb-3">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="fw-bold">{{ $order->order_number }}</div>
                    <div class="text-secondary small">
                        {{ $order->placed_at?->format('d M Y, H:i') }}
                        &middot; {{ $order->order_items_sum_quantity }} item(s)
                    </div>
                </div>
                <span class="badge text-bg-{{ $order->statusBadge() }} text-capitalize">
                    {{ $order->status }}
                </span>

                <div class="fw-bold text-primary">{{ money($order->total) }}</div>
                
                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary btn-sm rounded-3">
                    View details
                </a>
            </div>
        </div>
    @empty
        <div class="text-center my-5">
            <div class="text-secondary mb-3" style="font-size: 3rem;">
                <i class="fa-solid fa-file-invoice"></i>
            </div>
            <h5>No orders yet</h5>
            <p class="text-secondary">When you place an order it will show up here.</p>
            <a href="{{ route('shop') }}" class="btn btn-primary rounded-3 px-4 py-2">Start shopping</a>
        </div>
    @endforelse

    {{ $orders->links() }}
@endsection