<div class="modal fade" id="mergeModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-code-branch"></i> Merge Contacts
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="secondary_contact_id">
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Select the master contact that will retain all data. The secondary contact's data will be merged into it.
                </div>
                
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-star text-warning"></i> Select Master Contact *
                    </label>
                    <select id="master_contact_select" class="form-control" style="width: 100%;">
                        <option value="">Select a contact...</option>
                    </select>
                    <small class="text-muted">The master contact will be preserved with all its data</small>
                </div>

                <div id="merge-preview" class="mt-4"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-warning" onclick="confirmMerge()">
                    <i class="fas fa-check"></i> Confirm Merge
                </button>
            </div>
        </div>
    </div>
</div>

<?php /**PATH C:\wamp64\www\interia\resources\views/contacts/partials/merge-modal.blade.php ENDPATH**/ ?>