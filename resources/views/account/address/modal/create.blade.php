<div class="modal fade" id="createAddressModal" tabindex="-1" aria-labelledby="createAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="createAddressModalLabel">New Address</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="createAddressForm" action="{{ route('addresses.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ old('name', auth()->user()->firstname . ' ' . auth()->user()->lastname) }}">
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone"
                                name="phone" value="{{ old('phone', auth()->user()->phone) }}">
                            @error('phone')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="address_type" class="form-label">Label <span class="text-secondary">(optional)</span></label>
                            <input type="text" class="form-control @error('address_type') is-invalid @enderror"
                                id="address_type" name="address_type" value="{{ old('address_type') }}"
                                placeholder="example: Home, office">
                            @error('address_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="house_no" class="form-label">House no / Street</label>
                                <input type="text" class="form-control @error('house_no') is-invalid @enderror"
                                id="house_no" name="house_no" value="{{ old('house_no') }}">
                                @error('house_no')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="commune" class="form-label">Commune / Sangkat</label>
                                <input type="text" class="form-control @error('commune') is-invalid @enderror"
                                id="commune" name="commune" value="{{ old('commune') }}">
                                @error('commune')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="district" class="form-label">District / Khan</label>
                                <input type="text" class="form-control @error('district') is-invalid @enderror"
                                id="district" name="district" value="{{ old('district') }}">
                                @error('district')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="province" class="form-label">Province / City</label>
                                <input type="text" class="form-control @error('province') is-invalid @enderror"
                                id="province" name="province" value="{{ old('province') }}">
                                @error('province')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="country" class="form-label">Country</label>
                            <input type="text" class="form-control @error('country') is-invalid @enderror"
                            id="country" name="country" value="{{ old('country') }}">
                            @error('country')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Delivery note <span class="text-secondary">(optional)</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" name="description" 
                                id="description" rows="2" placeholder="example: white gate, next to the pharmacy">{{ old('description') }}</textarea>
                            @error('description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="hidden" name="is_default" value="0">
                            <input class="form-check-input" type="checkbox" name="is_default" id="isDefault" value="1"
                                {{ old('is_default') ? 'checked' : '' }}>
                            <label class="form-check-label" for="isDefault">Use as my default address</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" form="createAddressForm" class="btn btn-primary">Add</button>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script type="module">
        const addressModal = document.getElementById('createAddressModal');
        const addressForm = document.getElementById('createAddressForm');

        addressModal.addEventListener('hidden.bs.modal', () => {
            // reset() restores the HTML defaults, which after a failed submit are the
            // old() values rendered server-side - so blank those fields explicitly
            addressForm.querySelectorAll('input[type="text"], textarea').forEach((el) => {
                el.value = '';
            });
            document.getElementById('isDefault').checked = false;
            addressForm.querySelectorAll('.is-invalid').forEach((el) => {
                el.classList.remove('is-invalid');
            })
            addressForm.querySelectorAll('.text-danger').forEach((el) => el.remove());
        });
    </script>
@endpush