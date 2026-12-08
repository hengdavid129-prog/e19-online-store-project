@extends('layouts.shop.show-master')

@section('title', 'Your cart')

@section('content')
    <h3 class="my-4">Your Cart</h3>

    @forelse ($items as $item)
        @php
            $image = $item->product->productImages->first()?->path;
        @endphp
        <div class="card mb-3">
            <div class="card-body d-flex align-items-center gap-3">
                @if ($image)
                    <img src="{{ asset('storage/' . $image) }}" class="rounded" style="width: 90px; aspect-ratio: 1 / 1; object-fit: cover;" alt="{{ $item->product->name }}">
                @else
                    <div class="product-placeholder rounded" style="width: 90px; font-size: 1.5rem;">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>
                @endif

                <div class="flex-grow-1">
                    <a href="{{ route('shop.show', $item->product) }}" class="text-decoration-none text-reset fw-bold">
                        {{ $item->product->name }}
                    </a>
                    <p class="text-secondary mb-0">{{ money($item->product->price) }} each</p>
                </div>

                <form action="{{ route('cart.update', $item) }}" method="POST" class="d-flex align-items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="number" name="quantity" class="form-control text-center" style="width: 80px;" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}">
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Update</button>
                </form>

                <div class="fw-bold" style="width: 90px; text-align: right;">
                    {{ money($item->quantity * $item->product->price) }}
                </div>

                <form action="{{ route('cart.destroy', $item) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-link text-danger">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <p class="text-secondary">Your cart is empty.</p>
            <a href="{{ route('shop') }}" class="btn btn-primary rounded-3">Start shopping</a>
        </div>
    @endforelse

    @if ($items->isNotEmpty())
        <div class="d-flex justify-content-end align-items-center gap-4 border-top pt-3 mb-5">
            <span class="fs-5">Subtotal</span>
            <span class="fs-4 fw-bold text-primary">{{ money($subtotal) }}</span>
            <a href="{{ route('checkout.create') }}" class="btn btn-primary rounded-3 px-4 py-2">Checkout</a>
        </div>
    @endif
@endsection