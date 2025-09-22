<?php

namespace App\Http\Controllers;

use App\Models\Upload;
use App\Models\Category;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UploadController extends Controller
{
    // Show all uploads
    public function index()
    {
        if (Auth::user()->role === 'publisher') {
            $uploads = Upload::where('publisher_id', Auth::id())->latest()->paginate(10);
            return view('publisher.uploads.index', compact('uploads'));
        }

        if (Auth::user()->role === 'admin') {
            $uploads = Upload::with('publisher', 'category')->latest()->paginate(20);
            return view('admin.uploads.index', compact('uploads'));
        }
    }

    public function dashboard()
    {
        $publisherId = Auth::id();

        $totalUploads = Upload::where('publisher_id', $publisherId)->count();

        $totalRevenue = Purchase::whereHas('upload', function($q) use ($publisherId){
            $q->where('publisher_id', $publisherId);
        })->where('payment_status', 'paid')->sum('publisher_earning');

        $totalAdminCommission = Purchase::whereHas('upload', function($q) use ($publisherId){
            $q->where('publisher_id', $publisherId);
        })->where('payment_status', 'paid')->sum('commission');

        $pendingUploads = Upload::where('publisher_id', $publisherId)
                                ->where('status', 'pending')
                                ->count();

        return view('publisher.dashboard', compact(
            'totalUploads',
            'totalRevenue',
            'totalAdminCommission',
            'pendingUploads'
        ));
    }

    public function create()
    {
        $categories = Category::all();
        return view('publisher.uploads.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string', 
            'type' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'file' => 'required|file|max:102400',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'sample_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);

        // File upload
        $fileName = time() . '_' . uniqid() . '.' . $request->file->extension();
        $request->file->move(public_path('uploads'), $fileName);
        $filePath = 'uploads/' . $fileName;

        // Thumbnail upload
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbName = time() . '_' . uniqid() . '.' . $request->thumbnail->extension();
            $request->thumbnail->move(public_path('thumbnails'), $thumbName);
            $thumbnailPath = 'thumbnails/' . $thumbName;
        }

        // Sample images upload
        $sampleImages = [];
        if ($request->hasFile('sample_images')) {
            foreach ($request->file('sample_images') as $image) {
                $imgName = time() . '_' . uniqid() . '.' . $image->extension();
                $image->move(public_path('samples'), $imgName);
                $sampleImages[] = 'samples/' . $imgName;
            }
        }

        Upload::create([
            'publisher_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => 'required|string', 
            'type' => $request->type,
            'price' => $request->price,
            'file_path' => $filePath,
            'thumbnail' => $thumbnailPath,
            'sample_images' => json_encode($sampleImages),
            'status' => 'pending',
        ]);

        return redirect()->route('publisher.uploads.index')->with('success', 'Upload submitted successfully!');
    }

    public function show($id)
    {
        if (Auth::user()->role === 'publisher') {
            $upload = Upload::where('publisher_id', Auth::id())->findOrFail($id);
            return view('publisher.uploads.show', compact('upload'));
        }

        if (Auth::user()->role === 'admin') {
            $upload = Upload::with('publisher', 'category')->findOrFail($id);
            return view('admin.uploads.show', compact('upload'));
        }
    }

    public function edit($id)
    {
        $categories = Category::all();

        if (Auth::user()->role === 'publisher') {
            $upload = Upload::where('publisher_id', Auth::id())->findOrFail($id);
            return view('publisher.uploads.edit', compact('upload', 'categories'));
        }

        if (Auth::user()->role === 'admin') {
            $upload = Upload::with('publisher', 'category')->findOrFail($id);
            return view('admin.uploads.edit', compact('upload', 'categories'));
        }
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role === 'publisher') {
            $upload = Upload::where('publisher_id', Auth::id())->findOrFail($id);
        } else {
            $upload = Upload::findOrFail($id);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'nullable|string|max:100',
            'description' => 'required|string', 
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'file' => 'nullable|file|max:102400',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'sample_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'status' => 'nullable|string|in:pending,approved,rejected',
        ]);

        $data = [
            'title' => $request->title,
            'description' => 'required|string', 
            'type' => $request->type,
            'price' => $request->price,
            'category_id' => $request->category_id,
        ];

        if ($request->hasFile('file')) {
            if ($upload->file_path && file_exists(public_path($upload->file_path))) {
                unlink(public_path($upload->file_path));
            }
            $fileName = time() . '_' . uniqid() . '.' . $request->file->extension();
            $request->file->move(public_path('uploads'), $fileName);
            $data['file_path'] = 'uploads/' . $fileName;
            $data['status'] = 'pending';
        }

        if ($request->hasFile('thumbnail')) {
            if ($upload->thumbnail && file_exists(public_path($upload->thumbnail))) {
                unlink(public_path($upload->thumbnail));
            }
            $thumbName = time() . '_' . uniqid() . '.' . $request->thumbnail->extension();
            $request->thumbnail->move(public_path('thumbnails'), $thumbName);
            $data['thumbnail'] = 'thumbnails/' . $thumbName;
        }

        if ($request->hasFile('sample_images')) {
            $sampleImages = $upload->sample_images ? json_decode($upload->sample_images, true) : [];
            foreach ($request->file('sample_images') as $image) {
                $imgName = time() . '_' . uniqid() . '.' . $image->extension();
                $image->move(public_path('samples'), $imgName);
                $sampleImages[] = 'samples/' . $imgName;
            }
            $data['sample_images'] = json_encode($sampleImages);
        }

        if (isset($request->status)) {
            $data['status'] = $request->status;
        }

        $upload->update($data);

        return redirect()->route(Auth::user()->role === 'publisher' ? 'publisher.uploads.index' : 'admin.uploads.index')
            ->with('success', 'Upload updated successfully!');
    }

    public function destroy($id)
    {
        if (Auth::user()->role === 'publisher') {
            $upload = Upload::where('publisher_id', Auth::id())->findOrFail($id);
        } else {
            $upload = Upload::findOrFail($id);
        }

        if ($upload->file_path && file_exists(public_path($upload->file_path))) {
            unlink(public_path($upload->file_path));
        }
        if ($upload->thumbnail && file_exists(public_path($upload->thumbnail))) {
            unlink(public_path($upload->thumbnail));
        }
        if ($upload->sample_images) {
            foreach (json_decode($upload->sample_images, true) as $sample) {
                if (file_exists(public_path($sample))) {
                    unlink(public_path($sample));
                }
            }
        }

        $upload->delete();

        return back()->with('success', 'Upload deleted successfully!');
    }

    public function changeStatus(Request $request, $id)
    {
        $upload = Upload::findOrFail($id);

        if($request->action === 'approve') {
            $upload->status = 'approved';
            $upload->admin_commission_percent = $request->admin_commission_percent ?? 0;
            $upload->save();
            return back()->with('success', 'Upload approved with commission set.');
        }

        if($request->action === 'reject') {
            $upload->status = 'rejected';
            $upload->save();
            return back()->with('success', 'Upload rejected.');
        }
    }

    public function updateCommission(Request $request, $id)
    {
        $upload = Upload::findOrFail($id);

        $request->validate([
            'admin_commission_percent' => 'required|numeric|min:0|max:100',
        ]);

        $upload->admin_commission_percent = $request->admin_commission_percent;
        $upload->save();

        return back()->with('success', 'Commission updated successfully.');
    }
}
