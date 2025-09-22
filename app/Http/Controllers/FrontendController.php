<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use App\Models\Category;

class FrontendController extends Controller
{
    public function downloads()
    {
        $categories = Category::with(['uploads' => function($q) {
            $q->where('status', 'approved')->latest();
        }])->get();

        return view('downloads', compact('categories'));
    }

    public function games()
    {
        $category = Category::whereRaw('LOWER(name) = ?', ['games'])->first();

        $games = $category
            ? $category->uploads()->where('status', 'approved')->latest()->get()
            : collect();

        return view('games', compact('games'));
    }

    public function software()
    {
        $category = Category::whereRaw('LOWER(name) = ?', ['software'])->first();

        $software = $category
            ? $category->uploads()->where('status', 'approved')->latest()->get()
            : collect();

        return view('software', compact('software'));
    }

    public function ebooks()
    {
        $category = Category::whereRaw('LOWER(name) = ?', ['ebooks'])->first();

        $ebooks = $category
            ? $category->uploads()->where('status', 'approved')->latest()->get()
            : collect();

        return view('ebooks', compact('ebooks'));
    }

    public function tools()
{
    $category = Category::whereRaw('LOWER(name) = ?', ['tools'])->first();

    $tools = $category
        ? $category->uploads()->where('status', 'approved')->latest()->get()
        : collect();

    return view('tools', compact('tools'));
}


    public function musics()
    {
        $category = Category::whereRaw('LOWER(name) = ?', ['musics'])->first();

        $musics = $category
            ? $category->uploads()->where('status', 'approved')->latest()->get()
            : collect();

        return view('music', compact('musics'));
    }

    public function musicsJson()
    {
        $category = Category::whereRaw('LOWER(name) = ?', ['musics'])->first();

        $musics = $category
            ? $category->uploads()->where('status', 'approved')->latest()->get()
            : collect();

        return response()->json($musics->map(function($music){
            return [
                'title' => $music->title,
                'type' => $music->type,
                'file_path' => asset($music->file_path),
                'thumbnail' => asset($music->thumbnail ?? 'img/default_album.jpg')
            ];
        }));
    }

    public function productDetail($id)
    {
        $product = Upload::with(['category', 'publisher.user'])->findOrFail($id);


        $relatedProducts = Upload::with('publisher')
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
}
