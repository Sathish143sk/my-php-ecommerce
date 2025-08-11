<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;

class CartController extends Controller
{
    // Show the cart page
    public function index()
{
    $userId = auth('public')->id(); // ✅ CORRECT GUARD

    if (!$userId) {
        return redirect()->route('public.login.form')->with('error', 'Please login to view cart.');
    }

    $cartItems = Cart::where('user_id', $userId)->with('product')->get();

    return view('Cart', compact('cartItems'));
}


    // Add a product to cart
   public function add(Request $request, $productId)
{
    $userId = auth('public')->id(); 
    if (!$userId) {
        return redirect()->route('public.login.form')->with('error', 'Please login to add to cart.');
    }

    $product = Product::findOrFail($productId);

    $cartItem = Cart::where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->first();

    if ($cartItem) {
        $cartItem->quantity += 1;
        $cartItem->save();
    } else {
        Cart::create([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => 1,
            'price' => $product->price,
        ]);
    }

    return redirect()->back()->with('success', 'Product added to cart!');
}

    // Update quantity
    public function update(Request $request, $cartId)
    {
        $cartItem = Cart::findOrFail($cartId);
        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return redirect()->back()->with('success', 'Cart updated!');
    }

    // Remove item
    public function destroy($cartId)
    {
        $cartItem = Cart::findOrFail($cartId);
        $cartItem->delete();

        return redirect()->back()->with('success', 'Item removed from cart!');
    }
}
