@extends('layouts.shop.show-master')

@section('title', $order->order_number)

@section('content')
    <div class="d-flex justify-content-center">
        <div class="col-md-8">
            <a href="{{ route('orders.index') }}" class="btn btn-link px-0 mb-3">
                <i class="fa-solid fa-angle-left"></i> Back to my orders
            </a>

            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h4 class="mb-1">{{ $order->order_number }}</h4>
                    <p class="text-secondary mb-0">
                        Placed {{ $order->placed_at?->format('d M Y, H:i') }}
                    </p>
                </div>
                <span class="badge text-bg-{{ $order->statusBadge() }} text-capitalize fs-6">
                    {{ $order->status }}
                </span>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Items</h5>

                    @foreach ($order->orderItems as $item)
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="pe-3">
                                {{ $item->product_name }}
                                <span class="text-secondary">&times; {{ $item->quantity }}</span>
                                @if ($item->product_sku)
                                    <br><span class="text-secondary small">{{ $item->product_sku }}</span>
                                @endif
                            </div>
                            <div class="text-nowrap">{{ money($item->line_total) }}</div>
                        </div>
                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>{{ money($order->subtotal) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery</span>
                        <span>{{ money($order->shipping_fee) }}</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fs-5">Total</span>
                        <span class="fs-4 fw-bold text-primary">{{ money($order->total) }}</span>
                    </div>
                </div>
            </div>

            <div class="card mb-5">
                <div class="card-body">
                    <h5 class="card-title mb-3">Delivery to</h5>
                    <p class="mb-1">{{ $order->shipping_name }}</p>
                    <p class="mb-1">{{ $order->shipping_phone }}</p>
                    <p class="mb-1">
                        {{ $order->shipping_city }}@if ($order->shipping_postal_code), {{ $order->shipping_postal_code }} @endif
                    </p>
                    <p class="mb-0">{{ $order->shipping_country }}</p>
                    @if ($order->notes)
                        <hr>
                        <p class="text-secondary mb-0">{{ $order->notes }}</p> 
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endsection