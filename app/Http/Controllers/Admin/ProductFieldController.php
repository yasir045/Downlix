<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductField;
use App\Models\Subcategory;

class ProductFieldController extends Controller
{
    // List all fields for a subcategory
    public function index($subcategoryId)
    {
        $subcategory = Subcategory::findOrFail($subcategoryId);
        $fields = ProductField::where('subcategory_id', $subcategoryId)->get();
        return view('admin.subcategory.index', compact('subcategory', 'fields'));
    }

    // Show form to add new field
    public function create($subcategoryId)
    {
        $subcategory = Subcategory::findOrFail($subcategoryId);
        return view('admin.subcategory.create', compact('subcategory'));
    }

    // Store new field
    public function store(Request $request, $subcategoryId)
    {
        $request->validate([
            'field_name' => 'required|string|max:255',
            'field_type' => 'required|in:text,number,textarea,checkbox,radio,dropdown',
            'is_required' => 'nullable|boolean',
            'options' => 'nullable|array',
        ]);

        ProductField::create([
            'subcategory_id' => $subcategoryId,
            'field_name' => $request->field_name,
            'field_type' => $request->field_type,
            'is_required' => $request->is_required ? 1 : 0,
            'options' => $request->options ?? null,
        ]);

        return redirect()->route('admin.product_fields.index', $subcategoryId)->with('success', 'Field added successfully!');
    }

    // Show form to edit field
    public function edit($subcategoryId, $id)
    {
        $subcategory = Subcategory::findOrFail($subcategoryId);
        $field = ProductField::findOrFail($id);
        return view('admin.subcategory.edit', compact('subcategory', 'field'));
    }

    // Update field
    public function update(Request $request, $subcategoryId, $id)
    {
        $field = ProductField::findOrFail($id);

        $request->validate([
            'field_name' => 'required|string|max:255',
            'field_type' => 'required|in:text,number,textarea,checkbox,radio,dropdown',
            'is_required' => 'nullable|boolean',
            'options' => 'nullable|array',
        ]);

        $field->update([
            'field_name' => $request->field_name,
            'field_type' => $request->field_type,
            'is_required' => $request->is_required ? 1 : 0,
            'options' => $request->options ?? null,
        ]);

        return redirect()->route('admin.product_fields.index', $subcategoryId)->with('success', 'Field updated successfully!');
    }

    // Delete field
    public function destroy($subcategoryId, $id)
    {
        $field = ProductField::findOrFail($id);
        $field->delete();

        return redirect()->route('admin.product_fields.index', $subcategoryId)->with('success', 'Field deleted successfully!');
    }

    public function getExtraFields($subcatId)
    {
        $fields = ProductField::where('subcategory_id', $subcatId)->get()->map(function($f){
            return [
                'id' => $f->id,
                'field_name' => $f->field_name,
                'field_type' => $f->field_type,
                'is_required' => $f->is_required,
                'options' => $f->options ? json_decode($f->options) : []
            ];
        });

        return response()->json($fields);
    }
}
