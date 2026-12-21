@extends('layouts.shop.show-master')

@section('title', 'Checkout')

@section('content')
    <h3 class="my-4">Checkout</h3>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-7">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Delivery details</h5>

                        <div class="mb-3">
                            <label for="shipping_name" class="form-label">Full name</label>
                            <input type="text" id="shipping_name" name="shipping_name"
                                class="form-control @error('shipping_name') is-invalid @enderror"
                                value="{{ old('shipping_name', auth()->user()->firstname . ' ' . auth()->user()->lastname) }}">
                            @error('shipping_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if ($addresses->isNotEmpty())
                            <div class="mb-3">
                                <label for="saved_address" class="form-label">Use a saved address</label>
                                <select id="saved_address" class="form-select">
                                    <option value="">Enter a new address</option>
                                    @foreach ($addresses as $address)
                                        <option value="{{ $address->id }}"
                                            data-name="{{ $address->name }}"
                                            data-phone="{{ $address->phone }}"
                                            data-house_no="{{$address->house_no}}"
                                            data-commune="{{ $address->commune }}"
                                            data-district="{{ $address->district }}"
                                            data-province="{{ $address->province }}"
                                            data-country="{{ $address->country }}"
                                            @selected($address->is_default)>
                                            {{ $address->address_type ?? 'Address' }} - {{ implode(', ', $address->lines()) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="shipping_house_no" class="form-label">House no / Street</label>
                                <input type="text" id="shipping_house_no" name="shipping_house_no"
                                    class="form-control @error('shipping_house_no') is-invalid @enderror"
                                    value="{{ old('shipping_house_no') }}">
                                @error('shipping_house_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="shipping_commune" class="form-label">Commune / Sangkat</label>
                                <input type="text" id="shipping_commune" name="shipping_commune"
                                    class="form-control @error('shipping_commune') is-invalid @enderror"
                                    value="{{ old('shipping_commune') }}">
                                @error('shipping_commune')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="shipping_district" class="form-label">District / Khan</label>
                                <input type="text" id="shipping_district" name="shipping_district"
                                    class="form-control @error('shipping_district') is-invalid @enderror"
                                    value="{{ old('shipping_district') }}">
                                @error('shipping_district')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="shipping_province" class="form-label">Province / City</label>
                                <input type="text" id="shipping_province" name="shipping_province"
                                    class="form-control @error('shipping_province') is-invalid  @enderror"
                                    value="{{ old('shipping_province') }}">
                                @error('shipping_province')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="shipping_phone" class="form-label">Phone</label>
                            <input type="text" id="shipping_phone" name="shipping_phone"
                                class="form-control @error('shipping_phone') is-invalid @enderror"
                                value="{{ old('shipping_phone', auth()->user()->phone) }}">
                            @error('shipping_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="shipping_postal_code" class="form-label">
                                    Postal code <span class="text-secondary">(Optional)</span>
                                </label>
                                <input type="text" id="shipping_postal_code" name="shipping_postal_code"
                                    class="form-control @error('shipping_postal_code') is-invalid @enderror"
                                    value="{{ old('shipping_postal_code') }}">
                                @error('shipping_postal_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="shipping_country" class="form-label">Country</label>
                            <input type="text" id="shipping_country" name="shipping_country"
                                class="form-control @error('shipping_country') is-invalid @enderror"
                                value="{{ old('shipping_country', 'Cambodia') }}">
                            @error('shipping_country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-0">
                            <label for="notes" class="form-label">
                                Delivery notes <span class="text-secondary">(optional)</span>
                            </label>
                            <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Payment</h5>
                        <p class="mb-0">
                            <i class="fa-regular fa-credit-card text-primary"></i>&nbsp;&nbsp;Cash on delivery
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Your order</h5>

                        @foreach ($items as $item)
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="pe-3">
                                    {{ $item->product->name }}
                                    <span class="text-secondary">&times; {{ $item->quantity }}</span>
                                </div>
                                <div class="text-nowrap">{{ money($item->quantity * $item->product->price) }}</div>
                            </div>
                        @endforeach

                        <hr>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>{{ money($subtotal) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Delivery</span>
                            <span>{{ money($shippingFee) }}</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fs-5">Total</span>
                            <span class="fs-4 fw-bold text-primary">{{ money($total) }}</span>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-4 p-3">Place order</button>
                        <a href="{{ route('cart.index') }}" class="btn btn-link w-100 mt-2">Back to cart</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('script')
    <script type="module">
        const picker = document.getElementById('saved_address');

        if (picker) {
            const fill = () => {
                const chosen = picker.selectedOptions[0];

                if (! chosen.value) {
                    return;
                }

                for (const [key, value] of Object.entries(chosen.dataset)) {
                    const field = document.getElementById(`shipping_${key}`);
                    if (field) field.value = value;
                }
            };

            picker.addEventListener('change', fill);

            // Prefill from the default address on first load, but never clobber
            // values the user is correcting after a validation failure
            @if (! $errors->any())
                fill();
            @endif
        }
    </script>
@endpush