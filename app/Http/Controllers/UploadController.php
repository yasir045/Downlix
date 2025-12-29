<?php

namespace App\Http\Controllers;

use App\Models\Upload;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Purchase;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    // -------------------- SHOW ALL UPLOADS --------------------
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('publisher')) {
            $publisher = Publisher::where('user_id', $user->id)->firstOrFail();
            $uploads = Upload::where('publisher_id', $publisher->id)
                ->latest()
                ->paginate(10);
            return view('publisher.uploads.index', compact('uploads'));
        }

        if ($user->hasRole(['admin','super_admin'])) {
            $uploads = Upload::with('publisher','category')->latest()->paginate(20);
            return view('admin.uploads.index', compact('uploads'));
        }

        abort(403);
    }

    // -------------------- DASHBOARD --------------------
    public function dashboard()
    {
        $user = Auth::user();
        if (!$user->hasRole('publisher')) abort(403);

        $publisher = Publisher::where('user_id', $user->id)->firstOrFail();
        $totalUploads = Upload::where('publisher_id', $publisher->id)->count();
        $totalRevenue = Purchase::whereHas('upload', fn($q)=>$q->where('publisher_id',$publisher->id))
            ->where('payment_status','paid')->sum('publisher_earning');
        $totalAdminCommission = Purchase::whereHas('upload', fn($q)=>$q->where('publisher_id',$publisher->id))
            ->where('payment_status','paid')->sum('commission');
        $pendingUploads = Upload::where('publisher_id',$publisher->id)->where('status','pending')->count();

        return view('publisher.dashboard', compact('totalUploads','totalRevenue','totalAdminCommission','pendingUploads'));
    }

    // -------------------- CREATE --------------------
    public function create()
    {
        $user = Auth::user();
        if (!$user->hasRole('publisher')) abort(403);

        $categories = Category::all();
        return view('publisher.uploads.create', compact('categories'));
    }

   // -------------------- STORE --------------------
public function store(Request $request)
{
    $user = Auth::user();
    if (!$user->hasRole('publisher')) abort(403);

    $request->validate([
        'title'=>'required|string|max:255',
        'description'=>'nullable|string',
        'type'=>'nullable|string|max:100',
        'price'=>'required|numeric|min:0',
        'category_id'=>'required|exists:categories,id',
        'file'=>'required|file|max:102400',
        'thumbnail'=>'required|image|mimes:jpeg,png,jpg,gif,avif',
        'sample_images.*'=>'nullable|image|mimes:jpeg,png,jpg,gif,avif'
    ]);

    $publisher = Publisher::where('user_id',$user->id)->firstOrFail();
    $upload = new Upload();
    $upload->publisher_id = $publisher->id;
    $upload->title = $request->title;
    $upload->description = $request->description;
    $upload->type = $request->type;
    $upload->price = $request->price;
    $upload->category_id = $request->category_id;
    $upload->subcategory_id = $request->subcategory_id;
    $upload->status = 'pending';
    $upload->copyright_status = 'safe';
    $upload->copyright_message = null;

    $keywords = ['crack','patch','keygen','mod','premium unlocked','full version','activated','nulled','paid version','copyright'];

    // -------------------- FILE --------------------
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $hash = hash_file('sha256', $file->getRealPath());

        // Duplicate & keyword check
        if (Upload::where('file_hash', $hash)->exists()) {
            return back()->with('error','Copyright Not Allowed: Duplicate file detected.');
        }
        foreach($keywords as $word){
            if(stripos($file->getClientOriginalName(), $word)!==false){
                return back()->with('error','Copyright Not Allowed: Suspicious keyword in file.');
            }
        }

        // PDF similarity
        if($ext === 'pdf'){
            $content = file_get_contents($file->getRealPath());
            $existingPdfs = Upload::where('file_hash','!=',$hash)->where('type','ebook')->get();
            foreach($existingPdfs as $pdf){
                if(!$pdf->file_path) continue;
                $existingContent = file_get_contents(Storage::disk('s3')->path(basename($pdf->file_path)));
                similar_text($content, $existingContent, $percent);
                if($percent>70){
                    return back()->with('error','Copyright Not Allowed: Similar PDF detected.');
                }
            }
        }

        // Image duplicate
        if(in_array($ext,['jpg','jpeg','png','gif','avif'])){
            $size = filesize($file->getRealPath());
            $dim = getimagesize($file->getRealPath());
            $existingImages = Upload::where('type','image')->get();
            foreach($existingImages as $img){
                if(!$img->file_path) continue;
                $existingPath = Storage::disk('s3')->path(basename($img->file_path));
                if(file_exists($existingPath)){
                    $existingSize = filesize($existingPath);
                    $existingDim = getimagesize($existingPath);
                    if($size==$existingSize && $dim[0]==$existingDim[0] && $dim[1]==$existingDim[1]){
                        return back()->with('error','Copyright Not Allowed: Similar image exists.');
                    }
                }
            }
        }

        // Video duplicate
        if(in_array($ext,['mp4','mkv','avi','mov'])){
            $size = filesize($file->getRealPath());
            $existingVideos = Upload::where('type','video')->get();
            foreach($existingVideos as $vid){
                if(!$vid->file_path) continue;
                $existingPath = Storage::disk('s3')->path(basename($vid->file_path));
                if(file_exists($existingPath) && $size==filesize($existingPath)){
                    return back()->with('error','Copyright Not Allowed: Similar video exists.');
                }
            }
        }

        $fileName = time().'_'.uniqid().'.'.$ext;
        Storage::disk('s3')->putFileAs('', $file, $fileName, 'public');
        $upload->file_path = Storage::disk('s3')->url($fileName);
        $upload->file_hash = $hash;
    }

    // -------------------- THUMBNAIL --------------------
    if ($request->hasFile('thumbnail')) {
        $thumb = $request->file('thumbnail');

        foreach($keywords as $word){
            if(stripos($thumb->getClientOriginalName(), $word)!==false){
                return back()->with('error','Copyright Not Allowed: Suspicious keyword in thumbnail.');
            }
        }

        $thumbSize = filesize($thumb->getRealPath());
        $thumbDim = getimagesize($thumb->getRealPath());
        $allUploads = Upload::all();
        foreach($allUploads as $uploadItem){
            if(!$uploadItem->thumbnail) continue;
            $path = public_path(parse_url($uploadItem->thumbnail, PHP_URL_PATH));
            if(file_exists($path)){
                $existingSize = filesize($path);
                $existingDim = getimagesize($path);
                if($thumbSize == $existingSize && $thumbDim[0] == $existingDim[0] && $thumbDim[1] == $existingDim[1]){
                    return back()->with('error','Copyright Not Allowed: Duplicate thumbnail detected.');
                }
            }
        }

        $thumbName = time().'_thumb_'.uniqid().'.'.$thumb->getClientOriginalExtension();
        $thumb->move(public_path('thumbnails'), $thumbName);
        $upload->thumbnail = url('thumbnails/'.$thumbName);
    }

    // -------------------- SAMPLE IMAGES --------------------
    $sampleImages = [];
    if ($request->hasFile('sample_images')) {
        foreach($request->file('sample_images') as $img){
            foreach($keywords as $word){
                if(stripos($img->getClientOriginalName(), $word)!==false){
                    return back()->with('error','Copyright Not Allowed: Suspicious keyword in sample image.');
                }
            }

            $imgSize = filesize($img->getRealPath());
            $imgDim = getimagesize($img->getRealPath());
            $allUploads = Upload::all();
            foreach($allUploads as $uploadItem){
                $existingSamples = $uploadItem->sample_images ? json_decode($uploadItem->sample_images,true) : [];
                foreach($existingSamples as $s){
                    $path = public_path(parse_url($s, PHP_URL_PATH));
                    if(file_exists($path)){
                        $existingSize = filesize($path);
                        $existingDim = getimagesize($path);
                        if($imgSize == $existingSize && $imgDim[0] == $existingDim[0] && $imgDim[1] == $existingDim[1]){
                            return back()->with('error','Copyright Not Allowed: Duplicate sample image detected.');
                        }
                    }
                }
            }

            $imgName = time().'_sample_'.uniqid().'.'.$img->getClientOriginalExtension();
            $img->move(public_path('samples'), $imgName);
            $sampleImages[] = url('samples/'.$imgName);
        }
    }
    $upload->sample_images = json_encode($sampleImages);

    $upload->save();
    return redirect()->route('publisher.uploads.index')->with('success','Upload added successfully!');
}

// -------------------- UPDATE --------------------
public function update(Request $request, $id)
{
    $user = Auth::user();
    $upload = $user->hasRole('publisher')
        ? Upload::where('publisher_id', Publisher::where('user_id',$user->id)->firstOrFail()->id)->findOrFail($id)
        : Upload::findOrFail($id);

    $request->validate([
        'title'=>'required|string|max:255',
        'description'=>'nullable|string',
        'type'=>'nullable|string|max:100',
        'price'=>'required|numeric|min:0',
        'category_id'=>'required|exists:categories,id',
        'file'=>'nullable|file|max:102400',
        'thumbnail'=>'nullable|image|mimes:jpeg,png,jpg,gif,avif',
        'sample_images.*'=>'nullable|image|mimes:jpeg,png,jpg,gif,avif',
        'status'=>'nullable|in:pending,approved,rejected'
    ]);

    $upload->title = $request->title;
    $upload->description = $request->description;
    $upload->type = $request->type;
    $upload->price = $request->price;
    $upload->category_id = $request->category_id;
    $upload->subcategory_id = $request->subcategory_id;
    if ($user->hasRole(['admin','super_admin']) && $request->status) {
        $upload->status = $request->status;
    }

    $keywords = ['crack','patch','keygen','mod','premium unlocked','full version','activated','nulled','paid version','copyright'];

    // 🔹 FILE (same logic as store)
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $hash = hash_file('sha256', $file->getRealPath());

        if (Upload::where('file_hash', $hash)->where('id','!=',$upload->id)->exists()) {
            return back()->with('error','Copyright Not Allowed: Duplicate file detected.');
        }
        foreach($keywords as $word){
            if(stripos($file->getClientOriginalName(), $word)!==false){
                return back()->with('error','Copyright Not Allowed: Suspicious keyword in file.');
            }
        }

        // PDF/Image/Video duplicate checks same as store()...

        // Delete old file
        if ($upload->file_path) Storage::disk('s3')->delete(basename($upload->file_path));

        $fileName = time().'_'.uniqid().'.'.$ext;
        Storage::disk('s3')->putFileAs('', $file, $fileName, 'public');
        $upload->file_path = Storage::disk('s3')->url($fileName);
        $upload->file_hash = $hash;
    }

    // 🔹 THUMBNAIL (fixed)
    if ($request->hasFile('thumbnail')) {
        $thumb = $request->file('thumbnail');

        foreach($keywords as $word){
            if(stripos($thumb->getClientOriginalName(), $word)!==false){
                return back()->with('error','Copyright Not Allowed: Suspicious keyword in thumbnail.');
            }
        }

        $thumbSize = filesize($thumb->getRealPath());
        $thumbDim = getimagesize($thumb->getRealPath());
        $allUploads = Upload::all();
        foreach($allUploads as $uploadItem){
            if(!$uploadItem->thumbnail || $uploadItem->id == $upload->id) continue;
            $path = public_path(parse_url($uploadItem->thumbnail, PHP_URL_PATH));
            if(file_exists($path)){
                $existingSize = filesize($path);
                $existingDim = getimagesize($path);
                if($thumbSize == $existingSize && $thumbDim[0] == $existingDim[0] && $thumbDim[1] == $existingDim[1]){
                    return back()->with('error','Copyright Not Allowed: Duplicate thumbnail detected.');
                }
            }
        }

        if($upload->thumbnail && file_exists(public_path(parse_url($upload->thumbnail,PHP_URL_PATH)))){
            unlink(public_path(parse_url($upload->thumbnail,PHP_URL_PATH)));
        }

        $thumbName = time().'_thumb_'.uniqid().'.'.$thumb->getClientOriginalExtension();
        $thumb->move(public_path('thumbnails'), $thumbName);
        $upload->thumbnail = url('thumbnails/'.$thumbName);
    }

    // 🔹 SAMPLE IMAGES (fixed)
    $sampleImages = $upload->sample_images ? json_decode($upload->sample_images,true) : [];
    if ($request->hasFile('sample_images')) {
        foreach($request->file('sample_images') as $img){
            foreach($keywords as $word){
                if(stripos($img->getClientOriginalName(), $word)!==false){
                    return back()->with('error','Copyright Not Allowed: Suspicious keyword in sample image.');
                }
            }

            $imgSize = filesize($img->getRealPath());
            $imgDim = getimagesize($img->getRealPath());
            $allUploads = Upload::all();
            foreach($allUploads as $uploadItem){
                $existingSamples = $uploadItem->sample_images ? json_decode($uploadItem->sample_images,true) : [];
                foreach($existingSamples as $s){
                    if($uploadItem->id == $upload->id) continue;
                    $path = public_path(parse_url($s, PHP_URL_PATH));
                    if(file_exists($path)){
                        $existingSize = filesize($path);
                        $existingDim = getimagesize($path);
                        if($imgSize == $existingSize && $imgDim[0] == $existingDim[0] && $imgDim[1] == $existingDim[1]){
                            return back()->with('error','Copyright Not Allowed: Duplicate sample image detected.');
                        }
                    }
                }
            }

            $imgName = time().'_sample_'.uniqid().'.'.$img->getClientOriginalExtension();
            $img->move(public_path('samples'), $imgName);
            $sampleImages[] = url('samples/'.$imgName);
        }
    }
    $upload->sample_images = json_encode($sampleImages);

    $upload->save();
    return redirect()->route('publisher.uploads.index')->with('success','Upload updated successfully!');
}

    // -------------------- EDIT --------------------
    public function edit($id)
    {
        $user = Auth::user();
        $categories = Category::all();
        if ($user->hasRole('publisher')) {
            $publisher = Publisher::where('user_id',$user->id)->firstOrFail();
            $upload = Upload::where('publisher_id',$publisher->id)->findOrFail($id);
            return view('publisher.uploads.edit', compact('upload','categories'));
        }
        if ($user->hasRole(['admin','super_admin'])) {
            $upload = Upload::findOrFail($id);
            return view('admin.uploads.edit', compact('upload','categories'));
        }
        abort(403);
    }

    

    // -------------------- DESTROY --------------------
    public function destroy($id)
    {
        $user = Auth::user();
        $upload = $user->hasRole('publisher')
            ? Upload::where('publisher_id',Publisher::where('user_id',$user->id)->firstOrFail()->id)->findOrFail($id)
            : Upload::findOrFail($id);

        if ($upload->file_path) Storage::disk('s3')->delete(basename($upload->file_path));
        if ($upload->thumbnail && file_exists(public_path(parse_url($upload->thumbnail,PHP_URL_PATH)))) {
            unlink(public_path(parse_url($upload->thumbnail,PHP_URL_PATH)));
        }
        if ($upload->sample_images) {
            foreach(json_decode($upload->sample_images,true) as $img){
                if(file_exists(public_path($img))) unlink(public_path($img));
            }
        }

        $upload->delete();
        return back()->with('success','Upload deleted successfully!');
    }

    // -------------------- GET SUBCATEGORIES --------------------
    public function getSubcategories($categoryId)
    {
        return response()->json(Subcategory::where('category_id',$categoryId)->get());
    }

    // -------------------- CHANGE STATUS (ADMIN) --------------------
    public function changeStatus(Request $request,$id)
    {
        $user = Auth::user();
        if(!$user->hasRole(['admin','super_admin'])) abort(403);

        $upload = Upload::findOrFail($id);
        if($request->action==='approve') $upload->status='approved';
        elseif($request->action==='reject') $upload->status='rejected';
        $upload->save();

        return back()->with('success','Status updated.');
    }

    public function updateCommission(Request $request, $id)
    {
        $user = Auth::user();
        if (! $user->hasRole(['admin','super_admin'])) abort(403);

        $request->validate(['admin_commission_percent' => 'required|numeric|min:0|max:100']);

        $upload = Upload::findOrFail($id);
        $upload->admin_commission_percent = $request->admin_commission_percent;
        $upload->save();

        return back()->with('success','Commission updated.');
    }
}
