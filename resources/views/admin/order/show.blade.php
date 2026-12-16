@extends('layouts.admin.master')

@section('title', $order->order_number)

@section('content')
    <div class="row mb-3">
        <div class="col-md-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <a href="{{ route('admin.order.index') }}" class="btn btn-link px-0">
                    <i class="fa-solid fa-angle-left"></i> Back to orders
                </a>
                <h4 class="mb-0">{{ $order->order_number }}</h4>
                <span class="text-muted small">
                    Placed {{ $order->placed_at?->format('d M Y, H:i') }}
                </span>
            </div>
            <span class="badge text-bg-{{ $order->statusBadge() }} text-capitalize fs-6">
                {{ $order->status }}
            </span>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Items</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Product</th>
                                <th class="text-center">SKU</th>
                                <th class="text-center">Unit Price</th>
                                <th class="text-center">Qty</th>
                                <th class="text-center">Line Total</th>
                            </tr>
                            @foreach ($order->orderItems as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="text-start">
                                        {{ $item->product_name }}
                                        @unless ($item->product_id)
                                            <br><span class="text-muted small">Product deleted</span>
                                        @endunless
                                    </td>
                                    <td class="text-start">{{ $item->product_sku ?? '-' }}</td>
                                    <td class="text-center">{{ money($item->unit_price) }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-center">{{ money($item->line_total) }}</td>
                                </tr>                                
                            @endforeach
                        </table>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>{{ money($order->subtotal) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery</span>
                        <span>{{ money($order->shipping_fee) }}</span>
                    </div>
                    @if ($order->discount_total > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Discount</span>
                            <span>- {{ money($order->discount_total) }}</span>
                        </div>
                    @endif

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fs-5">Total</span>
                        <span class="fs-4 fw-bold text-primary">{{ money($order->total) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Status</h5>

                    @forelse ($order->nextStatuses() as $next)
                        <form method="POST" action="{{ route('admin.order.status', $order) }}" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $next }}">
                            <button type="submit" class="btn btn-{{ $next === 'cancelled' ? 'outline-danger' : 'primary' }} rounded-3 mb-2 text-capitalize"
                                @if ($next === 'cancelled') onclick="return confirm('Cancel this order? Stock will be returned.')" @endif>
                                Mark {{ $next }}
                            </button>
                        </form>
                    @empty
                        <p class="text-muted mb-0">
                            This order is {{ $order->status }} - no further changes.
                        </p>
                    @endforelse
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Customer</h5>
                    @if ($order->user)
                        <p class="mb-1">{{ $order->user->firstname }} {{ $order->user->lastname }}</p>
                        <p class="mb-1">{{ $order->user->email }}</p>
                        <p class="mb-1">{{ $order->user->phone }}</p>
                    @else
                        <p class="text-muted mb-0">This account has been deleted.</p>
                    @endif
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Delivery to</h5>
                    <p class="mb-1">{{ $order->shipping_name }}</p>
                    <p class="mb-1">{{ $order->shipping_phone }}</p>
                    <p class="mb-1">
                        {{ $order->shipping_city }}@if ($order->shipping_postal_code), {{ $order->shipping_postal_code }}@endif
                    </p>
                    <p class="mb-0">{{ $order->shipping_country }}</p>
                    @if ($order->notes)
                        <hr>
                        <h6 class="text-muted">Notes</h6>
                        <p class="text-secondary mb-0">{{ $order->notes }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    @if (session('message'))
        <script type="module">toast(@json(session('message')))</script>
    @endif
    @if (session('error'))
        <script type="module">toast(@json(session('error')), 'error')</script>
    @endif
@endsection
