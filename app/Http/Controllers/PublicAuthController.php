<?php

namespace App\Http\Controllers;
// use App\Models\AdminUser;
use App\Models\Order;
use App\Models\PublicUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PublicAuthController extends Controller
{
    // Show registration form
    public function showRegisterForm()
    {
        return view('public_register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:public_users',
            'password' => 'required|confirmed|min:6',
        ]);

        PublicUser::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('public.login.form')->with('success', 'Registered successfully.');
    }

    // Show login form
    public function showLoginForm()
    {
        return view('public_login');
    }

    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('public')->attempt($credentials)) {
            return redirect()->route('profile');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }
    // In App\Http\Controllers\PublicAuthController.php

    public function update(Request $request)
    {
        $user = auth()->guard('public')->user();
        if (!$user) {
            return redirect()->route('public.login.form')->withErrors(['message' => 'Please login first.']);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:public_users,email,' . $user->id,
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }



    // Show profile
    public function show()
    {
        $user = Auth::guard('public')->user();

        if (!$user) {
            return redirect()->route('public.login.form')->withErrors(['message' => 'Please login first.']);
        }

        $cartCount = \App\Models\Cart::where('user_id', $user->id)->count();

        return view('public_profile', compact('user', 'cartCount'));
    }

    // Logout
    public function logout()
    {
        Auth::guard('public')->logout();
        return redirect()->route('public.login.form');
    }

    // Show my orders
    public function myOrders()
    {
        $userId = auth('public')->id();

        $orders = Order::where('user_id', $userId)
            ->with('items')
            ->latest()
            ->get();

        return view('my_orders', compact('orders'));
    }
}
