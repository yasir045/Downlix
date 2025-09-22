<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\User;
use App\Models\Activity;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{
    // ✅ Show all purchases
    public function index()
    {
        $purchases = Purchase::with('user', 'upload')->orderBy('id', 'desc')->paginate(10);
        return view('admin.purchases.index', compact('purchases'));
    }

    // ✅ Store new purchase (checkout ke waqt)
   public function store(Request $request)
{
    $request->validate([
        'user_id'   => 'required|exists:users,id',
        'upload_id' => 'required|exists:uploads,id',
        'item_title'=> 'required|string|max:255',
        'price'     => 'required|numeric|min:0',
    ]);

    $upload = \App\Models\Upload::findOrFail($request->upload_id);

    // get commission percent from the upload (per-product)
    $commissionPercent = $upload->admin_commission_percent ?? 0;

    $commission = round($request->price * ($commissionPercent / 100), 2);
    $publisherEarning = round($request->price - $commission, 2);

    $purchase = Purchase::create([
        'user_id'           => $request->user_id,
        'upload_id'         => $request->upload_id,
        'item_title'        => $request->item_title,
        'item_type'         => $request->item_type,
        'price'             => $request->price,
        'commission'        => $commission,
        'publisher_earning' => $publisherEarning,
        'payment_status'    => 'pending',
    ]);

    return redirect()->back()->with('success', 'Purchase created. Awaiting payment.');
}


    // ✅ Mark payment as done
    public function markPaid($id)
    {
        $purchase = Purchase::findOrFail($id);
        $purchase->update(['payment_status' => 'paid']);

        // ✅ Agar user ka koi bhi purchase "paid" hai to uska status active ho jaye
        $user = $purchase->user;
        if ($user->role === 'user') {
            $hasPaid = Purchase::where('user_id', $user->id)
                               ->where('payment_status', 'paid')
                               ->exists();

            if ($hasPaid) {
                $user->update(['status' => 'active']);
            }
        }

        return back()->with('success', 'Payment marked as completed and user activated.');
    }

    // ✅ Delete purchase
    public function destroy($id)
    {
        $purchase = Purchase::findOrFail($id);
        $purchase->delete();

        return back()->with('success', 'Purchase deleted successfully.');
    }

 public function userpurchases()
    {
        $user = Auth::user();

        // User purchases latest first, paginate 10
        $userOrders = Purchase::where('user_id', $user->id)
                              ->orderBy('id', 'desc')
                              ->paginate(10);

        // Top stats
        $totalOrders = $userOrders->count();
        $totalSpent  = $userOrders->sum('price');
        $totalDownloads = $userOrders->where('payment_status','paid')->count();

        // Graph: Last 7 days orders & spending
        $labels = [];
        $ordersData = [];
        $spendingData = [];
        for($i=6; $i>=0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $labels[] = Carbon::parse($date)->format('d M');

            $dailyOrders = $userOrders->where('created_at', '>=', Carbon::parse($date)->startOfDay())
                                      ->where('created_at', '<=', Carbon::parse($date)->endOfDay());
            $ordersData[] = $dailyOrders->count();
            $spendingData[] = $dailyOrders->sum('price');
        }

        return view('user.purchases', compact(
            'userOrders', 'totalOrders', 'totalSpent', 'totalDownloads',
            'labels', 'ordersData', 'spendingData'
        ));
    }

   public function myDownloads()
{
    $user = Auth::user();

    // Sirf paid purchases
    $downloads = Purchase::where('user_id', $user->id)
                         ->where('payment_status', 'paid')
                         ->orderBy('id', 'desc')
                         ->paginate(10);

    // Activity log: har download ke liye
    foreach ($downloads as $download) {
        \App\Models\Activity::create([
            'user_id' => $user->id,
            'type' => 'Download',
            'description' => "Downloaded {$download->item_title}",
        ]);
    }

    return view('user.downloads', compact('downloads'));
}


}
