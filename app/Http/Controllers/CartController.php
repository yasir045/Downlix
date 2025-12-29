<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth; 
class CartController extends Controller
{
    // Add item to cart
    public function add($id)
{
    $upload = Upload::findOrFail($id);

    $cart = session()->get('cart', []);

    $cart[$id] = [
        'title' => $upload->title,
        'type' => $upload->type,
        'price' => $upload->price
    ];

    session()->put('cart', $cart);

    Activity::create([
        'user_id' => Auth::id(),
        'type' => 'Cart',
        'description' => "Added {$upload->title} to cart",
    ]);

    // ✅ Redirect to checkout after adding to cart
    return redirect('/checkout')->with('success', 'Item added to cart!');
}

    // View cart
    public function view()
    {
        $cart = session()->get('cart', []);
        return view('checkout', compact('cart'));
    }

    // Remove item
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Item removed!');
    }
}
