<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Purchase;
use App\Models\Wallet;
use Stripe\Stripe;
use Stripe\Charge;
use Illuminate\Support\Facades\Session;

class PaymentController extends Controller
{
    // ✅ Checkout page
    public function showCheckout()
    {
        $cart = session()->get('cart', []);
        return view('checkout', compact('cart')); 
    }

    // ✅ Wallet Payment
    public function processWalletPayment(Request $request)
    {
        $user = Auth::user();
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Your cart is empty.');
        }

        $total = collect($cart)->sum('price');

        // Wallet existence
        $wallet = Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 0]
        );

        if ($wallet->balance < $total) {
            return back()->with('error', 'Insufficient wallet balance.');
        }

        $wallet->decrement('balance', $total);

        foreach ($cart as $item) {
            Purchase::create([
                'user_id' => $user->id,
                'upload_id' => $item['id'],
                'item_title' => $item['title'],
                'item_type' => $item['type'],
                'price' => $item['price'],
                'payment_status' => 'paid'
            ]);
        }

        session()->forget('cart');

        return redirect()->route('user.dashboard')->with('success', 'Payment successful via Wallet!');
    }

    // ✅ Stripe Payment
   // ✅ Stripe Payment (Hosted Checkout)
public function stripePayment(Request $request)
{
    $user = Auth::user();
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return back()->with('error', 'Your cart is empty.');
    }

    $total = collect($cart)->sum('price');

    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

    // Prepare line items
    $line_items = [];
    foreach ($cart as $item) {
        $line_items[] = [
            'price_data' => [
                'currency' => 'usd',
                'product_data' => [
                    'name' => $item['title'],
                ],
                'unit_amount' => $item['price'] * 100, // cents
            ],
            'quantity' => 1,
        ];
    }

    try {
        $checkout_session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $line_items,
            'mode' => 'payment',
            'success_url' => route('payment.success'),
            'cancel_url' => route('payment.cancel'),
            'customer_email' => $user->email,
        ]);

        // Redirect user to Stripe hosted checkout page
        return redirect($checkout_session->url);
        
    } catch (\Exception $e) {
        return back()->with('error', 'Stripe Checkout failed: ' . $e->getMessage());
    }
}


    // ✅ Payment Cancel
    public function cancel()
    {
        return redirect()->route('checkout')->with('error', 'Payment was cancelled.');
    }

    // ✅ Payment Success
    // ✅ Payment Success
public function success()
{
    $user = Auth::user();
    $cart = session()->get('cart', []);

    if (!empty($cart)) {
        foreach ($cart as $id => $item) {
            \App\Models\Purchase::create([
                'user_id' => $user->id,
                'upload_id' => $id,
                'item_title' => $item['title'],
                'item_type' => $item['type'],
                'price' => $item['price'],
                'payment_status' => 'paid',
            ]);
        }
        session()->forget('cart');
    }

    // ✅ Redirect directly to user dashboard after payment success
     return redirect()->route('user.dashboard')->with('success', 'Payment completed successfully!');

}


    public function paypalCapture(Request $request)
{
    $user = Auth::user();
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return response()->json(['error' => 'Cart is empty'], 400);
    }

    try {
        // 🔹 PayPal payment verify API call karo (optional)
        // Lekin abhi simple purchase save karte hain
        foreach ($cart as $item) {
            Purchase::create([
                'user_id' => $user->id,
                'upload_id' => $item['id'],
                'item_title' => $item['title'],
                'item_type' => $item['type'],
                'price' => $item['price'],
                'payment_status' => 'paid'
            ]);
        }

        session()->forget('cart');

        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

}
