$(document).ready(function() {
    $.validator.setDefaults({
        errorClass: 'text-danger',
        errorElement: 'span',
        highlight: function(element) {
            $(element).addClass('is-invalid').removeClass('is-valid');
            $(element).closest('.form-control, .form-select').addClass('is-invalid');
        },
        unhighlight: function(element) {
            $(element).removeClass('is-invalid').addClass('is-valid');
            $(element).closest('.form-control, .form-select').removeClass('is-invalid').addClass('is-valid');
        },
        errorPlacement: function(error, element) {
            if (element.parent('.input-group').length) {
                error.insertAfter(element.parent('.input-group'));
            } else {
                error.insertAfter(element);
            }
        }
    });

    $.validator.addMethod('pattern', function(value, element, param) {
        if (!value) return true;
        if (typeof param === 'function') {
            param = param.call(this, element);
        }
        if (param instanceof RegExp) {
            return this.optional(element) || param.test(value);
        }
        return true;
    }, 'Please enter a valid value.');

    $('#contactForm').validate({
        ignore: [],
        rules: {
            name: {
                required: true,
                minlength: 2,
                maxlength: 255
            },
            email: {
                required: true,
                email: true,
                maxlength: 255
            },
            phone: {
                pattern: function() {
                    return /^[\d\s\-\+\(\)]*$/;
                },
                digitsOnly: function() {
                    return /^\d{10}$/;
                }
            },
            gender: {
                required: false
            },
            profile_image: {
                required: false,
                extension: 'jpg|jpeg|png|gif|webp',
                filesize: 2048,
                imageType: true
            },
            additional_file: {
                required: false,
                filesize: 5120,
                fileType: true
            }
        },
        messages: {
            name: {
                required: 'Please enter the contact name',
                minlength: 'Name must be at least 2 characters long',
                maxlength: 'Name cannot exceed 255 characters'
            },
            email: {
                required: 'Please enter an email address',
                email: 'Please enter a valid email address',
                maxlength: 'Email cannot exceed 255 characters'
            },
            phone: {
                pattern: 'Phone number can only contain digits, spaces, dashes, plus signs, and parentheses',
                digitsOnly: 'Phone number must be exactly 10 digits (excluding spaces and special characters)'
            },
            profile_image: {
                extension: 'Please upload a valid image file (jpg, jpeg, png, gif, webp)',
                filesize: 'Image size must be less than 2MB',
                imageType: 'Please upload a valid image file (jpg, jpeg, png, gif, webp)'
            },
            additional_file: {
                filesize: 'File size must be less than 5MB',
                fileType: 'Please upload a valid file'
            }
        },
        invalidHandler: function(event, validator) {
        }
    });

    $('#customFieldForm').validate({
        rules: {
            field_name: {
                required: true,
                minlength: 2,
                maxlength: 255,
                pattern: function() {
                    return /^[a-zA-Z0-9_\s]+$/;
                }
            },
            field_type: {
                required: true
            },
            field_options: {
                required: function(element) {
                    return $('#field_type').val() === 'select';
                }
            }
        },
        messages: {
            field_name: {
                required: 'Please enter a field name',
                minlength: 'Field name must be at least 2 characters long',
                maxlength: 'Field name cannot exceed 255 characters',
                pattern: 'Field name can only contain letters, numbers, spaces, and underscores'
            },
            field_type: {
                required: 'Please select a field type'
            },
            field_options: {
                required: 'Please enter options for select field type (comma-separated)'
            }
        },
        submitHandler: function(form) {
            return true;
        }
    });

    $.validator.addMethod('extension', function(value, element, param) {
        if (!value) return true;
        param = typeof param === 'string' ? param.replace(/,/g, '|') : param;
        return this.optional(element) || value.match(new RegExp('\\.(' + param + ')$', 'i'));
    }, 'Please enter a value with a valid extension.');

    $.validator.addMethod('filesize', function(value, element, param) {
        if (!element.files || !element.files[0]) return true;
        return this.optional(element) || (element.files[0].size / 1024 / 1024) <= param;
    }, 'File size must be less than {0}MB');

    $.validator.addMethod('digitsOnly', function(value, element, param) {
        if (!value) return true;
        if (typeof param === 'function') {
            param = param.call(this, element);
        }
        if (param instanceof RegExp) {
            const cleaned = value.replace(/[\s\-\+\(\)]/g, '');
            return this.optional(element) || param.test(cleaned);
        }
        return true;
    }, 'Please enter exactly 10 digits');

    $.validator.addMethod('imageType', function(value, element) {
        if (!element.files || !element.files[0]) return true;
        const file = element.files[0];
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        return this.optional(element) || validTypes.includes(file.type);
    }, 'Please upload a valid image file (jpg, jpeg, png, gif, webp)');

    $.validator.addMethod('fileType', function(value, element) {
        if (!element.files || !element.files[0]) return true;
        const file = element.files[0];
        const invalidTypes = ['application/x-msdownload', 'application/x-sh', 'application/x-bat'];
        return this.optional(element) || !invalidTypes.includes(file.type);
    }, 'This file type is not allowed');

    $('#field_type').on('change', function() {
        const fieldType = $(this).val();
        const optionsField = $('#field_options');
        const optionsContainer = $('#field_options_container');
        
        if (fieldType === 'select') {
            optionsField.prop('required', true);
            optionsContainer.show();
        } else {
            optionsField.prop('required', false);
            optionsContainer.hide();
        }
        
        if ($('#customFieldForm').valid()) {
            $('#customFieldForm').validate().element(optionsField);
        }
    });

    $('#field_options_container').hide();
});

