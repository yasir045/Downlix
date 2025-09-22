<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // List categories
    public function index(Request $request)
    {
        $q = $request->input('q');
        $categories = Category::when($q, function($query, $q) {
            $query->where('name', 'like', "%$q%")
                  ->orWhere('slug', 'like', "%$q%");
        })->orderBy('id', 'desc')->paginate(10);

        return view('admin.categories.index', compact('categories','q'));
    }

    // Show create form
    public function create()
    {
        return view('admin.categories.create');
    }

    // Store new category
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255|unique:categories,name',
        'slug' => 'required|string|max:255|unique:categories,slug',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'page_link' => 'required|url|max:255',
    ]);

    $imagePath = null;
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads/categories'), $imageName); // Save in public/uploads/categories
        $imagePath = 'uploads/categories/'.$imageName;
    }

    Category::create([
        'name' => $request->name,
        'slug' => $request->slug,
        'image' => $imagePath,
        'page_link' => $request->page_link,
    ]);

    return redirect()->route('admin.categories.index')->with('success','Category created!');
}


    // Show edit form
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    // Update category
   public function update(Request $request, $id)
{
    $category = Category::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255|unique:categories,name,'.$category->id,
        'slug' => 'required|string|max:255|unique:categories,slug,'.$category->id,
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'page_link' => 'required|url|max:255',
    ]);

    $imagePath = $category->image;
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads/categories'), $imageName);
        $imagePath = 'uploads/categories/'.$imageName;
    }

    $category->update([
        'name' => $request->name,
        'slug' => $request->slug,
        'image' => $imagePath,
        'page_link' => $request->page_link,
    ]);

    return redirect()->route('admin.categories.index')->with('success','Category updated!');
}


    // Delete category
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return back()->with('success','Category deleted!');
    }

   public function homeGallery()
{
    // Fetch all categories
    $categories = Category::select('name', 'slug', 'image')->get();

    // Fetch "Musics" category
    $category = Category::where('name', 'Musics')->first();

    // Fetch approved music uploads
    $musics = $category
        ? $category->uploads()->where('status', 'approved')->latest()->get()
        : collect();

    // Pass both categories and musics to the gallery view
    return view('index  ', compact('categories', 'musics'));
}

}
