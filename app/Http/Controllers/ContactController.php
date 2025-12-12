<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\CustomFieldDefinition;
use App\Models\ContactEmail;
use App\Models\ContactPhone;
use App\Models\ContactCustomField;
use App\Models\ContactMerge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::where('is_merged', false)
            ->with(['customFields.customFieldDefinition', 'emails', 'phones'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        $customFieldDefinitions = CustomFieldDefinition::where('is_active', true)->get();
        
        return view('contacts.index', compact('contacts', 'customFieldDefinitions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female,other',
            'profile_image' => 'nullable|image|max:2048',
            'additional_file' => 'nullable|file|max:5120',
        ]);

        DB::beginTransaction();
        try {
            $contact = new Contact();
            $contact->name = $validated['name'];
            $contact->email = $validated['email'];
            $contact->phone = $validated['phone'] ?? null;
            $contact->gender = $validated['gender'] ?? null;

            if ($request->hasFile('profile_image')) {
                $contact->profile_image = $request->file('profile_image')->store('profile_images', 'public');
            }

            if ($request->hasFile('additional_file')) {
                $contact->additional_file = $request->file('additional_file')->store('additional_files', 'public');
            }

            $contact->save();

            ContactEmail::create([
                'contact_id' => $contact->id,
                'email' => $validated['email'],
                'is_primary' => true,
            ]);

            if ($validated['phone']) {
                ContactPhone::create([
                    'contact_id' => $contact->id,
                    'phone' => $validated['phone'],
                    'is_primary' => true,
                ]);
            }

            $customFields = $request->input('custom_fields', []);
            foreach ($customFields as $fieldId => $value) {
                if ($value !== null && $value !== '') {
                    ContactCustomField::create([
                        'contact_id' => $contact->id,
                        'custom_field_definition_id' => $fieldId,
                        'field_value' => $value,
                    ]);
                }
            }

            DB::commit();

            $contact->load(['customFields.customFieldDefinition', 'emails', 'phones']);

            return response()->json([
                'success' => true,
                'message' => 'Contact created successfully',
                'contact' => $contact,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error creating contact: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $contact = Contact::with(['customFields.customFieldDefinition', 'emails', 'phones'])
            ->findOrFail($id);
        
        return response()->json($contact);
    }

    public function update(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female,other',
            'profile_image' => 'nullable|image|max:2048',
            'additional_file' => 'nullable|file|max:5120',
        ]);

        DB::beginTransaction();
        try {
            $contact->name = $validated['name'];
            $contact->email = $validated['email'];
            $contact->phone = $validated['phone'] ?? null;
            $contact->gender = $validated['gender'] ?? null;

            if ($request->hasFile('profile_image')) {
                if ($contact->profile_image) {
                    Storage::disk('public')->delete($contact->profile_image);
                }
                $contact->profile_image = $request->file('profile_image')->store('profile_images', 'public');
            }

            if ($request->hasFile('additional_file')) {
                if ($contact->additional_file) {
                    Storage::disk('public')->delete($contact->additional_file);
                }
                $contact->additional_file = $request->file('additional_file')->store('additional_files', 'public');
            }

            $contact->save();

            $primaryEmail = $contact->emails()->where('is_primary', true)->first();
            if ($primaryEmail && $primaryEmail->email !== $validated['email']) {
                $existingEmail = $contact->emails()->where('email', $validated['email'])->first();
                if (!$existingEmail) {
                    ContactEmail::create([
                        'contact_id' => $contact->id,
                        'email' => $validated['email'],
                        'is_primary' => false,
                    ]);
                }
            }

            if ($validated['phone']) {
                $primaryPhone = $contact->phones()->where('is_primary', true)->first();
                if (!$primaryPhone || $primaryPhone->phone !== $validated['phone']) {
                    $existingPhone = $contact->phones()->where('phone', $validated['phone'])->first();
                    if (!$existingPhone) {
                        ContactPhone::create([
                            'contact_id' => $contact->id,
                            'phone' => $validated['phone'],
                            'is_primary' => false,
                        ]);
                    }
                }
            }

            $customFields = $request->input('custom_fields', []);
            ContactCustomField::where('contact_id', $contact->id)->delete();
            foreach ($customFields as $fieldId => $value) {
                if ($value !== null && $value !== '') {
                    ContactCustomField::create([
                        'contact_id' => $contact->id,
                        'custom_field_definition_id' => $fieldId,
                        'field_value' => $value,
                    ]);
                }
            }

            DB::commit();

            $contact->load(['customFields.customFieldDefinition', 'emails', 'phones']);

            return response()->json([
                'success' => true,
                'message' => 'Contact updated successfully',
                'contact' => $contact,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error updating contact: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        
        if ($contact->is_merged) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete a merged contact',
            ], 400);
        }

        DB::beginTransaction();
        try {
            if ($contact->profile_image) {
                Storage::disk('public')->delete($contact->profile_image);
            }
            if ($contact->additional_file) {
                Storage::disk('public')->delete($contact->additional_file);
            }

            $contact->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Contact deleted successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error deleting contact: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function filter(Request $request)
    {
        $query = Contact::where('is_merged', false)
            ->with(['customFields.customFieldDefinition', 'emails', 'phones']);

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        $contacts = $query->orderBy('created_at', 'desc')->get();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'contacts' => $contacts,
            ]);
        }

        return view('contacts.index', [
            'contacts' => $contacts,
            'customFieldDefinitions' => CustomFieldDefinition::where('is_active', true)->get(),
        ]);
    }

    public function merge(Request $request)
    {
        $validated = $request->validate([
            'master_contact_id' => 'required|exists:contacts,id',
            'secondary_contact_id' => 'required|exists:contacts,id|different:master_contact_id',
        ]);

        $masterContact = Contact::findOrFail($validated['master_contact_id']);
        $secondaryContact = Contact::findOrFail($validated['secondary_contact_id']);

        if ($masterContact->is_merged || $secondaryContact->is_merged) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot merge already merged contacts',
            ], 400);
        }

        DB::beginTransaction();
        try {
            $mergeDetails = [];

            foreach ($secondaryContact->emails as $email) {
                $exists = $masterContact->emails()->where('email', $email->email)->exists();
                if (!$exists) {
                    ContactEmail::create([
                        'contact_id' => $masterContact->id,
                        'email' => $email->email,
                        'is_primary' => false,
                    ]);
                    $mergeDetails['emails'][] = $email->email;
                }
            }

            foreach ($secondaryContact->phones as $phone) {
                $exists = $masterContact->phones()->where('phone', $phone->phone)->exists();
                if (!$exists) {
                    ContactPhone::create([
                        'contact_id' => $masterContact->id,
                        'phone' => $phone->phone,
                        'is_primary' => false,
                    ]);
                    $mergeDetails['phones'][] = $phone->phone;
                }
            }

            foreach ($secondaryContact->customFields as $customField) {
                $fieldDefId = $customField->custom_field_definition_id;
                $exists = $masterContact->customFields()
                    ->where('custom_field_definition_id', $fieldDefId)
                    ->exists();
                
                if (!$exists) {
                    ContactCustomField::create([
                        'contact_id' => $masterContact->id,
                        'custom_field_definition_id' => $fieldDefId,
                        'field_value' => $customField->field_value,
                    ]);
                    $mergeDetails['custom_fields'][] = [
                        'field_name' => $customField->customFieldDefinition->field_name,
                        'value' => $customField->field_value,
                    ];
                }
            }

            if ($secondaryContact->profile_image && !$masterContact->profile_image) {
                $masterContact->profile_image = $secondaryContact->profile_image;
                $masterContact->save();
                $mergeDetails['profile_image'] = true;
            }

            if ($secondaryContact->additional_file && !$masterContact->additional_file) {
                $masterContact->additional_file = $secondaryContact->additional_file;
                $masterContact->save();
                $mergeDetails['additional_file'] = true;
            }

            ContactMerge::create([
                'master_contact_id' => $masterContact->id,
                'secondary_contact_id' => $secondaryContact->id,
                'merge_details' => $mergeDetails,
            ]);

            $secondaryContact->is_merged = true;
            $secondaryContact->merged_into_id = $masterContact->id;
            $secondaryContact->save();

            DB::commit();

            $masterContact->load(['customFields.customFieldDefinition', 'emails', 'phones']);

            return response()->json([
                'success' => true,
                'message' => 'Contacts merged successfully',
                'contact' => $masterContact,
                'merge_details' => $mergeDetails,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error merging contacts: ' . $e->getMessage(),
            ], 500);
        }
    }
}

