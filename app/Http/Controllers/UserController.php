<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\Purchase;
use Illuminate\Support\Facades\Auth;   // ✅ Add this
use Illuminate\Support\Facades\Hash;    
use Illuminate\Http\Request;
use Carbon\Carbon;

class UserController extends Controller
{

    public function dashboard()
{
    $user = Auth::user();
    $userId = $user->id;

    // 🔹 Total stats
    $totalOrders    = Purchase::where('user_id', $userId)->count();
    $totalSpent     = Purchase::where('user_id', $userId)
                        ->where('payment_status','paid')
                        ->sum('price');
    // $totalMessages  = \App\Models\Contact::where('user_id', $userId)->count() ?? 0;
    $totalDownloads = 0; // agar downloads table hai to replace karna

    // 🔹 Recent orders (list)
    $userOrders = Purchase::with('upload')
                    ->where('user_id', $userId)
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);

    // 🔹 Last 7 days chart (orders + spending)
    $labels       = [];
    $ordersData   = [];
    $spendingData = [];

    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::today()->subDays($i)->format('Y-m-d');
        $labels[] = Carbon::parse($date)->format('d M');

        $dailyOrders = Purchase::where('user_id', $userId)
                            ->whereDate('created_at', $date)
                            ->count();

        $dailySpent = Purchase::where('user_id', $userId)
                            ->where('payment_status','paid')
                            ->whereDate('created_at', $date)
                            ->sum('price');

        $ordersData[]   = $dailyOrders;
        $spendingData[] = $dailySpent;
    }

    return view('user.dashboard', compact(
        'totalOrders', 'totalSpent',  'totalDownloads',
        'userOrders', 'labels', 'ordersData', 'spendingData'
    ));
}


    public function updateProfile(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|min:6',
            'profile_pic' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'bio' => 'nullable|string|max:500',
            'location' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:20',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if($request->password){
            $user->password = Hash::make($request->password);
        }

        if($request->hasFile('profile_pic')){
            $file = $request->file('profile_pic');
            $filename = 'profile_'.$user->id.'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/users/'), $filename);
            $user->profile_pic = 'uploads/users/'.$filename;
        }

        if($request->hasFile('cover_pic')){
    $file = $request->file('cover_pic');
    $filename = 'cover_'.$user->id.'.'.$file->getClientOriginalExtension();
    $file->move(public_path('uploads/users/'), $filename);
    $user->cover_pic = 'uploads/users/'.$filename;
}


        $user->bio = $request->bio;
        $user->location = $request->location;
        $user->contact = $request->contact;

        $user->save();

        return redirect()->route('user.profile')->with('success', 'Profile updated successfully!');
    }
public function index(Request $request)
{
    $q = $request->input('q');

    $customers = User::role('user') // <- Spatie method
                ->when($q, function($query, $q) {
                    $query->where('name', 'like', "%$q%")
                          ->orWhere('email', 'like', "%$q%");
                })
                ->orderBy('id', 'desc')
                ->paginate(10);

    return view('admin.customers.index', compact('customers', 'q'));
}


    public function show($id) {
        $customer = User::where('role','user')->findOrFail($id);
        return view('admin.customers.show',compact('customer'));
        $totalDownloads = $customer->downloads()->count();

    }

    public function status(Request $request,$id) {
        $customer = User::where('role','user')->findOrFail($id);
        $action = $request->input('action');

        if($action === 'activate'){
            $customer->status = 'active';
        } elseif($action === 'suspend'){
            $customer->status = 'suspended';
        }
        $customer->save();

        return back()->with('success','Customer status updated!');
    }


    public function update(Request $request, $id)
{
    $customer = User::where('role','user')->findOrFail($id);

    // Validation
    $request->validate([
        'name'   => 'required|string|max:255',
        'email'  => 'required|email|unique:users,email,'.$customer->id,
        'status' => 'required|in:active,inactive,suspended',
    ]);

    // Update fields
    $customer->name   = $request->input('name');
    $customer->email  = $request->input('email');
    $customer->status = $request->input('status');

    $customer->save();

    return redirect()
        ->route('customers.show', $customer->id)
        ->with('success', 'Customer updated successfully!');
}


    public function destroy($id) {
        $customer = User::where('role','user')->findOrFail($id);
        $customer->delete();
        return back()->with('success','Customer deleted!');
    }

    public function profile()
{
    $user = Auth::user();

    // purchases: use relation if defined, otherwise fallback query
    if (method_exists($user, 'purchases')) {
        $totalPurchases = $user->purchases()->count();
    } else {
        $totalPurchases = Purchase::where('user_id', $user->id)->count();
    }

    // downloads: safe check (replace Download::class if you have another model)
    $totalDownloads = 0;
    if (method_exists($user, 'downloads')) {
        $totalDownloads = $user->downloads()->count();
    } elseif (class_exists(\App\Models\Download::class)) {
        $totalDownloads = \App\Models\Download::where('user_id', $user->id)->count();
    }

    // messages: safe check
    $totalMessages = 0;
    if (method_exists($user, 'messages')) {
        $totalMessages = $user->messages()->count();
    } elseif (class_exists(\App\Models\Message::class)) {
        $totalMessages = \App\Models\Message::where('user_id', $user->id)->count();
    }

    return view('user.profile', compact('user', 'totalPurchases', 'totalDownloads', 'totalMessages'));
}

public function activity()
{
    $user = Auth::user();

    $activities = Activity::where('user_id', $user->id)
                          ->orderBy('created_at', 'desc')
                          ->paginate(10);

    return view('user.activity', compact('activities'));
}
 public function deleteActivity($id)
    {
        $activity = Activity::where('user_id', Auth::id())->findOrFail($id);
        $activity->delete();

        return redirect()->back()->with('success', 'Activity deleted successfully.');
    }
}
