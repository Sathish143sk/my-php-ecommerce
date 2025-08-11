<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;

class HomeController extends Controller
{
    public function Home_page()
    {
        $products = Product::latest()->take(12)->get();
        $categories = Category::all();

        $cartCount = $this->getCartCount();

        return view('home', compact('products', 'categories', 'cartCount'));
    }

    public function Shop_page()
    {
        $products = Product::latest()->paginate(20);
        $cartCount = $this->getCartCount();

        return view('Shop', compact('products', 'cartCount'));
    }

   public function showCategory($id)
{
    $category = Category::findOrFail($id);
    $products = Product::where('category_id', $category->id)->latest()->paginate(20);
    $cartCount = $this->getCartCount();

    return view('category', compact('category', 'products', 'cartCount'));
}


    public function Cart_page()
{
    $cartItems = [];

    if (auth('public')->check()) {
        $cartItems = Cart::where('user_id', auth('public')->id())
            ->with('product')
            ->get();
    }

    return view('cart', compact('cartItems'));
}

    public function Contact_page()
    {
        $cartCount = $this->getCartCount();

        return view('Contact', compact('cartCount'));
    }

    // Reusable method to get cart count
    private function getCartCount()
    {
        if (auth('public')->check()) {
            return Cart::where('user_id', auth('public')->id())->sum('quantity');
        }
        return 0;
    }
}
