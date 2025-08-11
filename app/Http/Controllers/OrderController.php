<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\PublicUser;
class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'payment_method' => 'required',
        ]);

        $userId = auth('public')->id();
        if (!$userId) {
            return redirect()->route('public.login.form')->with('error', 'Please login to place order.');
        }

        $cartItems = Cart::where('user_id', $userId)->with('product')->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('public.orders.index')->with('error', 'Your cart is empty!');
        }

        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->price * $item->quantity;
        }

        // ✅ Create the order
        $order = Order::create([
            'user_id' => $userId,
            'name' => $request->name,
            'address' => $request->address,
            'payment_method' => $request->payment_method,
            'total' => $total,
            'status' => 'pending',
        ]);
        

        // ✅ Create order items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_name' => $item->product->name ?? 'Product',
                'price' => $item->price,
                'quantity' => $item->quantity,
            ]);
        }
        

        // ✅ Clear the cart
        Cart::where('user_id', $userId)->delete();

        return redirect()->route('public.orders.index')->with('success', 'Order placed successfully!');
    }
   

}
