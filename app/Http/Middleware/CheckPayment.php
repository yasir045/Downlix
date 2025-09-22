<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Purchase;

class CheckPayment
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if($user){
            // Check if user has any paid purchase
            $hasPaid = Purchase::where('user_id', $user->id)
                               ->where('payment_status', 'paid')
                               ->exists();

            if($hasPaid){
                // User has paid, allow access
                return $next($request);
            }
        }

        // No paid purchase, redirect to checkout
        return redirect()->route('checkout')->with('error', 'Please complete payment to access dashboard.');
    }
}
