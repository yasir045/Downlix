<?php
namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Wallet;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    // Publisher view
    public function publisherWallet()
    {
        $wallet = Wallet::firstOrCreate(
            ['user_id' => Auth::id()],
            ['balance' => 0]
        );

        $purchases = Purchase::whereHas('upload', function($q){
            $q->where('publisher_id', Auth::id());
        })
        ->where('payment_status', 'paid')
        ->orderBy('id','desc')
        ->paginate(15);

        $totalEarnings = Purchase::whereHas('upload', function($q){
            $q->where('publisher_id', Auth::id());
        })->where('payment_status', 'paid')->sum('publisher_earning');

        return view('publisher.wallet.index', compact('wallet','purchases','totalEarnings'));
    }

    // Admin view
    public function adminWallet()
    {
        // Use currently logged-in admin's ID instead of hardcoding 1
        $wallet = Wallet::firstOrCreate(
            ['user_id' => Auth::id()],
            ['balance' => 0]
        );

        $purchases = Purchase::with('upload')
            ->where('payment_status', 'paid')
            ->orderBy('id','desc')
            ->paginate(20);

        $totalSales = Purchase::where('payment_status', 'paid')->sum('price');
        $totalCommission = Purchase::where('payment_status', 'paid')->sum('commission');

        return view('admin.wallet.index', compact('wallet','purchases','totalSales','totalCommission'));
    }
}
