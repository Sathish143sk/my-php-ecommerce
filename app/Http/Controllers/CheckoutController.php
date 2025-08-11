<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;

class CheckoutController extends Controller
{
    public function index()
    {
        $userId = auth('public')->id();
        if (!$userId) {
            return redirect()->route('public.login.form')->with('error', 'Please login to checkout.');
        }

        $cartItems = Cart::where('user_id', $userId)->with('product')->get();

        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->price * $item->quantity;
        }

        return view('checkout', compact('cartItems', 'total'));
    }
}
