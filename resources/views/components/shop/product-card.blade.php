@props([
    'image' => null,
    'title',
    'price',
])
<div class="card">
    @if ($image)
        <img src="{{ asset('storage/' . $image) }}" class="card-img-top" alt="">
    @else
        <div class="product-placeholder" aria-label="Product image not available">
            <i class="fa-solid fa-bag-shopping"></i>
        </div>
    @endif
    <div class="card-body">
        <h6 class="card-title product-title">{{ $title }}</h6>
        <p class="card-text product-text fw-bold">{{ money($price) }}</p>
        <button type="button" class="btn btn-outline-primary w-100">Add to cart</button>
    </div>
</div>