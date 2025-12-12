<div class="modal fade" id="customFieldModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-cog"></i> Manage Custom Fields
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-4">
                    <h6 class="mb-3">
                        <i class="fas fa-plus-circle text-success"></i> Add New Custom Field
                    </h6>
                    <form id="customFieldForm">
                        <div class="mb-3">
                            <label class="form-label">Field Name *</label>
                            <input type="text" class="form-control" id="field_name" name="field_name" placeholder="e.g., Birthday, Company Name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Field Type *</label>
                            <select class="form-select" id="field_type" name="field_type" required>
                                <option value="">Select Field Type</option>
                                <option value="text">Text</option>
                                <option value="textarea">Textarea</option>
                                <option value="number">Number</option>
                                <option value="date">Date</option>
                                <option value="select">Select (Dropdown)</option>
                            </select>
                        </div>
                        <div class="mb-3" id="field_options_container">
                            <label class="form-label">Options (for Select type only)</label>
                            <input type="text" class="form-control" id="field_options" name="field_options" placeholder="Comma-separated values (e.g., Option1, Option2, Option3)">
                            <small class="text-muted">Only required for Select field type</small>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-plus"></i> Add Custom Field
                        </button>
                    </form>
                </div>
                <hr class="my-4">
                <div>
                    <h6 class="mb-3">
                        <i class="fas fa-list text-primary"></i> Existing Custom Fields
                    </h6>
                    <div id="custom-fields-list"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<?php /**PATH C:\wamp64\www\interia\resources\views/contacts/partials/custom-field-modal.blade.php ENDPATH**/ ?>