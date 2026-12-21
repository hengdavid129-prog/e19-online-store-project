<div class="modal fade" id="editAddressModal" tabindex="-1" aria-labelledby="editAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="editAddressModalLabel">Update Address</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editAddressForm" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="address_id" id="edit_address_id" value="{{ old('address_id') }}">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_name" class="form-label">Full name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                id="edit_name" name="name" value="{{ old('name') }}">
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_phone" class="form-label">Phone</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                id="edit_phone" name="phone" value="{{ old('phone') }}">
                            @error('phone')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="edit_address_type" class="form-label">Label <span class="text-secondary">(optional)</span></label>
                            <input type="text" class="form-control @error('address_type') is-invalid @enderror"
                                id="edit_address_type" name="address_type" value="{{ old('address_type') }}"
                                placeholder="example: Home, office">
                            @error('address_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_house_no" class="form-label">House no / Street</label>
                                <input type="text" class="form-control @error('house_no') is-invalid @enderror"
                                id="edit_house_no" name="house_no" value="{{ old('house_no') }}">
                                @error('house_no')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_commune" class="form-label">Commune / Sangkat</label>
                                <input type="text" class="form-control @error('commune') is-invalid @enderror"
                                id="edit_commune" name="commune" value="{{ old('commune') }}">
                                @error('commune')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_district" class="form-label">District / Khan</label>
                                <input type="text" class="form-control @error('district') is-invalid @enderror"
                                id="edit_district" name="district" value="{{ old('district') }}">
                                @error('district')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_province" class="form-label">Province / City</label>
                                <input type="text" class="form-control @error('province') is-invalid @enderror"
                                id="edit_province" name="province" value="{{ old('province') }}">
                                @error('province')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="edit_country" class="form-label">Country</label>
                            <input type="text" class="form-control @error('country') is-invalid @enderror"
                            id="edit_country" name="country" value="{{ old('country') }}">
                            @error('country')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="edit_description" class="form-label">Delivery note <span class="text-secondary">(optional)</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" name="description" 
                                id="edit_description" rows="2" placeholder="example: white gate, next to the pharmacy">{{ old('description') }}</textarea>
                            @error('description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="hidden" name="is_default" value="0">
                            <input class="form-check-input" type="checkbox" name="is_default" id="edit_isDefault" 
                                value="1" {{ old('is_default') ? 'checked' : '' }}>
                            <label class="form-check-label" for="edit_isDefault">Use as my default address</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" form="editAddressForm" class="btn btn-primary">Update</button>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script type="module">
        const editModal = document.getElementById('editAddressModal');
        const editForm = document.getElementById('editAddressForm');
        const editId = document.getElementById('edit_address_id');
        const urlTemplate = @json(route('addresses.update', ['address' => '__ID__']));

        const setAction = (id) => {
            editForm.action = urlTemplate.replace('__ID__', id);
        }

        editModal.addEventListener('show.bs.modal', (event) => {
            const btn = event.relatedTarget;
            if (!btn) return;

            editId.value = btn.dataset.id;
            setAction(btn.dataset.id);

            document.getElementById('edit_name').value = btn.dataset.name;
            document.getElementById('edit_phone').value =btn.dataset.phone;
            document.getElementById('edit_address_type').value =btn.dataset.type ?? '';
            document.getElementById('edit_house_no').value = btn.dataset.house_no;
            document.getElementById('edit_commune').value = btn.dataset.commune;
            document.getElementById('edit_district').value = btn.dataset.district;
            document.getElementById('edit_province').value = btn.dataset.province;
            document.getElementById('edit_country').value = btn.dataset.country;
            document.getElementById('edit_description').value = btn.dataset.description ?? '';
            document.getElementById('edit_isDefault').checked = btn.dataset.default === '1';
        });

        if (editId.value) setAction(editId.value);

        editModal.addEventListener('hidden.bs.modal', () => {
            editForm.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
            editForm.querySelectorAll('.text-danger').forEach((el) => el.remove());
        })
    </script>
@endpush