<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Publisher;
use App\Models\Upload;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    // list publishers with counts and earnings
    public function publishersIndex(Request $request)
    {
        $q = $request->get('q');

        $publishers = Publisher::with('user')
            ->when($q, fn($qBuilder) => $qBuilder->whereHas('user', function($q2) use($q) {
                $q2->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%");
            }))
            ->latest()
            ->paginate(15);

        // for table we will compute uploads and earnings per row from relationships (or eager load counts)
        return view('admin.publishers.index', compact('publishers','q'));
    }

    // show single publisher profile + uploads + earnings
    public function publishersShow($id)
    {
        $publisher = Publisher::with(['user','uploads'])->findOrFail($id);

        // total uploads
        $totalUploads = $publisher->uploads()->count();

        // total earnings (sum purchases price where upload belongs to this publisher)
        $totalEarnings = Purchase::whereHas('upload', function ($q) use ($publisher) {
            $q->where('publisher_id', $publisher->id);
        })->sum('price');

        // monthly earnings (this month)
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        $monthlyEarnings = Purchase::whereHas('upload', function ($q) use ($publisher) {
            $q->where('publisher_id', $publisher->id);
        })->whereBetween('purchased_at', [$start, $end])->sum('price');

        $uploads = $publisher->uploads()->latest()->paginate(20);

        return view('admin.publishers.show', compact('publisher','uploads','totalUploads','totalEarnings','monthlyEarnings'));
    }

    // activate / suspend publisher
   public function publishersToggleStatus(Request $request, $id)
{
    $publisher = Publisher::findOrFail($id);
    $action = $request->input('action'); // 'activate' or 'suspend'

    if ($action === 'activate') {
        $publisher->status = 'active';
    } elseif ($action === 'suspend') {
        $publisher->status = 'suspended';
    }
    $publisher->save();

    // Update users table also
    $user = $publisher->user; 
    if ($user) {
        $user->status = $publisher->status;
        $user->save();
    }

    return redirect()->back()->with('success','Publisher status updated.');
}

    // approve or reject an upload (from admin panel)
    public function uploadsUpdateStatus(Request $request, $uploadId)
    {
        $upload = Upload::findOrFail($uploadId);
        $action = $request->input('action'); // 'approve' or 'reject'
        if ($action === 'approve') $upload->status = 'approved';
        if ($action === 'reject') $upload->status = 'rejected';
        $upload->save();

        return redirect()->back()->with('success', 'Upload status updated.');
    }

    // delete publisher (this will cascade to uploads)
    public function publishersDestroy($id)
    {
        $publisher = Publisher::findOrFail($id);
        $publisher->delete(); // cascades to uploads (migration set onDelete cascade)
        return redirect()->route('admin.publishers.index')->with('success','Publisher deleted.');
    }

    public function publishersUpdate(Request $request, $id)
{
    $publisher = Publisher::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'status' => 'required|in:active,inactive,suspended',
    ]);

    $publisher->update([
        'name' => $request->name,
        'email' => $request->email,
        'status' => $request->status,
    ]);

    return redirect()->route('admin.publishers.show', $id)->with('success', 'Publisher updated successfully!');
}


    public function search(Request $request)
{
    $q = $request->input('q');

    // Customers
    $customers = \App\Models\User::where('role','user')
        ->where(function($query) use ($q) {
            $query->where('name','like',"%$q%")
                  ->orWhere('email','like',"%$q%");
        })->get();

    // Publishers
    $publishers = \App\Models\User::where('role','publisher')
        ->where(function($query) use ($q) {
            $query->where('name','like',"%$q%")
                  ->orWhere('email','like',"%$q%");
        })->get();

    // Categories
    $categories = \App\Models\Category::where('name','like',"%$q%")->get();

    // Uploads
    $uploads = \App\Models\Upload::where('title','like',"%$q%")
       
        ->get();

    // Purchases
    $purchases = \App\Models\Purchase::where('id','like',"%$q%")
        ->orWhere('price','like',"%$q%")
        ->get();

    $messages = \App\Models\Contact::when($q, function($query) use ($q){
            $query->where('subject','like',"%{$q}%")
                  ->orWhere('message','like',"%{$q}%")
                  ->orWhere('email','like',"%{$q}%");
        })->get();

        return view('admin.search-results', compact(
            'q','customers','publishers','categories','uploads','purchases','messages'
        ));
}

public function updatePicture(Request $request, $id)
{
    $admin = User::findOrFail($id);

    // validate image
    $request->validate([
        'profile_pic' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    // upload file
    if ($request->hasFile('profile_pic')) {
        $file = $request->file('profile_pic');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/profile_pics'), $filename);

        // update database
        $admin->profile_pic = 'uploads/profile_pics/' . $filename;
        $admin->save();
    }

    return redirect()->back()->with('success', 'Profile picture updated successfully!');
}

public function profile()
{
    $admin = auth()->user(); // yeh user table se hi admin utha lega

    // Example models (aapke project ke hisaab se adjust karein)
    $messages = \App\Models\Contact::latest()->take(10)->get();

    return view('admin.profile', [
        'admin' => $admin,
        'messages' => $messages,
        'totalUsers' => \App\Models\User::count(),
        'totalPublishers' => \App\Models\Publisher::count(),
        'totalCategories' => \App\Models\Category::count(),
        'totalUploads' => \App\Models\Upload::count(),
        'totalMessages' => \App\Models\Contact::count(),
        'totalEarnings' => \App\Models\Purchase::sum('price'),
    ]);
}

public function updateProfile(Request $request, $id)
{
    $admin = User::findOrFail($id);

    $admin->name = $request->name;
    $admin->email = $request->email;

    // password update
    if ($request->filled('password')) {
        $admin->password = bcrypt($request->password);
    }

    // profile pic upload
    if ($request->hasFile('profile_pic')) {
        $file = $request->file('profile_pic');
        $filename = time().'_profile.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads/profile_pics'), $filename);
        $admin->profile_pic = 'uploads/profile_pics/'.$filename;
    }

    // cover pic upload
    if ($request->hasFile('cover_pic')) {
        $file = $request->file('cover_pic');
        $filename = time().'_cover.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads/cover_pics'), $filename);
        $admin->cover_pic = 'uploads/cover_pics/'.$filename;
    }

    $admin->save();

    return redirect()->route('admin.profile')->with('success', 'Profile updated successfully.');
}

public function showPublisher($id)
{
    $publisher = Publisher::with('user')->findOrFail($id);

    return view('admin.publishers.show', compact('publisher'));
}

    
}
