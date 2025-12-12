<?php

namespace App\Http\Controllers;

use App\Models\CustomFieldDefinition;
use Illuminate\Http\Request;

class CustomFieldController extends Controller
{
    public function index()
    {
        $customFields = CustomFieldDefinition::orderBy('created_at', 'desc')->get();
        return response()->json($customFields);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'field_name' => 'required|string|max:255|unique:custom_field_definitions,field_name',
            'field_type' => 'required|in:text,textarea,number,date,select',
            'field_options' => 'nullable|string',
        ]);

        $customField = CustomFieldDefinition::create([
            'field_name' => $validated['field_name'],
            'field_type' => $validated['field_type'],
            'field_options' => $validated['field_options'] ? json_decode($validated['field_options'], true) : null,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Custom field created successfully',
            'custom_field' => $customField,
        ]);
    }

    public function update(Request $request, $id)
    {
        $customField = CustomFieldDefinition::findOrFail($id);
        
        $validated = $request->validate([
            'field_name' => 'required|string|max:255|unique:custom_field_definitions,field_name,' . $id,
            'field_type' => 'required|in:text,textarea,number,date,select',
            'field_options' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $customField->update([
            'field_name' => $validated['field_name'],
            'field_type' => $validated['field_type'],
            'field_options' => $validated['field_options'] ? json_decode($validated['field_options'], true) : null,
            'is_active' => $validated['is_active'] ?? $customField->is_active,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Custom field updated successfully',
            'custom_field' => $customField,
        ]);
    }

    public function destroy($id)
    {
        $customField = CustomFieldDefinition::findOrFail($id);
        $customField->delete();

        return response()->json([
            'success' => true,
            'message' => 'Custom field deleted successfully',
        ]);
    }
}

