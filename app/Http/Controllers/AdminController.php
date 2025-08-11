<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AdminUser; // or Admin model if you have one
use App\Models\PublicUser;
use App\Models\Order;
use App\Models\Category;
use App\Models\Product;

use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();

            // // ✅ Add this to verify:
            // dd('Logged in!', Auth::guard('admin')->user());

            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid admin credentials.',
        ]);
    }




    /**
     * Show the admin registration form.
     */
    public function showRegisterForm()
    {
        return view('admin.register');
    }

    /**
     * Handle admin registration.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admin_users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        AdminUser::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.login.form')->with('success', 'Admin registered successfully. Please login.');
    }

    /**
     * Admin dashboard.
     */
    public function dashboard()
    {
    $userCount = PublicUser::count();
    $orderCount = Order::count();
    $categoryCount = Category::count();
    $productCount = Product::count();

    return view('admin.dashboard', compact('userCount', 'orderCount', 'categoryCount', 'productCount'));
    }

    /**
     * Logout admin.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login.form')->with('success', 'Logged out successfully.');
    }

    public function index(){
        
    }
}
