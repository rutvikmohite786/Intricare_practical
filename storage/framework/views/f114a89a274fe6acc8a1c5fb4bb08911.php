

<?php $__env->startSection('title', 'Contacts Management'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .filter-card h5 {
        color: var(--dark-color);
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 2px solid #e5e7eb;
        padding: 10px 15px;
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .btn {
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        box-shadow: 0 4px 6px rgba(99, 102, 241, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(99, 102, 241, 0.4);
    }

    .btn-success {
        background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
        box-shadow: 0 4px 6px rgba(16, 185, 129, 0.3);
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(16, 185, 129, 0.4);
    }

    .btn-info {
        background: linear-gradient(135deg, var(--info-color) 0%, #2563eb 100%);
        box-shadow: 0 4px 6px rgba(59, 130, 246, 0.3);
    }

    .btn-info:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(59, 130, 246, 0.4);
    }

    .btn-danger {
        background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
        box-shadow: 0 4px 6px rgba(239, 68, 68, 0.3);
    }

    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(239, 68, 68, 0.4);
    }

    .btn-warning {
        background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
        box-shadow: 0 4px 6px rgba(245, 158, 11, 0.3);
        color: white;
    }

    .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(245, 158, 11, 0.4);
        color: white;
    }

    .btn-outline-secondary {
        border: 2px solid #6b7280;
        color: #6b7280;
        background: white;
    }

    .btn-outline-secondary:hover {
        background: #6b7280;
        color: white;
        transform: translateY(-2px);
    }

    .table-responsive {
        border-radius: 12px;
        overflow: hidden;
    }

    .custom-field-badge {
        display: inline-block;
        padding: 4px 8px;
        margin: 2px 2px 2px 0;
        background: linear-gradient(135deg, #e0e7ff 0%, #ddd6fe 100%);
        border-radius: 12px;
        font-size: 0.75rem;
        color: var(--dark-color);
        border: 1px solid #c7d2fe;
    }

    .custom-field-badge strong {
        color: var(--primary-dark);
        font-weight: 600;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #9ca3af;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.5;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="filter-card">
    <h5><i class="fas fa-filter"></i> Search & Filter</h5>
    <div class="row g-3">
        <div class="col-md-3">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="fas fa-user text-primary"></i></span>
                <input type="text" id="filter-name" class="form-control" placeholder="Search by Name">
            </div>
        </div>
        <div class="col-md-3">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="fas fa-envelope text-primary"></i></span>
                <input type="text" id="filter-email" class="form-control" placeholder="Search by Email">
            </div>
        </div>
        <div class="col-md-3">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="fas fa-venus-mars text-primary"></i></span>
                <select id="filter-gender" class="form-select">
                    <option value="">All Genders</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="d-flex gap-2">
                <button class="btn btn-primary flex-fill" onclick="applyFilters()">
                    <i class="fas fa-search"></i> Apply
                </button>
                <button class="btn btn-outline-secondary" onclick="clearFilters()" title="Clear Filters">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between mb-4 flex-wrap gap-3">
    <button class="btn btn-success" onclick="openAddModal()">
        <i class="fas fa-plus-circle"></i> Add New Contact
    </button>
    <button class="btn btn-info" onclick="openCustomFieldModal()">
        <i class="fas fa-cog"></i> Manage Custom Fields
    </button>
</div>

<div id="alert-container"></div>

<div class="content-card">
    <div id="contacts-container">
        <?php echo $__env->make('contacts.partials.contact-list', ['contacts' => $contacts], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('modals'); ?>
<?php echo $__env->make('contacts.partials.contact-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('contacts.partials.merge-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('contacts.partials.custom-field-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    let customFieldDefinitions = <?php echo json_encode($customFieldDefinitions ?? [], 15, 512) ?>;
</script>
<script src="<?php echo e(asset('js/validation.js')); ?>"></script>
<script src="<?php echo e(asset('js/contacts.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\interia\resources\views/contacts/index.blade.php ENDPATH**/ ?>