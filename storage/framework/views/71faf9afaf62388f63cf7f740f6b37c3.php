<?php if($contacts->count() > 0): ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th style="width: 60px;">Photo</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Gender</th>
                    <th>Additional Emails</th>
                    <th>Additional Phones</th>
                    <th>Custom Fields</th>
                    <th style="width: 250px; min-width: 250px;" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $contacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <?php if($contact->profile_image): ?>
                                <img src="<?php echo e(asset('storage/' . $contact->profile_image)); ?>" alt="Profile" class="profile-img-table">
                            <?php else: ?>
                                <div class="profile-placeholder-table">
                                    <?php echo e(strtoupper(substr($contact->name, 0, 1))); ?>

                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?php echo e($contact->name); ?></strong>
                        </td>
                        <td>
                            <?php echo e($contact->email); ?>

                        </td>
                        <td>
                            <?php if($contact->phone): ?>
                                <?php echo e($contact->phone); ?>

                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($contact->gender): ?>
                                <span class="badge badge-custom bg-info text-white">
                                    <?php echo e(ucfirst($contact->gender)); ?>

                                </span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($contact->emails->count() > 1): ?>
                                <small class="text-muted">
                                    <?php echo e($contact->emails->where('is_primary', false)->pluck('email')->implode(', ')); ?>

                                </small>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($contact->phones->count() > 1): ?>
                                <small class="text-muted">
                                    <?php echo e($contact->phones->where('is_primary', false)->pluck('phone')->implode(', ')); ?>

                                </small>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                                $validCustomFields = $contact->customFields->filter(function($cf) {
                                    return $cf->customFieldDefinition !== null;
                                });
                            ?>
                            <?php if($validCustomFields->count() > 0): ?>
                                <div>
                                    <?php $__currentLoopData = $validCustomFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customField): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="custom-field-badge">
                                            <strong><?php echo e($customField->customFieldDefinition->field_name); ?>:</strong> <?php echo e($customField->field_value); ?>

                                        </span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td style="white-space: nowrap; overflow: visible;">
                            <div class="d-flex gap-2 justify-content-center" style="flex-wrap: nowrap;">
                                <button class="btn btn-sm btn-primary" onclick="editContact(<?php echo e($contact->id); ?>)" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteContact(<?php echo e($contact->id); ?>)" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <button class="btn btn-sm btn-warning" onclick="initiateMerge(<?php echo e($contact->id); ?>)" title="Merge">
                                    <i class="fas fa-code-branch"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="empty-state">
        <i class="fas fa-inbox"></i>
        <h4>No contacts found</h4>
        <p>Start by adding your first contact</p>
        <button class="btn btn-success mt-3" onclick="openAddModal()">
            <i class="fas fa-plus-circle"></i> Add Contact
        </button>
    </div>
<?php endif; ?>
<?php /**PATH C:\wamp64\www\interia\resources\views/contacts/partials/contact-list.blade.php ENDPATH**/ ?>