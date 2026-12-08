@extends('layouts.shop.master')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card bg-primary rounded-4 pt-3 pb-3 mb-3">
                <div class="row p-0">
                    <div class="col-md-6">
                        <div class="card-body">
                           <h3 class="card-title text-white">Good things, Simple prices</h3>
                           <p class="card-text text-white text-opacity-75">Order today, delivered to your door, Pay by cash on delivery.</p>
                           <button id="shoppingBtn" class="btn btn-light rounded-3">Start Shopping</button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <img src="" class="img-fluid rounded-3">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <h4 id="category" class="mb-3 mt-3">Categories</h4>
            <div class="d-flex justify-content-start align-items-center gap-2 flex-wrap">
                <a href="{{ route('shop', array_filter(['search' => $search])) }}" class="btn border border-opacity-50 rounded-4 px-3 py-2 {{ filled($categoryId) ? 'btn-light border-secondary bg-white' : 'btn-primary border-primary text-white' }}">All</a>
                @foreach ($categories as $category)
                    @php
                        $isActive = (string) $categoryId === (string) $category->id
                    @endphp
                    <a href="{{ route('shop', array_filter(['category' => $category->id, 'search' => $search])) }}" class="btn border border-opacity-50 rounded-4 px-3 py-2 {{ $isActive ? 'btn-primary border-primary text-white' : 'btn-light border-secondary bg-white' }}">{{ $category->name }}</a>
                @endforeach
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="fw-bold fs-5">Popular right now</div>
                <a class="link-primary text-decoration-none" role="button">See all</a>
            </div>
        </div>
    </div>
    <div class="row">
        @forelse ($products as $product)
        <div class="col-md-2 gy-4">
                    <a href="{{ route('shop.show', ['product' => $product]) }}" class="d-block text-decoration-none text-reset product-link">
                        <x-shop.product-card
                            :image="$product->productImages->first()?->path"
                            :title="$product->name"
                            :price="$product->price">
                        </x-shop.product-card>
                    </a>
                </div>
        @empty
            <p class="text-center">Do not have products yet.</p>
        @endforelse
        {{ $products->links() }}
    </div>
    <div class="row">
        <div class="col-md-4 mt-5">
            <div class="card rounded-4 card-bottom-page">
                <div class="row">
                    <div class="col-md-3">
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center rounded-4" style="font-size: 1.5rem;">
                            <span class="text-primary p-2 rounded-4" style="background-color: rgb(218, 218, 245)">
                                <i class="fa-solid fa-truck"></i>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="card-body">
                           <h5 class="card-title">Fast delivery</h5>
                           <p class="card-text">Nex day in Phnom Penh</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mt-5">
            <div class="card rounded-4 card-bottom-page">
                <div class="row">
                    <div class="col-md-3">
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center rounded-4" style="font-size: 1.5rem;">
                            <span class="text-primary p-2 rounded-4" style="background-color: rgb(218, 218, 245)">
                                <i class="fa-solid fa-arrow-rotate-left"></i>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="card-body">
                           <h5 class="card-title">Easy returns</h5>
                           <p class="card-text">Within 7 days</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mt-5">
            <div class="card rounded-4 card-bottom-page">
                <div class="row">
                    <div class="col-md-3">
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center rounded-4" style="font-size: 1.5rem;">
                            <span class="text-primary p-2 rounded-4" style="background-color: rgb(218, 218, 245)">
                                <i class="fa-solid fa-wallet"></i>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="card-body">
                           <h5 class="card-title">Pay when arrive</h5>
                           <p class="card-text">KHQR or cash</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        document.getElementById('shoppingBtn').addEventListener('click', () => {
            document.getElementById('category').scrollIntoView({
                behavior: "smooth", // Animates the scroll
                block: "start", // Aligns the top of the target with the top of the viewport
            })
        })
    </script>
@endpush