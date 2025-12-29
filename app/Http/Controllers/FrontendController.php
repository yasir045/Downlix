<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use App\Models\User;
use App\Models\Category;
use App\Models\Subcategory;
use Spatie\Permission\Models\Role;

class FrontendController extends Controller
{
    public function downloads()
    {
        $categories = Category::with(['uploads' => function($q) {
            $q->where('status', 'approved')->latest();
        }, 'uploads.subcategory'])->get();

        return view('downloads', compact('categories'));
    }

    public function Subcategories($categoryId)
    {
        $subs = Subcategory::where('category_id', $categoryId)->get(['id', 'name']);
        return response()->json($subs);
    }

    public function games()
    {
        $category = Category::whereRaw('LOWER(name) = ?', ['games'])->first();

        $games = $category
            ? $category->uploads()->where('status', 'approved')->with('subcategory')->latest()->get()
            : collect();

        $categories = Category::all();
        return view('games', compact('games', 'category', 'categories'));
    }

    public function software()
    {
        $category = Category::with('subcategories')
            ->whereRaw('LOWER(name) = ?', ['software'])
            ->first();

        $software = $category
            ? $category->uploads()->where('status', 'approved')->get()
            : collect();

        return view('software', compact('category', 'software'));
    }

    public function ebooks()
    {
        $category = Category::whereRaw('LOWER(name) = ?', ['ebooks'])->first();

        $ebooks = $category
            ? $category->uploads()->where('status', 'approved')->with('subcategory')->latest()->get()
            : collect();

        $categories = Category::all();

        return view('ebooks', compact('ebooks', 'category', 'categories'));
    }

    public function tools()
    {
        $category = Category::whereRaw('LOWER(name) = ?', ['tools'])->first();

        $tools = $category
            ? $category->uploads()->where('status', 'approved')->with('subcategory')->latest()->get()
            : collect();

        $categories = Category::all();
        return view('tools', compact('tools', 'categories'));
    }

    public function musics()
    {
        $category = Category::with('subcategories')->whereRaw('LOWER(name) = ?', ['musics'])->first();

        $musics = $category
            ? $category->uploads()->where('status', 'approved')->with('subcategory')->get()
            : collect();

        return view('music', compact('category', 'musics'));
    }

    public function musicsJson()
    {
        $category = Category::whereRaw('LOWER(name) = ?', ['musics'])->first();

        $musics = $category
            ? $category->uploads()->where('status', 'approved')->with('subcategory')->latest()->get()
            : collect();

        return response()->json($musics->map(function($music){
            return [
                'title' => $music->title,
                'type' => $music->type,
                'file_path' => asset($music->file_path),
                'thumbnail' => asset($music->thumbnail ?? 'img/default_album.jpg'),
                'subcategory' => $music->subcategory ? $music->subcategory->name : null
            ];
        }));
    }

    public function productDetail($id)
    {
        $product = Upload::with(['category', 'subcategory', 'publisher.user'])->findOrFail($id);

        $relatedProducts = Upload::with('publisher', 'subcategory')
            ->where('category_id', $product->category_id)
            ->where('status', 'approved')
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('product_detail', compact('product', 'relatedProducts'));
    }

    public function preview($id)
    {
        $product = Upload::findOrFail($id);

        $samples = [];
        if (!empty($product->sample_images)) {
            $decoded = json_decode($product->sample_images, true);
            $samples = is_array($decoded) ? $decoded : [];
        }

        return view('preview', compact('product', 'samples'));
    }

    public function allPublishers()
    {
        // Using Spatie roles instead of role column
        $publishers = User::role('publisher')->get();

        return view('seller', compact('publishers'));
    }

   public function showpublisher($id)
{
    // User with role = publisher
    $publisher = User::role('publisher')->findOrFail($id);

    // Fetch all categories + uploads for this user
    $categories = Category::with([
        'uploads' => function($q) use ($publisher) {
            $q->where('user_id', $publisher->id)
              ->with('subcategory');
        }
    ])->get();

    return view('seller-profile', compact('publisher', 'categories'));
}

}
