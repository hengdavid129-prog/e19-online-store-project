@extends('layouts.shop.master')

@section('title', 'My Addresses')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h4 class="mb-0">My Addresses</h4>
        <button class="btn btn-primary rounded-3" data-bs-toggle="modal" data-bs-target="#createAddressModal">
            <i class="fa-solid fa-plus me-1"></i> Add address
        </button>
    </div>

    <div class="row">
        @forelse ($addresses as $address)
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0">
                                {{ $address->address_type ?? 'Address' }}
                                @if ($address->is_default)
                                    <span class="badge text-bg-primary ms-1">Default</span>
                                @endif
                            </h6>
                            <div class="text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-success"
                                    data-bs-toggle="modal" data-bs-target="#editAddressModal"
                                    data-id="{{ $address->id }}"
                                    data-name="{{ $address->name }}"
                                    data-phone="{{ $address->phone }}"
                                    data-type="{{ $address->address_type }}"
                                    data-house_no="{{ $address->house_no }}"
                                    data-commune="{{ $address->commune }}"
                                    data-district="{{ $address->district }}"
                                    data-province="{{ $address->province }}"
                                    data-country="{{ $address->country }}"
                                    data-description="{{ $address->description }}"
                                    data-default="{{ $address->is_default ? 1 : 0 }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal" data-bs-target="#deleteAddressModal"
                                    data-id="{{ $address->id }}"
                                    data-label="{{ implode(', ', $address->lines()) }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>

                        <p class="mb-1">{{ $address->name }}</p>
                        <p class="mb-1 text-secondary">{{ $address->phone }}</p>
                        <p class="mb-1 text-secondary">{{ implode(', ', $address->lines()) }}</p>

                        @if ($address->description)
                            <p class="mb-0 text-secondary small mt-2">{{ $address->description }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center my-5">
                    <div class="text-secondary mb-3" style="font-size: 3rem">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <h5>No saved addressed</h5>
                    <p class="text-secondary">Save an address once and checkout gets a lot faster.</p>
                </div>
            </div>
        @endforelse
    </div>

    @include('account.address.modal.create')
    @include('account.address.modal.edit')
    @include('account.address.modal.delete')
@endsection

@section('script')
    @if ($errors->any())
        <script>
            window.addEventListener('DOMContentLoaded', function () {
                const id = @json(old('address_id'))
                const target = id ? 'editAddressModal' : 'createAddressModal';
                new bootstrap.Modal(document.getElementById(target)).show();
            });
        </script>
    @endif
@endsection