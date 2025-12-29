<?php

namespace App\Http\Controllers;
use App\Models\Subcategory; 
use App\Models\Category; 
use Illuminate\Http\Request;

class SubcategoryController extends Controller
{
    public function index() {
        $subcategories = Subcategory::with('category')->latest()->paginate(10);
        $categories = Category::all();
        return view('admin.subcategories.index', compact('subcategories','categories'));
    }

    public function create() {
        $categories = Category::all();
        return view('admin.subcategories.create', compact('categories'));
    }

    public function store(Request $request){
    $request->validate([
        'name'=>'required|string|max:255',
        'slug'=>'required|string|max:255|unique:subcategories,slug',
        'category_id'=>'required|exists:categories,id',
        'image'=>'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'fields'=>'nullable|array',
        'fields.*.field_name'=>'required_with:fields|string|max:255',
        'fields.*.field_type'=>'required_with:fields|in:text,number,textarea,checkbox,radio,dropdown',
    ]);

    $imagePath = null;
    if($request->hasFile('image')){
        $image = $request->file('image');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads/subcategories'), $imageName);
        $imagePath = 'uploads/subcategories/'.$imageName;
    }

    // Create subcategory
    $subcategory = Subcategory::create([
        'name'=>$request->name,
        'slug'=>$request->slug,
        'category_id'=>$request->category_id,
        'image'=>$imagePath
    ]);

    // Save extra fields
    if($request->fields){
        foreach($request->fields as $f){
            \App\Models\ProductField::create([
                'subcategory_id'=>$subcategory->id,
                'field_name'=>$f['field_name'],
                'field_type'=>$f['field_type'],
                'is_required'=>!empty($f['is_required']),
                'options'=>isset($f['options']) ? json_encode(explode(',', $f['options'])) : null,
            ]);
        }
    }

    return redirect()->route('admin.subcategories.index')->with('success','Subcategory created with extra fields!');
}


    public function edit($id){
        $subcategory = Subcategory::findOrFail($id);
        $categories = Category::all();
        return view('admin.subcategories.edit', compact('subcategory','categories'));
    }

    public function update(Request $request, $id){
    $subcategory = Subcategory::findOrFail($id);

    $request->validate([
        'name'=>'required|string|max:255',
        'slug'=>'required|string|max:255|unique:subcategories,slug,'.$subcategory->id,
        'category_id'=>'required|exists:categories,id',
        'image'=>'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'fields'=>'nullable|array',
        'fields.*.field_name'=>'required_with:fields|string|max:255',
        'fields.*.field_type'=>'required_with:fields|in:text,number,textarea,checkbox,radio,dropdown',
    ]);

    $imagePath = $subcategory->image;
    if($request->hasFile('image')){
        $image = $request->file('image');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads/subcategories'), $imageName);
        $imagePath = 'uploads/subcategories/'.$imageName;
    }

    $subcategory->update([
        'name'=>$request->name,
        'slug'=>$request->slug,
        'category_id'=>$request->category_id,
        'image'=>$imagePath
    ]);

    // Update extra fields
    if($request->fields){
        foreach($request->fields as $f){
            if(isset($f['id'])){
                // update existing field
                $field = \App\Models\ProductField::find($f['id']);
                if($field){
                    $field->update([
                        'field_name'=>$f['field_name'],
                        'field_type'=>$f['field_type'],
                        'is_required'=>!empty($f['is_required']),
                        'options'=>isset($f['options']) ? json_encode(explode(',', $f['options'])) : null,
                    ]);
                }
            } else {
                // create new field
                \App\Models\ProductField::create([
                    'subcategory_id'=>$subcategory->id,
                    'field_name'=>$f['field_name'],
                    'field_type'=>$f['field_type'],
                    'is_required'=>!empty($f['is_required']),
                    'options'=>isset($f['options']) ? json_encode(explode(',', $f['options'])) : null,
                ]);
            }
        }
    }

    return redirect()->route('admin.subcategories.index')->with('success','Subcategory updated with extra fields!');
}

    public function destroy($id){
        $subcategory = Subcategory::findOrFail($id);
        $subcategory->delete();
        return back()->with('success','Subcategory deleted!');
    }
}
