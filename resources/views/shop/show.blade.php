@extends('layouts.shop.show-master')

@section('content')
    @php
        $mainImage = $product->productImages->first()?->path;
    @endphp
    <div class="row">
        <div class="col-md-6 mt-4">
            @if ($mainImage)
                <img class="rounded" src="{{ asset('storage/' . $mainImage) }}" style="width: 95%; height: 80%;" alt="{{ $product->name }}">
            @else
                <div class="product-placeholder rounded" style="width: 95%;" aria-label="Product image not available">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
            @endif
            <div class="d-flex justify-content-start align-items-center gap-2 mt-2">
                @foreach ($product->productImages as $image)
                    <div style="width: 10%; height: 10%;">
                        <img style="aspect-ratio: 1 / 1; width: 100%;" class="rounded" src="{{ asset('storage/' . $image->path) }}" alt="">
                    </div> 
                @endforeach
            </div>
        </div>
        <div class="col-md-6 mt-4">
            <div class="bg-light rounded p-4">
                <h3>{{ $product->name }}</h3>
                <h3 class="text-primary">{{ money($product->price) }}</h3>
                @if ($product->stock > 0)
                    <p>
                        <span style="display: inline-block; width: 12px; height: 12px; background-color: #22c55e; border-radius: 50%;"></span>
                        In stock
                    </p>
                @else
                    <p>
                        <span style="display: inline-block; width: 12px; height: 12px; background-color: #FF0000; border-radius: 50%;"></span>
                        Out of stock
                    </p>
                @endif
                <form action="{{ route('cart.store', $product) }}" method="POST">
                    @csrf
                    <p>Quantity</p>
                    <div class="border border-secondary w-25 rounded opacity-50 mb-4">
                        <div class="input-group w-100">
                            <button class="btn btn-light" type="button" data-qty-step="-1">&minus;</button>
                            <input type="number" name="quantity" class="form-control text-center bg-light" value="1" min="1" max="{{ $product->stock }}" @disabled($product->stock < 1)>
                            <button class="btn btn-light" type="button" data-qty-step="1">&plus;</button>
                        </div>
                    </div>
                    @error('quantity')
                        <p class="text-danger small">{{ $message }}</p>
                    @enderror
                    <button class="btn btn-primary w-100 rounded-4 p-3" type="submit" @disabled($product->stock < 1)>
                        {{ $product->stock > 0 ? 'Add to Cart' : 'Out of stock' }}
                    </button>
                </form>
                <hr class="my-4">
                <p class="fw-bold">About this item</p>
                <p>{{ $product->description }}</p>
                <ul class="list-unstyled d-grid gap-3 mt-4 mb-0">
                    <li><i class="fa-regular fa-truck text-primary"></i>&nbsp;&nbsp;Next-day delivery in Phnom Penh</li>
                    <li><i class="fa-solid fa-arrow-rotate-left text-primary"></i>&nbsp;&nbsp;Free return within 7 days</li>
                    <li><i class="fa-regular fa-credit-card text-primary"></i>&nbsp;&nbsp;cash on delivery</li>
                </ul>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        document.querySelectorAll('[data-qty-step]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = button.parentElement.querySelector('input[name="quantity"]')
                const min = Number(input.min)
                const max = Number(input.max)
                const next = (Number(input.value) || min) + Number(button.dataset.qtyStep)

                input.value = Math.min(Math.max(next, min), max)
            })
        })
    </script>
@endpush

@push('script')
    <script>
        document.querySelectorAll('[data-qty-step]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = button.parentElement.querySelector('input[name="quantity"]')
                const min = Number(input.min)
                const max = Number(input.max)
                const next = (Number(input.value) || min) + Number(button.dataset.qtyStep)

                input.value = Math.min(Math.max(next, min), max)
            })
        })
    </script>
@endpush
