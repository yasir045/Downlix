<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Category;

class BlogPageController extends Controller
{
    // Show blogs page
    public function index() {
        $blogs = Blog::with('category')->latest()->get();
        $categories = Category::all();

        $blogPosts = $blogs->map(function($blog) {
            return [
                'id' => $blog->id,
                'title' => $blog->title,
                'excerpt' => $blog->excerpt,
                'category' => $blog->category->slug ?? '',
                'category_name' => $blog->category->name ?? '',
                'image' => $blog->image ? asset($blog->image) : null,
                'date' => $blog->date->format('M d, Y'),
                'views' => $blog->views ?? 0,
                'comments' => $blog->comments ?? 0,
                'price' => $blog->price ?? 0
            ];
        });

        $totalCount = $blogs->count();

        return view('blog', compact('blogs', 'categories', 'blogPosts', 'totalCount'));
    }

    // AJAX search/filter
    public function search(Request $request)
    {
        $query = $request->input('q', '');
        $category = $request->input('category', 'all');

        $blogs = Blog::when($category !== 'all', function($q) use ($category) {
                $q->whereHas('category', fn($q) => $q->where('slug', $category));
            })
            ->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%");
            })
            ->get();

        return response()->json($blogs->map(fn($blog) => [
            'id' => $blog->id,
            'title' => $blog->title,
            'excerpt' => $blog->excerpt,
            'category' => [
                'slug' => $blog->category->slug ?? '',
                'name' => $blog->category->name ?? ''
            ],
            'image' => $blog->image ? asset($blog->image) : null,
            'date' => $blog->date->format('Y-m-d'),
            'price' => $blog->price ?? 0
        ]));
    }

    // Show single blog
   public function show($id)
{
    $blog = Blog::with('category')->findOrFail($id);

    $moreBlogs = Blog::where('id', '!=', $id)
                     ->latest()
                     ->take(4)
                     ->get();

    $categories = Category::all();                 

    return view('blog-detail', compact('blog', 'moreBlogs', 'categories'));
}

}
