<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PublisherController extends Controller
{
    public function dashboard()
    {
        $publisher = Publisher::with('user')->where('user_id', Auth::id())->first();

        return view('publisher.dashboard', [
            'publisher' => $publisher
        ]);
    }

    public function profile()
    {
        $publisher = Publisher::with('user')->where('user_id', Auth::id())->first();

        return view('publisher.profile', [
            'publisher' => $publisher
        ]);
    }

    public function updateProfile(Request $request, $id)
    {
        $publisher = Publisher::with('user')->findOrFail($id);
        $user = $publisher->user;

        // Validate
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|max:255|unique:users,email,' . $user->id,
            'profile_pic'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cover_pic'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bio'           => 'nullable|string',
            'location'      => 'nullable|string|max:255',
            'contact'       => 'nullable|string|max:50',
            // withdrawal fields
            'bank_name'     => 'nullable|string|max:255',
            'account_number'=> 'nullable|string|max:100',
            'ifsc_code'     => 'nullable|string|max:100',
            'paypal_email'  => 'nullable|email|max:255',
            'crypto_wallet' => 'nullable|string|max:255',
        ]);

        // Update user info
        $user->name  = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('profile_pic')) {
            $file = $request->file('profile_pic');
            $path = $file->store('uploads/profile', 'public');
            $user->profile_pic = $path;
        }

        if ($request->hasFile('cover_pic')) {
            $file = $request->file('cover_pic');
            $filename = 'user_cover_'.$user->id.'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/covers/'), $filename);
            $user->cover_pic = 'uploads/covers/'.$filename;
        }

        $user->bio     = $request->bio;
        $user->location= $request->location;
        $user->contact = $request->contact;
        $user->save();

        // Update publisher withdrawal details
        $publisher->bank_name      = $request->bank_name;
        $publisher->account_number = $request->account_number;
        $publisher->ifsc_code      = $request->ifsc_code;
        $publisher->paypal_email   = $request->paypal_email;
        $publisher->crypto_wallet  = $request->crypto_wallet;
        $publisher->save();

        return redirect()->route('publisher.profile', $publisher->id)
                         ->with('success', 'Profile & Withdrawal details updated successfully!');
    }

    public function markPaid($id)
    {
        $purchase = Purchase::with('upload.publisher')->findOrFail($id);

        if ($purchase->payment_status === 'paid') {
            return back()->with('info', 'Already marked paid.');
        }

        DB::transaction(function () use ($purchase) {
            $purchase->update(['payment_status' => 'paid']);

            $publisherUserId = $purchase->upload->publisher_id ?? $purchase->upload->publisher->user_id ?? null;

            if ($publisherUserId) {
                \App\Models\Wallet::updateOrCreate(
                    ['user_id' => $publisherUserId],
                    ['balance' => DB::raw("COALESCE(balance,0) + {$purchase->publisher_earning}")]
                );
            }

            $adminUserId = 1;
            \App\Models\Wallet::updateOrCreate(
                ['user_id' => $adminUserId],
                ['balance' => DB::raw("COALESCE(balance,0) + {$purchase->commission}")]
            );
        });

        return back()->with('success', 'Payment marked paid and wallets updated.');
    }
}
