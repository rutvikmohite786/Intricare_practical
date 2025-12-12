<div class="modal fade" id="contactModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="contactModalTitle">
                    <i class="fas fa-user-plus"></i> Add Contact
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="contactForm" enctype="multipart/form-data" novalidate>
                <div class="modal-body">
                    <input type="hidden" id="contact_id" name="contact_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-user text-primary"></i> Name *</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter full name">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-envelope text-primary"></i> Email *</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="example@email.com">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-phone text-primary"></i> Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" placeholder="+1 234 567 8900">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-venus-mars text-primary"></i> Gender</label>
                            <div class="d-flex gap-3 mt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="gender_male" value="male">
                                    <label class="form-check-label" for="gender_male">Male</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="gender_female" value="female">
                                    <label class="form-check-label" for="gender_female">Female</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="gender_other" value="other">
                                    <label class="form-check-label" for="gender_other">Other</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-image text-primary"></i> Profile Image</label>
                            <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*">
                            <small class="text-muted">Max size: 2MB</small>
                            <div id="profile_image_preview" class="mt-3"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-file text-primary"></i> Additional File</label>
                            <input type="file" class="form-control" id="additional_file" name="additional_file">
                            <small class="text-muted">Max size: 5MB</small>
                            <div id="additional_file_preview" class="mt-3"></div>
                        </div>
                    </div>

                    <div id="custom-fields-container"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Close
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Contact
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php /**PATH C:\wamp64\www\interia\resources\views/contacts/partials/contact-modal.blade.php ENDPATH**/ ?>