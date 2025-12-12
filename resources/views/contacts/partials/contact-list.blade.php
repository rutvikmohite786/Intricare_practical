@if($contacts->count() > 0)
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
                @foreach($contacts as $contact)
                    <tr>
                        <td>
                            @if($contact->profile_image)
                                <img src="{{ asset('storage/' . $contact->profile_image) }}" alt="Profile" class="profile-img-table">
                            @else
                                <div class="profile-placeholder-table">
                                    {{ strtoupper(substr($contact->name, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $contact->name }}</strong>
                        </td>
                        <td>
                            {{ $contact->email }}
                        </td>
                        <td>
                            @if($contact->phone)
                                {{ $contact->phone }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($contact->gender)
                                <span class="badge badge-custom bg-info text-white">
                                    {{ ucfirst($contact->gender) }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($contact->emails->count() > 1)
                                <small class="text-muted">
                                    {{ $contact->emails->where('is_primary', false)->pluck('email')->implode(', ') }}
                                </small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($contact->phones->count() > 1)
                                <small class="text-muted">
                                    {{ $contact->phones->where('is_primary', false)->pluck('phone')->implode(', ') }}
                                </small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $validCustomFields = $contact->customFields->filter(function($cf) {
                                    return $cf->customFieldDefinition !== null;
                                });
                            @endphp
                            @if($validCustomFields->count() > 0)
                                <div>
                                    @foreach($validCustomFields as $customField)
                                        <span class="custom-field-badge">
                                            <strong>{{ $customField->customFieldDefinition->field_name }}:</strong> {{ $customField->field_value }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td style="white-space: nowrap; overflow: visible;">
                            <div class="d-flex gap-2 justify-content-center" style="flex-wrap: nowrap;">
                                <button class="btn btn-sm btn-primary" onclick="editContact({{ $contact->id }})" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteContact({{ $contact->id }})" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <button class="btn btn-sm btn-warning" onclick="initiateMerge({{ $contact->id }})" title="Merge">
                                    <i class="fas fa-code-branch"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="empty-state">
        <i class="fas fa-inbox"></i>
        <h4>No contacts found</h4>
        <p>Start by adding your first contact</p>
        <button class="btn btn-success mt-3" onclick="openAddModal()">
            <i class="fas fa-plus-circle"></i> Add Contact
        </button>
    </div>
@endif
