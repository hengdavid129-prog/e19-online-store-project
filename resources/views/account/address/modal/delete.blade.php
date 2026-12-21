<div class="modal fade" id="deleteAddressModal" tabindex="-1" aria-labelledby="deleteAddressLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="deleteAddressLabel">Delete Address</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <strong id="deleteAddressLabelText"></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteAddressForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script type="module">
        const deleteModal = document.getElementById('deleteAddressModal');
        const deleteForm = document.getElementById('deleteAddressForm');
        const deleteLabel =document.getElementById('deleteAddressLabel');
        const urlTemplate = @json(route('addresses.destroy', ['address' => '__ID__']));

        deleteModal.addEventListener('show.bs.modal', (event) => {
            const btn = event.relatedTarget;
            deleteLabel.textContent = btn.dataset.label;
            deleteForm.action = urlTemplate.replace('__ID__', btn.dataset.id);
        });
    </script>
@endpush