$(document).ready(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    loadCustomFields();
    setupContactForm();
    setupCustomFieldForm();
    setupMergeModal();
    
    $(document).on('submit', '#contactForm', function(e) {
        e.preventDefault();
        return false;
    });
});

function setupContactForm() {
    $('#contactForm').off('submit').on('submit', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        
        const $form = $(this);
        
        if (!$form.valid()) {
            return false;
        }
        
        const formData = new FormData(this);
        const contactId = $('#contact_id').val();
        const url = contactId ? `/contacts/${contactId}` : '/contacts';
        const method = contactId ? 'PUT' : 'POST';

        formData.append('_method', method);
        
        $('.custom-field-input').each(function() {
            const fieldId = $(this).data('field-id');
            const value = $(this).val();
            if (value) {
                formData.append(`custom_fields[${fieldId}]`, value);
            }
        });

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    $('#contactModal').modal('hide');
                    loadContacts();
                    resetContactForm();
                }
            },
            error: function(xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessages = [];
                    $.each(errors, function(key, value) {
                        errorMessages.push(value[0]);
                    });
                    showAlert('danger', errorMessages.join('<br>'));
                } else {
                    const message = xhr.responseJSON?.message || 'An error occurred';
                    showAlert('danger', message);
                }
            }
        });
        
        return false;
    });
}

function setupCustomFieldForm() {
    $('#customFieldForm').on('submit', function(e) {
        e.preventDefault();
        
        if (!$(this).valid()) {
            return false;
        }
        
        const fieldOptions = $('#field_options').val();
        const optionsJson = fieldOptions ? JSON.stringify(fieldOptions.split(',').map(o => o.trim())) : null;

        $.ajax({
            url: '/custom-fields',
            type: 'POST',
            data: {
                field_name: $('#field_name').val(),
                field_type: $('#field_type').val(),
                field_options: optionsJson
            },
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    loadCustomFields();
                    $('#customFieldForm')[0].reset();
                    $('#field_options_container').hide();
                }
            },
            error: function(xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessages = [];
                    $.each(errors, function(key, value) {
                        errorMessages.push(value[0]);
                    });
                    showAlert('danger', errorMessages.join('<br>'));
                } else {
                    const message = xhr.responseJSON?.message || 'An error occurred';
                    showAlert('danger', message);
                }
            }
        });
    });
}

function setupMergeModal() {
    $('#mergeModal').on('shown.bs.modal', function() {
        loadContactsForMerge();
    });
    
    $('#master_contact_select').select2({
        dropdownParent: $('#mergeModal'),
        placeholder: 'Select a contact...',
        allowClear: true
    });
}

function loadContactsForMerge() {
    $.ajax({
        url: '/contacts/filter',
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success && response.contacts) {
                const secondaryId = $('#secondary_contact_id').val();
                
                $('#master_contact_select').empty();
                $('#master_contact_select').append('<option value="">Select a contact...</option>');
                
                response.contacts.forEach(function(contact) {
                    if (contact.id != secondaryId) {
                        $('#master_contact_select').append(new Option(
                            contact.name + ' (' + contact.email + ')',
                            contact.id,
                            false,
                            false
                        ));
                    }
                });
                
                if ($('#master_contact_select').hasClass('select2-hidden-accessible')) {
                    $('#master_contact_select').select2('destroy');
                }
                
                $('#master_contact_select').select2({
                    dropdownParent: $('#mergeModal'),
                    placeholder: 'Select a contact...',
                    allowClear: true,
                    width: '100%'
                });
            }
        },
        error: function() {
            Swal.fire({
                title: 'Error!',
                text: 'Failed to load contacts',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        }
    });
}

function openAddModal() {
    $('#contactModalTitle').html('<i class="fas fa-user-plus"></i> Add Contact');
    $('#contact_id').val('');
    resetContactForm();
    loadCustomFieldsIntoForm();
    
    $('#contactModal').on('shown.bs.modal', function() {
        $('#contactForm').validate().resetForm();
        $('#contactForm').find('.is-invalid, .is-valid').removeClass('is-invalid is-valid');
    });
    
    $('#contactModal').modal('show');
}

function editContact(id) {
    $.ajax({
        url: `/contacts/${id}`,
        type: 'GET',
        success: function(contact) {
            $('#contactModalTitle').html('<i class="fas fa-user-edit"></i> Edit Contact');
            $('#contact_id').val(contact.id);
            $('#name').val(contact.name);
            $('#email').val(contact.email);
            $('#phone').val(contact.phone || '');
            
            if (contact.gender) {
                $(`input[name="gender"][value="${contact.gender}"]`).prop('checked', true);
            }

            if (contact.profile_image) {
                $('#profile_image_preview').html(`<div class="mt-2"><img src="/storage/${contact.profile_image}" class="img-thumbnail" style="max-width: 150px; border-radius: 10px;"></div>`);
            }

            if (contact.additional_file) {
                $('#additional_file_preview').html(`<div class="mt-2"><a href="/storage/${contact.additional_file}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-file-download"></i> View File</a></div>`);
            }

            loadCustomFieldsIntoForm(contact.custom_fields || contact.customFields || []);
            
            $('#contactModal').on('shown.bs.modal', function() {
                $('#contactForm').validate().resetForm();
                $('#contactForm').find('.is-invalid, .is-valid').removeClass('is-invalid is-valid');
            });
            
            $('#contactModal').modal('show');
        },
        error: function() {
            showAlert('danger', 'Error loading contact');
        }
    });
}

function deleteContact(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/contacts/${id}`,
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonColor: '#10b981',
                            timer: 2000,
                            timerProgressBar: true
                        });
                        loadContacts();
                    }
                },
                error: function(xhr) {
                    const message = xhr.responseJSON?.message || 'An error occurred';
                    Swal.fire({
                        title: 'Error!',
                        text: message,
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                }
            });
        }
    });
}

function initiateMerge(secondaryId) {
    $('#secondary_contact_id').val(secondaryId);
    $('#master_contact_select').val(null).trigger('change');
    $('#merge-preview').html('');
    $('#mergeModal').modal('show');
}

function confirmMerge() {
    const masterId = $('#master_contact_select').val();
    const secondaryId = $('#secondary_contact_id').val();

    if (!masterId) {
        Swal.fire({
            title: 'Error!',
            text: 'Please select a master contact',
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
        return;
    }

    Swal.fire({
        title: 'Merge Contacts?',
        text: "This action cannot be undone! The secondary contact will be merged into the master contact.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f59e0b',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, merge them!',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/contacts/merge',
                type: 'POST',
                data: {
                    master_contact_id: masterId,
                    secondary_contact_id: secondaryId
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: 'Merged!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonColor: '#10b981',
                            timer: 3000,
                            timerProgressBar: true
                        });
                        $('#mergeModal').modal('hide');
                        loadContacts();
                    }
                },
                error: function(xhr) {
                    const message = xhr.responseJSON?.message || 'An error occurred';
                    Swal.fire({
                        title: 'Error!',
                        text: message,
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                }
            });
        }
    });
}

function applyFilters() {
    const filters = {
        name: $('#filter-name').val(),
        email: $('#filter-email').val(),
        gender: $('#filter-gender').val()
    };

    $.ajax({
        url: '/contacts/filter',
        type: 'POST',
        data: filters,
        success: function(response) {
            if (response.success) {
                renderContacts(response.contacts);
            }
        },
        error: function() {
            showAlert('danger', 'Error applying filters');
        }
    });
}

function clearFilters() {
    $('#filter-name').val('');
    $('#filter-email').val('');
    $('#filter-gender').val('');
    loadContacts();
    showAlert('info', 'Filters cleared');
}

function loadContacts() {
    $.ajax({
        url: '/',
        type: 'GET',
        success: function(html) {
            const $html = $(html);
            $('#contacts-container').html($html.find('#contacts-container').html());
        },
        error: function() {
            showAlert('danger', 'Error loading contacts');
        }
    });
}

function renderContacts(contacts) {
    if (contacts.length === 0) {
        $('#contacts-container').html('<div class="empty-state"><i class="fas fa-inbox"></i><h4>No contacts found</h4><p>Try adjusting your filters</p></div>');
        return;
    }

    let html = '<div class="table-responsive"><table class="table table-hover"><thead><tr>';
    html += '<th style="width: 60px;">Photo</th>';
    html += '<th>Name</th>';
    html += '<th>Email</th>';
    html += '<th>Phone</th>';
    html += '<th>Gender</th>';
    html += '<th>Additional Emails</th>';
    html += '<th>Additional Phones</th>';
    html += '<th>Custom Fields</th>';
    html += '<th style="width: 250px; min-width: 250px;" class="text-center">Actions</th>';
    html += '</tr></thead><tbody>';

    contacts.forEach(function(contact) {
        html += '<tr>';
        
        html += '<td>';
        if (contact.profile_image) {
            html += `<img src="/storage/${contact.profile_image}" alt="Profile" class="profile-img-table">`;
        } else {
            html += `<div class="profile-placeholder-table">${contact.name.charAt(0).toUpperCase()}</div>`;
        }
        html += '</td>';
        
        html += `<td><strong>${contact.name}</strong></td>`;
        html += `<td>${contact.email}</td>`;
        
        html += '<td>';
        if (contact.phone) {
            html += contact.phone;
        } else {
            html += '<span class="text-muted">-</span>';
        }
        html += '</td>';
        
        html += '<td>';
        if (contact.gender) {
            html += `<span class="badge badge-custom bg-info text-white">${contact.gender.charAt(0).toUpperCase() + contact.gender.slice(1)}</span>`;
        } else {
            html += '<span class="text-muted">-</span>';
        }
        html += '</td>';
        
        html += '<td>';
        if (contact.emails && contact.emails.length > 1) {
            const additionalEmails = contact.emails.filter(e => !e.is_primary).map(e => e.email).join(', ');
            html += `<small class="text-muted">${additionalEmails}</small>`;
        } else {
            html += '<span class="text-muted">-</span>';
        }
        html += '</td>';
        
        html += '<td>';
        if (contact.phones && contact.phones.length > 1) {
            const additionalPhones = contact.phones.filter(p => !p.is_primary).map(p => p.phone).join(', ');
            html += `<small class="text-muted">${additionalPhones}</small>`;
        } else {
            html += '<span class="text-muted">-</span>';
        }
        html += '</td>';
        
        html += '<td>';
        const customFields = contact.custom_fields || contact.customFields || [];
        const validCustomFields = customFields.filter(function(cf) {
            const def = cf.custom_field_definition || cf.customFieldDefinition;
            return def !== null && def !== undefined;
        });
        if (validCustomFields.length > 0) {
            html += '<div>';
            validCustomFields.forEach(function(cf) {
                const def = cf.custom_field_definition || cf.customFieldDefinition || {};
                const value = cf.field_value || cf.fieldValue || '';
                const fieldName = def.field_name || def.fieldName || 'Unknown Field';
                html += `<span class="custom-field-badge"><strong>${fieldName}:</strong> ${value}</span>`;
            });
            html += '</div>';
        } else {
            html += '<span class="text-muted">-</span>';
        }
        html += '</td>';
        
        html += '<td style="white-space: nowrap; overflow: visible;">';
        html += '<div class="d-flex gap-2 justify-content-center" style="flex-wrap: nowrap;">';
        html += `<button class="btn btn-sm btn-primary" onclick="editContact(${contact.id})" title="Edit"><i class="fas fa-edit"></i></button>`;
        html += `<button class="btn btn-sm btn-danger" onclick="deleteContact(${contact.id})" title="Delete"><i class="fas fa-trash"></i></button>`;
        html += `<button class="btn btn-sm btn-warning" onclick="initiateMerge(${contact.id})" title="Merge"><i class="fas fa-code-branch"></i></button>`;
        html += '</div>';
        html += '</td>';
        
        html += '</tr>';
    });
    
    html += '</tbody></table></div>';
    $('#contacts-container').html(html);
}

function loadCustomFields() {
    $.ajax({
        url: '/custom-fields',
        type: 'GET',
        success: function(customFields) {
            customFieldDefinitions = customFields;
            renderCustomFieldsList(customFields);
        }
    });
}

function renderCustomFieldsList(customFields) {
    let html = '';
    if (customFields.length === 0) {
        html = '<div class="text-center py-4"><i class="fas fa-inbox fa-2x text-muted mb-2"></i><p class="text-muted">No custom fields defined yet.</p></div>';
    } else {
        customFields.forEach(function(field) {
            const typeIcons = {
                'text': 'fa-font',
                'textarea': 'fa-align-left',
                'number': 'fa-hashtag',
                'date': 'fa-calendar',
                'select': 'fa-list'
            };
            const icon = typeIcons[field.field_type] || 'fa-tag';
            html += `<div class="d-flex justify-content-between align-items-center mb-3 p-3 border rounded bg-light">`;
            html += `<div class="d-flex align-items-center gap-3">`;
            html += `<i class="fas ${icon} text-primary fa-lg"></i>`;
            html += `<div>`;
            html += `<strong class="d-block">${field.field_name}</strong>`;
            html += `<small class="text-muted">${field.field_type.charAt(0).toUpperCase() + field.field_type.slice(1)}</small>`;
            html += `</div>`;
            html += `</div>`;
            html += `<button class="btn btn-sm btn-danger" onclick="deleteCustomField(${field.id})"><i class="fas fa-trash"></i> Delete</button>`;
            html += `</div>`;
        });
    }
    $('#custom-fields-list').html(html);
}

function loadCustomFieldsIntoForm(contactCustomFields) {
    if (typeof customFieldDefinitions === 'undefined') {
        customFieldDefinitions = [];
    }
    
    if (!customFieldDefinitions || customFieldDefinitions.length === 0) {
        $('#custom-fields-container').html('');
        return;
    }
    
    let html = '<div class="border-top pt-4 mt-4"><h6 class="mb-3"><i class="fas fa-tags text-primary"></i> Custom Fields</h6>';
    
    customFieldDefinitions.forEach(function(field) {
        let value = '';
        if (contactCustomFields && Array.isArray(contactCustomFields)) {
            const cf = contactCustomFields.find(function(c) {
                const def = c.custom_field_definition || c.customFieldDefinition;
                return def && def.id === field.id;
            });
            if (cf) {
                value = cf.field_value || cf.fieldValue || '';
            }
        }

        html += `<div class="mb-3">`;
        html += `<label class="form-label">${field.field_name}</label>`;
        
        if (field.field_type === 'textarea') {
            html += `<textarea class="form-control custom-field-input" data-field-id="${field.id}" name="custom_fields[${field.id}]">${value}</textarea>`;
        } else if (field.field_type === 'select' && field.field_options && Array.isArray(field.field_options)) {
            html += `<select class="form-control custom-field-input" data-field-id="${field.id}" name="custom_fields[${field.id}]">`;
            html += '<option value="">Select...</option>';
            field.field_options.forEach(function(option) {
                const selected = value === option ? 'selected' : '';
                html += `<option value="${option}" ${selected}>${option}</option>`;
            });
            html += '</select>';
        } else {
            const inputType = field.field_type === 'date' ? 'date' : (field.field_type === 'number' ? 'number' : 'text');
            html += `<input type="${inputType}" class="form-control custom-field-input" data-field-id="${field.id}" name="custom_fields[${field.id}]" value="${value}">`;
        }
        
        html += `</div>`;
    });
    
    html += '</div>';
    $('#custom-fields-container').html(html);
}

function deleteCustomField(id) {
    Swal.fire({
        title: 'Delete Custom Field?',
        text: "This will remove all values for this field. This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/custom-fields/${id}`,
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonColor: '#10b981',
                            timer: 2000,
                            timerProgressBar: true
                        });
                        loadCustomFields();
                    }
                },
                error: function(xhr) {
                    const message = xhr.responseJSON?.message || 'An error occurred';
                    Swal.fire({
                        title: 'Error!',
                        text: message,
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                }
            });
        }
    });
}

function openCustomFieldModal() {
    loadCustomFields();
    $('#customFieldModal').modal('show');
}

function resetContactForm() {
    $('#contactForm')[0].reset();
    $('#contactForm').validate().resetForm();
    $('#contactForm').find('.is-invalid, .is-valid').removeClass('is-invalid is-valid');
    $('#profile_image_preview').html('');
    $('#additional_file_preview').html('');
    $('#custom-fields-container').html('');
}

function showAlert(type, message) {
    const icons = {
        'success': 'fa-check-circle',
        'danger': 'fa-exclamation-circle',
        'warning': 'fa-exclamation-triangle',
        'info': 'fa-info-circle'
    };
    const icon = icons[type] || 'fa-info-circle';
    const alertHtml = `<div class="alert alert-${type} alert-dismissible fade show d-flex align-items-center" role="alert">
        <i class="fas ${icon} me-2"></i>
        <span>${message}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>`;
    
    $('#alert-container').html(alertHtml);
    
    setTimeout(function() {
        $('.alert').fadeOut(function() {
            $(this).remove();
        });
    }, 5000);
}

